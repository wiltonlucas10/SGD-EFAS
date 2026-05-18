
@extends('sgd-page')
@section('title', 'roles')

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


@can('create-curso')
<div class="row">
  <div class="col-12 d-flex justify-content-between">
    <a href="{{ url()->previous() }}" >
          <button 
            class="btn btn-primary font-weight-bold" 
          >
            <i class="fa fa-arrow-left mr-2"></i> Voltar
          </button>
    </a>
    @can('create-role')
    <a class="btn btn-adicionar" href="{{ route('new-role') }}">Adicionar nova Função</a>
    @endcan
  </div>
</div>
 @endcan
<br>

<div class="card" >
    <div class="card-header bg-primary">
    <h3 class="text-center text-uppercase font-weight-bold">
      Local-Função
    </h3>
  </div>

    <div class="card">
      <div class="card-body">
        <table id="table-roles" class="table table-hover" width="100%">
          <thead>
            <tr>
              <th>
                Nome
              </th>
              <th>
                Permissões
              </th>
              <th width="150px">
                &nbsp;
              </th>
            </tr>
          </thead>
          <tbody>
            @forelse($roles as $role)
              <tr>
                <td>
                  {{ $role->label }}
                </td>
                <td>
                  @if($role->label != 'SuperUser')
                    @forelse($role->permissions as $permission)
                      <li>{{ $permission->name }}</li>
                    @empty
                      <p>Nenhuma permissão concedida</p>
                    @endforelse
                  @else
                    <p>{{ $role->description }}</p>
                  @endif
                </td>
                <td style="text-align:center;">
                  <!-- <a href="#" class="button"><span class="glyphicon glyphicon-eye-open fa-lg"></span></a> -->
                  <form action="{{ route('delete-role', $role->id)}}" method="post">
                    @csrf
                    @method('DELETE')

                    @can('update-role')
                    &nbsp
                    <a href="{{ route('edit-role', [$role->id]) }}" class="button"><span class="fas fa-edit fa-lg"></span></a>
                    &nbsp
                    <!-- @endcan -->
                    @can('delete-role')
                    <a class="button delete"><span class="fas fa-trash fa-lg"></span></a>
                    @endcan
                  </form>

                </td>
              </tr>
            @empty
              <p> Nenhuma role cadastrado.</p>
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
  $('#table-roles').DataTable();
  $('.delete').click(function(e){
        e.preventDefault() // Don't post the form, unless confirmed
        if (confirm('Tem certeza que quer excluir esta permissão?')) {
            // Post the form
            $(e.target).closest('form').submit() // Post the surrounding form
        }
    });

});
</script>
@stop
