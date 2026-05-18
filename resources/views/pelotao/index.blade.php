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

@stop

<style type="text/css">
  .botao-profundidade:hover {
    transform: translateY(-5px);
    box-shadow: 8px 10px 20px rgba(0, 0, 0, 0.3);
  }
</style>


@section('content')

@can('create-pelotao')
<div class="row">
  <div class="col-12 d-flex justify-content-between">
    <a href="{{ url()->previous() }}" >
          <button 
            class="btn btn-primary font-weight-bold" 
          >
            <i class="fa fa-arrow-left mr-2"></i> Voltar
          </button>
    </a>
    <a class="btn btn-adicionar" href="{{ route('new-pelotao') }}">Adicionar Novo Pelotão</a>
  </div>
</div>
 @endcan
<br>
  
  <div class="card">
    <div class="card-header bg-primary">
      <h3 
        class="
          text-center
          text-uppercase
          font-weight-bold
        "
      >
        pelotões
      </h3>
    </div>
    <div class="card-body">
      <div class="row">
        @forelse($pelotoes as $pelotao)
          <div 
            class="col-lg-3 col-6" 
            style="
              margin-bottom:25px;
              padding-right:0px;
            "
          >
            <a href="{{ route('turma', [$pelotao->id]) }}">
              <div 
                class="botao-profundidade"
                style="
                  background-color: {{$pelotao->ca->color}}; 
                  height: 150px; 
                  color: {{ $pelotao->ca->text_color ?? '#000' }};
                  display: flex;
                  align-items: center;
                  justify-content: center;
                  box-shadow: 5px 5px 5px #CCC;
                  border-radius: 8px;
                  transition: all 0.3s ease;
                  border: 1px solid gray;
                "
              >
                <span>
                  <h5 
                    style="
                      color: white;
                      font-weight: bold; 
                      text-shadow: 2px 2px 5px #000;
                      text-align: center; 
                    "
                  >
                    {{ $pelotao->ca->titulo }} 
                  </h5>
                  <h4 
                    style="
                      color: white;
                      font-weight: bold; 
                      text-shadow: 2px 2px 5px #000;
                      text-align: center; 
                    "
                  >
                    {{ $pelotao->titulo }}
                  </h4>
                </span>
              </div>
            </a>

            <!-- small box -->
            <!-- <div class="small-box bg-primary">
              <div class="inner">
                <h3>{{ $pelotao->titulo }}</h3> -->

                <!-- <p>Militares 32</p> -->
              <!-- </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="{{ route('turma', [$pelotao->id] ) }}" class="small-box-footer">Visualizar <i class="fas fa-arrow-circle-right"></i></a>
            </div> -->
          </div>
          @empty
            <p>Nenhum Pelotão cadastrado</p>
        @endforelse
      </div>
    </div>
  </div>
@stop

@section('plugins.Datatables', true)
@section('js')
  <script type="text/javascript">
    $(document).ready(function() {
      $('.delete').click(function(e){
        e.preventDefault() // Don't post the form, unless confirmed
        if (confirm('Tem certeza que quer excluir este Militar?')) {
          // Post the form
          $(e.target).closest('form').submit() // Post the surrounding form
        }
      });
    });
  </script>
@stop
