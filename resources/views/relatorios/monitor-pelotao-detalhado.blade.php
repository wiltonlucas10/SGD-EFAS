@extends('sgd-page')
@section('title', 'Relatório Monitores')
@section('content_header')

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
      </ul>
    </div><br/>
  @endif

  @if(session()->get('success'))
    <div class="alert alert-success">
      {{ session()->get('success') }}
    </div><br/>
  @endif

  
  <br>
  <div class="d-flex justify-content-between">
    <div>
      <a href="{{ URL::previous() }}" >
        <button class="btn btn-primary font-weight-bold">
          <i class="fa fa-arrow-left mr-2"></i> Voltar
        </button>
      </a>  
    </div>
  </div>
@stop


@section('content')
  <div class="card">

    <div class="card-header bg-titulo" >
      <h3 class="text-center text-uppercase">
        relatório de fatos acadêmicos detalhado por turma
      </h3>
    </div>

    <div class="card-body">
      @if($monitor != null)
        <div class="w-100">
          
          <div class="row">
            <div class="col-sm-12 col-md-10">
              <div class="row">
                <div 
                  class="col-sm-12 col-md-6" 
                  style="margin-bottom:25px;margin-top:10px"
                >
                  <h2>
                    {{ $pelotao->titulo }} - 
                    {{ $pelotao->ca->titulo }} - 
                    {{ $pelotao->curso->titulo }}
                  </h2>
                  <div 
                    class="col-sm-12 col-md-6" 
                    style="margin-bottom:25px;margin-top:10px"
                  >
                    <strong>Périodo: </strong> 
                    {{ (new Carbon\Carbon($data_inicio))->format('d/m/Y') }} 
                    à 
                    {{ (new Carbon\Carbon($data_final))->format('d/m/Y') }} 
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="row d-flex justify-content-around text-center mb-3">
            
            <div class="col align-middle">
              <img class="profile-user-img img-fluid img-circle"
                id="foto"
                style="margin:0 auto;"
                src="{{ $monitor->getUrlFoto() }}"
                alt="User profile picture"
              />
            </div>

            <div 
              class="col d-flex justify-content-center align-items-center" 
              style="height: 100px; font-size: 16px"
            >
              <div class="text-center" style="font-size: 20px"> 
                <span class="font-weight-bold text-uppercase mr-1">monitor:</span> 
                <a href="{{ route('profile-id', $monitor->user_id) }}"> 
                  {{ $monitor->pgrad->sigla }} 
                  {!! 
                    \App\Util::negritoFuncional(
                      $monitor->nome_completo, 
                      $monitor->user->nome 
                    ) 
                  !!} 
                </a>
              </div>
            </div>
            
            <div 
              class="col d-flex justify-content-center align-items-center" 
              style="height: 100px; font-size: 16px"
            >
              <form 
                class="form" 
                action="{{ route('pdf_relatorio_cfas_monitor_pelotao') }}" 
                method="POST"  
                target="_blank"
              >
                @csrf
                <input 
                  type="hidden" 
                  name="data_inicio" 
                  value="{{ $data_inicio }}"
                />
                <input 
                  type="hidden" 
                  name="data_final" 
                  value="{{ $data_final }}"
                />
                <input 
                  type="hidden" 
                  name="monitor" 
                  value="{{ $monitor->id }}"
                />
                <input 
                  type="hidden" 
                  name="pelotao" 
                  value="{{ $pelotao->id }}"
                />
                <div class="col d-flex justify-content-center align-items-center">
                  <button 
                    type="submit"
                    target="_blank"
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="Gerar PDF"
                    href="#"
                    class="btn btn-default"
                  > 
                    <i class="fas fa-file-pdf text-danger"></i>
                  </button>
                </div>
              </form>
            </div>
          </div>
        
        </div>
        <br>
        <div 
          class="table-responsive" 
          style="max-height: 70vh; overflow-y: auto;"
        >
          <table class="table table-striped">
            <thead 
              class="bg-dark"
              style="
                position: sticky; 
                top: 0; 
                z-index: 1
            "
            >
              <tr class="text-uppercase text-white text-center">
                <th class="w-25">Nome</th>
                <th class="w-25">Positivas</th>
                <th class="w-25">Negativas</th>
                <th class="w-25">Total </th>
              </tr>
            </thead>
            <tbody>
              <?php $total_positivas = 0; $total_negativas = 0; ?>
              @forelse($discentes as $d)

                <tr class="text-uppercase text-center">
                  <th class="align-middle"> 
                    <a href="{{ route('profile-id', $d->user->id) }}"> 
                      {{ $d->pgrad->sigla }} {{ $d->user->nome }}
                    </a> 
                  </th>
                  <td class="align-middle"> {{ $d->positivas }}</td>
                  <td class="align-middle"> {{ $d->negativas }} </td>
                  <td class="align-middle"> {{ $d->positivas + $d->negativas }} </td>
                  <?php
                    $total_positivas += $d->positivas;
                    $total_negativas += $d->negativas;
                  ?>
                </tr>
                @empty
              @endforelse

             
            </tbody>
          </table>
        </div>
      @endif
    </div>
    <div class="card-footer d-flex justify-content-around" style="font-size: 20px">
      
                
      <div class="col text-success text-center font-weight-bold">Positivas: {{ $total_positivas }}</div>
      <div class="col text-danger text-center font-weight-bold">Negativas: {{ $total_negativas }}</div>
      <div class="col text-center font-weight-bold ">Total: {{ $total_positivas + $total_negativas}}</div>
              
    </div>
  </div>
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
