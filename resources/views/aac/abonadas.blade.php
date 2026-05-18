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

  
@stop

@section('content')
  <div class="card" >
    <div class="card-header bg-titulo">
      <h3 class="text-uppercase text-center font-weight-bold">
        atividades de complementação acadêmica abonadas
      </h3>
    </div>
    <div class="card-body">
      <div 
        class="table-responsive mb-3" 
        style="max-height: 70vh; overflow-y: auto;"
      >
        <table 
          id="table-aacs" 
          class="table table-striped table-hover w-100"
        >
            <thead
              class="
                bg-dark 
                text-uppercase text-white text-center 
                font-weight-bold
              "
              style="
                position: sticky; 
                top: 0; 
                z-index: 1
              "
            >
              <tr>
                <th class="align-middle">
                  foto
                </th>
                 <th class="align-middle">
                  nome funcional
                </th>
                 <th class="align-middle">
                  n° pm
                </th>
                <th class="align-middle">
                  pelotão
                </th>
                <th class="align-middle">
                  data fato
                </th>
               
               
                
                <th class="align-middle">
                  fato
                </th>
                <th></th>
              </tr>
            </thead>
            <tbody>      
              @forelse($fatosAbonados as $f)
                <tr class="text-uppercase text-center">
                  <td class="align-middle ">
                    {{-- {{ $count++ }} --}}
                     <img 
                        class="img-circle img-bordered-sm center" 
                        src="{{ $f->getUrlFoto() }}" 
                        style="height:75px;" 
                        alt="User Image"
                      >
                  </td>
                  <td class="align-middle">
                    {{ $f->comunicado->user->nome }}
                  </td>
                  <td class="align-middle">
                    {{ $f->comunicado->user->nro_policia }}
                  </td>
                  <td class="align-middle">
                    {{ $f->comunicado->pelotao->titulo }}
                  </td>
              
                  <td class="align-middle" data-order="{{ $f->data_hora->format('Y-m-d H:i:s') }}">
                    {{ $f->data_hora->format('d/m/Y H\Hi') }}
                  </td>

                   <td class="align-middle">
                    <a 
                      class="btn btn-default" 
                      href="{{ route('view-fato', $f->id) }}" 
                      
                    >
                      <i class="fa fa-eye"></i>
                    </a>
                  </td>
                  <td class="align-middle">
                    <!-- <a href="#" class="button"><span class="fas fa-trash fa-lg"></span></a> -->
                    <form action="{{ route('desabonar-aac', $f->id)}}" method="post">
                      @csrf
                      @method('POST')
                      <a href="#" class="btn btn-danger btn-desabonar" type="submit">
                        Desabonar
                      </a>
                    </form>
                  </td>
                </tr>
                @empty
                  <p> Nenhuma ACAc abonada.</p>
              @endforelse
          </tbody>
        </table>
      </div>
      {{ $fatosAbonados->withQueryString()->links() }} 
    </div>
  </div>
@stop

@section('plugins.Datatables', true)

@section('js')
  <script type="text/javascript">
    $(document).ready(function() {
      $('#table-aacs').DataTable({
        "language": {
          // "lengthMenu": "Exibindo _MENU_ registros por página",
          "zeroRecords": "Nada encontrado",
          // "info": "Exibindo _PAGE_ de _PAGES_",
          "infoEmpty": "Nenhum registro disponível",
          "infoFiltered": "(Total de _MAX_ registros)",
          "search": "Buscar:",
          // "paginate": {
          //   "previous": "Anterior",
          //   "next": "Próxima"
          // }
        
        },
        "aaSorting": [],
        "columnDefs": [
          { "orderable": false, "targets": [0, 1, 2, 3, 5, 6] },
          { "type": "date", "targets": [4] }
        ],
        "paging": false,        
        "info": false,           
        "lengthChange": false,  
      });

      $('[data-toggle="tooltip"]').tooltip();

      $('.btn-desabonar').click(function(e){
        e.preventDefault();
        if (confirm('Tem certeza que quer desabonar esta ACAc?')) {
          $(e.target).closest('form').submit();
        }
      });

    });
  </script>
@stop
