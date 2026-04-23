<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>@yield('title')</title>
<link href='https://fonts.googleapis.com/css?family=Vollkorn' rel='stylesheet' type='text/css'>
<style type="text/css">
*{
    font-family: Vollkorn;
} 
</style>
</head>


<body>
  <table width="80%" style="background-color:#D2E0E8;margin:0 auto; height:50px; border-radius: 4px;">
  <thead>
    <tr>
      <td style="padding: 10px; border-bottom: 1px solid rgba(0, 102, 255, 0.21);">
        {{--<img style="margin-left: auto; margin-right: auto; display: block;" src="http://portal.pilgrimdb.org/pilgrimdb_logo.png" width="80px">--}}
        <img style="margin-left: auto; margin-right: auto; display: block;" src="{{url('pilgrimdb_logo.png')}}" width="80px">
        <h4 style="text-align:center">
            <!--Bangladesh Hajj Pilgrim Database Management System-->
            হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম

        </h4>
          @if(Session::get("DB_MODE")!='PRODUCTION')
            <span style="text-align:center">
            <br/>
              প্রাক্ নিবন্ধন ব্যবস্থার প্রশিক্ষন সার্ভার<br/>
              এখানে কোন ভাবেই মূল সার্ভারের পাসওয়ার্ড ব্যবহার করবেন না। এখানে প্রশিক্ষন কার্যক্রম চলাকালের তথ্যবলী মূল সার্ভারে যাবে না কারন মূল সার্ভরের ডাটাবেজ ও প্রশিক্ষন সার্ভারের ডাটাবেজ সম্পূর্ণ ভিন্ন।
            </span>
          @endif
      </td>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td style="margin-top: 20px; padding: 15px;">
        <!--Dear Applicant,-->
        প্রিয় আবেদনকারী,
        <br/><br/>
         @yield('content')

        <br/><br/>
      </td>
    </tr>
    <tr style="margin-top: 15px;">
      <td style="padding: 1px; border-top: 1px solid rgba(0, 102, 255, 0.21);">
        <h5 style="text-align:center">Mail sent from: <a href="{{url()}}">{{url()}}</a></h5>
        <h5 style="text-align:center">All right reserved by PilgrimDb 2016.</h5>
      </td>
    </tr>
    <tr>
      <td>
        To stop receiving these email, you may <a href="mailto:prp@hajj.gov.bd?subject=Un-subscribe request">unsubscribe</a> now.
      </td>
    </tr>
  </tbody>  
  </table>
</body>
</html>