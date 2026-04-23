@if(!$nidData)
    <span class="text-danger">Data not valid for this NID please contact with your system admin (error code:203) </span>
@else
    <section class="content">
        <div class="row">
            <div class="col-md-3">
                <img src="{{$nidPicture}}" alt="pilgrim image" class="profile-user-img img-responsive img-circle"/>
            </div>
            <div class="col-md-9">
                <dl class="dl-horizontal">
                    <dt>Name in Bengali :</dt>
                    <dd>{!!$nidData->full_name_bangla!!}</dd>
                    <dt>Name in English :</dt>
                    <dd>{!!$nidData->full_name_english!!}</dd>
                    <dt>Father's Name :</dt>
                    <dd>{!!$nidData->father_name!!}</dd>
                    <dt>Mother's Name :</dt>
                    <dd>{!!$nidData->mother_name!!}</dd>
                    <dt>Occupation :</dt>
                    <dd>{!!$nidData->occupation!!}</dd>
                    <dt>Date of Birth :</dt>
                    <dd>{!!$nidData->birth_date!!}</dd>
                    <dt>Address :</dt>
                    <dd>{!!$nidData->village_ward!!}</dd>
                    <dt>Police Station :</dt>
                    <dd>{!!$nidData->police_station!!}</dd>
                    <dt>District :</dt>
                    <dd>{!!$nidData->district!!}</dd>
                    <dt>Post Code :</dt>
                    <dd>{!!$nidData->post_code!!}</dd>
                    <dt>National ID :</dt>
                    <dd>{!!$nidData->national_id!!}</dd>
                    <dt>Gender :</dt>
                    <dd>{!!$nidData->gender!!}</dd>
                </dl>
            </div><!-- /.box-body -->
            <?php if ($nidData->gender != $gender) { ?>
            Gender Information not valid. please try again...
            <?php } else { ?>
            <div class="col-md-12">

                {!! Form::open(['url' => 'pilgrim/pilgrim-store','method' => 'post','id' => 'nid-info'])!!}
                <dl class="dl-horizontal">
                    <dt>Mobile :</dt>
                    <dd>{!! Form::text('mobile',$nidData->mobile, ['class'=>'form-control mobile required','required'=>'required']) !!}</dd>
                </dl>
                <dl class="dl-horizontal">
                    <dt>Marital Status :</dt>
                    <dd>
                        {!!  Form::select('marital_status', ['Married'=>'Married','Unmarried'=>'Unmarried','Others'=>'Others'], $nidData->marital_status, ['class' => 'form-control required']) !!}</dd>
                    {{--<dd>{!! Form::text('marital_status',$nidData->marital_status, ['class'=>'form-control mobile required','required'=>'required']) !!}</dd>--}}
                </dl>
                <div class="pull-right">
                    {!! Form::hidden('redirect_to_new',0,['class'=>'redirect_to_new']) !!}
                    {!! Form::hidden('object',$object)!!}
                    {!! Form::button('<i class="fa fa-save"></i> Save & Continue', array('type' => 'button', 'value'=> 'save', 'class' => 'btn btn-success save')) !!}
                    {{--{!! Form::button('<i class="fa fa-credit-card"></i> Save & New', array('type' => 'button', 'value'=> 'save_new', 'class' => 'btn btn-warning save')) !!}--}}
                    <a href="/pilgrim">{!! Form::button('<i class="fa fa-times"></i> Exit', array('type' => 'button', 'class' => 'btn btn-danger')) !!}</a>
                </div>
                {!! Form::close()!!}
            </div>
            <?php } ?>
        </div>
    </section>
    <script language="javascript">
        $(document).ready(function() {

            $('.save').click(function() {
                var mobile_no = $('input[name="mobile"]').val();
                if(mobile_no==''){
                    $('input[name="mobile"]').addClass('error');
                    alert("Please enter mobile No.");
                    return false;
                }
                if (confirm('আপনি কি এই হজযাত্রীর তথ্য সংরক্ষন করতে চান?')) {
                    if ($(this).val() == 'save_new') {
                        $('.redirect_to_new').val(1);
                    } else {
                        $('.redirect_to_new').val(0);
                    }
                    $('#nid-info').submit();
                }
            });
        });
    </script>
@endif