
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


      <table id="table-militares" class="table table-hover" width="100%" style="margin-bottom: 30px;">
          <thead>
            <tr>
              <th style="width: 6%;">
                  
              </th>
              <th>
                Número PM
              </th>
              <th>
                Turma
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
              <th>

              </th>
            </tr>
            <tr>
              <form class="float-right" action="{{ route('militars') }}" method="get">
                <th>
                  
                </th>
                <th style="padding-left: 10px; width: 10%;">
                  <input class="form-control" type="text" name="nro_policia" value="{{ empty($nro_policia)?'':$nro_policia }}">
                </th>
                <th style="width: 12%;">
                  <select class="form-control" name="pelotao_id"  class="primary">
                    <option value="">TODOS..</option>
                    @forelse(\App\Pelotao::where('curso_id', 'like', is_null($curso)?'%':$curso)->get() as $p)
                      <option value="{{ $p->id }}" @if($p->id == $pelotao_id) selected @endif>{{ $p->titulo }}</option>
                    @empty
                      <option value="" disabled>Nenhuma turma disponível para o curso selecionado...</option>
                    @endforelse
                  </select>
                </th>
                <th style="width: 30%;">
                  <input class="form-control" type="text" name="nome" value="{{ empty($nome)?'':$nome }}">
                </th>
                <th style="width:15%;">
                  @can('super-user')
                    <select class="form-control" name="curso"  class="primary">
                      <option value="">TODOS</option>
                      @forelse(\App\Curso::all() as $c)
                        <option value="{{ $c->id }}" @if($c->id == $curso) selected @endif>{{ $c->titulo }}</option>
                      @empty
                        <option value="" disabled>Nenhum curso cadastrado</option>
                      @endforelse
                    </select>
                  @endcan
                </th>
                <th>

                </th>
                <th>
                  <button type="submit" class="btn btn-primary" name="button" style="width:100%;">Filtrar</button>
                </th>
              </form>
            </tr>
          </thead>
          <tbody>
          @forelse($militares as $militar)
            <tr>
              <td>
                <img class="img-circle img-bordered-sm center" src="{{ $militar->getUrlFoto() }}" style="height:50px;" alt="User Image">
              </td>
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
                {{ $militar->pelotao->curso->titulo }}
              </td>
              <td>
                {{ \Carbon\Carbon::parse($militar->user->last_login)->format('d/m/Y H:i:s') }}
              </td>
              <td>
                @can('resetar-senha')
                  <a  user_id="{{ $militar->user->id }}" data-toggle="tooltip" data-placement="top" title="Resetar senha" href="#" class="btn btn-default btn-resetar-senha float-right"><i class="fas fa-key"></i></a>
                @endcan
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
      {{ $militares->withQueryString()->links() }} Exibindo {{ $militares->count() }} registros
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
