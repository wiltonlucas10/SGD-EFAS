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
  <div class="card" >

    <div class="card-body">
      <div class="row">
          @forelse(\App\Pelotao::where('titulo', 'like', '%Turma%')->get() as $p)
          <div class="col-lg-3 col-6">

            <a href="{{ route('adpe-lista-discentes', [ 'adpe_id' => $adpe->id , 'pelotao_id' => $p->id ] ) }}">
                <div class="info-box" style="@if($p->ca != null) background-color:{{$p->ca->color}}; color: {{$p->ca->text_color!=null?$p->ca->text_color:'#000'}} @endif
                ">

                  <div class="info-box-content">
                    <span class="info-box-text">
                      <h3 style=" font-weight:bold;">{{ $p->titulo }}<h3></span>
                    <!-- <span class="info-box-number">41,410</span> -->

                    <!-- <div class="progress">
                      <div class="progress-bar" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                      17 de 32
                    </span> -->
                  </div>
                  <!-- /.info-box-content -->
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
