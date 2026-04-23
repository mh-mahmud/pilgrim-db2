<?php $accessMode=ACL::getAccsessRight('sb');
if(!ACL::isAllowed($accessMode,'AS')) die('no access right!');
?>
{!! Form::open(array('url' => '#','method' => 'patch', 'class' => 'form-horizontal')) !!}
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel">New Assign</h4>
    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-lg-8">
                <div class="form-group" style="padding-left: 20px;">
                    <label for="district">District: </label>
                    @if(Auth::user()->user_type=='7x713')
                        {{ $district_name }}
                    @else
                        {!! Form::select('district', $districtWithId, '', ['class'=>'form-control', 'id'=>"districtId"]) !!}
                    @endif
                    <label for="user">User</label>
                    {!! Form::select('user', $user, '', $attributes = array('class'=>'form-control', 'id'=>"userId")) !!}
                    <label for="comment">Comment</label>
                    <input type="text" id="assignComment"  name="comment" placeholder="Comment" class="form-control required"></input>
                    <label for="reference">Assignment No</label>
                    <input type="text" id="reference"  name="reference" placeholder="Assignment No." class="form-control required"></input>
                </div>
            </div>
        </div>
    </div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    @if(ACL::getAccsessRight('sb','AS'))
        <button type="button" value="Done" class="btn btn-primary" id="sb_assign_create">Assign to field investigator</button>
    @endif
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


        $("#sb_assign_create").on('click',function(){
            var _token = $('input[name="_token"]').val();
            var district = document.getElementById("districtId");
            var districtId = district.options[district.selectedIndex].value;
            var user = document.getElementById("userId");
            var userId = user.options[user.selectedIndex].value;
            var comment = document.getElementById("assignComment").value;
            var reference = document.getElementById("reference").value;
            var pilgrims_id = [];
            var selected = false;
            $('.sb_pilgim_assign_checkbox:checked').each(function(i,checkbox){
                pilgrims_id[i] = checkbox.value;
                selected = true;
            });
            if(!districtId){
                alert("Please select district");
                return false;
            }
            if(!reference){
                alert("Please fill up reference");
                return false;
            }
            $.ajax({
                url: base_url + '/sb/ajax/sb-assign-pilgrim',
                type: 'post',
                data: {
                    _token:_token,
                    pilgrims_id:pilgrims_id,
                    districtId:districtId,
                    userId:userId,
                    comment:comment,
                    reference:reference
                },
                dataType: 'json',
                success: function (response) {
                    // success
                    if (response.responseCode == 1) {
                        //console.log('done');
                        window.location = base_url+"/sb";
                    } else {
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log(errorThrown);

                },
                beforeSend: function (xhr) {
                    console.log('before send');
                },
                complete: function () {
                    //completed
                }
            });
        });
    });
</script>
