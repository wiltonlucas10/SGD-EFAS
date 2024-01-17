@extends('sgd-page')

@section('content')

<div class="row">
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ route('viagens') }}">Voltar</a>
  </div>
</div>
<br>

<div class="row justify-content-md-center">
 <div class="card" style="width: 36rem;">
  <div class="card-header bg-warning"><strong>Retorno</strong></div>
  <div class="card-body">

      <form action="{{ route('store-retorno', $viagem->id) }}" method="post">
          @method('POST')
          @csrf

          <div class="row justify-content-md-center">
            <div class="col-md-6">
              <!-- Date dd/mm/yyyy -->
              <div class="form-group">
                <label>Data :</label>

                <div class="input-group">
                  <input required name="data_retorno" type="date" class="form-control" autocomplete="false" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask>
                </div>
                <!-- /.input group -->
              </div>
              <!-- /.form group -->
            </div>


              <div class="col-md-6">
                <!-- Date dd/mm/yyyy -->
                <div class="form-group">
                  <label>Data hora:</label>

                  <div class="input-group">
                    <input required name="hora_retorno" type="time" class="form-control" autocomplete="false" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask>
                  </div>
                  <!-- /.input group -->
                </div>
                <!-- /.form group -->
              </div>

          </div>

          <div class="row justify-content-md-center">
            <div class="col-md-8 col-sm-12">
              <div class="form-group">
                <label>Militar:</label>

                <div class="input-group">
                  <input required name="militar_retorno" type="text" class="form-control" autocomplete="false" placeholder="Digite o nome do militar">
                </div>
                <!-- /.input group -->
              </div>
              <!-- /.form group -->
            </div>

            <div class="col-md-4 col-sm-12">
              <div class="form-group">
                <label>N° PM:</label>

                <div class="input-group">
                    <input required name="nro_militar_retorno" type="number" x-moz-errormessage="Digitar somente números" class="form-control" autocomplete="false" placeholder="N° PM do militar">
                </div>
                <!-- /.input group -->
              </div>
              <!-- /.form group -->
            </div>
          </div>



          <div class="row justify-content-md-center">
            <div class="col-md-4 col-sm-12">
              <button type="submit" class="btn btn-primary" style="min-width:100%" name="solicitar">Salvar</button>
            </div>
          </div>

      </form>

  </div>
</div>
</div>
@endsection

@section('js')
    <script type="text/javascript">

    </script>
@stop
