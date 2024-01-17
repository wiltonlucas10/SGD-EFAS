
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
  <section class="content-header">
      <h1>
        Permissões
      </h1>
      <br>
      @can('create-permission')
      <a class="btn btn-default" href="{{ route('new-permission') }}">Adicionar nova Permissão</a>
      @endcan

  </section>
@stop


@section('content')
  <div class="card">
    <div class="card-body">
      <table id="table-permissions" class="table table-hover">

          <thead>
            <tr>
              <th>
                Label
              </th>
              <th>
                permission
              </th>
              <th>
                descrição
              </th>
              <th>

              </th>
            </tr>
          </thead>
          <tbody>
            @forelse($permissions as $permission)
              <tr>
                <td>
                  {{ $permission->label }}
                </td>
                <td>
                  {{ $permission->name }}
                </td>
                <td>
                  {{ $permission->description }}
                </td>
                <td style="text-align:center;">
                  <!-- <a href="#" class="button"><span class="fas fa-eye-open fa-lg"></span></a> -->
                  @can('update-permission')
                    &nbsp
                    <a href="{{ route('edit-permission', [$permission->id]) }}" class="button"><span class="fas fa-edit fa-lg"></span></a>
                    &nbsp
                  @endcan


                  <form action="{{ route('delete-permission', $permission->id ) }}" method="post">
                    @csrf
                    @method('DELETE')

                    @can('delete-permission')
                      <button type="submit" class="btn btn-default deletar"><span class="fas fa-trash fa-lg delete"></span></button>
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
@stop



@section('plugins.Datatables', true)
@section('js')
<script type="text/javascript">
$(document).ready(function() {

  $('#table-permissions').DataTable();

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
