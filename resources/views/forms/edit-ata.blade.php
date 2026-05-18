@extends('sgd-page')

@section('content_header')
  <div class="row">
    @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    <br/>
    @endif
  </div>
  <div class="d-flex justify-content-start">
    @can('create-ata')
      <div>
        <a href="{{ route('atas') }}" >
        <button 
          class="btn btn-primary font-weight-bold" 
        >
          <i class="fa fa-arrow-left mr-2"></i> Voltar
        </button>
      </a>  
      </div>
    @endcan
  </div>
@stop

<style>
  /* .editor {
    min-height: 250px;
    min-width: 100%;            
    height: 250px;                
    overflow-y: auto;             
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    padding: 10px;
    text-align: justify;
    white-space: pre-wrap;
    word-break: break-word;
    display: block;               
    box-sizing: border-box;      
    font-size: 1.5rem;          
    line-height: 1.6;
  } */

  .editor {
    min-height: 250px;
    min-width: 100%;            
    height: 250px;                
    overflow-y: auto;             
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    padding: 10px;
    text-align: justify;
    /* white-space: pre-wrap; */
    word-break: break-word;
    display: block;               
    box-sizing: border-box;       
    font-size: 1.5rem;          
    line-height: 1.6;
    resize: vertical;
    white-space: normal;
  }

  .editor {
    min-height: 250px;
    min-width: 100%;            
    height: 250px;                
    overflow-y: auto;             
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    padding: 10px;
    text-align: justify;
    /* white-space: pre-wrap; */
    word-break: break-word;
    display: block;               
    box-sizing: border-box;       
    font-size: 1.5rem;          
    line-height: 1.6;
    resize: vertical;
    white-space: normal;
  }

  .editor:focus {
    outline: none;
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
  }

  /* Estilo visual do placeholder */
  .editor:empty:before {
    content: attr(placeholder);
    color: #999;
  }
</style>

@section('content')

