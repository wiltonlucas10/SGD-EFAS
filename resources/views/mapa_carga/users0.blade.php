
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
    Militares
  </h1>
  <br>
  <a class="btn btn-default" href="{{ route('new-militar') }}">Adicionar novo Militar</a>

@stop

@section('content2')
  <div class="card" >

    <div class="card-body">
      <table id="table-users" class="table table-hover" width="100%">
          <thead>
            <tr>
              <th>
                Número
              </th>
              <th>
                Nome
              </th>
              <th>
                Nível de acesso
              </th>
              <th>
                Pelotao
              </th>
              <th>

              </th>
            </tr>
          </thead>
          <tbody>
          @forelse($users as $user)
            <tr>
              <td>
                <a href="{{ route('profile-id', ['id' => $user->id ]) }}">{{ $user->nro_policia }}</a>
              </td>
              <td style="text-transform: uppercase;">
                {{ $user->militar == null?$user->nome:$user->militar->nome_completo }}
              </td>
              <td>
                @forelse($user->roles as $role)
                  <li>{{ $role->label }}</li>
                @empty
                  <p>Nenhuma permissão concedida</p>
                @endforelse
              </td>
              <td>
                @if($user->militar != null && $user->militar->pelotao != null)
                  {{ $user->militar->pelotao->titulo }}
                @endif
              </td>
              <td style="text-align:right;">

                <a user_id="{{ $user->id }}" data-toggle="tooltip" data-placement="top" title="Resetar senha" href="#" class="btn btn-default btn-resetar-senha"><i class="fas fa-key"></i></a>
                &nbsp
                <a href="#" class="button"><span class="fas fa-eye-open fa-lg"></span></a>
                &nbsp
                <a href="{{ route('edit-user', [$user->id]) }}" class="button"><span class="fas fa-edit fa-lg"></span></a>
                &nbsp
                <a href="#" class="button"><span class="fas fa-trash fa-lg"></span></a>
                <!-- <form action="{{ route('delete-user', $user->id)}}" method="post">
                  @csrf
                  @method('DELETE')
                  <a class="button" type="submit"><span class="fas fa-trash fa-lg"></span></a>
                </form> -->

              </td>
            </tr>
          @empty
            <p> Nenhuma usuário cadastrado.</p>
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
      $('#table-users').DataTable();
      $('.delete').click(function(e){
            e.preventDefault() // Don't post the form, unless confirmed
            if (confirm('Tem certeza que quer excluir este Militar?')) {
                // Post the form
                $(e.target).closest('form').submit() // Post the surrounding form
            }
        });

        function resetSenha(){
          $('.btn-resetar-senha').on('click', function(){
            var user_id = $(this).attr('user_id');
            console.log(user_id);
            Swal.fire({
              title: 'Tem certeza?',
              text: "A senha deste militar voltará a ser o N° PM.",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#263238',
              cancelButtonColor: '#d33',
              cancelButtonText: 'Cancelar',
              confirmButtonText: 'Sim, resetar a senha.',
              preConfirm: function(result) {
                  return new Promise(function(resolve, reject) {
                      if (result) {
                          $.post("{{ route('resetar-senha') }}", {
                            'user_id' : user_id ,
                            "_token": "{{ csrf_token() }}"
                          })
                          .then(function(response){

                            Swal.fire(
                                  'Concluido',
                                  'A senha foi alterada para o N° PM',
                                  'success'
                                );
                          })
                          .catch(function(error){
                              Swal.fire(
                                  'Concluido',
                                  'ERRO:'+error.responseJSON.msg,
                                  'error'
                                );
                              console.log(error);
                          })
                      }

                  });
              },
              allowOutsideClick: () => !this.$swal.isLoading(),
            })
          });
        }
        resetSenha();
      $('input[type=search]').on('keyup', function(){
        resetSenha();
      });

    });
    </script>
@stop
