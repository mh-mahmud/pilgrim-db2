@extends('layouts.admin')

@section('page_heading',trans('messages.server_info'))

@section('content')
<?php
$accessMode = ACL::getAccsessRight('settings');
if (!ACL::isAllowed($accessMode, 'V')) {
    die('no access right!');
}
?>

<div class="col-lg-12">
    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    @if($getList)
    <div class="panel panel-primary">
    </div> <!-- /.panel-heading -->
    <div class="panel-body">
        <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                @foreach($getList as $key=>$list)
                <li class="{{ ($key == 0) ? 'active' : '' }}">
                    <a data-toggle="tab" href="#status_{{$key}}" aria-expanded="true">
                        <b>  {!!$list['caption'] !!} </b>
                    </a>
                </li>
                @endforeach
            </ul>
            <div class="tab-content">
                @foreach($getList as $key=>$list)
                <div id="status_{{$key}}" class="tab-pane {{ ($key == 0) ? 'active' : '' }}">
                    <?php
                    $fun = $list['function'];
                    if (strlen($fun) > 8 && substr($fun, 0, 8) == 'command:') {
                        echo '<div class="server-status"><br />';
                        $cmds = explode(',', substr($fun, 8));
                        foreach ($cmds as $cmd) {
                            echo '<button name="server-sttus" value="' . $cmd . '" class="btn btn-primary fetch_php_info"><b>'
                            . 'Show  ' . $cmd . '</b></button>&nbsp;';
                        }
                        echo '<br/><div class="server-status-container"><br/>Please click above button for update</div>';
                        echo '</div>';
                    } else {
                        echo $fun;
                    }
                    ?>
                </div>
                @endforeach
            </div>

        </div>
    </div><!-- /.panel-body -->
    @endif
</div><!-- /.panel -->

@endsection

@section('footer-script')
<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>

<script>
    $(".fetch_php_info").click(function () {
        $(this).after('<span class="loading_data">Loading...</span>');
        var command = $(this).val();
        var self = $(this);
        if (command.length) {
            $.ajax({
                type: "GET",
                url: "<?php echo url(); ?>/settings/get-command-result",
                data: {command: command},
                complete: function (response, txtstatus) {
                    var fetched_data = response.responseText;
                    if(txtstatus=='success'){
                    self.parent().find(".server-status-container").html('<br/>' + fetched_data);
                } else {
                    self.parent().find(".server-status-container").html('<br/>Server Response: '+txtstatus+'<br />' + fetched_data);                    
                }
                    self.next().hide();
                }
            });
        }
    });
    //basicDataTable
</script>
@endsection