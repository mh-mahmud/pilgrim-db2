{!! Form::open(array('url' => 'change-text','method' => 'post'))!!}
{!! Form::text('text', '', ['class'=>'form-control'])!!}
{!! Form::submit('Send')!!}
{!! Form::close()!!}