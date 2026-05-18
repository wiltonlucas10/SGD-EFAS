
@extends('sgd-page')
@section('title', 'Militares')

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
    CFA
  </h1>
  
  <br>
  @can('create-fato')
  <a class="btn btn-default" href="{{ route('new-fato') }}">Adicionar nova CFA</a>
  @endcan
@stop

@section('content2')
<div class="card" >
  <div class="card-body" >
      <table id="table-fatos" class="table table-hover" width="100%">
          <thead>
            <tr>
              <th>
                Pelotão
              </th>
              <th>
                Comunicado
              </th>
              <th>
                Comunicante
              </th>
              <th>
                Tipo de Fato
              </th>
              <th>
                Data do fato
              </th>
              <th>
                status do fato
              </th>
              <th>

              </th>
            </tr>
          </thead>
          <tbody>
          @forelse($fatos as $fato)
            <tr style="font-size:13px">
              <td >
                {{ $fato->comunicado->pelotao->titulo }}
              </td>
              <td >
                {{ $fato->comunicado->pgrad->sigla }} {{ $fato->comunicado->user->nome }}
              </td>
              <td>
                {{ $fato->comunicante->pgrad->sigla }} {{ $fato->comunicante->user->nome }}
              </td>
              <td>
                {{ $fato->tipo_fato->titulo }}
              </td>
              <td>
                {{ $fato->data_hora->format('d/m/Y H:i') }}
              </td>
              <td>
                {{ $fato->status->titulo }}
              </td>
              <td style="text-align:right;">
                <a href="{{ route('view-fato', [$fato->id]) }}" class="button"><span class="fas fa-eye fa-lg"></span></a>
                &nbsp

                @if($fato->status_fato_id == 1)
                  @can('edit-fato')
                    <a href="{{ route('edit-fato', [$fato->id]) }}" class="button"><span class="fas fa-edit fa-lg"></span></a>
                    &nbsp
                  @endcan
                  @can('excluir-fato')
                    <form action="{{ route('delete-fato', $fato->id)}}" method="post">
                      @csrf
                      @method('DELETE')
                      <a href="#" class="button delete"><span class="fas fa-trash fa-lg"></span></a>
                    </form>
                    &nbsp                   
                  @endcan
                @endif

              </td>
            </tr>
          @empty
            <p> Nenhuma CFA cadastrado.</p>
          @endforelse
        </tbody>
      </table>
      {{ $fatos->links() }}
  </div>
</div>
@stop

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">
    $(document).ready(function() {
      $('#table-fatos').DataTable(
        {
            "language": {
                "lengthMenu": "Exibindo _MENU_ registros por página",
                "zeroRecords": "Nada encontrado",
                "info": "Exibindo _PAGE_ de _PAGES_",
                "infoEmpty": "Nenhum registro disponível",
                "infoFiltered": "(Total de _MAX_ registros)",
                "search": "Buscar:",
                "previous": "Anterior",
                "next": "Próxima",
            }
            "aaSorting": [[ 0, 'desc' ]],
            "columnDefs": [
              { "orderable": false, "targets": [3] }
            ],
        }
      );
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
