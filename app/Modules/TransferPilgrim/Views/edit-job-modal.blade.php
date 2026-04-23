<?php
$accessMode = ACL::getAccsessRight('transfer');
if (!ACL::isAllowed($accessMode, 'AE'))
    die('No access right!');
?>

<script type="text/javascript" src="{{ url('assets/scripts/jquery.autocomplete.min.js') }}"></script>
<link rel="stylesheet" href="{{ url('assets/stylesheets/jquery-ui-1.11.4.css') }}">
<script type="text/javascript" src="{{ url('assets/scripts/jquery-ui-1.11.4.js') }}"></script>

<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>
<style>
    .ui-autocomplete{
        z-index: 9999 !important;
    }
</style>
<script>
    function checkAgencyAutoComplete(input, type) {
//          $('#agency_id_to').val(''); // make the predefined value of the previous agency empty
        var _token = $('input[name="_token"]').val();
        var name = input;
        if (name.length <= 3) {
            return false;
        }
        var data;

        if (type == 'agency') {
            data = {
                _token: _token,
                agency_name: name,
            };
        }
        // to validate auto-complete data
        $.ajax({
            url: base_url + '/transfer/validate-auto-complete-data/' + type,
            type: 'GET',
            data: data,
            dataType: 'json',
            success: function (response) {
                if (response.responseCode == 1) { // success
                    if (response.data.exist == 0) { // if entered data is not exist in DB
                        input = '';
                    }
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log(errorThrown);
            },
            beforeSend: function (xhr) {
                console.log('before send');
            },
            complete: function () {
                console.log('completed');
            }
        });
    }
    $(function () {
        $(".agency").autocomplete({
            source: function (request, response) {
                $.ajax({
                    url: "{{url('transfer/get-agency')}}",
                    dataType: "json",
                    data: {
                        q: request.term
                    },
                    success: function (data) {
                        response(data);
                    }
                });
            },
            response: function (event, ui) {
                if (ui.content.length === 0) {
                    $(".empty-message").text("No results found");
                } else {
                    $(".empty-message").empty();
                }
            },
            select: function (event, data) {
                $('#agency_id_to').val(data.item.id);
            }
        });
    });
</script>

{!! Form::open(array('url' => '#','method' => 'patch', 'class' => 'form-horizontal', 'id'=>'new_job_form')) !!}
<div class="modal-header">

    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
    <h4 class="modal-title" id="myModalLabel">Edit Job</h4>

</div>

<div class="modal-body">
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-8">
                <div class="form-group">
                    <label for="job_name" class="col-md-4">Job Name: </label>
                    <div class="col-md-8">
                        <input class="form-control required" placeholder="Job Name" name="job_name" type="text" id="job_name"
                               maxlength="100" value="{{ $transferInfo->job_name }}"/>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="form-group">
                    {!! Form::label('agency','Agency Name: ',['class'=>'col-md-4 required-star']) !!}
                    <div class="col-md-8" style="z-index: 9999 !important;">
                        <input type="text" value="{{ $transferInfo->predefined_agency }}" class="form-control required agency" data-rule-maxlength="60"
                               onkeyup="checkAgencyAutoComplete(this.value, 'agency')"/>
                        {!! Form::hidden('agency_id_to', $transferInfo->agency_id , array('class'=>'agency_id_to','id'=>'agency_id_to')) !!}
                        {!! $errors->first('agency','<span class="help-block">:message</span>') !!}
                        <p class="empty-message"></p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    @if(ACL::getAccsessRight('transfer','E'))
        <button type="button" value="Done" class="btn btn-primary" id="job_update">Save</button>
    @endif
</div>
{!! Form::close() !!}


<script type="text/javascript">
    $(document).ready(function () {

        $("#job_update").on('click', function () {
            var _token = $('input[name="_token"]').val();
            var job_name = $('#job_name').val();
            var agency_id_to = $('#agency_id_to').val();
            var job_id = '<?php echo $id; ?>'

            if (job_name.trim() == '') {
                alert("Please enter job name");
                $('#job_name').addClass('error');
                return false;
            } else {
                $('#job_name').removeClass('error');
            }

            if (agency_id_to.trim() == '') {
                alert("Please search for agency by name or licence..");
                $('#agency_id_to').addClass('error');
                return false;
            } else {
                $('#agency_id_to').removeClass('error');
            }
            $(this).prop('disabled',true);
            $.ajax({
                url: base_url + '/transfer/update-job',
                type: 'post',
                data: {
                    _token: _token,
                    job_id: job_id,
                    job_name: job_name,
                    agency_id_to: agency_id_to
                },
                dataType: 'json',
                success: function (response) {
                    // success
                    if (response.responseCode == 1) {
                        window.location = base_url + "/transfer/view-job-details/" + response.data.updatedId;
                    } else {
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    // console.log(errorThrown);
                },
                beforeSend: function (xhr) {
                    console.log('before send');
                }
            });
        });

    });
</script>