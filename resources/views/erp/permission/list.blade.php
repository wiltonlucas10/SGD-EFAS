
@extends('sgd-page')

@section('title', 'permissions')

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
  
  @can('create-permission')
  <div class="row d-flex justify-content-between px-2">
    <div>
      <a href="{{ route('home')}}" >
        <button 
          class="btn btn-primary font-weight-bold" 
        >
          <i class="fa fa-arrow-left mr-2"></i> Voltar
        </button>
      </a>  
    </div>
    <a class="btn btn-primary" href="{{ route('new-permission') }}">
      Adicionar nova Permissão
    </a>
  </div>
  @endcan

@stop


@section('content')
  <div class="card">
    <div class="card-header bg-primary">
      <h3 class="text-center text-uppercase font-weight-bold">
        permissões
      </h3>
    </div>
    <div class="card-body">
      <div 
        class="table-responsive" 
        style="max-height: 70vh; overflow-y: auto;"
      >
        <table 
          class="table table-striped w-100" 
          id="table-permissions" 
        >
          <thead
            class="
              bg-dark 
              text-uppercase text-white text-center align-middle
            " 
            style="
              position: sticky; 
              top: 0; 
              z-index: 1
            "
          >
            <tr class="text-center text-uppercase">
              <th class="align-middle">
                título
              </th>
              <th class="align-middle">
                permissão
              </th>
              <th class="align-middle">
                descrição
              </th>
              <th>

              </th>
            </tr>
          </thead>
          <tbody>
            @forelse($permissions as $permission)
              <tr class="text-center text-uppercase">
                <td class="align-middle">
                  {{ $permission->label }}
                </td>
                <td class="align-middle">
                  {{ $permission->name }}
                </td>
                <td class="align-middle">
                  {{ $permission->description }}
                </td>
                <td 
                  class="d-flex flex-row justify-content-around align-middle"
                  style="text-align:center;">
                  <!-- <a href="#" class="button"><span class="fas fa-eye-open fa-lg"></span></a> -->
                  @can('update-permission')
                    &nbsp


                    <a 
                      href="{{ route('edit-permission', [$permission->id]) }}"
                      class="btn btn-default"
                      data-toggle="tooltip" 
                      data-placement="top" 
                      title="Editar permissão" 
                    >
                      <i class="fas fa-edit"></i>
                    </a>


                    &nbsp
                  @endcan


                  <form 
                    action="{{ route('delete-permission', $permission->id ) }}" 
                    method="POST"
                  >
                    @csrf
                    @method('DELETE')

                    @can('delete-permission')
                      <button 
                        type="submit" 
                        class="btn btn-default deletar"
                      >
                        <span class="fas fa-trash fa-lg delete text-danger"></span>
                      </button>
                    @endcan
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3"><p> Nenhuma permission cadastrado.</p></td>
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
<script type="text/javascript">
$(document).ready(function() {

  $('#table-permissions').DataTable({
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
    "aaSorting": [[ 0, 'asc' ]],
    "columnDefs": [
      { "orderable": false, "targets": [0, 3] }
    ],
  });

  function reloadDelete() {
    $('.deletar').click(function(e){
      e.preventDefault() // Don't post the form, unless confirmed
      if (confirm('Tem certeza que quer excluir esta permissão?')) {
        // Post the form
        $(e.target).closest('form').submit() // Post the surrounding form
      }
    });
  }

  reloadDelete();
  $('input[type=search]').on('change', function(){
    reloadDelete();
  });
});
</script>
@stop
