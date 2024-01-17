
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

  <h1>
    Turmas / Pelotões
  </h1>
  <br>
  @can('create-pelotao')
  <a class="btn btn-default" href="{{ route('new-pelotao') }}">Adicionar novo Curso</a>
  <br>
  <br>
  @endcan
  <div class="card" >

    <div class="card-body">
      <div class="row">
          @forelse($pelotoes as $p)
          <div class="col-lg-3 col-6" style="margin-bottom:25px;padding-right:0px;box-shadow: 5px 5px 5px #CCC;">

            <a href="{{ route('turma', [$p->id] ) }}">
              <div class="" style="background-image:url('{{asset('/img/modelo-2.png') }}');
              background-repeat: no-repeat;height: 150px; background-position: center;background-size: cover;
              @if($p->ca != null) background-color:{{$p->ca->color}}; color: {{$p->ca->text_color!=null?$p->ca->text_color:'#000'}} @endif
              ">

                <span class="" style="position:absolute; margin-top:70px; margin-left:30%">
                  <h3 style="color:white; font-weight:bold;text-shadow: 5px 5px 5px #000;">{{ $p->titulo }}<h3>
                </span>
              </div>
            </a>



            <!-- small box -->
            <!-- <div class="small-box bg-primary">
              <div class="inner">
                <h3>{{ $p->titulo }}</h3> -->

                <!-- <p>Militares 32</p> -->
              <!-- </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="{{ route('turma', [$p->id] ) }}" class="small-box-footer">Visualizar <i class="fas fa-arrow-circle-right"></i></a>
            </div> -->
          </div>
          @empty
            <p>Nenhuma Turma cadastrada</p>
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
