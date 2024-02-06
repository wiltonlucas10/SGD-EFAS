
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
      @can('create-user')
        <a class="btn btn-primary float-left" href="{{ route('new-militar') }}">Cadastrar Militar</a>
      @endcan
    </div>
    <div class="col-sm-12 col-md-2 ">
      <a class="btn btn-primary float-right" href="{{ route('turmas') }}">Voltar</a>

    </div>
  </div>

@stop

@section('content')

  @include('elements.painel-turmas', ['militares' => $pelotao->militares])


  <div class="card" >

    <div class="card-header" @if($pelotao->ca != null) style="background-color:{{$pelotao->ca->color}}; color: {{$pelotao->ca->text_color!=null?$pelotao->ca->text_color:'#000'}}" @endif>
        <div class="card-title">
          <strong>{{ $pelotao->titulo }} {{ $pelotao->ca!= null?'- '.$pelotao->ca->titulo:'' }}</strong>
        </div>
    </div>

    <div class="card-body">
      <table id="table-users" class="table table-hover" width="100%">
          <thead>
            <tr>
              <th></th>
              <th>
                Número
              </th>
              <th>
                Nome
              </th>
              <?php $gde = \App\AdpeAvaliacao::where('status', 'publicada')->first(); ?>
              @if($gde != null)
              <th>
                Nota GDE
              </th>
              @endif
              <th>
                Nível de acesso
              </th>
              <th>
                Último acesso
              </th>
              <th>

              </th>
            </tr>
          </thead>
          <tbody>
          @forelse($pelotao->militares as $militar)
            <tr>
              <td width="85px"><img class="img-circle img-bordered-sm center" src="{{ $militar->getUrlFoto() }}" style="height:50px;" alt="User Image"></td>

              <td>
                <a href="{{ route('profile-id', ['id' => $militar->user_id ]) }}">{{ $militar->user->nro_policia }}</a>
              </td>
              <td style="text-transform: uppercase;">
                {{ $militar->pgrad->sigla }} {!! \App\Util::negritoFuncional($militar->nome_completo, $militar->user->nome) !!}
              </td>

              @if($gde != null)
              <td>
                <span class="badge  {{ $militar->user->getAdpePublicada() != null ?$militar->user->getAdpePublicada()->getColor():'' }}">
                  {{ $militar->user->getAdpePublicada() != null ?$militar->user->getAdpePublicada()->nota():'' }}
                </span>
              </td>
              @endif
              <td>
                @forelse($militar->user->roles as $role)
                  <li>{{ $role->label }}</li>
                @empty
                  <p>Nenhuma permissão concedida</p>
                @endforelse
              </td>
              <td>
                {{ \Carbon\Carbon::parse($militar->user->last_login)->format('d/m/Y H:i:s') }}
              </td>
              <td style="text-align:right;">
                <a href="#" class="button"><span class="fas fa-eye-open fa-lg"></span></a>
                &nbsp
                <!-- <a href="{{ route('edit-user', [$militar->user->id]) }}" class="button"><span class="fas fa-edit fa-lg"></span></a> -->
                &nbsp
                <!-- <a href="#" class="button"><span class="fas fa-trash fa-lg"></span></a> -->
                @can('remover-militar-turma')
                  <form action="{{ route('remover-militar-turma')}}" class="remover-militar" method="post">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="militar_id" value="{{ $militar->id }}">
                    <a class="btn btn-default" type="submit"><span class="fas fa-trash fa-lg text-danger"></span></a>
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
