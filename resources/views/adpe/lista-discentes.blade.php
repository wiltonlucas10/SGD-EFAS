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
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ route('adpe-lista-turmas', [ 'adpe_id' => $adpe->id ]) }}">Voltar</a>
  </div>
</div>
<br>
  <div class="card" >
    <div class="card-body">
      <div class="row">

        @forelse($pelotao->militares as $m)
        <div class="col-lg-3 col-6">

          <a href="{{ route('adpe-lancamento', [ 'adpe_id' => $adpe->id , 'militar_id' => $m->id ] ) }}">
              <div class="user-block" style="padding-bottom: 25px">
                <img class="img-circle" src="{{ $m->getUrlFoto() }}" alt="User Image">
                <span class="username"> {{$m->user->nome }}</span>
                <span class="description">{{ $m->user->nro_policia}}</span>
              </div>
          </a>

          </div>
          @empty

          @endforelse


        </div>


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
