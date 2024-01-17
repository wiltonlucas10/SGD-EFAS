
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
    Busca por Discentes
  </h1>
  <br>
  <!-- <a class="btn btn-default" href="{{ route('new-militar') }}">Adicionar novo Militar</a> -->

@stop

@section('content')
  <div class="card" >

    <div class="card-body">
      <table id="table-militares" class="table table-hover" width="100%">
          <thead>
            <tr>
              <th></th>
              <th>
                Número
              </th>
              <th>
                Turma
              </th>
              <th>
                Nome
              </th>
              <th>
                Nível de acesso
              </th>
              <th>

              </th>
            </tr>
          </thead>
          <tbody>
          @forelse($militares as $militar)
            <tr>
              <td><img class="img-circle img-bordered-sm center" src="{{ $militar->getUrlFoto() }}" style="height:50px;" alt="User Image"></td>
              <td>
                <a href="{{ route('profile-id', ['id' => $militar->user->id ]) }}">{{ $militar->user->nro_policia }}</a>
              </td>
              <td style="text-transform: uppercase;">
                {{ $militar->pelotao != null ?$militar->pelotao->titulo:'' }}
              </td>
              <td style="text-transform: uppercase;">
                {{$militar->pgrad->sigla}} {!! \App\Util::negritoFuncional($militar->nome_completo, $militar->user->nome) !!}
              </td>
              <td>
                @forelse($militar->user->roles as $role)
                  <li>{{ $role->label }}</li>
                @empty
                  <p>Nenhuma permissão concedida</p>
                @endforelse
              </td>
              <td  width="100px">
                <a  user_id="{{ $militar->user->id }}" data-toggle="tooltip" data-placement="top" title="Resetar senha" href="#" class="btn btn-default btn-resetar-senha float-right"><i class="fas fa-key"></i></a>
                @can('remover-militar-turma')
                  <form action="{{ route('remover-militar-turma')}}" class="remover-militar" method="post">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="militar_id" value="{{ $militar->id }}">
                    <a class="btn btn-default " type="submit"><span class="fas fa-trash fa-lg text-danger"></span></a>
                  </form>
                @endcan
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

      $('[data-toggle="tooltip"]').tooltip();
      $('#table-militares').DataTable({
            "language": {
                "lengthMenu": "Exibindo _MENU_ registros por página",
                "zeroRecords": "Nada encontrado",
                "info": "Exibindo _PAGE_ página de _PAGES_ - Total de registros _MAX_",
                "infoEmpty": "Nenhum registro disponível",
                "infoFiltered": "(Total de _MAX_ registros)",
                "search": "Buscar:",
                "previous": "Anterior",
                "next": "Próxima",
            },
            "columnDefs": [
              { "orderable": false, "targets": [0] }
            ],
        });


      $('input[type=search]').on('keyup', function(){

        $('.remover-militar').click(function(e){
              e.preventDefault() // Don't post the form, unless confirmed
              if (confirm('Tem certeza que quer remover este Militar?')) {
                  // Post the form
                  $(e.target).closest('form').submit() // Post the surrounding form
              }
          });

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
      });



    });
    </script>
@stop
