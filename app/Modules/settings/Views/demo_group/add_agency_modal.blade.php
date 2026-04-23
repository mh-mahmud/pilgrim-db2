
<div class="modal-header">
    <h4 class="modal-title" id="myModalLabel">Add agency for this season</h4>
</div>
<div class="modal-body">

    <div class="row">
        <div class="col-lg-12">
            {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
            {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}


            <div class="">
                <table id="list" class="table table-striped table-bordered">
                    <thead>
                    <tr>
                        <th>Licence No.</th>
                        <th>Agency Name</th>
                        <th>Select</th>
                    </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div><!-- /.table-responsive -->
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Assign</button>
            </div>

        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

</div>


<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>

<script type="text/javascript">
    // JS file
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

    $(document).ready(function () {

        $('#list').DataTable({
            processing: true,
            serverSide: true,
            bPaginate :false,
            ajax: {
                url: '{{url("/settings/get_agency_data/".$session_id)}}'
            },
            columns: [
                {data: 'license_no', name: 'license_no'},
                {data: 'name', name: 'name'},
                {data: 'id', name: 'id'}
            ],
            "aaSorting": []
        });

        // on checked
        $("body").on('click', '.agency_id_voucher', function () {
            var selected = false;
            $('.agency_id_voucher:checked').each(function (i, checkbox) {
                selected = true;
            });
            if (selected) {
                $(".agency_id_voucher").removeClass('disabled');
            } else {
                $(".agency_id_voucher").addClass('disabled');
            }
        });

    });
</script>
@section('footer-script')
    @include('partials.datatable-scripts')
    <script>
        $(function () {

        });
    </script>

    @endsection <!--- footer-script--->
