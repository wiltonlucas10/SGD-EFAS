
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
        href="{{ route('notifications') }}"
      >
        <i class="fa fa-arrow-left mr-2"></i> Voltar
      </a>
    </div>
  </div>
@stop

@section('content2')

  <div class="card">
    <div class="card-header bg-primary">
      <h4 class="text-center text-uppercase font-weight-bold">
        Nova Notificação
      </h4>
    </div>
    <div class="card-body">
      <div class="row  justify-content-around">
      <div class="card col-md-5" >
        <div class="card-body">
          <form class="" action="{{ route('store-notification') }}" method="post">

            @csrf
            @method('POST')
            <div class="form-group">
              <label for="title">Titulo</label>
              <input required class="form-control" type="text" name="title" id="title" value="">
            </div>

            <!-- <div class="form-group">
              <label for="icon">Icon</label>
              <input class="form-control" type="text" name="icon" value="">
               <a href="https://fontawesome.com/icons?d=gallery" target="_blank">Click aqui para ver icones</a> <small>Example: fas fa-coffee</small>
            </div> -->

              <div class="form-group">
                <label for="text">Texto</label>
                <textarea required class="form-control" id="text" name="text" rows="8"></textarea>
              </div>
              <div class="form-group">
                <label for="roles[]">Publico Alvo</label>
                <select required id="roles" name="roles[]" class="form-control"  multiple="multiple" >
                  @forelse($roles as $r)
                  <option value="{{ $r->id }}">{{ $r->label }}</option>
                  @empty

                  @endforelse
                </select>
              </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
          </form>
      </div>
    </div>


  <div class="col-md-6" >

       <div class="" id="modal-default"> <!-- add class modal -->
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <i class=" fa-2x" id="modal-icon"></i> &nbsp; <h4 class="modal-title"></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div id="modal-text">

              </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Ver depois</button>
              <button type="button" class="btn btn-primary">Não exibir esta mensagem novamente</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
  </div>

    </div>
  </div>
  
</div>
@stop

@section('plugins.Datatables', true)
@section('plugins.Select2', true)
@section('js')
    <script type="text/javascript">
    $(document).ready(function() {

      $('#text').summernote();
      $('#roles').select2();

      $('#title').on('keyup', function () {
        $('.modal-title').html($(this).val());
      })
      $('#icon').on('change', function () {
        $('#modal-icon').removeClass();
        $('#modal-icon').addClass($(this).val());
      })
      $('.note-editable').on('keyup', function () {
        console.log('teste')
        $('#modal-text').html($(this).html());
      })

    });
    </script>
@stop
