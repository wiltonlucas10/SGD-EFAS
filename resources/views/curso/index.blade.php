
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

@section('content')

@can('create-curso')
<div class="row">
  <div class="col-12 d-flex justify-content-between">
    <a href="{{ url()->previous() }}" >
          <button 
            class="btn btn-primary font-weight-bold" 
          >
            <i class="fa fa-arrow-left mr-2"></i> Voltar
          </button>
    </a>
    <a class="btn btn-adicionar" href="{{ route('new-curso') }}">Adicionar novo Curso</a>
  </div>
</div>
 @endcan
<br>

<div class="card" >
    <div class="card-header bg-primary">
    <h3 class="text-center text-uppercase font-weight-bold">
      Cursos
    </h3>
  </div>
  

  <div class="card d-none" >

    <div class="card-body">
      <div class="row  justify-content-md-center">
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Titulo</th>
              <th>Pelotões</th>
              <th>CAs</th>
            </tr>
          </thead>
          <tbody>
            @forelse(\App\Curso::all() as $c)
              <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->titulo }}</td>
                <td> <a href="{{ route('view-curso', $c->id) }}">{{ $c->pelotoes->count() }}</a> </td>
                <td></td>
              </tr>
            @empty
              <tr>
                <td colspan="2"><p>Nenhum Curso cadastrado</p></td>
              </tr>
            @endforelse

          </tbody>
        </table>

      </div>
    </div>

  </div>


    <div class="" >

      <div class="card-body">
        <div class="row">
            @forelse(\App\Curso::all() as $c)
            <div class="col-lg-3 col-6">

              <a href="{{ route('view-curso', $c->id) }}">
                  <div class="info-box" >

                    <div class="info-box-content">
                      <span class="info-box-text">
                        <h5 style=" font-weight:bold;">{{ $c->titulo }}<h5></span>
                      <!-- <span class="info-box-number">41,410</span> -->

                      <div class="progress">
                        <div class="progress-bar" style="width: 0%"></div>
                      </div>
                      <span class="progress-description">
                        {{ $c->pelotoes->count() }} pelotões -
                         {{ \App\Militar::discentes($c->id)->count() }} discentes
                      </span>
                    </div>
                  </div>
              </a>

            </div>
            @empty
              <p>Nenhum Curso cadastrado</p>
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
            if (confirm('Tem certeza que quer excluir este Curso?')) {
                // Post the form
                $(e.target).closest('form').submit() // Post the surrounding form
            }
        });

    });
    </script>
@stop
