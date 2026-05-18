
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

  <br>
  
  

  <div class="d-flex justify-content-end">
    @can('create-ata')
      <div>
        <a class="btn btn-adicionar" href="{{ route('new-ata') }}">
          Adicionar nova Ata
        </a>
      </div>
    @endcan
  </div>
  
@stop

  @section('content2')
    <div class="card" >
      <div class="card-header bg-titulo">
        <h3 class="text-center text-uppercase font-weight-bold">
          lista de atas
        </h3>
      </div>

      <div class="card-body">
        <div class="my-4">
          <form action="{{ route('filtro-atas') }}" method="POST">
            @csrf
            <div class="row d-flex flex-row justify-content-center">
              <div class="col-6">
                <input
                  class="form-control"  
                  id="filtro"
                  name="filtro"
                  type="text" 
                  placeholder='Digite as palavras-chave entre aspas, Ex. "boina" '
                />
              </div>
              <button type="submit" class="btn btn-primary">
                <i class="fa fa-filter mt-1 text-white font-weight-bold" aria-hidden="true"></i>
              </button>
            </div>
          </form>
        </div>
        <div 
          class="table-responsive" 
          style="max-height: 70vh; overflow-y: auto;"
        >
          <table id="table-atas" class="table table-striped" width="100%">
            <thead
              class="bg-dark text-uppercase text-white text-center align-middle" 
              style="
                position: sticky; 
                top: 0; 
                z-index: 1
              "
            >
              <tr class="text-center text-uppercase">
                <th class="align-middle">
                  Nº
                </th>
                <th class="align-middle">
                  Data
                </th>
                <th class="align-middle">
                  Titulo da Ata
                </th>
                <th width="10%"></th>
              </tr>
            </thead>
            <tbody>
              @forelse($atas as $ata)
                <tr>
                  <td class="text-center text-uppercase align-middle">
                    {{ $ata->num_ata }}
                  </td>
                  <td 
                    class="
                      text-center 
                      text-uppercase 
                      align-middle 
                      font-weight-bold
                    "
                  >
                    {{ \Carbon\Carbon::parse($ata->data)->format('d/m/Y') }}
                  </td>
                  <td class="text-center text-uppercase align-middle">
                    {{ $ata->descricao}}
                  </td>

                  <td class="d-flex justify-content-around align-items-center">
                    @can('Secretario')
                      <a 
                        href="{{ route('edit-ata', [$ata->id]) }}" 
                        class="btn btn-default"
                      >
                        <i class="fas fa-edit fa-lg text-dark"></i>
                      </a>
                    @endcan
                    <a 
                      href="{{ route('pdf-ata', [$ata->id])}}" 
                      target="_blank" 
                      class="btn btn-default mx-2" 
                      data-toggle="tooltip" 
                      data-placement="top" 
                      title="Gerar PDF"
                    >
                      <i class="fas fa-file-pdf fa-lg text-danger" ></i>
                    </a>
                    @can('SuperUser')
                      <a
                        href="{{ route('remover-ata', [$ata->id])}}"
                        class="btn btn-default" 
                        type="submit"
                      >
                        <span class="fas fa-trash fa-lg text-danger"></span>
                      </a>
                    @endcan
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center text-muted">
                    Nenhuma ata encontrada para o filtro informado.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  @stop

  @section('plugins.Datatables', true)

@section('js')
  {{-- <script type="text/javascript">
    $(document).ready(function() {
      $('#table-atas').DataTable({
        "language": {
          "lengthMenu": "Exibindo _MENU_ registros por página",
          "zeroRecords": "Nada encontrado",
          "info": "Exibindo _PAGE_ de _PAGES_",
          "infoEmpty": "Nenhum registro disponível",
          "infoFiltered": "(Total de _MAX_ registros)",
          // "search": "Buscar:",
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
  </script> --}}
@stop