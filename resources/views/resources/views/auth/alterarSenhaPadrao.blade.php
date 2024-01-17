@extends('adminlte::master')

@section('adminlte_css_pre')
    <link rel="stylesheet" href="{{ asset('vendor/icheck-bootstrap/icheck-bootstrap.min.css') }}">
@stop

@section('adminlte_css')
    @stack('css')
    @yield('css')
@stop

@section('classes_body', 'login-page')

@php( $login_url = View::getSection('login_url') ?? config('adminlte.login_url', 'login') )
@php( $register_url = View::getSection('register_url') ?? config('adminlte.register_url', 'register') )
@php( $password_reset_url = View::getSection('password_reset_url') ?? config('adminlte.password_reset_url', 'password/reset') )
@php( $dashboard_url = View::getSection('dashboard_url') ?? config('adminlte.dashboard_url', 'home') )

@if (config('adminlte.use_route_url', false))
    @php( $login_url = $login_url ? route($login_url) : '' )
    @php( $register_url = $register_url ? route($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? route($password_reset_url) : '' )
    @php( $dashboard_url = $dashboard_url ? route($dashboard_url) : '' )
@else
    @php( $login_url = $login_url ? url($login_url) : '' )
    @php( $register_url = $register_url ? url($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? url($password_reset_url) : '' )
    @php( $dashboard_url = $dashboard_url ? url($dashboard_url) : '' )
@endif

@section('body')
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
    <div class="login-box">
        <div class="login-logo">
            <a href="{{ $dashboard_url }}">{!! config('adminlte.logo', '<b>Admin</b>LTE') !!}</a>
        </div>
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Cadastre uma nova senha para continuar</p>
                <!-- form start -->
                <form class="form-horizontal" method="post" id="form-altera-senha" action="{{ route('altera-senha-com-login') }}">
                  @method('POST')
                  @csrf
                  <div class="box-body">

                    <!-- <div class="form-group">
                      <label for="senha_atual" class="col-sm-2 col-md-3 control-label">Senha Atual</label>

                      <div class="col-sm-10 col-md-9">
                        <input type="password" class="form-control" id="senha_atual" name="senha_atual" placeholder="Senha Atual">
                        <span class="help-block hide">Senha incorreta!</span>
                      </div>
                    </div> -->
                    <div class="form-group">
                      <label for="nova_senha" class="col-sm-12 col-md-12 control-label">Senha Atual</label>

                      <div class="col-sm-12 col-md-12">
                        <input type="password" class="form-control" id="senha_atual" name="senha_atual" placeholder="Senha Atual">
                        <span class="help-block hide"></span>

                      </div>
                    </div>

                    <div class="form-group">
                      <label for="nova_senha" class="col-sm-12 col-md-12 control-label">Nova Senha</label>

                      <div class="col-sm-12 col-md-12">
                        <input type="password" class="form-control" id="nova_senha" name="nova_senha" placeholder="Nova Senha">
                        <span class="help-block hide"></span>

                      </div>
                    </div>

                    <div class="form-group">
                      <label for="confirma_senha" class="col-sm-12 col-md-12 control-label">Confirmar Senha</label>

                      <div class="col-sm-12 col-md-12">
                        <input type="password" class="form-control" id="confirma_senha" name="confirma_senha" placeholder="Confirmar nova Senha"/>
                        <span class="help-block hide"></span>
                      </div>

                    </div>

                  </div>
                  <!-- /.box-body -->
                  <div class="box-footer">
                    <a class="btn btn-primary col-12" style="color:white" id="btn-altera-senha">Alterar Senha</a>

                    <a class="btn btn-danger col-12" style="color:white; margin-top:10px" href="{{ route('logoff') }}">
                        Logout
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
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
@section('adminlte_js')
    <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
    @stack('js')
    @yield('js')
@stop
