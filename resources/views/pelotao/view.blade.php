@extends('sgd-page')
@section('title', 'Pelotão')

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

  <br>
  <!-- <a class="btn btn-default" href="{{ route('new-militar') }}">Adicionar novo Militar</a> -->
  <div class="row">
    <div class="col-sm-12 col-md-10">

      <a class="btn btn-primary float-left" href="{{ route('turmas') }}">
        <i class="fa fa-arrow-left mr-2"></i> Voltar
      </a>
    </div>
    <div class="col-sm-12 col-md-2">
      @can('create-user')
        <a 
          class="btn btn-primary float-right" 
          href="{{ route('new-militar') }}"
        >
          Cadastrar Militar
        </a>
      @endcan
    </div>
  </div>
@stop

@section('content')
  
  @include('elements.painel-turmas', ['militares' => $pelotao->militares])

  <div class="card" >
    <div 
      class="card-header" 
      @if($pelotao->ca != null) 
        style="
          background-color:{{$pelotao->ca->color}}; 
          color: {{ 
            $pelotao->ca->text_color!=null?$pelotao->ca->text_color:'#000'
          }}
        "
      @endif
    >
        <div class="card-title">
          <h4 class="font-weight-bold">
            {{ $pelotao->titulo }} 
            {{ $pelotao->ca!= null ? '- '.$pelotao->ca->titulo : '' }}
          </h4>
        </div>
    </div>

    <div class="card-body">
      <table id="table-users" class="table table-borderless table-hover" width="100%">
          <thead>
            <tr>
              <th class="text-center"  style="width: 75px">Foto</th>
              <th class="text-center">
                Número
              </th>
              <th class="text-center">
                Nome
              </th>
              <?php $gde = \App\AdpeAvaliacao::where('status', 'publicada')->first(); ?>
              @if($gde != null)
              <th class="text-center">
                Nota GDE
              </th>
              @endif
              <th class="text-center">
                Nível de acesso
              </th>
              <th class="text-center">
                Último acesso
              </th>
              <th class="text-center">
                Deletar
              </th>
            </tr>
          </thead>
          <tbody>
          @forelse($pelotao->militares as $militar)
            <tr>
              
              <td class="d-flex justify-content-center align-items-center">
                <img 
                  class="img-circle img-bordered-sm" 
                  src="{{ $militar->getUrlFoto() }}" 
                  style="width: 75px; height: auto;" 
                  alt="User Image"
                >
              </td>

              <td style="height: 100px;">
                <div class="d-flex justify-content-center align-items-center h-100">
                  <a 
                    href="{{ route('profile-id', ['id' => $militar->user_id ]) }}"
                    class="text-decoration-none"
                  >
                    {{ $militar->user->nro_policia }}
                  </a>
                </div>
              </td>

              <td style="text-transform: uppercase; height: 100px;">
                <div class="d-flex justify-content-center align-items-center h-100">
                <p>
                  {{ $militar->pgrad->sigla }}
                  {!! 
                    \App\Util::negritoFuncional(
                      $militar->nome_completo, $militar->user->nome
                    ) 
                  !!}
                </p>
               
              </div>
              </td>

              @if($gde != null)
                <td>
                  <span 
                    class="
                      badge {{ 
                        $militar->user->getAdpePublicada() != null 
                        ? $militar->user->getAdpePublicada()->getColor()
                        : '' 
                      }}
                    "
                  >
                    {{ 
                      $militar->user->getAdpePublicada() != null 
                      ? $militar->user->getAdpePublicada()->nota()
                      : '' 
                    }}
                  </span>
                </td>
              @endif
            <!--   <td style="height: 100px">
                <div class="d-flex justify-content-center align-items-center h-100">
                  @forelse($militar->user->roles as $role)
                    <li>{{ $role->label }}</li>
                  @empty
                    <p>Nenhuma permissão concedida</p>
                  @endforelse
                </div>
              </td> -->
              <td style="height: 100px;">
                <div class="d-flex justify-content-center align-items-center h-100 w-100">
                  @if($militar->user->roles->isNotEmpty())
                    <ul class="list-unstyled mb-0 text-center">
                      @foreach($militar->user->roles as $role)
                        <li>{{ $role->label }}</li>
                      @endforeach
                    </ul>
                  @else
                    <p class="mb-0">Nenhuma permissão concedida</p>
                  @endif
                </div>
              </td>
              <td style="height: 100px">
                <div class="d-flex justify-content-center align-items-center h-100">
                {{ \Carbon\Carbon::parse($militar->user->last_login)->format('d/m/Y H:i:s') }}
              </div>
              </td>
              <td style="text-align:center;">
                <a href="#" class="button">
                  <span class="fas fa-eye-open fa-lg"></span>
                </a>
                &nbsp
                <!-- <a href="{{ route('edit-user', [$militar->user->id]) }}" class="button"><span class="fas fa-edit fa-lg"></span></a> -->
                &nbsp
                <!-- <a href="#" class="button"><span class="fas fa-trash fa-lg"></span></a> -->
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
                    <a class="btn btn-default" type="submit">
                      <span class="fas fa-trash fa-lg text-danger"></span>
                    </a>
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
      // $('#table-users').DataTable({
      //       "language": {
      //           "lengthMenu": "Exibindo _MENU_ registros por página",
      //           "zeroRecords": "Nada encontrado",
      //           "info": "Exibindo _PAGE_ página de _PAGES_ - Total de registros _MAX_",
      //           "infoEmpty": "Nenhum registro disponível",
      //           "infoFiltered": "(Total de _MAX_ registros)",
      //           "search": "Buscar:",
      //           "previous": "Anterior",
      //           "next": "Próxima",
      //       },
      //       "columnDefs": [
      //         { "orderable": false, "targets": [0] }
      //       ],
      //   });

      $('.remover-militar').click(function(e){
            e.preventDefault() // Don't post the form, unless confirmed
            if (confirm('Tem certeza que quer remover este Militar da Turma?')) {
                // Post the form
                $(e.target).closest('form').submit() // Post the surrounding form
            }
        });

    });
    </script>
@stop
