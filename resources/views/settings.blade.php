
@extends('sgd-page')
@section('title', 'Configurações')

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
@stop

@section('content2')

<div class="row">
  <div class="col-12 d-flex justify-content-between">
    <a href="{{ url()->previous() }}">
      <button class="btn btn-primary font-weight-bold">
        <i class="fa fa-arrow-left mr-2"></i> Voltar
      </button>
    </a>
  </div>
</div>
<br>
<div class="d-flex justify-content-center">
  <div class="card w-50">
  <div class="card-header bg-primary">
    <h3 class="text-center text-uppercase font-weight-bold text-white">
      Alterar senha
    </h3>
  </div>

  <div class="card-body">


    <!-- /.box-header -->
    <!-- form start -->
    <form class="form-horizontal" method="post" id="form-altera-senha" action="{{ route('altera-senha') }}">
      @method('POST')
      @csrf
      <div class="box-body">
        <div class="form-group">
          <label for="nova_senha" control-label">Nova Senha</label>

          <div>
            <input type="password" class="form-control" id="nova_senha" name="nova_senha" placeholder="Nova Senha">
            <span class="help-block hide"></span>

          </div>
        </div>

        <div class="form-group">
          <label for="confirma_senha"  control-label">Confirmar Senha</label>

          <div>
            <input type="password" class="form-control" id="confirma_senha" name="confirma_senha" placeholder="Confirmar Nova Senha"/>
            <span class="help-block hide"></span>
          </div>

        </div>

      </div>
      <!-- /.box-body -->
      <div class="box-footer d-flex justify-content-center mt-3">
        <a class="btn btn-salvar pull-right" id="btn-altera-senha">Alterar Senha</a>
      </div>
      <!-- /.box-footer -->
    </form>
  </div>
</div>
</div>

@stop


@section('js')
<script type="text/javascript">
$(document).ready(function() {
  var $senha = $('#senha_atual');
  var $novaSenha = $('#nova_senha');
  var $confirmaSenha = $('#confirma_senha');
  $('#btn-altera-senha ').click(function(){
    console.log(validaCampos());
    if(validaCampos()){
      $('#form-altera-senha').submit();
    }
  });

  function validaCampos() {
    var error = false;
    //Nova Senha
    //testa se foram digitados os caracteres necessários
    if($novaSenha.val().length < 6){
      error = true;
      var msg = "A Senha deve conter pelo menos 6 digitos";
      $novaSenha.parent().children('.help-block').text(msg);

      $novaSenha.parent().children('.help-block').removeClass('hide');
      $novaSenha.parent().parent().addClass('has-error');
    }else{
      $novaSenha.parent().parent().removeClass('has-error');
      $novaSenha.parent().children('.help-block').addClass('hide');
    }

    //testa se é igual
    if($novaSenha.val() != $confirmaSenha.val()){
      error = true;
      var msg = 'As senhas digitadas devem ser iguais.';
      $novaSenha.parent().parent().addClass('has-error');
      $confirmaSenha.parent().parent().addClass('has-error');

      $confirmaSenha.parent().children('.help-block').removeClass('hide');
      $confirmaSenha.parent().children('.help-block').text(msg);
    }else{
      error == 0 ? $novaSenha.parent().parent().removeClass('has-error'):"";
      $confirmaSenha.parent().parent().removeClass('has-error');

      $confirmaSenha.parent().children('.help-block').addClass('hide');
    }

    return !error;

  }

});
</script>
@stop
