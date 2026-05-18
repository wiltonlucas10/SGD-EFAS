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
    <a 
      class="btn btn-primary float-right" 
      href="{{ route('adpe', $adpe->id) }}"
    >
      Voltar
    </a>
  </div>
</div>
<br>
  <div class="row  justify-content-md-center">

    <div class="cal-md-4">
      <div class="card" >
        <div class="card-body">
          <div class="row">
            <table id="table-turmas" class="table table-hover">
              <thead>
                <tr>
                  <th>Classificação</th>
                  <th>Turma</th>
                  <th>Nota média</th>
                </tr>
              </thead>
              <tbody>
                @forelse($pelotoes as $p)
                  <tr>
                    <td>{{ $count++ }}°</td>
                    <td> 
                      <a 
                        href="{{ route('adpe-turma', ['pelotao_id' => $p->id, 'adpe_id' => $adpe->id ]) }}" 
                        class="text-black"
                      >
                        <strong>{{ $p->titulo }}</strong>
                      </a> 
                    </td>
                    <td>{{ number_format($p->nota_media, 2, '.', '') }}</td>
                  </tr>
                @empty
                  <p>Nenhuma Turma cadastrada</p>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
      <div class="col-md-8">
        <div class="card">
          <div class="card-body">

              @include('charts.adpe-turmas')
          </div>

        </div>
      </div>
  </div>
@stop
@section('js')
  <script type="text/javascript">

    var t = $('#table-turmas').DataTable({
      "aaSorting": [ 2, 'desc' ],
      "searching": false,
      "paging":   false,
      // "ordering": false,
      "info":     false,
      "columnDefs": [
        {
          "orderable": false,
          "searchable": false,
          "targets": [0,1,2]
        }
      ]
    });

    t.on( 'order.dt search.dt', function () {
          t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
              cell.innerHTML = i+1+'°';
          } );
      } ).draw();

    // $('.dataTables_length').hide();
    // $('.dataTables_paginate').hide();
    // $('.dataTables_info').hide();

    @include('charts.adpe-turmas-js')
  </script>
@stop
