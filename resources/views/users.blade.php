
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
      </div><br/>
    @endif

    @if(session()->get('success'))
      <div class="alert alert-success">
        {{ session()->get('success') }}
      </div><br/>
    @endif

   
    <br>
    <div class="d-flex justify-content-between">
      <div>
        <a href="{{ route('home') }}" >
          <button 
            class="btn btn-primary font-weight-bold" 
          >
            <i class="fa fa-arrow-left mr-2"></i> Voltar
          </button>
        </a>  
      </div>
      <div>
      <a 
        class="btn btn-primary font-weight-bold"
        href="{{ route('new-militar') }}"
      >
        Adicionar novo Militar
      </a>
      </div>
    </div>
  @stop



@section('content')
  <style type="text/css">
    .top-search {
      margin-bottom: 15px;
      
    }
    .dataTables_filter {
      margin-right: 15px;
    }
  </style>
  
  <div class="card" >
    <div class="card-header bg-titulo" >
      <h3 class="text-center text-uppercase font-weight-bold">
        Militares
      </h3>
    </div>
    <div class="card-body">
      <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
        <table 
          id="table-users" 
          class="table table-striped table-hover" 
          width="100%"
        >

          <thead
            class="bg-dark text-uppercase text-white text-center align-middle" 
            style="
              position: sticky; 
              top: 0; 
              z-index: 1
            "
          >
            <tr>
              <th class="text-center text-uppercase">
                número
              </th>
              <th class="text-center text-uppercase">
                nome
              </th>
              <th class="text-center text-uppercase">
                nível de acesso
              </th>
              <th class="text-center text-uppercase">
                pelotão
              </th>
              <th class="text-center text-uppercase">
                ferramentas
              </th>
            </tr>
          </thead>

          <tbody>
            @forelse($users as $user)
              <tr>
                <td class="text-center text-uppercase align-middle">
                  {{ $user->nro_policia }}
                </td>
                <td class="text-center text-uppercase align-middle">
                  {{ 
                    $user->militar == null
                    ? $user->nome
                    : $user->militar->nome_completo 
                  }}
                </td>
                <td class="text-center text-uppercase align-middle">
                  <ul>
                  @forelse($user->roles as $role)
                    <li>{{ $role->label }}</li>
                  @empty
                    <p>Nenhuma permissão concedida</p>
                  @endforelse
                  </ul>
                </td>

                <td class="text-center text-uppercase align-middle">
                  @if($user->militar != null && $user->militar->pelotao != null)
                    {{ $user->militar->pelotao->titulo }}
                  @endif
                </td>

                <td class="d-flex justify-content-between align-items-center">
                  
                  <a 
                    href="{{ route('profile-id', ['id' => $user->id ]) }}" 
                    class="btn btn-default"
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="Editar Perfil" 
                  >
                    <i class="fa fa-eye"></i>
                  </a>
                  
                  <a 
                    href="{{ route('edit-user', [$user->id]) }}" 
                    class="btn btn-default"
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="Modificar Nome e Função" 
                  >
                    <i class="fas fa-edit"></i>
                  </a>
                  <a 
                    user_id="{{ $user->id }}" 
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="Resetar senha" 
                    href="#" 
                    class="btn btn-default btn-resetar-senha"
                  >
                    <i class="fas fa-key"></i>
                  </a>
                 
                 
                  {{-- Analisar a relevância de exclusão de usuários. --}}
                  <!-- <a 
                    href="#" 
                    class="btn btn-default"
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="Deletar Registro" 
                  >
                    <i class="fas fa-trash"></i>
                  </a> -->
                 
                  
                </td>
              </tr>
              @empty
                <p> Nenhuma usuário cadastrado.</p>
            @endforelse
          </tbody>
        </table>
      </div>
      <br>
    </div>
  </div>
@stop

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">
    $(document).ready(function() {
      // $('#table-users').DataTable();

      $('#table-users').DataTable({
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
        "aaSorting": [[ 0, 'asc' ]],
        "columnDefs": [
          { "orderable": false, "targets": [0, 4] }
        ],
      });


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

