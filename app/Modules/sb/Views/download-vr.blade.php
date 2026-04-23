<?php
$accessMode = ACL::getAccsessRight('sbusr');
if (!ACL::isAllowed($accessMode, 'A')) {
    die('You have no right to access this page! For more information, please contact with the system admin.');
}
?>

<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal">
        <span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
    <h4 class="modal-title" id="myModalLabel">Verification Report Download</h4>
</div>

{!! Form::open(array('url' => '#','method' => 'post', 'class' => 'form-horizontal', 'id' => 'bulkDownload',
'enctype' =>'multipart/form-data', 'files' => 'true')) !!}

<div class="modal-body">
    <div class="row">
        <div class="col-lg-12">            
            <div class="form-group {{$errors->has('sb_status') ? 'has-error' : ''}}">
                {!! Form::label('sb_status','Status',['class'=>'col-sm-3 control-label']) !!}
                <div class="col-lg-9">
                    @foreach($statuses as $status )
                    <label>{!! Form::radio('sb_status', $status->id, 'true', ['class'=>'status ']) !!} 
                        {{ $status->status_code }} </label> <br/>
                    @endforeach
                    {!! $errors->first('sb_status','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group {{$errors->has('season') ? 'has-error' : ''}}">
                {!! Form::label('season','Active Season',['class'=>'col-sm-3 control-label']) !!}
                <div class="col-lg-9">                   
                    @foreach($seasons as $season )
                    <label>{!! Form::radio('season', $season->id, 'true', ['class'=>'season ']) !!} 
                        {{ $season->caption }} </label> <br/>
                    @endforeach                    
                    <label>{!! Form::radio('season', '0', 'false', ['class'=>' ']) !!} None </label> <br/>
                    {!! $errors->first('season','<span class="help-block">:message</span>') !!}
                </div>

            </div>
            <div class="form-group">
                <div class="col-lg-3">&nbsp;</div>
                <div class="col-lg-9">
                    <button type="button" loadfile="1" class="btn btn-large btn-success splitdownload hidden" id="dl_file_1_btn">
                        <b>Download file 1</b>
                    </button>
                    <button type="button" loadfile="2" class="btn btn-large btn-success splitdownload hidden" id="dl_file_2_btn">
                        <b>Download file 2</b>
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
    @if(ACL::getAccsessRight('sbusr','A'))
    <button type="button" class="btn btn-large btn-success sb-data-download" id="downloadBtn">
        <b>Download</b></button>
    @endif
</div>

{!! Form::close() !!}

<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>


<script>
//    $(".sb-data-download").click(function(){
//        sb_status = $('input[name=sb_status]:checked').val();
//        season = $('input[name=season]:checked').val();
//        window.location.href = '/sb/download-sb-data/'+sb_status+'/'+season+'/0';
//    });

    $(".splitdownload").click(function () {
        var sb_status = $('input[name=sb_status]:checked').val();
        var season = $('input[name=season]:checked').val();
        var loadfile = $(this).attr('loadfile');
        window.location.href = '/sb/download-sb-data/' + sb_status + '/' + season + '/' + loadfile;
    });

    $('.sb-data-download').click(function (e) {
        var _token = $('input[name="_token"]').val();
        var sb_status = $('input[name=sb_status]:checked').val();
        var season = $('input[name=season]:checked').val();
        $.ajax({
            url: base_url + '/sb/download-sb-data',
            type: 'post',
            data: {
                _token: _token,
                sb_status: sb_status,
                season: season
            },
            dataType: 'json',
            success: function (response) {
                // success
//                alert(parseInt(response));                
                if (parseInt(response) <= 60000) {
                    window.location.href = '/sb/download-sb-data/' + sb_status + '/' + season + '/0';
                } else {
                    $('#dl_file_1_btn').removeClass('hidden');
                    $('#dl_file_2_btn').removeClass('hidden');
                    $('#downloadBtn').addClass('hidden');
                }

                $('.status, .season').change(function () {
                    $('#dl_file_1_btn').addClass('hidden');
                    $('#dl_file_2_btn').addClass('hidden');
                    $('#downloadBtn').removeClass('hidden');
                });

            } // success
        });
    });


</script>