<div class="card">
  <div class="card-header bg-titulo" id="titulo">
    <h3 class="text-center text-uppercase font-weight-bold">
      edição de ata
    </h3>
  </div>
  <div class="card-body">
    <form 
      method="POST" 
      action="{{ route('update-ata', ['id' => $ata->id ]) }}"
    >
      @method('PATCH')
      @csrf
      <div 
        class="
          row 
          d-flex 
          justify-content-center 
          align-items-center 
          py-3
        "
      >
        <div class="col">
          <div class="form-group">
            <label>Redator editor da ata</label>
            <div class="input-group">
              <input 
                value="{{ Auth::user()->nome }}"
                type="text" 
                class="form-control bg-white" 
                readonly
              />
            </div>
          </div>
        </div>
        <div class="col">
          <div class="form-group">
            <label>Curso</label>
            <select class="form-control" name="curso" id="curso" required>
              <option 
                value="" 
                {{ 
                  old('curso', $ata->curso_id ?? '') == '' ? 'selected' : '' 
                }}
              >
                Selecione o curso...
              </option>
              @forelse(\App\Curso::orderBy('titulo')->get() as $curso)
                <option 
                  value="{{ $curso->id }}"
                  {{ 
                    old('curso', $ata->curso_id ?? '') == $curso->id 
                      ? 'selected' 
                      : '' 
                  }}
                >
                  {{ $curso->titulo }}
                </option>
              @empty
                <option value="" disabled>Nenhum curso cadastrado</option>
              @endforelse
            </select>
          </div>
        </div>
        <div class="col">
          <div class="form-group">
            <label>Número da Ata</label>
            <div class="input-group">
              <input 
                value="{{ $ata->num_ata }}"
                type="text" 
                class="form-control" 
                name="num_ata"
                placeholder="Digite apenas números"
                oninput="this.value = this.value.replace(/\D/g, '')"
                required
              />
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label>Data da Ata:</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">
                  <i class="far fa-calendar-alt"></i>
                </span>
              </div>
              <input 
                value="{{ $ata->data }}" 
                type="date"
                class="form-control"
                name="data" 
                autocomplete="false" 
                data-inputmask-alias="datetime"
                data-inputmask-inputformat="dd/mm/yyyy" 
                data-mask
                required 
              />
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label>Hora Inicial - Chamada:</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">
                  <i class="far fa-clock"></i>
                </span>
              </div>
              <input 
                value="{{ $ata->hora_inicial ? date('H:i', strtotime($ata->hora_inicial)) : '' }}"       
                type="time" 
                class="form-control"
                name="hora_inicial"
                data-inputmask-alias="time" 
                data-inputmask-inputformat="HH:mm"
                data-mask
                required 
              />
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label>Hora Final - Liberação</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">
                  <i class="far fa-clock"></i>
                </span>
              </div>
              <input 
                value="{{ $ata->hora_final ? date('H:i', strtotime($ata->hora_final)) : '' }}"       
                type="time" 
                class="form-control" 
                name="hora_final" 
                data-inputmask-alias="time"
                data-inputmask-inputformat="HH:mm" 
                data-mask
                required
              />
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label>Local da ata</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">
                  <i class="fas fa-map"></i>
                </span>
              </div>
              <input 
                value="{{ $ata->local }}" 
                type="text" 
                class="form-control"
                name="local" 
                required
              />
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col">
          <div class="form-group">
            <label for="supervisor1">Supervisor 1 - convocante</label>
            <select 
              id="supervisor1" 
              class="form-control" 
              name="supervisor1" 
              required
            >
              <option 
                value="" 
                {{ 
                  old('supervisor1', $ata->supervisor1_id ?? '') == '' 
                    ? 'selected' 
                    : '' 
                }}
              >
                Selecione o supervisor...
              </option>
              @foreach(
                \App\Militar::whereIn('pgrad_id', [5,6])
                  ->orderBy('pgrad_id')
                  ->orderBy('nome_completo')
                  ->get() as $militar
              )
                <option value="{{ $militar->id }}"
                  {{ 
                    old('supervisor1', $ata->supervisor1_id ?? '') == $militar->id 
                      ? 'selected' 
                      : '' 
                  }}
                >
                  {{ $militar->pgrad->sigla }} - {{ $militar->nome_completo }}
                </option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col">
          <div class="form-group">
            <label for="supervisor2">Supervisor 2 - convocante</label>
            <select 
              id="supervisor2" 
              class="form-control" 
              name="supervisor2" 
              required
            >
              <option 
                value="" 
                {{ 
                  old('supervisor2', $ata->supervisor2_id ?? '') == '' 
                    ? 'selected' 
                    : '' 
                }}
              >
                Selecione o supervisor...
              </option>
              @foreach(
                \App\Militar::whereIn('pgrad_id', [5,6])
                  ->orderBy('pgrad_id')
                  ->orderBy('nome_completo')
                  ->get() as $militar
              )
                <option value="{{ $militar->id }}"
                  {{ 
                    old('supervisor2', $ata->supervisor2_id ?? '') == $militar->id
                      ? 'selected' 
                      : '' 
                  }}
                >
                  {{ $militar->pgrad->sigla }} - {{ $militar->nome_completo }}
                </option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col">
          <div class="form-group">
            <label for="fiscal">Fiscal - participante</label>
            <select class="form-control" name="fiscal" id="fiscal" required>
              <option 
                value="" 
                {{ 
                  old('fiscal', $ata->fiscal_id ?? '') == '' 
                    ? 'selected' 
                    : '' 
                }}
              >
                Selecione o fiscal...
              </option>
              @foreach(
                \App\Militar::whereIn('pgrad_id', [12, 13, 14, 15])
                  ->orderBy('pgrad_id')
                  ->orderBy('nome_completo')
                  ->get() as $militar
              )
                <option value="{{ $militar->id }}"
                  {{ 
                    old('fiscal', $ata->fiscal_id ?? '') == $militar->id 
                      ? 'selected' 
                      : '' 
                  }}
                >
                  {{ $militar->pgrad->sigla }} - {{ $militar->nome_completo }}
                </option>
              @endforeach
            </select>
          </div>
        </div>
      </div>
      <div class="row mt-3  border border-dark rounded p-4">
        <div class="col-6 d-flex flex-column justify-content-center">
          <div>
            <div class="form-group">
              <label>Título da ata - Pauta</label>
              <div class="input-group">
                <input 
                  value="{{ $ata->descricao }}"
                  type="text" 
                  class="form-control" 
                  name="descricao"
                  style="font-size: 1.25rem"
                  required
                />
              </div>
            </div>
          </div>
          <div>
            <div class="form-group">
              <label>Conteúdo</label>
              <div class="input-group">
                <textarea 
                  class="editor" 
                  name="conteudo"
                  style="height: 250px; overflow-y: auto; text-align: justify;"
                  required 
                >{{ old('conteudo', $ata->conteudo ?? '') }}</textarea>
              
                <span class="text-danger" style="font-size: 1.5rem">
                  ATENÇÃO! - 
                  NÃO ESQUEÇA DE AJUSTAR O TEXTO DA MANEIRA QUE DEVE APARECER NO PDF!
                </span>     
              </div>
            </div>
          </div>
        </div>
        <div class="col-6 d-flex flex-column justify-content-start pl-5">
          <div 
            class="form-group d-flex align-items-center justify-content-start"
          >
            <label 
              for="data_proxima_chamada" 
              class="col-form-label d-flex align-items-center"
            >
              As ordens para o dia:
            </label>
            <div class="ml-2">
              <input
                value="{{ $ata->data_proxima_chamada }}"    
                type="date" 
                id="data_proxima_chamada"
                class="form-control" 
                name="data_proxima_chamada" 
                autocomplete="false"
                data-inputmask-alias="datetime" 
                data-inputmask-inputformat="dd/mm/yyyy" 
                data-mask
                required 
              />
            </div>
            <span class="font-weight-bold ml-2">sao:</span>
          </div>
          <div 
            class="
              form-group 
              d-flex 
              justify-content-start 
              align-items-center
              ml-5
            "
          >
            <label 
              for="hora_proxima_chamada" 
              class="col-form-label d-flex align-items-center"
            >
              Chamada:@for($i=1; $i<6; $i++)&nbsp;@endfor
            </label>
            <div class="ml-2">
              <input
                value="{{ $ata->hora_proxima_chamada ? date('H:i', strtotime($ata->hora_proxima_chamada)) : '' }}"       
                type="time" 
                class="form-control" 
                name="hora_proxima_chamada" 
                data-inputmask-alias="time"
                data-inputmask-inputformat="HH:mm" 
                data-mask
                required 
              />
            </div>
          </div>
          <div 
            class="
              form-group 
              d-flex 
              justify-content-start 
              align-items-center
              ml-5
            "
          >
            <label 
              for="fardamento" 
              class="col-form-label d-flex align-items-center"
            >
              Uniforme:@for($i=1; $i<6; $i++)&nbsp;@endfor
            </label>
            <div class="ml-2">
              <input
                value="{{ $ata->fardamento }}"  
                type="text" 
                class="form-control"
                name="fardamento" 
                style="width: 62px"
                required 
              />
            </div>
          </div>
          <div 
            class="
              form-group 
              d-flex 
              justify-content-start 
              align-items-center 
              ml-5
            "
          >
            <label 
              for="local_proxima_chamada" 
              class="col-form-label d-flex align-items-center"
            >
              Local:@for($i=1; $i<13; $i++)&nbsp;@endfor
            </label>
            <div class="ml-2">
              <input
                value="{{ $ata->local_proxima_chamada }}"  
                type="text" 
                class="form-control"
                name="local_proxima_chamada" 
                style="width: 255px"
                required 
              />
            </div>
          </div>
          <div 
            class="
              form-group 
              d-flex 
              justify-content-start 
              align-items-center 
              ml-5
            "
          >
            <label 
              for="proximo_fiscal" 
              class="col-form-label d-flex align-items-center"
            >
              Fiscal:@for($i=1; $i<12; $i++)&nbsp;@endfor
            </label>
            <div class="ml-2">
              <select 
                id="proximo_fiscal"
                class="form-control" 
                name="proximo_fiscal" 
                required
              >
                <option 
                  value="" 
                  {{ 
                    old('proximo_fiscal', $ata->proximo_fiscal_id ?? '') == '' 
                      ? 'selected' 
                      : '' 
                  }}
                >
                  Selecione o fiscal...
                </option>

                @foreach(
                  \App\Militar::whereIn('pgrad_id', [12, 13, 14, 15])
                    ->orderBy('pgrad_id')
                    ->orderBy('nome_completo')
                    ->get() as $militar
                )
                  <option value="{{ $militar->id }}"
                    {{ 
                      old('proximo_fiscal', $ata->proximo_fiscal_id ?? '') == $militar->id 
                        ? 'selected' 
                        : '' 
                    }}
                  >
                    {{ $militar->pgrad->sigla }} - {{ $militar->nome_completo }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
          <div 
            class="
              form-group 
              d-flex 
              justify-content-start 
              align-items-center 
              ml-5
            "
          >
            <label 
              for="proximo_supervisor1" 
              class="col-form-label d-flex align-items-center"
            >
              Supervisor 1:
            </label>
            <div class="ml-2">
              <select 
                id="proximo_supervisor1"
                class="form-control" 
                name="proximo_supervisor1" 
                style="width: 255px"
                required 
              >
                <option 
                  value="" 
                  {{ 
                    old('proximo_supervisor1', $ata->proximo_supervisor1_id ?? '') == '' 
                      ? 'selected' 
                      : '' 
                  }}
                >
                  Selecione o supervisor...
                </option>

                @foreach(
                  \App\Militar::whereIn('pgrad_id', [5,6])
                    ->orderBy('pgrad_id')
                    ->orderBy('nome_completo')
                    ->get() as $militar
                )
                  <option value="{{ $militar->id }}"
                    {{ 
                      old('proximo_supervisor1', $ata->proximo_supervisor1_id ?? '') == $militar->id 
                        ? 'selected' 
                        : '' 
                    }}
                  >
                    {{ $militar->pgrad->sigla }} - {{ $militar->nome_completo }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
          <div 
            class="
              form-group 
              d-flex 
              justify-content-start 
              align-items-center 
              ml-5
            "
          >
            <label 
              for="proximo_supervisor2" 
              class="col-form-label d-flex align-items-center"
            >
              Supervisor 2:
            </label>
            <div class="ml-2">
              <select
                id="proximo_supervisor2"
                class="form-control" 
                name="proximo_supervisor2" 
                style="width: 255px"
                required 
              >
                <option 
                  value="" 
                  {{ 
                    old('proximo_supervisor2', $ata->proximo_supervisor2_id ?? '') == '' 
                      ? 'selected' 
                      : '' 
                  }}
                >
                  Selecione o supervisor...
                </option>

                @foreach(
                  \App\Militar::whereIn('pgrad_id', [5,6])
                    ->orderBy('pgrad_id')
                    ->orderBy('nome_completo')
                    ->get() as $militar
                )
                  <option value="{{ $militar->id }}"
                    {{ 
                      old('proximo_supervisor2', $ata->proximo_supervisor2_id ?? '') == $militar->id 
                        ? 'selected' 
                        : '' 
                    }}
                  >
                    {{ $militar->pgrad->sigla }} - {{ $militar->nome_completo }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
          <div 
              class="
                form-group 
                d-flex 
                justify-content-start 
                align-items-center 
                ml-5 
              "
            >
              <label 
                for="local_proxima_chamada" 
                class="col-form-label d-flex align-items-center"
              >
                Instrução:@for($i=1; $i<9; $i++)&nbsp;@endfor
              </label>
              <input
                value="{{ $ata->instrucao }}" 
                type="text" 
                class="form-control"
                name="instrucao" 
                style="width: 100%"
              />
            </div>
        </div>
      </div>
      <hr>
      <div class="row d-flex justify-content-center mt-3">
        <div class="col-1">
          <button type="submit" class="btn btn-salvar w-100">Salvar </button>
        </div>
      </div>

    </form>

  </div>

</div>

@stop

@section('js')
<script type="text/javascript">
    $(document).ready(function() {
      $("input[data-bootstrap-switch]").each(function() {
        $(this).bootstrapSwitch('state', false);
      });
    });

  const editor = document.getElementById('editor');

  editor.addEventListener('paste', (e) => {
    e.preventDefault();

    let text = (e.clipboardData || window.clipboardData).getData('text');

    // Normaliza quebras de linha: duas ou mais => separa parágrafos, uma => vira espaço
    const paragraphs = text
      .split(/\n{2,}/) // separa por quebras duplas
      .map(p => p.replace(/\n/g, ' ').trim()) // quebras simples viram espaço
      .filter(p => p.length > 0);

    paragraphs.forEach(p => {
      const paragraphNode = document.createElement('p');
      paragraphNode.textContent = p;
      paragraphNode.style.margin = '0 0 1em 0'; // espaçamento entre parágrafos
      editor.appendChild(paragraphNode);
    });
  });


</script>
@stop