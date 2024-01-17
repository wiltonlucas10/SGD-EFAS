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
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ route('adpe', $adpe->id) }}">Voltar</a>
  </div>
</div>
<br>
  <div class="row  justify-content-md-center">

    <div class="col-md-9">
      <div class="card" >
        <div class="card-body">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Classificação</th>
                  <th>Nome</th>
                  <th>Nota</th>
                  @can('super-user')<th>N PM</th>@endcan
                  @can('super-user')<th>CA</th>@endcan
                  @can('super-user')<th>Turma</th>@endcan
                </tr>
              </thead>
              <tbody>
                @forelse($discentes as $d)
                  <tr>
                    <td class="{{ $d->adpe($adpe->id)->getColor() }}"> <span>{{$count++}}</span> °</td>
                    <td class="{{ $d->adpe($adpe->id)->getColor() }}" style="text-align:left"> <a href="{{ route('adpe-discente', [ 'adpe_id' => $adpe->id, 'militar_id' => $d->id ]) }}">
                      @can('super-user')
                        {{ $d->pgrad->sigla }} {{ $d->user->nome }}
                      @else
                        {{ $d->pgrad->sigla }} {!! \App\Util::negritoFuncional($d->nome_completo, $d->user->nome) !!}
                      @endcan
                    </a> </td>
                    <td class="{{ $d->adpe($adpe->id)->getColor() }}">{{ $d->nota }}</td>
                    @can('super-user')<td class="{{ $d->adpe($adpe->id)->getColor() }}">{{ $d->user->nro_policia }}</td>@endcan
                    @can('super-user')<td class="{{ $d->adpe($adpe->id)->getColor() }}">{{ $d->pelotao->ca->titulo }}</td>@endcan
                    @can('super-user')<td class="{{ $d->adpe($adpe->id)->getColor() }}">{{ $d->pelotao->titulo }}</td>@endcan
                  </tr>
                @empty
                  <p>Nenhum discente cadastrado</p>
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
