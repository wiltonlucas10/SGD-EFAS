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

<div class="row mb-3">
  <div class="col-sm-12 d-flex justify-content-between">
    <a class="btn btn-primary mb-2" href="{{ route('adpe-lista-turmas', [ 'adpe_id' => $adpe->id ]) }}">
      <i class="fa fa-arrow-left mr-2"></i>
      <span class="font-weight-bold">Voltar</span>
    </a>
  </div>
</div>
  <div class="card" >
    <div class="card-header bg-titulo text-uppercase text-center">
    <h3 class="m-0">Discentes</h3>
    </div>

    <div class="card-body">
      <div class="row">
        @forelse($pelotao->militares as $m)
          <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
            <a 
              href="{{ route('adpe-lancamento', ['adpe_id' => $adpe->id, 'militar_id' => $m->id]) }}" 
              style="text-decoration: none;"
            >
              <div class="text-center">
                <img 
                  src="{{ $m->getUrlFoto() }}" 
                  alt="User Image"
                  class="img-circle"
                  style="
                    width: 85px; 
                    height: 85px; 
                    object-fit: cover; 
                    border: 3px solid #9e8c5c;
                    display: block; 
                    margin: 0 auto 8px auto;
                  "
                >
                <div>
                  <span class="d-block font-weight-bold text-dark">{{ $m->user->nome }}</span>
                  <span class="d-block text-muted">{{ $m->user->nro_policia }}</span>
                </div>
              </div>
            </a>
          </div>
          @empty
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
