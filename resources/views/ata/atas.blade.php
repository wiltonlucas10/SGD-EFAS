
@extends('sgd-page')
@section('title', 'Ata')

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
      Atas
    </h1>
    <br>
    @can('create-ata')
    <a class="btn btn-default" href="{{ route('new-ata') }}">Adicionar nova Ata</a>
    @endcan
  @stop

  @section('content2')
    <div class="card" >
      <div class="card-body">
        <table id="table-atas" class="table table-hover" width="100%">
            <thead>
              <tr>
                <th>
                  ID
                </th>
                <th>
                  Data e Hora
                </th>
                <th>
                  Descrição
                </th>
                <th>

                </th>
              </tr>
            </thead>
            <tbody>
            @forelse($atas as $ata)
              <tr>
                <td class="align-middle text-center">
                  {{ $ata->id }}
                </td>
                <td class="align-middle text-center">
                  {{ $ata->data_hora->format('d/m/Y H\Hi') }}
                </td>
                <td class="align-middle" style="text-transform: uppercase; ">
                  {{ $ata->descricao}}
                </td>

                <td style="text-align:right;width:100px" class="align-middle">
                  <a href="#" class="button"><span class="fas fa-eye-open fa-lg"></span></a>
                  &nbsp
                  <a href="{{ route('edit-ata', [$aac->id]) }}" class="button"><i class="fas fa-edit fa-lg text-dark"></i></a>
                  &nbsp
                  @if ($aac->status->id == 2)
                  <a href="{{ route('pdf-ata', [$aac->id])}}" target="_blank" class="button" data-toggle="tooltip" data-placement="top" title="Gerar PDF"><i class="fas fa-file-pdf fa-lg text-danger" ></i></a>
                  @endif
                </td>
              </tr>
            @empty
              <p> Nenhuma Ata cadastrada.</p>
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
        $('#table-atas').DataTable({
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
              "aaSorting": [[ 0, 'desc' ]],
              "columnDefs": [
                { "orderable": false, "targets": [1, 4] }
              ],
          });

        $('[data-toggle="tooltip"]').tooltip();
      });
      </script>
  @stop