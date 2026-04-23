<?php

//header('Content-type: application/json; charset=UTF-8');
header('Content-type: text/html; charset=UTF-8');
require_once('../lib/nusoap.php');


$servername = "103.248.151.108";
$username = "nid";
$password = "@#^#H2016@#^#";
$dbname = "pilgrim-db";
$max_time_out = 180;
$max_try = 5;


$base_url = $_SERVER['DOCUMENT_ROOT'] . "/nid/";
$conn = mysql_connect($servername, $username, $password) or die('Connect error');
mysql_select_db($dbname, $conn) or die('DB Connection Error');
mysql_query("SET NAMES 'utf8'");

$sql = "select 	id, nid, dob, verification_flag,submitted_at
from pilgrims_nid where verification_flag=0 or (verification_flag=-1 and adddate(submitted_at, interval " . $max_time_out . " second)<now() and no_of_try<" . $max_try . ") limit 0,100";

$query = mysql_query($sql); // or die('query error');
//$values = mysql_fetch_array($query);

if ($query) {
    if (mysql_num_rows($query) >= 1) {
        while ($row = mysql_fetch_assoc($query)) {
            $nid = $row['nid'];
            $dob = $row['dob'];
            $verification_flag = $row['verification_flag'];
            $submitted_at = $row['submitted_at'];
            $id = $row['id'];
            $sql2 = "UPDATE pilgrims_nid SET verification_flag=-1, submitted_at=NOW(), no_of_try=no_of_try+1
WHERE id=$id AND verification_flag=$verification_flag AND (submitted_at IS NULL OR submitted_at='$submitted_at')";
            $query2 = mysql_query($sql2) or die('query error');
            if (mysql_affected_rows() <= 0) {
                continue;
            }


            if (isset($nid) && $nid != "") {
                $voterId = strip_tags(trim($nid));
            } else {
                continue;
            }

            if (isset($dob) && $dob != "") {
                $voterDOB = strip_tags(trim($dob));
            } else {
                continue;
            }

            if ($voterId == '' || $voterDOB == '') {
                continue;
            } elseif (strlen($voterId) != 17 || $voterDOB == '0') {
                continue;
            } elseif (substr($voterId, 0, 4) != substr($voterDOB, 0, 4)) {
                continue;
            }

            $client = new nusoap_client($_SERVER['DOCUMENT_ROOT'] . "/nid/PartnerService.wsdl", 'wsdl');
            $client->soap_defencoding = 'UTF-8';
            $client->decode_utf8 = false;

            $params = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:bean="http://bean.partner.ws.service.bvrs.soa.tigerit.com/">
   <soapenv:Header/>
   <soapenv:Body>
      <bean:login>
         <!--Optional:-->
         <request>
            <!--Optional:-->
            <password>mora123</password>
            <!--Optional:-->
            <username>mora</username>
         </request>
      </bean:login>
   </soapenv:Body>
</soapenv:Envelope>';

            $loginResponse = $client->call('login', $params);


            if ($loginResponse && $loginResponse['return']['operationResult']['success'] == 'true') {
                $sessionId = $loginResponse['return']['sessionUuid'];
                $params = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:bean="http://bean.partner.ws.service.bvrs.soa.tigerit.com/">
   <soapenv:Header/>
   <soapenv:Body>
      <bean:getVoterInformationTypeTwo>
         <!--Optional:-->
         <request>
            <!--Optional:-->
            <requestHeader>
               <!--Optional:-->
               <!--Optional:-->
               <sessionUuid>' . $sessionId . '</sessionUuid>
            </requestHeader>
            <!--Optional:-->
            <nid>' . $voterId . '</nid>
			<dob>' . $voterDOB . '</dob>			
         </request>
      </bean:getVoterInformationTypeTwo>
   </soapenv:Body>
</soapenv:Envelope>';
                $submited_at = date('Y-m-d H:i:s');
                $result = $client->call('getVoterInformationTypeTwo', $params);
                $is_found = $result['return']['operationResult']['success'];
				$presentAddress = "";
				if(!empty($result['return']['presentAddress']))
					$presentAddress = $result['return']['presentAddress'];
                $responses = json_encode($result);
                $flag = 0;
                if ($is_found == 'true') {
                    $name = $result['return']['name'];
                    $nid_res = $result['return']['nid'];
                    if ($presentAddress == "" || json_decode($responses) === null) {
                        $flag = -8;
                    } else {
                        $flag = 1;
                        $sql4 = "UPDATE pilgrims_nid SET verification_flag=" . $flag . ",responses='$responses',name='$name',respons_time = DATE_FORMAT( NOW() , '%H:%i'), updated_at = NOW() WHERE nid=$nid_res AND verification_flag=-1";
                        $query4 = mysql_query($sql4);
						break;
                    }
                } else {
                    $name = 'error';
                    $nid_res = $voterId;
                    $flag = -9;
                    $sql4 = "UPDATE pilgrims_nid SET verification_flag=" . $flag . ",responses=' ',name=' ',respons_time = DATE_FORMAT( NOW() , '%H:%i'), updated_at = NOW() WHERE nid='$nid_res' AND dob='$voterDOB'";
                    $query4 = mysql_query($sql4);
                }
                mysql_query("INSERT INTO nid_respons (nid, flag,responses,respons_time,submitted_at) VALUES ($voterId, " . $flag . "," . $responses . ",NOW(), '" . $submited_at . "')");
           echo "NID data updated! <br/>";
                } else {
                echo "Can't connect to NID Server... <br/>";
            }
        }
    }
}