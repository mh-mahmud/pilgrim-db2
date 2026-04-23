<?php

$servername = "182.160.111.218";
$username = "suadmin";
$password = "Alter@!@#";
$dbname = "pilgrim-db-2";

$table = 'notifications';
$field_name = "`id`,`response`,`is_sent`,`sent_on`,`destination`,`ref_id`,`source`,`created_at`";
$conn = mysql_connect($servername, $username, $password) or die('MySQL Connect error');
mysql_select_db($dbname, $conn) or die('Select Error');
mysql_query("SET NAMES 'utf8'");


$sql = "SELECT $field_name from $table where (is_sent = 0 and msg_type = 'SMS' and no_of_try<5 ) or (msg_type = 'SMS' and "
        . "is_sent=-1 and adddate(sent_on, interval 180 second) < NOW() and no_of_try<5)  limit 0,10";

$resultDB = mysql_query($sql);

//if(mysql_num_rows($resultDB) <= 0)
//    die("No sms pending...");


while ($row = mysql_fetch_array($resultDB)) {
    $sms = urlencode($row["source"]);
    $mobileNo = $row["destination"];
    $mobileNo = str_replace("+88", "", "$mobileNo");
    $id = $row["id"];

    $is_sent = $row["is_sent"];
    $sent_on = $row["sent_on"];

    $sqlUpd = "UPDATE $table SET is_sent=-1, sent_on=NOW(), no_of_try= no_of_try+1
            WHERE id=$id AND is_sent=$is_sent AND (sent_on IS NULL OR sent_on='$sent_on')";
    mysql_query($sqlUpd);
    if (mysql_affected_rows() <= 0) {
        continue;
    }

    $url = 'http://202.4.119.45:777/syn_sms_gw/index.php?txtMessage=' . $sms . '&msisdn=' . $mobileNo . '&usrname=business_automation&password=bus_auto@789_admin';
    $output2 = $output = file_get_contents($url);

    $output = (array) json_decode($output);
//            print_r($output);

    if ($output["is_success"] == 1) {
        $sql = "UPDATE $table set is_sent = 1 , response = '$output2', sent_on = NOW(), no_of_try=no_of_try+1  WHERE id = $row[id]";
        mysql_query($sql);
        break;
    } elseif ($output["message"] == "INVALID_MSISDN") {
        $sql = "UPDATE $table set is_sent = -9 , response = '$output2',  no_of_try=no_of_try+1  WHERE id = $row[id]";
        mysql_query($sql);
    } else {
        $sql = "UPDATE $table set is_sent = 0 , response = '$output2',  no_of_try=no_of_try+1  WHERE id = $row[id]";
        mysql_query($sql);
    }
}
mysql_close($conn);
?>