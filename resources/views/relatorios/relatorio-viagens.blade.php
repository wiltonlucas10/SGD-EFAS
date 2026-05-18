
@extends('sgd-page')
@section('title', 'Dashboard')

<style>
  .label-filter {
    margin-bottom: 2px;
  }

  .div-filter {
    border: 2px solid rgb(160,143,99)
  }
  
</style>

@section('content2')
    
  <div class="card">
    <div 
      class="card-header" 
      style="background: rgb(160,143,99)"
    >
      <div class="col-12">
        <div class="d-flex justify-content-center align-items-stretch">
          <h3 
            class="text-center pt-1 font-weight-bold text-uppercase flex-grow-1"
            @if(
              $viagens_pendentes != 0 &&
              $viagens_aprovadas != 0 && 
              $viagens_rejeitadas != 0 && 
              $viagens_canceladas != 0
            ) 
              style="padding-left: 5%"
            @endif
          >
            relatório de viagens
          </h3>
          @if(
            $viagens_pendentes != 0 ||
            $viagens_aprovadas != 0 || 
            $viagens_rejeitadas != 0 || 
            $viagens_canceladas != 0
          )
            <div class="d-flex flex-row">
              
              <form
                class="form h-100 mr-2"
                action="{{ route('pdf_relatorio_viagens') }}"
                method="GET"
                target="_blank"
              >
                @csrf
                <button
                  type="submit"
                  data-toggle="tooltip"
                  data-placement="top"
                  title="Gerar PDF"
                  class="btn btn-default h-100"
                >
                  <i class="fas fa-file-pdf fa-lg text-danger"></i>
                </button>
              </form>

              <form
                class="form h-100"
                action="{{ route('relatorio-csv-viagens') }}"
                method="GET"
              >
                @csrf
                <button
                  type="submit"
                  data-toggle="tooltip"
                  data-placement="top"
                  title="Gerar CSV"
                  class="btn btn-default h-100"
                >
                  <i class="fas fa-file-csv fa-lg text-secondary"></i>
                </button>
              </form>
            </div>
          @endif
        </div>
      </div>
    </div>
    <div class="card-body h-100">

      <div class="accordion mb-3" id="accordionExample">
        <div class="card">
          <div class="card-header" id="headingOne"  style="background: rgb(182, 53, 57)">
            <h2 class="mb-0">
              <button 
                class="
                  btn btn-link btn-block 
                  d-flex justify-content-between
                " 
                type="button" 
                data-toggle="collapse" 
                data-target="#collapseOne" 
                aria-expanded="true" 
                aria-controls="collapseOne"
               
              >
                <span class="text-white font-weight-bold">Filtro de Pesquisa</span>
                <i class="fa fa-filter mt-1 text-white font-weight-bold" aria-hidden="true"></i>
              </button>
            </h2>
          </div>

          <div 
            class="collapse show" 
            id="collapseOne" 
            aria-labelledby="headingOne" 
            data-parent="#accordionExample"
          >
            <div class="card-body">
              <form 
                id="form"  
                action="{{ route('relatorio-viagens') }}" 
                method="POST" 
              >
                @csrf
                <div class="row d-flex justify-content-center">
                  <div class="col div-filter">
                    <span class="text-uppercase font-weight-bold">
                      Data de solicitação
                    </span>
                    <div class="d-flex flex-row p-2">
                      <div class="col">
                        <label 
                          class="label-filter"
                          for="data_solicitacao_inicial" 
                        >
                          Data inicial:
                        </label>
                        <input
                          class="form-control"  
                          id="data_solicitacao_inicial"
                          name="data_solicitacao_inicial"
                          type="date" 
                          value="
                            {{ 
                              old(
                                'data_solicitacao_inicial', 
                                $data_solicitacao_inicial ?? ''
                              ) 
                            }}
                          "
                        />
                        {{-- @error('data_solicitacao_inicial')
                          <small class="text-danger">{{ $message }}</small>
                        @enderror --}}
                      </div>
                      
                      <div class="col">
                        <label 
                          class="label-filter"
                          for="data_solicitacao_final" 
                        >
                          Data final:
                        </label>
                        <input
                          class="form-control"  
                          id="data_solicitacao_final"
                          name="data_solicitacao_final"
                          type="date" 
                          value="
                            {{ 
                              old(
                                'data_solicitacao_final', 
                                $data_solicitacao_final ?? ''
                              ) 
                            }}
                          "
                        />
                        {{-- @error('data_solicitacao_final')
                          <small class="text-danger">{{ $message }}</small>
                        @enderror --}}
                      </div>

                    </div>
                  </div>
                
                  <div class="col ml-1 div-filter">
                    <span class="text-uppercase font-weight-bold">
                      Data da viagem
                    </span>
                    <div >
                      <div class="d-flex flex-row p-2">
                        <div class="col">
                          <label 
                            class="label-filter"
                            for="data_ida_inicial" 
                          >
                            Data inicial:
                          </label>
                          <input
                            class="form-control"  
                            id="data_ida_inicial"
                            name="data_ida_inicial"
                            type="date" 
                            value="
                              {{ 
                                old(
                                  'data_ida_inicial', 
                                  $data_ida_inicial ?? ''
                                ) 
                              }}
                            "
                          />
                          {{-- @error('data_ida_inicial')
                            <small class="text-danger">{{ $message }}</small>
                          @enderror --}}
                        </div>
                        <div class="col">
                          <label 
                            class="label-filter"
                            for="data_ida_final" 
                          >
                            Data final:
                          </label>
                          <input 
                            class="form-control" 
                            id="data_ida_final"
                            name="data_ida_final" 
                            type="date" 
                            value="
                              {{ 
                                old(
                                  'data_ida_final', 
                                  $data_ida_final ?? ''
                                ) 
                              }}
                            "
                          />
                          {{-- @error('data_ida_final')
                            <small class="text-danger">{{ $message }}</small>
                          @enderror --}}
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row mt-1">
                  <div 
                    class="
                      col 
                      d-flex flex-row justify-content-center 
                      pt-2 
                      div-filter
                    "
                  >
                    <div class="col-1 form-check d-flex align-items-center">
                      <input type="hidden" name="checkbox" value="false">
                      <input 
                        class="form-check-input me-1" 
                        id="checkbox" 
                        name="checkbox" 
                        type="checkbox" 
                        value="true"
                        {{ old('checkbox') === 'true' ? 'checked' : '' }}
                      />
                      <label 
                        class="form-check-label mt-1 font-weight-bold" 
                        for="checkbox"
                      >
                        TODO CFS
                      </label>
                    </div>
                    <div class="col-3 form-group">
                      <label for="input-nome" class="label-filter">
                        Nome do militar
                      </label>
                      <input 
                        class="form-control" 
                        id="input_nome" 
                        name="input_name" 
                        type="text"
                        value="{{ old('input_name', $input_name ?? '') }}"
                        title="Digite apenas letras e espaços"
                        oninput="this.value = this.value.replace(/[0-9]/g, '')"
                      />
                    </div>
                    <div class="col-2 form-group">
                      <label for="num-pm" class="label-filter">
                        Número de polícia
                      </label>
                      <input
                        class="form-control" 
                        id="input_num_pm" 
                        name="input_num_pm" 
                        type="number"
                        value="{{ old('input_num_pm', $input_num_pm ?? '') }}" 
                        min="0" 
                        step="1" 
                        onkeypress="
                          if(!/[0-9]/.test(event.key)) event.preventDefault()
                        "
                      />
                    </div>
                    <div 
                      class="
                        col-3 
                        d-flex justify-content-center align-items-center 
                        mt-2
                      "
                    >
                        <select 
                          class="form-control text-uppercase" 
                          id="select_pelotao" 
                          name="select_pelotao" 
                        >
                          <option value="">selecione um pelotão</option>
                          @foreach ($pelotoes as $pelotao)
                            <option 
                              value="{{ $pelotao->id }}" 
                              {{ 
                                old(
                                  'select_pelotao', 
                                  $select_pelotao ?? ''
                                ) == $pelotao->id ? 'selected' : '' 
                              }}
                            >
                              {{ $pelotao->titulo }}
                            </option>
                          @endforeach
                      </select>
                    </div>
                    <div 
                      class="
                        col-2 
                        d-flex flex-column justify-content-center 
                        mt-1
                      "
                    >
                      <div class="custom-control custom-switch">
                        <input 
                          name="switch_viagens_pendentes" 
                          type="hidden" 
                          value="false"
                        />
                        <input 
                          class="custom-control-input" 
                          id="switch_viagens_pendentes" 
                          name="switch_viagens_pendentes" 
                          type="checkbox" 
                          value="true"
                          {{ 
                            old(
                              'switch_viagens_pendentes', 
                              $switch_viagens_pendentes ?? ''
                            ) 
                            === 'true' ? 'checked' : '' 
                          }}
                        />
                        <label 
                          class="custom-control-label" 
                          for="switch_viagens_pendentes"
                        >
                          viagens pendentes
                        </label>
                      </div>
                      <div class="custom-control custom-switch">
                        <input 
                          name="switch_viagens_aprovadas" 
                          type="hidden" 
                          value="false"
                        />
                        <input 
                          class="custom-control-input" 
                          id="switch_viagens_aprovadas" 
                          name="switch_viagens_aprovadas" 
                          type="checkbox" 
                          value="true"
                          {{ 
                            old(
                              'switch_viagens_aprovadas', 
                              $switch_viagens_aprovadas ?? ''
                            ) 
                            === 'true' ? 'checked' : '' 
                          }}
                        />
                        <label 
                          class="custom-control-label" 
                          for="switch_viagens_aprovadas"
                        >
                          viagens aprovadas
                        </label>
                      </div>
                      <div class="custom-control custom-switch">
                        <input 
                          name="switch_viagens_rejeitadas" 
                          type="hidden" 
                          value="false"
                        />
                        <input 
                          class="custom-control-input" 
                          id="switch_viagens_rejeitadas" 
                          name="switch_viagens_rejeitadas" 
                          type="checkbox" 
                          value="true"
                          {{ 
                            old(
                              'switch_viagens_rejeitadas', 
                              $switch_viagens_rejeitadas ?? ''
                            ) 
                            === 'true' ? 'checked' : '' 
                          }}
                        />
                        <label 
                          class="custom-control-label" 
                          for="switch_viagens_rejeitadas"
                        >
                          viagens rejeitadas
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row mt-3 justify-content-center">
                  <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                      Enviar
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
  
      @if(!$viagens->isEmpty())
        <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
          <table class="table table-hover table-striped w-100" style="table-layout: fixed;">
            <thead  
              class="bg-dark text-uppercase text-white text-center" 
              style="
                position: sticky; 
                top: 0; 
                z-index: 1
              "
            >
                <tr>
                  <th class="align-middle" style="width: 5%;">#</th>
                  <th class="align-middle" style="width: 15%;">solicitante</th>
                  <th class="align-middle" style="width: 8%;">pelotão</th>
                  <th class="align-middle" style="width: 8%;">solicitação</th>
                  <th class="align-middle" style="width: 8%;">data ida</th>
                  <th class="align-middle" style="width: 8%;">retorno</th>
                  <th class="align-middle">destino</th>
                  <th class="align-middle">despachante</th>
                  <th class="align-middle" style="width: 8%;">despacho</th>
                  <th class="align-middle" style="width: 8%;">status</th>
                </tr>
            </thead>
            <tbody class="text-center align-middle">
              @php $count = 1; @endphp
              @foreach($viagens as $viagem)
                <tr class="text-uppercase">
                  <td class="align-middle">{{ $count++ }}</td>
                  <td class="align-middle">
                    {{$viagem->pgrad_solicitante}}
                    <span class="font-weight-bold ml-2">
                      {{ $viagem->militar_nome}}
                    </span>
                  </td>
                  <td class="align-middle">{{ $viagem->pelotao_titulo }}</td>
                  <td class="align-middle">
                    {{ 
                      \Carbon\Carbon::parse($viagem->created_at)->format('d/m/Y') 
                    }}
                  </td>
                  <td class="align-middle">
                    {{ 
                      \Carbon\Carbon::parse($viagem->data_ida)->format('d/m/Y') 
                    }}
                  </td>
                  <td class="align-middle">
                    {{ 
                      \Carbon\Carbon::parse($viagem->data_volta)->format('d/m/Y') 
                    }}
                  </td>
                  <td class="align-middle">{{ $viagem->destino }}</td>
                  <td class="align-middle">
                    {{$viagem->pgrad_despachante}}
                    <span class="font-weight-bold ml-2">
                      {{ $viagem->despachante_nome ?? '—' }}
                    </span>
                  </td>
                  <td class="align-middle">
                    @if ($viagem->data_despacho)
                        {{ 
                        \Carbon\Carbon::parse($viagem->data_despacho)->format('d/m/Y') 
                        }}
                    @else
                        —
                    @endif
                  </td>
                  <td class="align-middle">
                    @php
                      $statusLabels = [
                        1 => ['label' => 'Pendente', 'class' => 'text-secondary'],
                        2 => ['label' => 'Aprovada', 'class' => 'text-success'],
                        5 => ['label' => 'Cancelada', 'class' => 'text-warning'],
                        9 => ['label' => 'Rejeitada', 'class' => 'text-danger'],
                      ];

                      $status = $statusLabels[$viagem->status_viagem_id] 
                        ?? ['label' => 'Desconhecido', 'class' => 'text-muted'];
                    @endphp

                    <span class="{{ $status['class'] }}">{{ $status['label'] }}</span>
                  </td>
                  {{-- <td>
                      <!-- Exemplo de botão de ação -->
                      <a href="{{ route('viagens.show', $viagem->v_id) }}" class="btn btn-sm btn-primary">Ver</a>
                  </td> --}}
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    
    </div>

    <div class="card-footer d-flex flex-row justify-content-center">
      @if(
        $viagens_pendentes == 0 &&
        $viagens_aprovadas == 0 && 
        $viagens_rejeitadas == 0 && 
        $viagens_canceladas == 0
      )
        <div class="text-center w-100">
          <span class="text-uppercase">nenhum resultado encontrado...</span>
        </div>
      @else
        <div class="mr-3">
          <span class="text-uppercase mr-1">
            viagens pendentes:
          </span>
          {{$viagens_pendentes}}
        </div>
        <div>
          <span class="text-uppercase mr-1">
            viagens aprovadas:
          </span>
          {{$viagens_aprovadas}}
        </div>
        <div class="mx-3">
          <span class="text-uppercase mr-1">
            viagens rejeitadas:
          </span>
          {{$viagens_rejeitadas}}
        </div>
        @if($viagens_canceladas != 0)
          <div>
            <span class="text-uppercase mr-1">
              Viagens Canceladas:
            </span>
            {{$viagens_canceladas}}
          </div>
        @endif
      @endif
    </div>

  </div>
@stop

@section('js')
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const checkbox = document.getElementById("checkbox");
      const inputNome = document.getElementById("input_nome");
      const inputNumPm = document.getElementById("input_num_pm");
      const selectPelotao = document.getElementById("select_pelotao");

      checkbox.addEventListener("change", function () {
        const disabled = this.checked;

        inputNome.disabled = disabled;
        inputNumPm.disabled = disabled;
        selectPelotao.disabled = disabled;
      });
    });
  </script>
@stop

