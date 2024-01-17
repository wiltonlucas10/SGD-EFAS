@extends('sgd-page')

@section('content')

@can('solicitar-viagem')
<div class="row">
  <div class="col-12" style="margin:10px">
    <a href="{{ route('new-viagem') }}" class="btn btn-primary">Solicitar Viagem</a>
  </div>
</div>
@endcan
<div class="card">
  <div class="card-header">
    Viagens
  </div>
  <div class="card-body">
    <table width="100%" class="table  table-hover">
      <thead  class="bg-warning">
          <tr>
            <th  width="90px">Status</th>
            <th>Data Ida</th>
            <th>Data Retorno</th>
            <th>Destino</th>
            <th>Despachante</th>
            <th></th>
            <th></th>
          </tr>
      </thead>
      <tbody>
        @forelse($viagens as $v)
        <tr>
          <td style="text-align:center">
            @switch($v->status->id)
              @case(1)
              <!-- Solicitada -->
                <i class="fas fa-clock fa-lg" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}"></i>
              @break
              @case(2)
              <!-- Autorizada -->
                <i class="fas fa-thumbs-up text-success fa-lg" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}"></i>
              @break
              @case(3)
              <!-- No destino -->
                <i class="fas fa-map-marked-alt fa-lg text-primary" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}"></i>
              @break
              @case(4)
              <!-- Na APM -->
                <i class="fas fa-lock text-success fa-lg" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}"></i>
              @break
              @case(5)
              <!-- Militar desistiu da viagem -->
                <i class="fas fa-frown text-secondary fa-lg" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}"></i>
              @break
              @case(9)
              <!-- Não Autorizada -->
                <i class="fas fa-thumbs-down text-danger fa-lg" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}"></i>
              @break
            @endswitch

          </td>
          <td>{{ $v->data_ida->format('d/m/Y') }}</td>
          <td>{{ $v->data_volta->format('d/m/Y') }}</td>
          <td><a href="{{ route('viagem', $v->id) }}">{{ $v->destino }}</a></td>
          <td>@if($v->despachante != null){{ $v->despachante->pgrad->sigla }} {{ $v->despachante->user->nome }} @endif</td>
          <td>
            @if($v->status_viagem_id == 1)<a href="{{route( 'excluir-viagem', $v->id )}}"><i class="fas fa-trash text-danger fa-lg" data-toggle="tooltip" data-placement="top" title="Excluir solicitação"></i></a>@endif
            @if($v->status_viagem_id == 2)<a href="javascript:void(0)" attr-id="{{$v->id}}" class="btn-desistir"><i class="fas fa-times text-danger fa-lg" data-toggle="tooltip" data-placement="top" title="Desistir da viagem"></i></a>@endif
          </td>

          <td> <a data-toggle="tooltip" data-placement="top" title="Gerar PDF" href="{{ route( 'pdf-viagem', $v->id )}}" target="_blank" class="btn btn-default"><i class="fas fa-file-pdf text-danger"></i></a> </td>
        </tr>
        @empty
        <tr>
          <td colspan="7">Nenhuma viagem soliciatada.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">
    $(document).ready(function() {
      $('[data-toggle="tooltip"]').tooltip();

      $('.btn-desistir').click(function(e){
        var msg = "Você está cancelando uma viagem autorizada, com o seu cancelamento você poderá ser escalado, fique atento as escalas.";
        var id = $(this).attr('attr-id');
        var url = "{{ route('desistir-viagem', '') }}";
          Swal.fire({
            title: 'Tem certeza?',
            text: msg,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#263238',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancelar',
            confirmButtonText: 'Sim, desejo cancelar minha viagem',
            preConfirm: function(result) {
                return new Promise(function(resolve, reject) {
                    if (result) {
                        window.location.href = url+"/"+id;
                    }

                });
            },
            allowOutsideClick: () => !this.$swal.isLoading(),
          });

        });

    });
    </script>
@stop
