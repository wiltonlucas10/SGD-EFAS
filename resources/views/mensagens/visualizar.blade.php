
@extends('sgd-page')
@section('title', 'Militares')

@section('content_header')

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
      </ul>
    </div><br />
  @endif
  @if(session()->get('success'))
    <div class="alert alert-success">
      {{ session()->get('success') }}
    </div><br />
  @endif


    <div class="row">
      <div class="col-sm-12 col-md-10">
      </div>
      <div class="col-sm-12 col-md-2 ">
        <a class="btn btn-primary float-right" href="{{ URL::previous() }}">Voltar</a>
      </div>
    </div>

@stop

@section('content')
  <div class="card" >
    <div class="card-header">
      <div class="row">
        <div class="col-sm-12 col-md-12">
          <div class="card-title"><strong>Protocolo:</strong> {{ $msg->created_at->format('dmY') }}-{{ $msg->id }}</div>
        </div>
        <div class="col-sm-12 col-md-12">
          <div class="card-title"><strong>Data:</strong> {{ $msg->created_at->format('d/m/Y H:i') }}</div>
        </div>
        <div class="col-sm-12 col-md-12">
          <div class="card-title"><strong>Visualizada em:</strong> {{ $msg->visualizacao->format('d-m-Y H:i') }}</div>
        </div>
        <div class="col-sm-12 col-md-12">
          <div class="card-title"><strong>Rementente:</strong> {{ $msg->remetente->nome_completo }}, {{ $msg->remetente->pgrad->sigla }}</div>
        </div>
      </div>
    </div>
    <div class="card-header">
      <div class="card-title"><strong>Assunto:</strong> {{ $msg->assunto }}</div>
    </div>

    <div class="card-body">
        <p id="msg-body">{{ $msg->texto }}</p>
    </div>
  </div>
@stop

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">
    $(document).ready(function() {
      console.log($('#msg-body').text());
      $('#msg-body').html($('#msg-body').text());

      $('.delete').click(function(e){
            e.preventDefault() // Don't post the form, unless confirmed
            if (confirm('Tem certeza que quer excluir esta mensagem?')) {
                // Post the form
                $(e.target).closest('form').submit() // Post the surrounding form
            }
        });

    });
    </script>
@stop
