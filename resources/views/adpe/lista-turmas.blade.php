@extends('adpe.adpe-page')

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

@section('content')
<div class="row">
  <div class="col-12 d-flex justify-content-between">
    <a href="{{ route('adpe', $adpe->id) }}" >
          <button 
            class="btn btn-primary font-weight-bold" 
          >
            <i class="fa fa-arrow-left mr-2"></i> Voltar
          </button>
    </a>
  </div>
</div>

<br>
  
<div class="card" >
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
    @forelse(\App\Pelotao::where('titulo', 'like', '%Pelot%')->get() as $p)
      <div 
        class="col-lg-3 col-6" 
        style="
          margin-bottom:25px;
          padding-right:0px;
        "
      >
        <a href="{{ route('adpe-lista-discentes', [ 'adpe_id' => $adpe->id , 'pelotao_id' => $p->id ] ) }}">
          <div 
            class="botao-profundidade"
            style="
              @if($p->ca)
                background-color: {{ $p->ca->color }};
                color: {{ $p->ca->text_color ?? '#000' }};
              @else
                background-color: #6c757d;
                color: #fff;
              @endif
              height: 150px;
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
              @if($p->ca)
                <h5 
                  style="
                    color: white;
                    font-weight: bold; 
                    text-shadow: 2px 2px 5px #000;
                    text-align: center; 
                  "
                >
                  {{ $p->ca->titulo }}
                </h5>
              @endif

              <h4 
                style="
                  color: white;
                  font-weight: bold; 
                  text-shadow: 2px 2px 5px #000;
                  text-align: center; 
                "
              >
                {{ $p->titulo }}
              </h4>
            </span>
          </div>
        </a>
      </div>
    @empty
      <p>Nenhuma Turma cadastrada</p>
    @endforelse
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
