
<div 
  class="tab-pane @if(Gate::denies('time-line'))active @endif" 
  id="dados"
>
  <form 
    id="form-fp" 
    action="{{ route('update-ficha-pessoal') }}" 
    method="POST"
  >
    @method('POST')
    @csrf
    <input 
      type="hidden" 
      name="dados_id" 
      value="{{ $militar->dados->id }}"
    />

    <!-- Ficha Pessoal -->
    <div class="row">
      <div class="col-12">
        {{-- @can('militar-manager') --}}
          <a 
            href="
              {{ route('editar-militar', $militar->id) }}
            "
            class="btn btn-primary float-right" 
            style="margin-bottom:10px" 
            data-toggle="tooltip" 
            data-placement="top" 
            title="Editar dados"
          >
            Editar dados <i class="fas fa-edit"></i>
          </a>
        {{-- @else
          <a 
            href="Javascript:void(0)" 
            class="
              btn btn-primary 
              float-right 
              editar-fichaPessoal
            " 
            style="margin-bottom:10px" 
            data-toggle="tooltip" 
            data-placement="top" 
            title="Editar dados"
          >
            Editar dados <i class="fas fa-edit"></i>
          </a>
        @endcan --}}
      </div>
    </div>
    <div class="row">
      <div class="card border border-dark w-100">
        <div 
          class="card-header border-bottom border-dark" 
          style="background: #A08F63"
        >
          <h3 class="text-uppercase text-center">
            ficha pessoal
          </h3>
        </div>
        <div class="card-body row">

        
          <div class="col-sm-12 col-md-5">
            <div class="form-group">
              <label>Nome Completo:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="nome_completo" 
                  value="{{ $militar->nome_completo }}"
                  placeholder="Nome Completo"
                  required
                />
              </div>
            </div>
          </div>

          <div class="col-sm-12 col-md-3">
            <div class="form-group">
              <label>Nome Funcional:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="nome" 
                  value="{{ $militar->user->nome }}"
                  required 
                />
              </div>
            </div>
          </div>

          <div class="col-sm-12 col-md-2">
            <div class="form-group">
              <label>Posto / Graduação:</label>
              <div class="input-group">
                {{-- Entender o motivo do input abaixo ser required e disable --}}
                <input 
                  type="text" 
                  class="form-control" 
                  name="pgrad" 
                  value="{{ $militar->pgrad->graduacao }}"
                  disabled 
                  required 
                />
              </div>
            </div>
          </div>

          <div class="col-sm-12 col-md-2">
            <div class="form-group">
              <label>Curso:</label>
              <div class="input-group">
                <input 
                type="text" 
                class="form-control" 
                name="curso" 
                value="
                  {{
                    $militar->curso!=null
                      ? $militar->curso->titulo
                      : '' 
                  }}
                "
                disabled 
                required 
                />
              </div>
            </div>
          </div>

          <div class="col-sm-12 col-md-2">
            <div class="form-group">
              <label>Turma:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control" 
                  name="pelotao" 
                  value="{{ $militar->pelotao->titulo }}"
                  disabled 
                  required 
                />
              </div>
            </div>
          </div>

          <div class="col-sm-12 col-md-4">
            <div class="form-group">
              <label>Função na Turma:</label>
              <input 
                type="text" 
                class="form-control fp" 
                name="funcao_pm" 
                value="{{ $militar->dados->funcao_pm }}"
                required 
              />
            </div>
          </div>

          <div class="col-sm-12 col-md-3">
            <div class="form-group">
              <label>RG:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="rg" 
                  value="{{ $militar->dados->rg }}"
                  required 
                >
              </div>
            </div>
          </div>

          <div class="col-sm-12 col-md-3">
            <div class="form-group">
              <label>CPF:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="cpf" 
                  value="{{ $militar->dados->cpf }}"
                  required 
                />
              </div>
            </div>
          </div>

          <div class="col-sm-12 col-md-2">
            <div class="form-group">
              <label>Sexo:</label>
              <div class="input-group">
                <select 
                  class="js-tipo_fato form-control fp" 
                  name="sexo" 
                  data-placeholder="Selecione o sexo."
                >
                  @if($militar->sexo == 'm')
                    <option value="m" selected>
                      Masculino
                    </option>
                    <option value="f">
                      Feminino
                    </option>
                  @else
                    <option value="m">
                      Masculino
                    </option>
                    <option value="f" selected>
                      Feminino
                    </option>
                  @endif
                </select>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <label>Naturalidade:</label>
            <input 
              type="text" 
              class="form-control fp" 
              name="naturalidade" 
              value="{{ $militar->dados->naturalidade }}"
              required 
            />
          </div>

          <div class="col-md-3">
            <div class="form-group">
              <label>Data de nascimento:</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">
                    <i class="far fa-calendar-alt"></i>
                  </span>
                </div>
                <input 
                  type="date" 
                  class="form-control fp" 
                  name="data_nascimento" 
                  autocomplete="false" 
                  data-inputmask-alias="datetime" 
                  data-inputmask-inputformat="dd/mm/yyyy" 
                  data-mask value="{{ $militar->dados->data_nascimento }}"
                  required 
                />
              </div>
            </div>
          </div>

          <div class="col-sm-12 col-md-3">
            <div class="form-group">
              <label>OPM ORIGEM:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="opm_origem" 
                  value="{{ $militar->dados->opm_origem }}"
                  required 
                >
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <label>Estado Civil:</label>
            <select 
              class="js-tipo_fato form-control fp" 
              name="estado_civil_id"   
              data-placeholder="Selecione o estado civil."
            >
              <option value="" disabled selected>
                Selecione...
              </option>
              @forelse($estadosCivis as $ec)
                <option 
                  value="{{ $ec->id }}" 
                  @if ($ec->id == $militar->dados->estado_civil_id)
                    selected 
                  @endif 
                >
                  {{ $ec->titulo }}
                </option>
                @empty
                  <option value="" disabled selected>
                    Nenhuma estado civil disponível
                  </option>
              @endforelse
            </select>
          </div>

          <div class="col-md-4">
            <label>Categoria CNH:</label>
            <select 
              class="js-tipo_fato form-control fp" 
              name="categoria_cnh"   
              data-placeholder="Selecione o tipo de fato."
            >
              <option value="" selected disabled>
                Não possui CNH
              </option>
              <option 
                value="A" 
                @if($militar->dados->categoria_cnh == 'A')
                  selected 
                @endif
              >
                A
              </option>
              <option 
                value="B" 
                @if($militar->dados->categoria_cnh == 'B') 
                  selected 
                @endif
              >
                B
              </option>
              <option 
                value="AB" 
                @if($militar->dados->categoria_cnh == 'AB') 
                  selected 
                @endif
              >
                AB
              </option>
              <option 
                value="C" 
                @if($militar->dados->categoria_cnh == 'C') 
                  selected 
                @endif
              >
                C
              </option>
              <option 
                value="AC" 
                @if($militar->dados->categoria_cnh == 'AC') 
                  selected 
                @endif
              >
                AC
              </option>
              <option 
                value="D" 
                @if($militar->dados->categoria_cnh == 'D') 
                  selected 
                @endif
              >
                D
              </option>
              <option 
                value="AD" 
                @if($militar->dados->categoria_cnh == 'AD') 
                  selected 
                @endif
              >
                AD
              </option>
              <option 
                value="E" 
                @if($militar->dados->categoria_cnh == 'E') 
                  selected 
                @endif
              >
                E
              </option>
              <option 
                value="AE" 
                @if($militar->dados->categoria_cnh == 'AE') 
                  selected 
                @endif
              >
                AE
              </option>
              <option 
                value="" 
                @if($militar->dados->categoria_cnh == '') 
                  selected 
                @endif
              >
                Não possui CNH
              </option>
            </select>
          </div>

          <div class="col-md-4">
            <label>Credenciado:</label>
            <select 
              class="js-tipo_fato form-control fp" 
              name="categoria_credenciamento" 
              data-placeholder="Selecione a categoria do credenciamento."
            >
              <option value="" selected disable>
                Nenhum
              </option>
              <option 
                value="A" 
                @if($militar->dados->categoria_credenciamento == 'A')
                  selected 
                @endif
              >
                A
              </option>
              <option 
                value="B" 
                @if($militar->dados->categoria_credenciamento == 'B')
                  selected 
                @endif
              >
                B
              </option>
              <option 
                value="AB" 
                @if($militar->dados->categoria_credenciamento == 'AB')
                  selected 
                @endif
              >
                AB
              </option>
              <option 
                value="C" 
                @if($militar->dados->categoria_credenciamento == 'C')
                  selected 
                @endif
              >
                C
              </option>
              <option 
                value="AC" 
                @if($militar->dados->categoria_credenciamento == 'AC')
                  selected 
                @endif
              >
                AC
              </option>
              <option 
                value="D" 
                @if($militar->dados->categoria_credenciamento == 'D')
                  selected 
                @endif
              >
                D
              </option>
              <option 
                value="AD" 
                @if($militar->dados->categoria_credenciamento == 'AD')
                  selected 
                @endif
              >
                AD
              </option>
              <option 
                value="E" 
                @if($militar->dados->categoria_credenciamento == 'E')
                  selected 
                @endif
              >
                E
              </option>
              <option 
                value="AE" 
                @if($militar->dados->categoria_credenciamento == 'AE')
                  selected 
                @endif
              >
                AE
              </option>
              <option 
                value="" 
                @if($militar->dados->categoria_credenciamento == '')
                  selected 
                @endif
              >
                Não possui CNH
              </option>
            </select>
          </div>

          <div class="col-sm-12 col-md-4">
            <div class="form-group">
              <label>Conjuge:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="nome_conjuge" 
                  value="{{ $militar->dados->nome_conjuge }}"
                  required 
                />
              </div>
            </div>
          </div>

          <div class="col-sm-12 col-md-4">
            <div class="form-group">
              <label>Nome Pai:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="nome_pai" 
                  value="{{ $militar->dados->nome_pai }}"
                  required 
                />
              </div>
            </div>
          </div>

          <div class="col-sm-12 col-md-4">
            <div class="form-group">
              <label>Nome Mãe:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="nome_mae" 
                  value="{{ $militar->dados->nome_mae }}"
                  required 
                />
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <label>Escolaridade:</label>
            <select 
              class="js-tipo_fato form-control fp" 
              name="escolaridade_id"   
              data-placeholder="Selecione o tipo de fato."
            >
              <option value="" disabled>
                Selecione...
              </option>
              @forelse($escolaridades as $es)
                <option 
                  value="{{ $es->id }}" 
                  @if ($es->id == $militar->dados->escolaridade_id)
                    selected 
                  @endif
                >
                  {{ $es->titulo }}
                </option>
              @empty
                <option value="" disabled selected>
                  Nenhuma escolaridade disponível
                </option>
              @endforelse
            </select>
          </div>

          <div class="col-sm-12 col-md-6">
            <div class="form-group">
              <label>Curso:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="formacao_academica" 
                  value="
                    {{ $militar->dados->formacao_academica }}
                  "
                  required 
                />
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
    <!-- FIM Ficha Pessoal -->

    <!-- Endereço Atual -->
    <div class="row">
      <div class="card border border-dark w-100">
         <div 
          class="card-header border-bottom border-dark" 
          style="background: #A08F63"
        >
          <h3 class="text-uppercase text-center">
            endereço atual
          </h3>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-sm-12 col-md-8">
              <div class="form-group">
                <label>Logradouro:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="endereco_atual" 
                    value="
                      {{ $militar->dados->endereco_atual }}
                    "
                    required 
                  />
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-4">
              <div class="form-group">
                <label>Complemento:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="complemento_atual" 
                    value="
                      {{ $militar->dados->complemento_atual }}
                    "
                    required 
                  />
                </div>
              </div>
            </div>

            

            <div class="col-sm-12 col-md-4">
              <div class="form-group">
                <label>Bairro:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="bairro_atual" 
                    value="
                      {{ $militar->dados->bairro_atual }}
                    "
                    required 
                  />
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-4">
              <label>Estado:</label>
              <select 
                class="js-tipo_fato form-control fp" 
                id="estado_atual_id" 
                name="estado_atual_id" 
                data-placeholder="Selecione o tipo de fato."
              >
                <option value="" disabled selected>
                  Selecione...
                </option>
                @forelse($estados as $es)
                  <option 
                    value="{{ $es->id }}" 
                    @if (
                      $militar->dados->cidade != null 
                      && 
                      $es->id == $militar->dados->cidade->estado->id
                    )
                      selected 
                    @endif 
                  >
                    {{ $es->nome }}
                  </option>
                @empty
                  <option value="" disabled selected>
                    Nenhuma Estado disponível
                  </option>
                @endforelse
              </select>
            </div>

            <div class="col-sm-12 col-md-4">
              <label>Cidade:</label>
              <select 
                class="js-tipo_fato form-control fp" 
                id="cidade_atual_id" 
                name="cidade_atual_id" 
                data-placeholder="Selecione o tipo de fato."
              >
                @if($militar->dados->cidade != null)
                  <option value="" disabled selected>
                    Nenhuma cidade disponível
                  </option>
                  @foreach($cidades_atual as $cidade)
                    <option value="{{ $cidade->id }}" 
                      @if(
                        $militar->dados->cidade != null && 
                        $cidade->id == $militar->dados->cidade->id
                      )
                        selected
                      @endif
                    >
                      {{ $cidade->nome }}
                    </option>
                  @endforeach
                @else
                  <option value="" disabled selected>
                    Nenhuma cidade disponível
                  </option>
                @endif
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Fim Endereço Atual  -->

    <!-- Endereço Origem -->
    <div class="row">
      <div class="card border border-dark w-100">
        <div 
          class="card-header border-bottom border-dark" 
          style="background: #A08F63"
        >
          <h3 class="text-uppercase text-center">
            endereço de origem
          </h3>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-sm-12 col-md-8">
              <div class="form-group">
                <label>Logradouro:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="endereco_origem" 
                    value="{{ $militar->dados->endereco_origem }}"
                    required 
                  />
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-4">
              <div class="form-group">
                <label>Complemento:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="complemento_origem" 
                    value="{{ $militar->dados->complemento_origem }}"
                    required 
                  />
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-4">
              <div class="form-group">
                <label>Bairro:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="bairro_origem" 
                    value="{{ $militar->dados->bairro_origem }}"
                    required 
                  />
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-4">
              <label>Estado:</label>
              <select 
                class="js-tipo_fato form-control fp" 
                name="estado_origem_id" 
                data-placeholder="Selecione o Estado."
              >
                <option 
                  value="" 
                  @if(
                    !$militar->dados || 
                    !$militar->dados->cidadeOrigem || 
                    !$militar->dados->cidadeOrigem->estado
                  )
                    selected
                  @endif
                  disabled
                >
                  Selecione a UF...
                </option>

                @foreach($estados as $estado)
                  <option value="{{ $estado->id }}"
                    @if(
                      $militar->dados && 
                      $militar->dados->cidadeOrigem && 
                      $estado->id == $militar->dados->cidadeOrigem->estado->id
                    )
                      selected
                    @endif
                  >
                    {{ $estado->nome }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-sm-12 col-md-4">
              <label>Cidade:</label>
              <select 
                class="js-tipo_fato form-control fp" 
                name="cidade_origem_id" 
                id="cidade_origem_id"
                data-placeholder="Selecione a Cidade."
              >
                <option 
                  value="" 
                  @if(!$militar->dados || !$militar->dados->cidadeOrigem)
                    selected
                  @endif
                  disabled
                >
                  Selecione a Cidade...
                </option>
                @foreach($cidades_origem as $cidade)
                  <option value="{{ $cidade->id }}" 
                    @if(
                      $militar->dados->cidadeOrigem != null && 
                      $cidade->id == $militar->dados->cidadeOrigem->id
                    )
                      selected
                    @endif
                  >
                    {{ $cidade->nome }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Fim Endereço Origem  -->

    <!-- Contatos -->
    <div class="row">
      <div class="card border border-dark w-100">
        <div 
          class="card-header border-bottom border-dark" 
          style="background: #A08F63"
        >
          <h3 class="text-uppercase text-center">
            contatos
          </h3>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-sm-12 col-md-3">
              <div class="form-group">
                <label>Telefone (Principal):</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="telefone1" 
                    value="{{ $militar->dados->telefone1 }}"
                    required 
                  />
                </div>
              </div>
            </div>
            <div class="col-sm-12 col-md-3">
              <label>Tipo de telefone:</label>
              <select 
                class="form-control fp" 
                name="tipo_telefone1" 
                data-placeholder="Selecione o tipo de fato."
              >
                <option value="" selected disabled>
                  Selecione
                </option>
                <option 
                  value="celular"  
                  @if($militar->dados->tipo_telefone1 == 'celular') 
                    selected 
                  @endif
                >
                  Celular
                </option>
                <option 
                  value="residencial" 
                  @if($militar->dados->tipo_telefone1 == 'residencial') 
                    selected 
                  @endif
                >
                  Residencial
                </option>
                <option 
                  value="outros" 
                  @if($militar->dados->tipo_telefone1 == 'outros') 
                    selected 
                  @endif
                >
                  Outros
                </option>
              </select>
            </div>

            <div class="col-sm-12 col-md-3">
              <div class="form-group">
                <label>Telefone (2):</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="telefone2" 
                    value="{{ $militar->dados->telefone2 }}"
                    required 
                  >
                </div>
              </div>
            </div>
            <div class="col-sm-12 col-md-3">
              <label>Tipo de telefone:</label>
              <select 
                class="form-control fp" 
                name="tipo_telefone2" 
                data-placeholder="Selecione o tipo de fato."
              >
                <option value="" selected disabled>
                  Selecione
                </option>
                <option 
                  value="celular"  
                  @if($militar->dados->tipo_telefone2 == 'celular')
                    selected 
                  @endif
                >
                  Celular
                </option>
                <option 
                  value="residencial" 
                  @if($militar->dados->tipo_telefone2 == 'residencial') 
                    selected 
                  @endif
                >
                  Residencial
                </option>
                <option 
                  value="outros" 
                  @if($militar->dados->tipo_telefone2 == 'outros') 
                    selected 
                  @endif
                >
                  Outros
                </option>
              </select>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-12 col-md-3">
              <div class="form-group">
                <label>Telefone (3):</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="telefone3" 
                    value="{{ $militar->dados->telefone3 }}"
                    required 
                  />
                </div>
              </div>
            </div>
            <div class="col-sm-12 col-md-3">
              <label>Tipo de telefone:</label>
              <select 
                class="form-control fp" 
                name="tipo telefone3" 
                data-placeholder="Selecione o tipo de fato."
              />
                <option value="" selected disabled>
                  Selecione
                </option>
                <option 
                  value="celular"  
                  @if($militar->dados->tipo_telefone3 == 'celular') 
                    selected 
                  @endif
                >
                  Celular
                </option>
                <option 
                  value="residencial" 
                  @if($militar->dados->tipo_telefone3 == 'residencial') 
                    selected 
                  @endif
                >
                  Residencial
                </option>
                <option 
                  value="outros" 
                  @if($militar->dados->tipo_telefone3 == 'outros') 
                    selected 
                  @endif
                >
                  Outros
                </option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Fim Contatos  -->

    <!-- Habilidades -->
    <div class="row">
      <div class="card border border-dark w-100">
        <div 
          class="card-header border-bottom border-dark" 
          style="background: #A08F63"
        >
          <h3 class="text-uppercase text-center">
            habilidades
          </h3>
        </div>
        <div class="card-body">
          <div class="row d-flex justify-content-center">
            <div class="col-6">
              <div class="input-group">
                {{--Indentar corretamente a textarea--}}
                <textarea 
                  name="habilidades" 
                  class="fp" 
                  rows="3" 
                  cols="100%"
                >
                  {!! $militar->dados->habilidades !!}
                </textarea>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Fim Habilidades  -->
    
    <div class="row">
      <div class="col-12">
        <a 
          href="Javascript:void(0)" 
          class="btn btn-primary float-right salvar-fichaPessoal"
        >
          Salvar
        </a>
        <a 
          href="Javascript:void(0)" 
          class="btn btn-secondary float-right cancelar-fichaPessoal" 
          style="margin-right:15px"
        >
          Cancelar
        </a>
      </div>
    </div>

  </form>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
  // Para cada input com a classe .input-login
  document.querySelectorAll(".input-login").forEach(function (input) {
    if (input.value !== "") {
      input.parentElement.classList.add("animation");
    }
  });

  // Quando o input ganha foco
  document.querySelectorAll(".login-input").forEach(function (input) {
    input.addEventListener("focus", function () {
      input.parentElement.classList.add("animation", "animation-color");
    });

    // Quando o input perde o foco
    input.addEventListener("blur", function () {
      if (input.value === "") {
        input.parentElement.classList.remove("animation");
      }
      input.parentElement.classList.remove("animation-color");
    });
  });
});

</script>