
@extends('sgd-page')

@section('content_header')
    <h1>Militar <small>{{$militar->name}}</small></h1>
@stop

@section('content')

<div class="row">
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ URL::previous() }}">Voltar</a>
  </div>
</div>

  <div class="card">
    <div class="card-header">
      Dados do Militar
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
          </ul>
        </div><br />
      @endif
    </div>

    <div class="card-body">

      <form method="post" action="{{ route('create-militar') }}">
          @method('PATCH')
          @csrf
          <input type="hidden" id="curso_id" name="curso_id" value="{{ $curso }}">

          <div class="row">
            <div class="form-group col-sm-12 col-md-3">
              <div class="col-sm-12">
                <label for="nro_policia" class="control-label">Número de Polícia</label>
                <input type="number" required class="form-control @error('nro_policia') is-invalid @enderror" id="nro_policia" name="nro_policia" placeholder="Número de Polícia" value="{{ $militar->user->nro_policia }}">
                <div class="invalid-feedback">
                  O número PM informado já está cadastrado no sistema.
                </div>
              </div>

            </div>

            <div class="form-group col-md-3">
              <label for="pgrad_id" class="col-sm-12 control-label">Posto/Graduação</label>
              <div >
                <select required class="js-roles form-control" name="pgrad_id" id="pgrad_id" data-placeholder="Selecione o Posto / Graduação do Militar.">

                  @forelse($pgrads as $p)
                    @if($militar->pgrad->id == $p->id)
                      <option value="{{ $p->id }}" selected>{{ $p->graduacao }}</option>
                    @else
                      <option value="{{ $p->id }}">{{ $p->graduacao }}</option>
                    @endif
                  @empty
                  <option value="0" disabled>Nenhum Posto / Graduação disponível</option>
                  @endforelse
                </select>
              </div>
            </div>


            <div class="form-group col-md-3">
              <label for="pelotao_id" class="col-sm-4 control-label">Sexo</label>
              <div class="col-md-12">
                <select required class=" form-control" name="sexo" id="sexo" data-placeholder="Selecione o sexo do Militar.">
                  <option selected disabled value="">Selecione ...</option>
                  <option value="m">Masculino</option>
                  <option value="f">Feminino</option>
                </select>
              </div>
            </div>



            <div class="form-group col-md-3">
              <label for="pelotao_id" class="col-sm-12 control-label">Pelotão</label>
              <div class="col-md-12">
                <select required class="js-roles form-control" name="pelotao_id" id="pelotao_id" data-placeholder="Selecione o Pelotão do Militar.">
                  <option selected disabled value="">Selecione ...</option>
                  @forelse($pelotoes as $p)
                    @if($militar->pelotao_id == $p->id)
                      <option value="{{ $p->id }}" selected>{{ $p->titulo }}</option>
                    @else
                      <option value="{{ $p->id }}">{{ $p->titulo }}</option>
                    @endif
                  @empty
                  <option value="0" disabled>Nenhum Pelotão disponível</option>
                  @endforelse
                </select>
              </div>
            </div>

            <div class="form-group col-md-6">
              <label for="nome" class="col-sm-12 control-label">Nome Completo</label>
              <div class="col-sm-12">
                <input required type="nome" class="form-control" id="nome_completo" name="nome_completo" placeholder="Nome Completo" value="{{ $militar->nome_completo }}">
              </div>
            </div>

            <div class="form-group col-md-6">
              <label for="nome" class="col-sm-12 control-label">Nome Funcional</label>
              <div class="col-sm-12">
                <input required type="nome" class="form-control" id="nome" name="nome" placeholder="Nome Funcional" value="{{ $militar->user->nome }}">
              </div>
            </div>


            <div class="form-group col-md-10">
              <label for="roles[]" class="col-sm-12 control-label">Funções</label>
              <div class="col-md-12">
                <select class="js-roles form-control" name="roles[]" id="roles[]" multiple="multiple" data-placeholder="Selecione as funções do Militar.">

                  @forelse($roles as $role)
                    @if(1 != 1) <!-- $militar->user->roles->contains('id', $role->id) -->
                      <option value="{{ $role->id }}" selected>{{ $role->label }}</option>
                    @else
                      <option value="{{ $role->id }}">{{ $role->label }}</option>
                    @endif
                  @empty
                  <option value="0" disabled>Nenhuma função disponível</option>
                  @endforelse
                </select>
              </div>
            </div>


            <div class="form-group col-md-2">
              <label for="senha" class="col-sm-12 control-label">Senha</label>
              <div class="col-sm-12">
                <input disabled class="form-control" id="senha" name="senha" placeholder="Senha">
              </div>
            </div>
          </div>
          <div class="box-footer">
            <!-- <a href="{{ route('users') }}" class="btn btn-default">Cancelar</a> -->
            <button type="submit" class="btn btn-primary">Salvar</a>
          </div>
      </form>

    </div>
  </div>

@stop

@section('js')
<script type="text/javascript">

function checkNPM(npm) {
  $.post('{{ route("checkNPM-disponivel") }}', {
    'nro_policia' : npm,
    "_token": "{{ csrf_token() }}"
  }).done(function(data){
    console.log(data);
    var json = JSON.parse(data);
    if(json.data){
      $('#nro_policia').removeClass('is-invalid');
      $('#nro_policia').addClass('is-valid');
    }else{
        $('#nro_policia').addClass('is-invalid');
        $('#nro_policia').removeClass('is-valid');
    };
  })
}

$(document).ready(function() {
    $('.js-roles').select2();
    $('#nro_policia').on('change', function(){
      $('#senha').val($(this).val());
      checkNPM($(this).val());
    });

});
</script>
@stop
