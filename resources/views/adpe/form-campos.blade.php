@extends('adpe.adpe-page')

@section('content')

<div class="row">
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ route('adpes') }}">Voltar</a>
  </div>
</div>
<br>

<div class="row justify-content-md-center">


  <div class="col-12 col-md-8">
    <div class="card">
      <div class="card-header" style="background-color:#1b5e20;color:#FFF">
        <div class="card-title">
          {{ empty($campo)?'Novo item a ser avaliado':'Edição de item a ser avaliado' }}
        </div>
      </div>
      <div class="card-body">
        <form class="" action="{{ empty($campo)?route('adpe-campo-store'):route('adpe-campo-update') }}" method="post">
          @csrf
          <input type="hidden" name="id" value="{{ empty($campo)?'':$campo->id }}">
          <div class="row justify-content-md-center">

            <div class="col-md-3">
              <!-- Date dd/mm/yyyy -->
              <div class="form-group">
                <label>Titulo:</label>

                <div class="input-group">
                  <input required name="titulo" value="{{ empty($campo)?'':$campo->titulo }}" type="text" class="form-control" autocomplete="false" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask>
                </div>
                <!-- /.input group -->
              </div>
              <!-- /.form group -->
            </div>

            <div class="col-md-7">
              <!-- Date dd/mm/yyyy -->
              <div class="form-group">
                <label>Descrição:</label>

                <div class="input-group">
                  <input required name="descricao" value="{{ empty($campo)?'':$campo->titulo }}" type="text" class="form-control" autocomplete="false">
                </div>
                <!-- /.input group -->
              </div>
              <!-- /.form group -->
            </div>

            <div class="col-md-3">
              <!-- Date dd/mm/yyyy -->
              <div class="form-group">
                <label>Pontuação:</label>

                <div class="input-group">
                  <input required name="pontuacao"  step="any" value="{{ empty($campo)?'':$campo->pontuacao }}" type="number" class="form-control" autocomplete="false">
                </div>
                <!-- /.input group -->
              </div>
              <!-- /.form group -->
            </div>

            <div class="col-md-7">
              <!-- Date dd/mm/yyyy -->
              <div class="form-group">
                <label>Tipo de dado:</label>

                <div class="input-group">
                  <input required name="type" value="{{ empty($campo)?'':$campo->titulo }}" type="text" class="form-control" autocomplete="false" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask>
                </div>
                <!-- /.input group -->
              </div>
              <!-- /.form group -->
            </div>

            <div class="col-md-10">
              <button type="submit" class="btn btn-primary float-right" name="button">Salvar</button>
            </div>

          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@stop
