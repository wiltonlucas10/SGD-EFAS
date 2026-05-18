@extends('adpe.adpe-page')

@section('css2')
  <style media="screen">
    table thead tr th{
      text-transform: uppercase;
    }
    table tbody tr td{
      text-align: center;
      height: 10px !important;
      padding: 0px !important;
    }
  </style>
@stop


@section('content')

    @if($adpe->status == 'revisao')
      @include('adpe.revisao')
    @endif
<div class="row">
  <div class="col-12 d-flex justify-content-between">
    <a href="{{ route('adpe', $adpe->id) }}" >
      <button 
        class="btn btn-primary 
        font-weight-bold" 
      >
        <i class="fa fa-arrow-left mr-2"></i> Voltar
      </button>
    </a>
  </div>
</div>
<br>
<div class="card" >
    <div class="card-header bg-primary">
        <h3 
          class="
            text-center
            text-uppercase
            font-weight-bold
          "
        >
          militares
        </h3>
      </div>
    <div class="row  justify-content-md-center">
    <div class="col-md-12">
        <div class="card-body">
          <table class="table table-hover">
            <thead style="text-align: center; vertical-align: middle;">
              <tr>
                <th>Classificação</th>
                <th>Nome</th>
                <th>Nota</th>
                @can('super-user')<th>N PM</th>@endcan
                @can('super-user')<th>CA</th>@endcan
                @can('super-user')<th>Turma</th>@endcan
              </tr>
            </thead>
            <tbody style="text-align: center; vertical-align: middle;">
              @forelse($discentes as $d)
                <tr>
                  <td class="{{ $d->adpe($adpe->id)->getColor() }}">
                    <span>{{ $count++ }}</span> °
                  </td>

                  <td class="{{ $d->adpe($adpe->id)->getColor() }}" style="text-align:center;">
                    <a href="{{ route('adpe-discente', [ 'adpe_id' => $adpe->id, 'militar_id' => $d->id ]) }}" style="color: inherit; text-decoration: none;">
                      @can('super-user')
                        {{ $d->pgrad->sigla }} {{ $d->user->nome }}
                      @else
                        {{ $d->pgrad->sigla }} {!! \App\Util::negritoFuncional($d->nome_completo, $d->user->nome) !!}
                      @endcan
                    </a>
                  </td>

                  <td class="{{ $d->adpe($adpe->id)->getColor() }}">{{ $d->nota }}</td>

                  @can('super-user')
                    <td class="{{ $d->adpe($adpe->id)->getColor() }}">{{ $d->user->nro_policia }}</td>
                    <td class="{{ $d->adpe($adpe->id)->getColor() }}">{{ $d->pelotao->ca->titulo }}</td>
                    <td class="{{ $d->adpe($adpe->id)->getColor() }}">{{ $d->pelotao->titulo }}</td>
                  @endcan
                </tr>
              @empty
                <tr>
                  <td colspan="6" style="text-align:center;">Nenhum discente cadastrado</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@stop

@section('js')
<script type="text/javascript">
  // var t = $('table').DataTable(
  //   {
  //       "language": {
  //           "lengthMenu": "Exibindo _MENU_ registros por página",
  //           "zeroRecords": "Nada encontrado",
  //           "info": " ",
  //           "infoEmpty": "Nenhum registro disponível",
  //           "infoFiltered": "(Total de _MAX_ registros)",
  //           "search": "Buscar:",
  //           "previous": "Anterior",
  //           "next": "Próxima",
  //       },
  //       "lengthMenu": [[-1], ["All"]],
  //       "aaSorting": [[ 2, 'desc' ]],
  //       "columnDefs": [
  //         {
  //           "orderable": false,
  //           "searchable": false,
  //           "targets": [0,1,2]
  //         }
  //       ]
  //   }
  // );
  //
  // $('#DataTables_Table_0_filter').hide();
  // $('.dataTables_length').hide();
  // $('.dataTables_paginate').hide();
  //
  // t.on( 'order.dt search.dt', function () {
  //       t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
  //           cell.innerHTML = i+1+'°';
  //       } );
  //   } ).draw();
</script>

@stop
