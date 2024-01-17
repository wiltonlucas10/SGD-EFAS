@extends('adpe.adpe-page')

@section('content')




<div class="row">
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ URL::previous() }}">Voltar</a>
  </div>
</div>
<br>
<div class="row justify-content-md-center">


<!-- Se adpe não for vazia, quer dizer que está sendo alterada. Se for uma nova, não pode ter outra em aberto -->
  @if(!empty($adpe) || !\App\AdpeAvaliacao::isOpen() )
  <div class="col-12 col-md-8">
    <div class="card">
      <div class="card-header" style="background-color:#006064; color:#FFF">
        <div class="card-title">
          {{ empty($adpe)?'Nova GED':'Edição de GDE' }}
        </div>
      </div>
      <div class="card-body">
        <form class="" action="{{ empty($adpe)?route('adpe-store'):route('adpe-update') }}" method="post">
          @csrf
          <input type="hidden" name="id" value="{{ empty($adpe)?'':$adpe->id }}">
          <div class="row justify-content-md-center">

            <div class="col-md-10">
              <!-- Date dd/mm/yyyy -->
              <div class="form-group">
                <label>Titulo:</label>

                <div class="input-group">
                  <input required name="titulo" value="{{ empty($adpe)?'':$adpe->titulo }}" type="text" class="form-control" autocomplete="false" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask>
                </div>
                <!-- /.input group -->
              </div>
              <!-- /.form group -->
            </div>

            <div class="col-md-5">
              <!-- Date dd/mm/yyyy -->
              <div class="form-group">
                <label>Data Inicio:</label>

                <div class="input-group">
                  <input required value="{{ empty($adpe)?'':$adpe->data_inicio->format('Y-m-d') }}" name="data_inicio" type="date" class="form-control" autocomplete="false" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask>
                </div>
                <!-- /.input group -->
              </div>
              <!-- /.form group -->
            </div>

            <div class="col-md-5">
              <!-- Date dd/mm/yyyy -->
              <div class="form-group">
                <label>Data Final:</label>

                <div class="input-group">
                  <input required value="{{ empty($adpe)?'':$adpe->data_final->format('Y-m-d') }}" name="data_final" type="date" class="form-control" autocomplete="false" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask>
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
  @else
  <div class="col-12 col-md-8">
    <h2>Não é possível criar uma GDE com outra em aberto.</h2>
  </div>
  @endif


</div>

@stop
