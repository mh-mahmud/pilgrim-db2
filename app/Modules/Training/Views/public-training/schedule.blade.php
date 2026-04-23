@if(count($schedule_list) > 0)
    <div class="col-md-12 well well-sm">
        <div class="well well-sm">
            <span><p class="lead text-center text-info">{{ $schedule_list[0]->training_title }}<br/>{{ $schedule_list[0]->public_user_types }}</p></span>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="alert alert-success">
                <th>Date</th>
                <th>Time</th>
                <th>Location</th>
                <th>Trainer</th>
                <th>Action</th>
                </thead>
                <tbody>
                @foreach($schedule_list as $schedule)
                    <tr>
                        <?php $start_date = !empty($schedule->start_time) ? date('jS M Y', strtotime($schedule->start_time)) : '';?>
                        <td>{!! $start_date !!}</td>
                        <?php $start_time = !empty($schedule->start_time) ? date('h:i A', strtotime($schedule->start_time)) : '';
                        $end_time = !empty($schedule->end_time) ? date('h:i A', strtotime($schedule->end_time)) : '';?>
                        <td><span>{!! $start_time !!}</span> to <span>{!! $end_time !!}</span></td>
                        <td>{!! $schedule->location !!}</td>
                        <td>{!! $schedule->trainer_name !!}</td>
                        <td><a id="{{ \App\Libraries\Encryption::encodeId($schedule->id) }}" class="btn btn-xs btn-primary applyForTraining"><i class="fa fa-sign-out"></i> Apply</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="col-md-12">
        <div class="well well-sm">
            <span><p class="lead text-center text-info">বর্তমানে কোন প্রশিক্ষণ সূচি নেই।  নতুন সময়-সূচি প্রাপ্তি সাপেক্ষে  প্রকাশ করা হবে</p></span>
        </div>
    </div>
@endif