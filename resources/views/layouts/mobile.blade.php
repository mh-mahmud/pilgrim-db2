<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>Pilgrim Profile</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <meta content="" name="description"/>
    <meta content="" name="author"/>
    <link rel="stylesheet" href="file:///android_asset/pilgrimguide/assets/css/styles.css" />
    {{--<link rel="stylesheet" href="{{ asset("assets/stylesheets/styles.css") }}" />--}}
</head>
<body>
    {{--login search--}}

<div class="panel-body">
    @include('login-search')
</div>
            <!-- jQuery -->
            <script src="file:///android_asset/pilgrimguide/assets/js/jquery.min.js" src="" type="text/javascript"></script>
{{--            <script src="{{ asset("assets/scripts/jquery.min.js") }}" src="" type="text/javascript"></script>--}}

            <!-- Bootstrap Core JavaScript -->
            <script src="file:///android_asset/pilgrimguide/assets/js/bootstrap.min.js" src="" type="text/javascript"></script>
{{--            <script src="{{ asset("assets/scripts/bootstrap.min.js") }}" src="" type="text/javascript"></script>--}}

            {{--custom js--}}
            <script type="text/javascript">
$(function(){
             $('.house_picture').click(function () {
                $.ajax({
                    type: "GET",
    //                    url: '/pilgrim-profile/view-nid-source/' + $(this).attr('nid') + '/' + $(this).attr('birthdate'),
                    url: '/web/get-picture',
                    data: {
                        picture_id : $('.house_picture').data('id'),
                        picture_type: 'house'
                    },
                    success: function (html_data) {
                        if (html_data != '')
                        {
                            $("#images").html(html_data);
                            $('#house_picture_modal').modal();
                        }
                    }
              });
            });
});
            $('.more_text a').click(function () {
                $('.more').removeClass('hidden');
                $(this).hide();
            });
            </script>
</body>
</html>