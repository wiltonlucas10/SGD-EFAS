
@extends('sgd-page')
@section('title', 'AAC')

@section('content_header')

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
      </ul>
    </div><br />
  @endif
  @if(session()->get('success'))
    <div class="alert alert-success">
      {{ session()->get('success') }}
    </div><br />
  @endif

  <h1>
    Aguardando Atividades de Complementação Acadêmica
  </h1>
  <br>
  @can('create-aac')
  <a class="btn btn-default" href="{{ route('new-aac') }}">Adicionar nova ACAc</a>
  @endcan
@stop

@section('content2')
  <div class="card" >

    <div class="card-body">
      <table id="table-aacs" class="table table-hover" width="100%">
          <thead>
            <tr>
              <th>
                Contador
              </th>
              <th>
                ID FATO
              </th>
              <th>
                Data Fato
              </th>
              <th>
                N° PM
              </th>
              <th>
                Nome Funcional
              </th>
              <th>
                turma
              </th>
              <th>

              </th>
            </tr>
          </thead>
          <tbody>
          @forelse($fatosDevendoAac as $f)
            <tr>
              <td class="align-middle text-center">
                {{ $count++ }}
              </td>
              <td class="align-middle text-center">
                <a href="{{ route('view-fato', $f->id) }}" target="_blank">{{ $f->id }}</a>
              </td>
              <td class="align-middle text-center">
                {{ $f->data_hora->format('d/m/Y H\Hi') }}
              </td>
              <td class="align-middle" style="text-transform: uppercase; ">
                {{ $f->comunicado->user->nro_policia }}
              </td>
              <td class="align-middle" style="text-transform:capitalize">
                {{ $f->comunicado->user->nome }}
              </td>
              <td class="align-middle" style="text-transform:capitalize">
                {{ $f->comunicado->pelotao->titulo }}
              </td>
              <td style="text-align:right;width:100px" class="align-middle">
                <!-- <a href="#" class="button"><span class="fas fa-trash fa-lg"></span></a> -->
                <form action="{{ route('abonar-aac', $f->id)}}" method="post">
                  @csrf
                  @method('POST')
                  <a href="#" class="btn btn-primary btn-abonar" type="submit">Abonar</a>
                </form>

              </td>
            </tr>
          @empty
            <p> Nenhuma ACAc cadastrada.</p>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@stop

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">
    $(document).ready(function() {
      // $('#table-aacs').DataTable({
      //       "language": {
      //           "lengthMenu": "Exibindo _MENU_ registros por página",
      //           "zeroRecords": "Nada encontrado",
      //           "info": "Exibindo _PAGE_ de _PAGES_",
      //           "infoEmpty": "Nenhum registro disponível",
      //           "infoFiltered": "(Total de _MAX_ registros)",
      //           "search": "Buscar:",
      //           "previous": "Anterior",
      //           "next": "Próxima",
      //       },
      //       "aaSorting": [[ 0, 'desc' ]],
      //       "columnDefs": [
      //         { "orderable": false, "targets": [5] }
      //       ],
      //   });

      $('[data-toggle="tooltip"]').tooltip();

      $('.btn-abonar').click(function(e){
            e.preventDefault() // Don't post the form, unless confirmed
            if (confirm('Tem certeza que quer abonar esta AAC?')) {
                // Post the form
                $(e.target).closest('form').submit() // Post the surrounding form
            }
      });

    });
    </script>
@stop
