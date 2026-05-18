@extends('sgd-page')
@section('title', 'Relatório Monitores')
@can('read-user')
  @section('content')
    <div class="card">

      <div class="card-header bg-titulo" >
        <h3 class="text-uppercase text-center">
          relatório de fatos acadêmicos por sgt monitor
        </h3>
      </div>

      <div class="card-body">

        <form 
          class="form d-flex justify-content-center align-items-end flex-wrap p-3" 
          action="{{ route('relatorio-cfas-monitores') }}" 
          method="post" 
        >
          @csrf
          <div class="form-group mx-2">
            <label for="data_inicio">Data inicial:</label>
            <input  
              class="form-control" 
              type="date" name="data_inicio" 
              value="{{ $data_inicio }}"
            />
          </div>
          <div class="form-group mx-2">
            <label for="data_inicio">Data final:</label>
            <input 
              class="form-control" 
              type="date" 
              name="data_final" 
              value="{{ $data_final }}"
            />
          </div>
          <div class="form-group mx-2">
            <label for="data_inicio">Sgt Monitor:</label>
            <select  class="form-control" name="id_monitor">
              <option value="">Selecione...</option>
              @forelse($monitores as $m)
                <option 
                  value="{{ $m->id }}" 
                  @if($monitor != null && $monitor->id == $m->militar->id) 
                    selected 
                  @endif
                >
                  {{ $m->militar->pgrad->sigla }} {{ $m->nome }}
                </option>
                @empty
              @endforelse
            </select>
          </div>
          <div class="form-group mx-2 align-self-end">
            <button type="submit" href="#" class="btn btn-primary">
              <i class="fa fa-filter" aria-hidden="true"></i>
            </button>
          </div>
        </form>

        <hr/>

        @if($monitor != null)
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
                action="{{ route('pdf-relatorio-cfas-monitor') }}" 
                method="post"  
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

          <div class="table-responsive">
            <table class="table table-striped">
              <thead
                class="bg-dark text-uppercase text-white text-center align-middle" 
              >
                <tr class="text-center text-uppercase">
                  <th class="align-middle">pelotões</th>
                  <th class="align-middle">Positivas</th>
                  <th class="align-middle">Negativas</th>
                  <th class="align-middle">Total </th>
                </tr>
              </thead>
              <tbody>
              <?php $total_positivas = 0; $total_negativas = 0; ?>
              @forelse(
                App\Pelotao::where('titulo', 'like', '%PELOT%')->get() as $p
              )
                <?php
                  // <!-- Conta os fatos positivos arquivados com registro. -->
                  $qtd_positivas = App\Fato::where('tipo_fato_id', 1)
                    ->where('status_fato_id', 2)
                    ->join('militars', 'militars.id', '=', 'fatos.comunicado_id')
                    ->join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')
                    ->where('pelotaos.id', $p->id)
                    ->where('fatos.comunicante_id', $monitor->id)
                    ->where('data_hora', '>', $data_inicio != null?$data_inicio:'0000-00-00')
                    ->where('data_hora', '<', $data_final)
                    ->count();
                  
                  // <!-- Conta os fatos negativos que não foram arquivados sem registro. -->
                  $qtd_negativas = App\Fato::where('tipo_fato_id', 2)
                    ->where('status_fato_id','<>', 3)
                    ->join('militars', 'militars.id', '=', 'fatos.comunicado_id')
                    ->join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')
                    ->where('pelotaos.id', $p->id)
                    ->where('fatos.comunicante_id', $monitor->id)
                    ->where('data_hora', '>', $data_inicio != null?$data_inicio:'0000-00-00')
                    ->where('data_hora', '<', $data_final)
                    ->count();
                  
                    $total = $qtd_positivas + $qtd_negativas;

                  //calcula a quantidade total, para isso acrescenta a quantidade de positivas e negativas nas respectivas variaveis
                  $total_positivas += $qtd_positivas;
                  $total_negativas += $qtd_negativas;

                ?>
                <tr>
                  <th class="text-center align-middle"> 
                    <a 
                      href="
                        {{ 
                          route(
                            'relatorio-cfas-monitor-detalhado', 
                            array(
                              'monitor' => $monitor->id, 
                              'pelotao'=> $p->id, 
                              'data_inicio' => $data_inicio, 
                              'data_final' => $data_final 
                            )
                          ) 
                        }}
                      "
                    >
                      {{ $p->titulo }}
                    </a> 
                  </th>
                  <td class="text-center align-middle">{{ $qtd_positivas }}</td>
                  <td class="text-center align-middle">{{ $qtd_negativas }}</td>
                  <td class="text-center align-middle">{{ $total }}</td>
                </tr>
                @empty
              @endforelse

              <tr>
                <th class="text-center align-middle">Total</th>
                <td class="text-center align-middle">{{ $total_positivas }}</td>
                <td class="text-center align-middle">{{ $total_negativas }}</td>
                <td class="text-center align-middle">{{ $total_positivas + $total_negativas}}</td>
              </tr>
            </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  @stop

  @section('js')
      <script> console.log('Hi!'); </script>
  @stop
@endcan