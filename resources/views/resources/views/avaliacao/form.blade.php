@extends('sgd-page')


@section('content')
  <div class="card">
    <div class="card-header bg-primary text-center">
      <h3>Produtividade <strong>JUNHO</strong>: Sd 2 CL Fulano de tal</h3>
      <div class="float-right">
        <strong>NOTA: <span id="nota"></span> </strong>
      </div>
    </div>

    <div class="card-body mx-auto">
      <form class="row" action="{{ route('av-discentes') }}" method="get">
        @forelse($itens_form as $item)
        <div class="col-6 row">
          <label for="{{$item->id}}" class="col-sm-12 col-md-10 col-form-label">{{ $item->descricao }}</label>
          <div class="col-sm-12 col-md-2">
            <input type="number" class="item" id="{{$item->id}}" pontos="{{$item->pontos}}" value="" style="width:40px; margin-top:4px" />
          </div>
        </div>
        @empty
          <div class="">
            Nenhum item cadastrado
          </div>
        @endforelse
        <div class="col-12">
          <br>
          <button href="#" class="btn btn-success float-right"  name="">SALVAR</button>
        </div>
      </form>
    </div>

  </div>
@stop

@section('js')
  <script type="text/javascript">

    function getNota() {
      var nota = 0;
      $('.item').each( function () {
        nota = ($(this).val() * $(this).attr('pontos')) + nota;
      })
      return nota;
    }

    $(document).ready(function(){
      $('.item').on('change', function () {
        $('#nota').text(getNota());
      })
    });
  </script>
@stop
