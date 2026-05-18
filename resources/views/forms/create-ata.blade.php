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
@stop

<style>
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
  <div class="card-header bg-titulo">
    <h3 class="text-center text-uppercase font-weight-bold">
      cadastro de ata
    </h3>
  </div>
  <div class="card-body">
    <form method="post" action="{{ route('store-ata') }}">
      @method('POST')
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
            <label>Redator da Ata</label>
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
            <select class="form-control" name="curso" id="curso">
              @forelse(\App\Curso::all() as $c)
                <option value="{{ $c->id }}">{{ $c->titulo }}</option>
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
            <label>Data da Ata</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">
                  <i class="far fa-calendar-alt"></i>
                </span>
              </div>
              <input 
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
            <label>Hora Inicial - Chamada</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">
                  <i class="far fa-clock"></i>
                </span>
              </div>
              <input 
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
            <label>Local da Ata</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">
                  <i class="fas fa-map"></i>
                </span>
              </div>
              <input 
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
            <select class="form-control" name="supervisor1" id="supervisor1">
              <option value="" selected disabled>
                Selecione o supervisor...
              </option>
              @forelse(
                \App\Militar::whereIn('pgrad_id', [5, 6])
                  ->orderBy('pgrad_id' , 'asc')
                  ->orderBy('nome_completo', 'asc')
                  ->get() as $o
              )
                <option value="{{ $o->id }}">
                  {{ $o->pgrad->sigla }} - {{ $o->nome_completo }}
                </option>
                @empty
                  <option value="" disabled>Nenhum orador cadastrado</option>
              @endforelse
            </select>
          </div>
        </div>
        <div class="col">
          <div class="form-group">
            <label for="data_inicio">Supervisor 2 - convocante</label>
            <select class="form-control" name="supervisor2" id="supervisor2">
              <option value="" selected disabled>
                Selecione o supervisor...
              </option>
              @forelse(
                \App\Militar::whereIn('pgrad_id', [5, 6])
                  ->orderBy('pgrad_id' , 'asc')
                  ->orderBy('nome_completo', 'asc')
                  ->get() as $o
              )
                <option value="{{ $o->id }}">
                  {{ $o->pgrad->sigla }} - {{ $o->nome_completo }}
                </option>
                @empty
                  <option value="" disabled>Nenhum orador cadastrado</option>
              @endforelse
            </select>
          </div>
        </div>
        <div class="col">
          <div class="form-group">
            <label for="data_inicio">Fiscal - participante</label>
            <select class="form-control" name="fiscal" id="fiscal">
              <option value="" selected disabled>Selecione o fiscal...</option>
              @forelse(
                \App\Militar::whereIn('pgrad_id', [12, 13, 14, 15])
                  ->orderBy('pgrad_id' , 'asc')
                  ->orderBy('nome_completo', 'asc')
                  ->get() as $o
              )
                <option value="{{ $o->id }}">
                  {{ $o->pgrad->sigla }} - {{ $o->nome_completo }}
                </option>
                @empty
                  <option value="" disabled>Nenhum orador cadastrado</option>
              @endforelse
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
                  style="height: 250px; overflow-y: auto;" 
                  required 
                ></textarea>          
              </div>
              <span class="text-danger" style="font-size: 1.5rem">
                ATENÇÃO! - 
                NÃO ESQUEÇA DE AJUSTAR O TEXTO DA MANEIRA QUE DEVE APARECER NO PDF!
              </span>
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
                type="text" 
                class="form-control"
                name="fardamento" 
                style="width: 62px" 
                required 
              />
            </div>
          </div>
          <div class="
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
                type="text" 
                name="local_proxima_chamada" 
                class="form-control"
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
              >
                <option value="" selected disabled>
                  Selecione o fiscal...
                </option>
                @forelse(
                  \App\Militar::whereIn('pgrad_id', [12, 13, 14, 15])
                    ->orderBy('pgrad_id' , 'asc')
                    ->orderBy('nome_completo', 'asc')
                    ->get() as $o
                )
                  <option value="{{ $o->id }}">
                    {{ $o->pgrad->sigla }} - {{ $o->nome_completo }}
                  </option>
                  @empty
                    <option value="" disabled>Nenhum orador cadastrado</option>
                @endforelse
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
              >
                <option value="" selected disabled>
                  Selecione o supervisor...
                </option>
                @forelse(
                  \App\Militar::whereIn('pgrad_id', [5, 6])
                    ->orderBy('pgrad_id' , 'asc')
                    ->orderBy('nome_completo', 'asc')
                    ->get() as $o
                )
                  <option value="{{ $o->id }}">
                    {{ $o->pgrad->sigla }} - {{ $o->nome_completo }}
                  </option>
                  @empty
                    <option value="" disabled>Nenhum orador cadastrado</option>
                @endforelse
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
              >
                <option value="" selected disabled>
                  Selecione o supervisor...
                </option>
                @forelse(
                  \App\Militar::whereIn('pgrad_id', [5, 6])
                    ->orderBy('pgrad_id' , 'asc')
                    ->orderBy('nome_completo', 'asc')
                    ->get() as $o
                )
                  <option value="{{ $o->id }}">
                    {{ $o->pgrad->sigla }} - {{ $o->nome_completo }}
                  </option>
                  @empty
                    <option value="" disabled>Nenhum orador cadastrado</option>
                @endforelse
              </select>
            </div>
          </div>
          <div class="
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
              type="text" 
              class="form-control"
              name="instrucao" 
              style="width: 100%"
            />
          </div>
        </div>
      </div>
      <br>
      <div class="row d-flex justify-content-center">
        <div class="col-1">
          <a href="{{ route('atas') }}" class="btn btn-cancelar w-100">Cancelar</a>
        </div>
        <div class="col-1">
          <button type="submit" class="btn btn-salvar w-100">Salvar</a>
        </div>
        <input type="hidden" name="curso" value="{{ $curso }}">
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
      paragraphNode.innerHTML = p; // innerHTML permite formatar
      paragraphNode.style.margin = '0 0 1em 0';
      paragraphNode.style.textAlign = 'justify'; // JUSTIFICAR
      editor.appendChild(paragraphNode);
    });
  });
  </script>
@stop