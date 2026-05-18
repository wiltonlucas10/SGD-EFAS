@extends('adpe.adpe-page')

@section('content')

@if($adpe->status == 'revisao')
  @include('adpe.revisao')
@endif



<div class="row mb-3">
  <div class="col-sm-12 d-flex justify-content-between">
    <a class="btn btn-primary " href="{{ route('adpes') }}">
      <i class="fa fa-arrow-left mr-2"></i>
      <span class="font-weight-bold">Voltar</span>
    </a>
    @if($adpe->status == 'aberta')
      <a 
          class="btn btn-adicionar float-right" 
          href="{{ route('adpe-lista-turmas', $adpe->id) }}"
        >
        <i class="fas fa-plus mr-1"></i>
        <span class="font-weight-bold">Avaliar Discente</span>
      </a>
    @endif
  </div>
</div>
  
  <div class="card">
    <div class="card-header bg-titulo text-uppercase text-center">
      <h2>{{ $adpe->titulo }}</h2>
      <h3>{{ $adpe->curso != null?$adpe->curso->titulo:'' }}</h3>
    </div>
    <div class="row d-none">
      @can('read-rank')
        @if(count($turmaDestaque) > 2 )
          <!-- PELOTÃO -->
          <div class="col-md-4 text-center">
            <div 
              style="
                position:relative;
                display: block;
                height: 200px;
              "
            >
              <div 
                class="" 
                style="
                  position: absolute;
                  margin: 0 auto;
                  left: 0;
                  top: 0;
                "
              >
                <img src="{{ asset('img/podium.png') }}" width="460px" alt="">
              </div>
              <div 
                style="
                  position: absolute;
                  margin: 0 auto;
                  left: 170px;
                  width: 120px;
                  font-size: 25px;
                  top: 20px;
                "
              >
                <a 
                  href="
                    {{ 
                      route('adpe-turma', [
                        'pelotao_id' => $turmaDestaque[0]->id, 
                        'adpe_id' => $adpe->id 
                      ]) 
                    }}
                  "
                >
                  <strong style="color:#000">
                    {{$turmaDestaque[0]->titulo}}
                  </strong>
                </a>
              </div>
              <div 
                style="
                  position: absolute;
                  margin: 0 auto;
                  width: 120px;
                  left: 50px;
                  top: 80px;
                "
              >
                <a 
                  href="
                    {{ 
                      route('adpe-turma', [
                        'pelotao_id' => $turmaDestaque[1]->id, 
                        'adpe_id' => $adpe->id 
                      ]) 
                    }}
                  "
                >
                  <strong style="color:#000">
                    {{ $turmaDestaque[1]->titulo }}
                  </strong>
                </a>
              </div>
              <div 
                style="
                  position: absolute;
                  margin: 0 auto;
                  width: 120px;
                  left: 280px;
                  top: 95px;
                "
              >
                <a 
                  href="
                    {{ 
                      route('adpe-turma', [
                        'pelotao_id' => $turmaDestaque[2]->id, 
                        'adpe_id' => $adpe->id 
                      ]) 
                    }}
                  "
                >
                <strong style="color:#000"> 
                  {{ $turmaDestaque[2]->titulo }}
                </strong></a>
              </div>
            </div>
          </div>
        @endif

        <!-- CAS -->
        @if( count($caDestaque) > 2)
          <div class="col-md-4 text-center">
            <div 
              style="
                position:relative;
                display: block;
                height: 200px;
              "
            >
              <div 
                class="" 
                style="
                  position: absolute;
                  margin: 0 auto;
                  left: 0;
                  top: 0;
                "
              >
                <img src="{{ asset('img/podium.png') }}" width="460px" alt="">
              </div>
              <div 
                style="
                  position: absolute;
                  margin: 0 auto;
                  left: 165px;
                  width: 100px;
                  font-size: 25px;
                  background-color: {{ $caDestaque[0]->color }};
                  top: -100px;
                "
              >
                <strong style="color:#000"> 
                  <img 
                    class="center" 
                    src="{{ asset('img/logocinza.png') }}" 
                    style="height:150px;" 
                    alt="User Image"
                  >  
                </strong>
                <span 
                  style="
                    position: absolute;
                    /* display: block; */
                    /* margin: 0 auto; */
                    /* left: 1; */
                    /* width: 100px; */
                    font-size: 15px;
                    /* background-color: {{ $caDestaque[0]->color }}; */
                    top: 131px;
                  "
                >
                  {{ $caDestaque[0]->titulo }}
                </span>
              </div>
              <div 
                style="
                  position: absolute;
                  margin: 0 auto;
                  width: 80px;
                  left: 60px;
                  background-color:  {{ $caDestaque[1]->color }};
                  top: -10px;
                "
              >
                <strong style="color:#000"> 
                  <img 
                    class="center" 
                    src="{{ asset('img/logocinza.png') }}" 
                    style="height:110px;" 
                    alt="User Image"
                  > 
                </strong>
                <span 
                  style="
                    position: absolute;
                    /* display: block; */
                    /* margin: 0 auto; */
                    left: 25px;
                    /* width: 100px; */
                    font-size: 13px;
                    /* background-color: {{ $caDestaque[0]->color }}; */
                    top: 95px;
                  "
                >
                  {{ $caDestaque[1]->titulo }}
                </span>
              </div>
              <div 
                style="
                  position: absolute;
                  margin: 0 auto;
                  width: 80px;
                  left: 300px;
                  background-color: {{ $caDestaque[2]->color }};
                  top: 5px;
                "
              >
                <strong style="color:#000">  
                  <img 
                    class="center" 
                    src="{{ asset('img/logocinza.png') }}" 
                    style="height:110px;" 
                    alt="User Image"
                  > 
                </strong>
                <span 
                  style="
                    position: absolute;
                    /* display: block; */
                    /* margin: 0 auto; */
                    left: 25px;
                    /* width: 100px; */
                    font-size: 13px;
                    /* background-color: {{ $caDestaque[0]->color }}; */
                    top: 95px;
                  "
                >
                  {{ $caDestaque[2]->titulo }}
                </span>
              </div>
            </div>
          </div>
        @endif

        <!-- Discentes -->
        @if(count($discenteDestaque) > 2)
          <div class="col-md-4 text-center">
            <div 
              style="
                position:relative;
                display: block;
                height: 200px;
              "
            >
              <div 
                class="" 
                style="
                  position: absolute;
                  margin: 0 auto;
                  left: 0;
                  top: 0;
                "
              >
                <img src="{{ asset('img/podium.png') }}" width="460px" alt="">
              </div>
              <div 
                style="
                  position: absolute;
                  margin: 0 auto;
                  left: 170px;
                  width: 120px;
                  font-size: 25px;
                  top: -25px;
                "
              >
                <a 
                  href="
                    {{  
                      route('adpe-discente', [ 
                        'adpe_id' => $adpe->id, 
                        'militar_id' => $discenteDestaque[0]->id 
                      ]) 
                    }}
                  "  
                  data-toggle="tooltip" 
                  data-placement="top" 
                  title="
                    {{ $discenteDestaque[0]->pgrad->sigla }} 
                    {{ $discenteDestaque[0]->user->nome }} 
                    {{ $discenteDestaque[0]->nota }}
                  "
                > 
                  <img 
                    class="img-circle img-bordered-sm center" 
                    src="{{ $discenteDestaque[0]->getUrlFoto() }}" 
                    style="height:75px;" 
                    alt="User Image"
                  > 
                </a>
                <!-- <br>{{ $discenteDestaque[0]->nota }} -->
              </div>
              <div 
                style="
                  position: absolute;
                  margin: 0 auto;
                  width: 120px;
                  left: 50px;
                  top: 50px;
                "
              >
                <a 
                  href="
                    {{ 
                      route('adpe-discente', [
                      'adpe_id' => $adpe->id, 
                      'militar_id' => $discenteDestaque[1]->id 
                      ]) 
                    }}
                  "  
                  data-toggle="tooltip" 
                  data-placement="top" 
                  title="
                    {{ $discenteDestaque[1]->pgrad->sigla }} 
                    {{ $discenteDestaque[1]->user->nome }} 
                    {{ $discenteDestaque[1]->nota }}"
                > 
                  <img 
                    class="img-circle img-bordered-sm center" 
                    src="{{ $discenteDestaque[1]->getUrlFoto() }}" 
                    style="height:50px;" 
                    alt="User Image"
                  > 
                </a>
                <!-- <br>{{ $discenteDestaque[1]->nota }} -->
              </div>
              <div 
                style="
                  position: absolute;
                  margin: 0 auto;
                  width: 120px;
                  left: 285px;
                  top: 65px;
                "
              >
                <a 
                  href="
                    {{  
                      route('adpe-discente', [ 
                        'adpe_id' => $adpe->id, 
                        'militar_id' => $discenteDestaque[2]->id 
                      ]) 
                    }}"  
                  data-toggle="tooltip" 
                  data-placement="top" 
                  title="
                    {{ $discenteDestaque[2]->pgrad->sigla }} 
                    {{ $discenteDestaque[2]->user->nome }} 
                    {{ $discenteDestaque[2]->nota }}
                  "
                > 
                  <img 
                    class="img-circle img-bordered-sm center" 
                    src="{{ $discenteDestaque[2]->getUrlFoto() }}" 
                    style="height:50px;" 
                    alt="User Image"
                  > 
                </a>
                <!-- <br>{{ $discenteDestaque[2]->nota }} -->
              </div>
            </div>
          </div>
        @endif
      @endcan
    </div>
    <div class="card-body">
    <div class="row justify-content-md-center">
      <div class="col-md-3">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>
              {{ $adpe->lista_militares->count() }} <small>de</small> 
              {{ \App\Militar::discentes($adpe->curso->id)->count() }}
              <sup style="font-size: 20px"></sup>
            </h3>
            <p>Discentes avaliados</p>
          </div>
          <div class="icon">
            <i class="fas fa-user-friends"></i>
          </div>
          <a 
            href="{{ route('adpe-discentes', $adpe->id) }}" 
            class="small-box-footer"
          >
            Mais informações <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-3">
        <div class="small-box bg-primary">
          <div class="inner">
            <h3>
              {{ 
                \App\Pelotao::where('titulo', 'like', '%Pelot%')
                  ->where('curso_id', $adpe->curso->id)
                  ->count() 
              }}
              <sup style="font-size: 20px"></sup>
            </h3>
            <p>Turmas</p>
          </div>
          <div class="icon">
            <i class="fas fa-users"></i>
          </div>
          <a 
            href="{{ route('adpe-turmas', $adpe->id) }}" 
            class="small-box-footer"
          >
            Mais informações <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-3">
        <div class="small-box bg-secondary">
          <div class="inner">
            <h3>2<sup style="font-size: 20px"></sup></h3>
            <p>Corpo de Alunos</p>
          </div>
          <div class="icon">
            <i class="fas fa-flag"></i>
          </div>
          <a 
            href="{{ route('adpe-cas', $adpe->id ) }}" 
            class="small-box-footer"
          >
            Mais informações <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
    </div>
    </div>
  </div>
@stop

@section('js')
  <script type="text/javascript">
    $('[data-toggle="tooltip"]').tooltip()
  </script>
@stop
