@extends('adpe.adpe-page')


@section('content')
  <div class="card">
    <div class="card-header bg-primary text-center">
      <h3>PELOTÃO</h3>
      <div class="float-right">
        <strong>Nota Média: {{ number_format($nota_media / 10, 2, ',', '.') }}<span id="nota"></span> </strong>
      </div>
    </div>

    <div class="card-body">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>Nome</th>
            <th>Nota</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($militares as $m)
          <tr>
            <td>{{ $m->pgrad->sigla }} {!! \App\Util::negritoFuncional($m->nome_completo, $m->user->nome)  !!}</td>
            <td> <a href="javascript:void(0)" class="btn @if($m->nota >49) bg-primary @elseif($m->nota >29) bg-warning @endelseif @else bg-danger @endif">{{ number_format($m->nota / 10, 2, ',', '.')}}</a> </td>
            <td> <a href="{{ route('av-discentes-form') }}" class="btn btn-primary float-right"> Editar </a></td>
          </tr>
          @empty
            <div class="">
              Nenhum item cadastrado
            </div>
          @endforelse
        </tbody>
      </table>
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
