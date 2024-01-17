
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

  <!-- <h1>
    CFA
  </h1> -->
  <br>
@stop

@section('content2')

<div class="row justify-content-md-center">
  <div class="card" >
    <div class="card-header bg-primary">
      <div class="card-title">
        Selecione o Curso
      </div>
    </div>
    <div class="card-body" >
      <form action="{{ route( $rota ) }}" method="GET">
        <div class="form-group">
            <select class="form-control" name="curso"  class="primary">
              @forelse(\App\Curso::where('titulo', 'like', '%FSD%')->get() as $c)
                <option value="{{ $c->id }}" >{{ $c->titulo }}</option>
              @empty
                <option value="" disabled>Nenhum curso cadastrado</option>
              @endforelse
            </select>
        </div>
        <div class="row justify-content-md-center">
          <div class="col-md-8 col-sm-12">
              <button style="min-width:100%" type="submit" class="btn btn-primary" >OK</button>
          </div>
        </div>

      </form>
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
            if (confirm('Tem certeza que quer excluir este fato?')) {
                // Post the form
                $(e.target).closest('form').submit() // Post the surrounding form
            }
        });

    });
    </script>
@stop
