<style>
    .dashboard .hero-widget { text-align: center; padding-top: 20px; padding-bottom: 10px; }
    .dashboard .hero-widget .icon { display: block; font-size: 30px; line-height: 20px; margin-bottom: 5px; text-align: center; }
    .dashboard .hero-widget var { display: block; height: 64px; font-size: 64px; line-height: 64px; font-style: normal; }
    .dashboard .hero-widget label { font-size: 17px; }
    .dashboard .hero-widget .options { margin-top: 10px; }
    .dashboard .panel-body .btn:not(.btn-block) { width:120px;margin-bottom:10px; }
    .table {
        margin-bottom: 0px;
    }
</style>
<div class="container-fluid dashboard">
    <div class="row-fluid" id="dashboard-chart">
        <h3 style="text-align: center;">{!! $result->title !!}</h3>
        @foreach($result->json as $row)
            <div class="col-md-6">
                                    <div class="hero-widget well well-sm">
                                        <div class="icon">
                                            <?php echo $row->Agency; ?>
                                        </div>
                                        <div class="text">
                                            <var><?php echo $row->Pilgrims;?></var>
                                            <label class="text-muted">
                                                <small>{!! ($result->key=='PRE_HALNAGAT')?'Pre-':'' !!}Registered Pilgrims</small>
                                            </label>
                                        </div>
                                        <div class="details-table">
                                            @if($result->key!='PRE_HALNAGAT')
                                            <table class="table">

                                                <tr>
                                                    <td>Quota for</td>
                                                    <td>2016</td>
                                                    <td><?php echo $row->Agency == 'Government' ? '5,200':'96,558';?></td>
                                                </tr>
                                            </table>
                                            @endif
                                            <table class="table">
                                            <?php
                                            if($result->key=='PRE_HALNAGAT'){
                                            ?>
                                                <tr>
                                                    <td>Start Date</td>
                                                    <td><?php echo $row->StartDate;?></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                                <tr>
                                                    <td>End Date</td>
                                                    <td><?php echo $row->EndDate;?></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="options">
                                            <a target="_blank" href="<?php echo url($row->url);?>" class="btn btn-default btn-sm"><i
                                                    class="glyphicon glyphicon-search"></i> Details</a>
                                        </div>
                                    </div>
                                </div>
        @endforeach
    </div>

</div>
