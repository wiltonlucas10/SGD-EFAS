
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
  <div class="d-flex justify-content-between">
    <div>
      <a 
        class="btn btn-primary float-right" 
        href="{{ route('home') }}"
      >
        <i class="fa fa-arrow-left mr-2"></i> Voltar
      </a>
    </div>
    <div>
      @can('create-user')
        <a 
          class="btn btn-primary float-left" 
          href="{{ route('new-notification') }}"
        >
          Nova Notificação
        </a>
      @endcan
    </div>
  </div>
@stop




@section('content2')
  <div class="card" >
    
    <div class="card-header bg-primary">
      <h4 class="text-center text-uppercase font-weight-bold">
        Notificações
      </h4>
    </div>

    <div class="card-body">
      <table id="table-notification" class="table table-hover" width="100%">
          <thead>
            <tr>
              <th class="text-center text-uppercase">
                ID
              </th>
              <th class="text-center text-uppercase">
                Criado por
              </th>
              <th class="text-center text-uppercase">
                Para
              </th>
              <th class="text-center text-uppercase">
                Corpo da Mensagem
              </th>
              <th class="text-center text-uppercase">
                Data
              </th>
              <th>

              </th>
              <th>

              </th>
            </tr>
          </thead>
          <tbody>
          @forelse($notifications as $n)
            <tr>
              <td>
                {{ $n->id }}
              </td>
              <td>
                {{ $n->militar->pgrad->sigla }} {{ $n->militar->user->nome }}
              </td>
              <td>
                {{ $n->role->label }}
              </td>
              <td>

                <div class="" id="modal-msg">
                 <div class="modal-dialog">
                   <div class="modal-content">
                     <div class="modal-header bg-primary">
                       <i class="fas fa-exclamation-triangle fa-2x" id="modal-icon"></i> &nbsp;&nbsp;&nbsp; <h4 class="modal-title">{{ $n->title }}</h4>
                       <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                         <span aria-hidden="true">&times;</span>
                       </button>
                     </div>
                     <div class="modal-body">
                       <div id="modal-text">
                         {!! $n->text !!}
                       </div>
                     </div>
                     <div class="modal-footer justify-content-between">
                       <button type="button" class="btn btn-default" data-dismiss="modal">Ver depois</button>
                       <button type="button" id="btn-fechar-permanente" class="btn btn-primary" notification_id="{{ $n->id }}">Não exibir esta mensagem novamente</button>
                     </div>
                   </div>
                   <!-- /.modal-content -->
                 </div>
                 <!-- /.modal-dialog -->
                </div>
              </td>

              <td>
                {{ $n->created_at->format('d/m/Y H:i') }}
              </td>

              <td>
                @if($n->visualizacoes->count() > 0)
                  Visualizada por {{ $n->visualizacoes->count() }} {{ $n->visualizacoes->count() > 1?'Militares':'Militar'}}
                @else
                  Nenhuma Visualização
                @endif
              </td>
              <td>
                <form class="" action="{{ route('delete-notification')}}" method="post">
                  @method('DELETE')
                  @csrf
                  <input type="hidden" name="id" value="{{ $n->id }}">
                  <button type="submit" name="button" class="btn btn-danger"> <i class="fas fa-trash"></i> </button>
                </form>
              </td>
            </tr>
          @empty
            <!-- <p> Nenhuma notificação disponível.</p> -->
          @endforelse
        </tbody>
      </table>
      {{ $notifications->links() }}
    </div>
  </div>

</div>
@stop

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">

    </script>
@stop
