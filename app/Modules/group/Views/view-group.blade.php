@extends('layouts.admin')

@section('page_heading',trans('messages.group'))

@section('content')
    <style>
        table , th, td{padding:3px 5px!important;}
    </style>
    <section class="col-md-12">
        <div class="row"><!-- Horizontal Form -->

            <div class="modal-header">
                <!-- Modal -->
                <div class="modal fade" id="ProjectModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content" id="frmAddProject"></div>
                    </div>
                </div>
                <div class="modal fade" id="ProjectModalEdit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content" id="frmAddProjectEdit"></div>
                    </div>
                </div>
            </div>

            <div class="panel panel-primary">

                <div class="panel-group panel-primary" id="printDiv">
                    <div class="panel-heading">
                        <b>Group : {!!$group->group_name!!}</b>
                    </div> <!-- /.panel-heading -->
                    <div class="panel-body text-center">
                        <div class="col-md-12 col-md-offset-0">
                            <div class="box-body">
                                <div class="form-group">
                                    <div class="col-md-12">
                                            {!! Form::label('management','Management: ',['class'=>'col-md-4 control-label']) !!}
                                            <div class="col-md-8 control-label text-left">
                                                {{$group->is_govt}}
                                            </div>
                                    </div>
                                </div>
                                <?php if (!empty($group_leader->leader)){
                                    $leader = $group_leader->leader.' ['.$group_leader->tracking_no.']';
                                } else {
                                    $leader = 'Leader not set yet.';
                                }
                                ?>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        {!! Form::label('group_leader','Group Leader: ',['class'=>'col-md-4 control-label']) !!}
                                        <div class="col-md-8 control-label text-left">
                                            <b>{{$leader}}</b>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        {!! Form::label('Details','Group Details:',['class'=>'col-md-4 control-label']) !!}
                                        <div class="col-md-8 control-label text-left">
                                            {{$group->details}}
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <a href="{{url('group/group-edit/'.Encryption::encodeId($group->id))}}" class="btn btn-primary pull-right">
                                            <i class="glyphicon glyphicon-edit"></i> Edit
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>



                </div><!-- /.box -->
            </div>

            <div class="panel-group panel-info">
                {{-- Group Specific Member List --}}
                @include('group::member-list', [ 'getList' => $getList])
            </div>

            <div class="panel-footer">
                <a href="{{url('group')}}" id="printBtn" class="btn btn-default"><i class="fa fa-times"></i> Close</a>
            </div>
        </div>
        </div><!--/row --->
    </section>
@endsection

@section('footer-script')
    <script>

        function openMdoal(link, div) {
            $(link).on('click', function (e) {
                e.preventDefault();
                $('#' + div).html('<div style="text-align:center;"><img src="../img/spinner.gif"/><br/><br/><h3 class="text-primary">Loading Form...</h3></div>');
                $(div).load(
                        $(this).attr('href'),
                        function (response, status, xhr) {
                            if (status === 'error') {
                                //console.log('got here');
                                $(div).html('<p>Sorry, but there was an error:' + xhr.status + ' ' + xhr.statusText + '</p>');
                            }
                            return this;
                        }
                );
            });
        }
        function openMdoalEdit(link, div) {
            $(link).on('click', function (e) {
                e.preventDefault();
                $('#' + div).html('<div style="text-align:center;"><img src="../img/spinner.gif"/><br/><br/><h3 class="text-primary">Loading Form...</h3></div>');
                $(div).load(
                        $(this).attr('href'),
                        function (response, status, xhr) {
                            if (status === 'error') {
                                //console.log('got here');
                                $(div).html('<p>Sorry, but there was an error:' + xhr.status + ' ' + xhr.statusText + '</p>');
                            }
                            return this;
                        }
                );
            });
        }
        $(document).ready(function () {

        });
    </script>
    @endsection <!--- footer script--->
