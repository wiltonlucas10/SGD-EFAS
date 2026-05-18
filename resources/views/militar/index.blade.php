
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
    </div><br/>
  @endif
  <br>
@stop

@section('content')
  <div class="card" >
    <div class="card-header bg-primary">
    <h3 class="text-center text-uppercase font-weight-bold">
      busca por discentes
    </h3>
  </div>
    <div class="card-body">
      <form 
        action="{{ route('militars') }}" 
        method="get"
      >
        @csrf
        <div class="row d-flex justify-content-center align-middle">
          <div class="form-group col-2">
            <input 
            class="form-control"
            type="text" 
            name="nro_policia" 
            value="{{ empty($nro_policia) ? '' :$nro_policia }}"
            placeholder="Número de Polícia..." 
            />
          </div>
          <div class="form-group col-2">
            <select 
              class="form-control"
              name="pelotao_id"  
            >
              <option value="">PELOTÕES</option>
              @forelse(
                \App\Pelotao::where(
                  'curso_id', 'like', is_null($curso) ? '%' : $curso
                )->get() as $p
              )
                <option 
                  value="{{ $p->id }}" 
                  @if($p->id == $pelotao_id) 
                    selected 
                  @endif
                >
                  {{ $p->titulo }}
                </option>
                @empty
                  <option 
                    value="" 
                    disabled
                  >
                    Nenhuma turma disponível para o curso selecionado...
                  </option>
              @endforelse
            </select>
          </div>
          <div class="form-group col-3">
            <input 
              class="form-control" 
              name="nome"
              type="text"  
              value="{{ empty($nome) ? '' : $nome }}"
              placeholder="Nome..." 
            />
          </div>
          @can('super-user')
            <div class="form-group col-2">
              <select class="form-control" name="curso">
                <option value="">CURSOS</option>
                @forelse(\App\Curso::all() as $c)
                  <option 
                    value="{{ $c->id }}" 
                    @if($c->id == $curso) 
                      selected 
                    @endif
                  >
                    {{ $c->titulo }}
                  </option>
                @empty
                  <option value="" disabled>
                    Nenhum curso cadastrado
                  </option>
                @endforelse
              </select>
            </div>
          @endcan
          <div class="form-group">
            <button 
              class="btn btn-primary" 
              name="button"
              type="submit"
            >
              <i class="fa fa-filter" aria-hidden="true"></i>
            </button>
          </div>
        </div>
      </form>
      <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
        <table 
          id="table-militares" 
          class="table table-hover table-striped" 
          width="100%" 
          style="margin-bottom: 30px;"
        >
          <thead
            class="bg-dark text-uppercase text-white text-center align-middle"
            style="
              position: sticky; 
              top: 0; 
              z-index: 1
            "
          >
            <tr class="text-center text-uppercase align-middle">
              <th style="width: 6%;">
                #
              </th>
              <th>
                Número PM
              </th>
              <th>
                pelotão
              </th>
              <th>
                Nome
              </th>
              <th>
                Curso
              </th>
              <th>
                Último Acesso
              </th>
              <th></th>
            </tr>
            <!-- form -->
          </thead>
          <tbody>
            @forelse($militares as $militar)
              <tr >
                <td class="text-center align-middle">
                  <img 
                    class="img-circle img-bordered-sm center" 
                    src="{{ $militar->getUrlFoto() }}" 
                    style="height:50px;" 
                    alt="User Image"
                  >
                </td>
                <td class="text-center text-uppercase align-middle">
                  {{ $militar->user->nro_policia }}
                </td>
                <td class="text-center text-uppercase align-middle">
                  {{ $militar->pelotao != null ?$militar->pelotao->titulo:'' }}
                </td>
                <td class="text-center text-uppercase align-middle">
                  {{$militar->pgrad->sigla}} 
                  {!! 
                    \App\Util::negritoFuncional(
                      $militar->nome_completo, $militar->user->nome
                    ) 
                  !!}
                </td>
                <td class="text-center text-uppercase align-middle">
                  {{ $militar->pelotao->curso->titulo }}
                </td>
                <td class="text-center text-uppercase align-middle">
                  {{ 
                    \Carbon\Carbon::parse(
                      $militar->user->last_login
                    )->format('d/m/Y H:i:s') 
                  }}
                </td>
                <td class="align-middle text-center">
                  <div class="d-flex justify-content-around align-items-center">
                    <a 
                      href="{{ route('profile-id', ['id' => $militar->user->id ]) }}" 
                      class="btn btn-default"
                      data-toggle="tooltip" 
                      data-placement="top" 
                      title="Visualizar Perfil" 
                    >
                      <i class="fa fa-eye"></i>
                    </a>
                    @can('resetar-senha')
                      <a  
                        user_id="{{ $militar->user->id }}" 
                        data-toggle="tooltip" 
                        data-placement="top" 
                        title="Resetar senha" 
                        href="#" 
                        class="btn btn-default btn-resetar-senha"
                      >
                        <i class="fas fa-key"></i>
                      </a>
                    @endcan
                    @can('remover-militar-turma')
                      <form 
                        action="{{ route('remover-militar-turma')}}" 
                        class="remover-militar" 
                        method="post"
                      >
                        @csrf
                        @method('POST')
                        <input 
                          type="hidden" 
                          name="militar_id" 
                          value="{{ $militar->id }}"
                        />
                        <a 
                          class="btn btn-default " 
                          type="submit"
                        >
                          <span class="fas fa-trash fa-lg text-danger"></span>
                        </a>
                      </form>
                    @endcan
                  </div>
                </td>
              </tr>
            @empty
              <p> Nenhuma usuário cadastrado.</p>
            @endforelse
          </tbody>
        </table>
      </div>
      <br>
      {{ $militares->withQueryString()->links() }} 
        Exibindo {{ $militares->count() }} registros
    </div>
  </div>
@stop
@section('js')
  <script type="text/javascript">
    $(document).ready(function() {
      // $('#table-militares').DataTable();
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
          //console.log(user_id);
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
                    //console.log(error);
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
