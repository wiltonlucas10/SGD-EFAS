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
  <div class="card-header" style="background-color:#28689F; color:white">
    <span class="card-title " style="text-align:center"> <strong>Lista de Solicitações de Viagens</strong> </span>
  </div>
  <div class="card-body">
    <table width="100%" class="table  table-hover">
      <thead  class="bg-warning">
          <tr>
            <th>Militar</th>
            <th>Data Ida</th>
            <th>Data Retorno</th>
            <th>Destino</th>
            <th>Data despacho</th>
            <th  width="90px">Status</th>
            <th></th>
          </tr>
      </thead>
      <tbody>
        @forelse($viagens as $v)
        <tr>
          <td>{{ $v->militar->pgrad->sigla }} {!! \App\Util::negritoFuncional($v->militar->nome_completo, $v->militar->user->nome) !!}</td>
          <td>{{ $v->data_ida->format('d/m/Y') }}</td>
          <td>{{ $v->data_volta->format('d/m/Y') }}</td>
          <td><a href="{{ route('viagem', $v->id) }}" target="_blank">{{ $v->destino }}</a></td>
          <td>{{ $v->data_despacho != null?$v->data_despacho->format('d/m/Y H:i'):'' }}</td>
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
                <i class="fas fa-map-marked-alt fa-lg" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}"></i>
              @break
              @case(4)
              <!-- Na APM -->
                <i class="fas fa-check text-dark fa-lg" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}"></i>
              @break
              @case(9)
              <!-- Não Autorizada -->
                <i class="fas fa-thumbs-down text-danger fa-lg" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}"></i>
              @break
              @default
              <!-- Não Autorizada -->
                <i class="text-dark" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}">{{ $v->status->titulo }}</i>
              @break
            @endswitch
          </td>
          <td> <a data-toggle="tooltip" data-placement="top" title="Gerar PDF" href="{{ route( 'pdf-viagem', $v->id )}}" target="_blank" class="btn btn-default"><i class="fas fa-file-pdf text-danger"></i></a> </td>

        </tr>
        @empty
        <tr>
          <td colspan="4">Nenhuma viagem despachada.</td>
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

      $('table').DataTable({
            "language": {
                "lengthMenu": "Exibindo _MENU_ registros por página",
                "zeroRecords": "Nada encontrado",
                "info": "Exibindo _PAGE_ de _PAGES_",
                "infoEmpty": "Nenhum registro disponível",
                "infoFiltered": "(Total de _MAX_ registros)",
                "search": "Buscar:",
                "previous": "Anterior",
                "next": "Próxima",
            },
            "aaSorting": [[ 4, 'desc' ]],
            "columnDefs": [
              { "orderable": false, "targets": [5] }
            ],
        });

      $('.delete').click(function(e){
            e.preventDefault() // Don't post the form, unless confirmed
            if (confirm('Tem certeza que quer excluir este Militar?')) {
                // Post the form
                $(e.target).closest('form').submit() // Post the surrounding form
            }
        });

    });
    </script>
@stop
