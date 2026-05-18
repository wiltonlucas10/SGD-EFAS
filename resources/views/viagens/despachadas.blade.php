@extends('sgd-page')

@section('content')

@can('solicitar-viagem')
<!-- <div class="row">
  <div class="col-12" style="margin:10px">
    <a 
      class="btn btn-primary"
      href="{{ route('new-viagem') }}" 
    > 
      Solicitar Viagem
    </a>
  </div>
</div> -->
@endcan

<style type="text/css">
  .top-search {
    margin-bottom: 15px;
    
  }
  .dataTables_filter {
    margin-right: 15px;
  }
</style>

<div class="card">
  <div class="card-header bg-primary">
    <h4 class="text-center text-uppercase font-weight-bold">
      Lista de Solicitações de Viagens
    </h4>
  </div>
  <div class="card-body">
    <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
      <table class="table table-hover w-100" style="table-layout: fixed;">
        <thead  
          class="bg-dark text-uppercase text-white text-center align-middle" 
          style="
            position: sticky; 
            top: 0; 
            z-index: 1
          "
        >
            <tr>
              <th>nome</th>
              <th>data ida</th>
              <th>data retorno</th>
              <th>destino</th>
              <th>data despacho</th>
              <th>Status</th>
              <th></th>
            </tr>
        </thead>
        <tbody>
          @forelse($viagens as $v)
          <tr class="text-center text-uppercase align-middle">
            <td>
              {{ $v->militar->pgrad->sigla }} 
              {!! 
                \App\Util::negritoFuncional(
                  $v->militar->nome_completo, $v->militar->user->nome
                ) 
              !!}
            </td>
            <td>{{ $v->data_ida->format('d/m/Y') }}</td>
            <td>{{ $v->data_volta->format('d/m/Y') }}</td>
            <td>
              {{ $v->destino }}
            </td>
            <td>
              {{ 
                $v->data_despacho != null
                  ? $v->data_despacho->format('d/m/Y H:i')
                  : '' 
              }}
            </td>
            <td>
              @switch($v->status->id)
                @case(1)
                <!-- Solicitada -->
                  <i 
                    class="fas fa-clock fa-lg text-secondary" 
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="{{ $v->status->descricao }}"
                  >
                  </i>
                @break
                @case(2)
                <!-- Autorizada -->
                  <i 
                    class="fas fa-thumbs-up text-success fa-lg" 
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="{{ $v->status->descricao }}"
                  >
                  </i>
                @break
                @case(3)
                <!-- No destino -->
                  <i 
                    class="fas fa-map-marked-alt fa-lg" 
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="{{ $v->status->descricao }}"
                  >
                  </i>
                @break
                @case(4)
                <!-- Na APM -->
                  <i 
                    class="fas fa-check text-dark fa-lg" 
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="{{ $v->status->descricao }}"
                  >
                  </i>
                @break
                @case(9)
                <!-- Não Autorizada -->
                  <i 
                    class="fas fa-thumbs-down text-danger fa-lg" 
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="{{ $v->status->descricao }}"
                  >
                  </i>
                @break
                @default
                <!-- Não Autorizada -->
                  <i 
                    class="fa fa-ban fa-lg text-danger" 
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="{{ $v->status->descricao }}"
                  >{{--{{ $v->status->titulo }}--}}
                  </i>
                @break
              @endswitch
            </td>
            <td class="d-flex justify-content-center align-items-center "> 
              <a 
                class="btn btn-default mr-1"
                data-toggle="tooltip" 
                data-placement="top" 
                title="Gerar PDF" 
                href="{{ route( 'pdf-viagem', $v->id )}}" 
                target="_blank" 
              >
                <i class="fas fa-file-pdf text-danger"></i>
              </a>
              <a 
                href="{{ route('viagem', $v->id) }}"
                target="_blank" 
                class="btn btn-default"
                data-toggle="tooltip" 
                data-placement="top" 
                title="Dados da Solicitação" 
              >
                <i class="fa fa-eye"></i>
              </a> 
            </td>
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
        "paginate": {
            "previous": "Anterior",
            "next": "Próxima"
        }
    },
    "aaSorting": [[ 4, 'desc' ]],
    "columnDefs": [
        { "orderable": false, "targets": [5, 6] },
        { "width": "25%", "targets": 0 },
        { "width": "10%", "targets": 1 },
        { "width": "10%", "targets": 2 },
        { "width": "25%", "targets": 3 },
        { "width": "10%", "targets": 4 },
        { "width": "10%", "targets": 5 },
        { "width": "10%", "targets": 6 }
    ],
    "autoWidth": false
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
