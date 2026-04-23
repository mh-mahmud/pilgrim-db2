

{!! Form::open(array('url' => '#','method' => 'patch', 'class' => 'form-horizontal')) !!}
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
    <h4 class="modal-title" id="myModalLabel">Change Field Investigator</h4>
</div>
<div class="modal-body">
    <div class="row">
        <div class="col-lg-8">
            <div class="form-group" style="padding-left: 20px;">
                <label for="district">District: </label>
                @if(Auth::user()->user_type=='7x713')
                    {{ $district_name }}
                @else
                    {!! Form::select('district', $districts, '', ['class'=>'form-control', 'id'=>"districtId"]) !!}
                @endif
                <label for="user">User</label>
                {!! Form::select('user', $user, '', $attributes = array('class'=>'form-control', 'id'=>"userId")) !!}
                <label for="comment">Comment</label>
                <input type="text" id="assignComment"  name="comment" placeholder="Comment" class="form-control required"></input>
                <label for="reference">Reference</label>
                <input type="text" id="reference"  name="reference" placeholder="Reference" class="form-control required"></input>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    <button type="button" value="Done" class="btn btn-primary" id="sb_switch_assigned">Save Change</button>
</div>
{!! Form::close() !!}

<script>
    $(function() {

        $("#districtId").change(function () {
			$(this).after('<span class="loading_data">Loading...</span>');
			var self = $(this);
            var districtId = $('#districtId').val();
            $.ajax({
                type: "GET",
                url: "<?php echo url(); ?>/settings/get-district-user",
                data: {
                    districtId: districtId
                },
                success: function (response) {
                    var option = '<option value="">All</option>';
                    if (response.responseCode == 1) {
                        $.each(response.data, function (id, value) {
                            option += '<option value="' + id + '">' + value + '</option>';
                        });
                    }
                    $("#userId").html(option);
					self.next().hide();
					
                }
            });
        });


        var pilgrim_id = "<?php echo  Encryption::decodeId(Request::segment(3));?>";

        $("#sb_switch_assigned").on('click',function(){
            var _token = $('input[name="_token"]').val();
            var district = document.getElementById("districtId");
            var districtId = district.options[district.selectedIndex].value;
            var user = document.getElementById("userId");
            var userId = user.options[user.selectedIndex].value;
            var comment = document.getElementById("assignComment").value;
            var reference = document.getElementById("reference").value;
            var pilgrims_id = [];
            var selected = false;
            if(!districtId){
                alert("Please select district");
                return false;
            }
            if(!reference){
                alert("Please fill up reference");
                return false;
            }
            $.ajax({
                url: base_url + '/sb/ajax/sb-switch-assigned-pilgrim',
                type: 'post',
                data: {
                    _token:_token,
                    pilgrim_id:pilgrim_id,
                    districtId:districtId,
                    userId:userId,
                    comment:comment,
                    reference:reference
                },
                dataType: 'json',
                success: function (response) {
                    // success
                    if (response.responseCode == 1) {
                        window.location = base_url+"/sb";
                    } else {
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {

                },
                beforeSend: function (xhr) {
                },
                complete: function () {
                    //completed
                }
            });
        });
    });
</script>