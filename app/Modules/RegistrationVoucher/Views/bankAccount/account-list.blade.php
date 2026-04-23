 @extends('layouts.admin')

@section('page_heading',trans('messages.bank_acc')." for ". session('active_session_name'))

@section('content')
<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
    <div class="panel panel-primary">
        <div class="panel-heading">
            <div class="">
                <a class="" href="{{ url('/registration/reg-voucher/bank-acc-create') }}">
                    {!! Form::button('<i class="fa fa-plus"></i> '.trans('messages.bank_acc_form'), array('type' => 'button', 'class' => 'btn btn-default')) !!}
                </a>
            </div>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            <div class="table-responsive">
 <table id="list" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
    @if(Session::has('message'))
    <span style="color:green">{!! Session::get('message');!!}</span>
    @endif 
    <thead>
      <tr>
        <th>Account Name</th>
        <th>Account No</th>
        <th>Bank Name</th>
        <th>Branch</th>
        <th>Action</th>
      </tr>
    </thead>
     <tbody>

      @foreach($bankAccounts as $bankAccount)
      <tr>
        <td>{{ $bankAccount->account_holder}}</td>
        <td>{{ $bankAccount->account_no}}</td>
        <td>{{ $bankAccount->bank_name}}</td>
        <td>{{ $bankAccount->bank_branch}}</td>
        <td>
            <a href={{url('/registration/reg-voucher/bank-acc-edit/' . Encryption::encodeId($bankAccount->id))}} class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>
        </td>
      </tr>
       @endforeach

    </tbody>
    </table> 
            </div> <!-- /.table-responsive -->
        </div> <!-- /.panel-body -->
    </div><!-- /.panel -->
</div><!-- /.col-lg-12 -->

@endsection

@section('footer-script')
@include('partials.datatable-scripts')
<script>
    $(function () {
        $('#list').DataTable({
            "paging": true,
            "lengthChange": true,
            "ordering": true,
            "info": false,
            "autoWidth": false,
            "iDisplayLength": 20
        });
    });
</script>
@endsection
