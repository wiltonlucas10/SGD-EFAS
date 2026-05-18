
@extends('sgd-page')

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

  <br>
  <div class="d-flex justify-content-between">
    <div>
      <a href="{{ route('profile-id', $militar->user_id) }}" >
        @can('read-user')
          <button 
            class="btn btn-primary font-weight-bold" 
          >
            <i class="fa fa-arrow-left mr-2"></i> Voltar
          </button>
        @endcan
      </a>  
    </div>
    
  </div>

@stop

@section('content')
  <div class="card">
    <div class="card-header bg-titulo">
      <h3 class="text-center text-uppercase">
        Editadar - Dados Pessoais
      </h3>
    </div>
    <div class="card-body">
      @if( $militar->dados != null )
        <div 
          class="tab-pane @if(Gate::denies('time-line')) active @endif" 
          id="dados"
        >
          <form 
            id="form-fp" 
            action="{{ route('update-ficha') }}" 
            method="POST"
          >
            @method('POST')
            @csrf
            <input 
              type="hidden" 
              name="dados_id" 
              value="{{ $militar->dados->id }}"
            />
            <input type="hidden" name="militar_id" value="{{ $militar->id }}">
            
            <!-- Ficha Pessoal -->
            <div class="row">
              <div class="card border border-dark w-100">
                <div 
                  class="card-header border-bottom border-dark" 
                  style="background: #A08F63"
                >
                  <h3 class="text-uppercase text-center">
                    ficha pessoal - {{$militar->user->nome}}
                  </h3>
                </div>

                <div class="card-body row">
                  <div class="col-sm-12 col-md-2">
                    <div class="form-group">
                      <label>Número PM:</label>
                      <div class="input-group">
                        <input 
                          type="number"
                          class="form-control fp" 
                          name="nro_policia" 
                          value="{{$militar->user->nro_policia}}"
                          required 
                        />
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                      <label>Nome Completo:</label>
                      <div class="input-group">
                        <input 
                          type="text"
                          class="form-control fp" 
                          name="nome_completo" 
                          value="{{$militar->nome_completo}}"
                          required 
                        />
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-12 col-md-2">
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
                    <label>Posto / Graduação:</label>
                    <select 
                      class="js-tipo_fato form-control fp" 
                      name="pgrad_id"   
                      data-placeholder="Selecione o posto / graduação."
                    >
                      <option value="" disabled selected>Selecione...</option>
                      @forelse($pgrads as $p)
                        <option 
                          value="{{ $p->id }}" 
                          @if($p->id == $militar->pgrad_id)
                            selected 
                          @endif 
                        >
                          {{ $p->sigla }}
                        </option>
                        @empty
                          <option value="" disabled selected>
                            Nenhum posto ou graduação disponível
                          </option>
                      @endforelse
                    </select>
                  </div>

                  <div class="col-sm-12 col-md-2">
                    <label>Curso:</label>
                    <select 
                      class="js-tipo_fato form-control fp" 
                      name="curso_id" id="curso_id"   
                      data-placeholder="Selecione o posto / graduação."
                    >
                      <option value="" disabled selected>Selecione...</option>
                      @forelse($cursos as $c)
                        <option 
                          value="{{ $c->id }}" 
                          @if($c->id == $militar->curso_id)
                            selected 
                          @endif 
                        >
                          {{ $c->titulo }}
                        </option>
                        @empty
                          <option value="" disabled selected>
                            Nenhum curso disponível
                          </option>
                      @endforelse
                    </select>
                  </div>

                  <div class="col-sm-12 col-md-2">
                    <label>Turma / Pelotão:</label>
                    <select 
                      id="pelotao_id"   
                      class="js-tipo_fato form-control fp" 
                      name="pelotao_id"  
                      data-placeholder="Selecione o posto / graduação."
                    >
                      <option value="0" selected>Selecione...</option>
                      @forelse($pelotoes as $p)
                        <option 
                          value="{{ $p->id }}" 
                          @if($p->id == $militar->pelotao_id)
                            selected 
                          @endif 
                        >
                          {{ $p->titulo }}
                        </option>
                        @empty
                          <option value="" disabled selected>
                            Nenhum pelotão disponível
                          </option>
                      @endforelse
                    </select>
                  </div>

                  <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                      <label>Função na Turma:</label>
                      <input 
                        type="text" 
                        class="form-control fp" 
                        name="funcao_pm" 
                        value="{{ $militar->dados->funcao_pm }}"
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
                        />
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
                            <option value="m" selected>Masculino</option>
                            <option value="f" >Feminino</option>
                          @else
                            <option value="m" >Masculino</option>
                            <option value="f" selected>Feminino</option>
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
                          data-mask 
                          value="{{ $militar->dados->data_nascimento }}"
                        />
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-12 col-md-3">
                    <div class="form-group">
                      <label>OPM ORIGEM (Ex: EFAS):</label>
                      <div class="input-group">
                        <input 
                          type="text" 
                          class="form-control fp" 
                          name="opm_origem" 
                          value="{{ $militar->dados->opm_origem }}"
                        />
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
                      <option value="" disabled selected>Selecione...</option>
                      @forelse($estadosCivis as $ec)
                        <option 
                          value="{{ $ec->id }}" 
                          @if($ec->id == $militar->dados->estado_civil_id)
                            selected 
                          @endif 
                        >
                          {{ $ec->titulo }}
                        </option>
                      @empty
                        <option value="" disabled selected>Nenhuma estado civil disponível</option>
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
                      <option value="" selected disabled>Não possui CNH</option>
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
                      <option value="" selected disable>Nenhum</option>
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
                        >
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

                      <option value="" disabled>Selecione...</option>
                      @forelse($escolaridades as $es)
                        <option 
                          value="{{ $es->id }}" 
                          @if($es->id == $militar->dados->escolaridade_id)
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
                          value="{{ $militar->dados->formacao_academica }}"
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
                  <h3 class="text-center text-uppercase">
                    Endereço Atual
                  </h3>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-3">
                      <div class="form-group">
                        <label>Logradouro:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="endereco_atual" 
                            value="{{ $militar->dados->endereco_atual }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-2">
                      <div class="form-group">
                        <label>Complemento:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="complemento_atual" 
                            value="{{ $militar->dados->complemento_atual }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-3">
                      <div class="form-group">
                        <label>Bairro:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="bairro_atual" 
                            value="{{ $militar->dados->bairro_atual }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-2">
                      <label>Estado:</label>
                      <select 
                        id="estado_atual_id" 
                        class="js-tipo_fato form-control fp" 
                        name="estado_atual_id"   
                        data-placeholder="Selecione o tipo de fato."
                      >
                        <option value="" disabled selected>
                          Selecione...
                        </option>
                        @forelse($estados as $es)
                          <option 
                            value="{{ $es->id }}" 
                            @if(
                              $militar->dados->cidade != null && 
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
                    <div class="col-2">
                      <label>Cidade:</label>
                      <select 
                        id="cidade_atual_id" 
                        class="js-tipo_fato form-control fp" 
                        name="cidade_atual_id"   
                        data-placeholder="Selecione o tipo de fato."
                      >
                        @if($militar->dados->cidade != null)
                          <option value="" disabled selected>
                            Nenhuma cidade disponível
                          </option>
                          @foreach($cidades_atual as $c)
                            <option value="{{ $c->id }}" 
                              @if(
                                $militar->dados->cidade != null && 
                                $c->id == $militar->dados->cidade->id
                              ) 
                                selected 
                              @endif
                            >
                              {{ $c->nome }}
                            </option>
                          @endforeach
                        @endif
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Fim Endereço Atual  -->

              <!-- Endereço Origem -->
              <div class="card border border-dark w-100">
                <div 
                  class="card-header border-bottom border-dark" 
                  style="background: #A08F63"
                >
                  <h3 class="text-center text-uppercase">
                    endereço de origem
                  </h3>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-3">
                      <div class="form-group">
                        <label>Logradouro:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="endereco_origem" 
                            value="{{ $militar->dados->endereco_origem }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-2">
                      <div class="form-group">
                        <label>Complemento:</label>
                        <div class="input-group">
                          <input 
                            type="text"
                            class="form-control fp" 
                            name="complemento_origem" 
                            value="{{ $militar->dados->complemento_origem }}"
                          >
                        </div>
                      </div>
                    </div>
                    <div class="col-3">
                      <div class="form-group">
                        <label>Bairro:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            name="bairro_origem" 
                            class="form-control fp" 
                            value="{{ $militar->dados->bairro_origem }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-2">
                      <label>Estado:</label>
                      <select 
                        id="estado_origem_id"
                        class="form-control" 
                        name="estado_origem_id" 
                      >
                        <option value="" disabled>Selecione...</option>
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
                    <div class="col-2">
                      <label>Cidade:</label>
                      <select 
                        class="form-control" 
                        name="cidade_origem_id"
                        id="cidade_origem_id"
                      >
                        <option value="" disabled>Selecione...</option>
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
              <!-- Fim Endereço Origem  -->

              <!-- Contatos -->
              <div class="card border border-dark w-100">
                <div 
                  class="card-header border-bottom border-dark" 
                  style="background: #A08F63"
                >
                  <h3 class="text-center text-uppercase">Contatos</h3>
                </div>
                <div class="card-body">
                  <div class="row d-flex">
                    <div class="col d-flex flex-row justify-content-center">
                      <div class="form-group mr-4">
                        <label>Telefone (Principal):</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="telefone1" 
                            value="{{ $militar->dados->telefone1 }}"
                          />
                        </div>
                      </div>
                      <div class="form-group">
                        <label>Tipo de telefone:</label>
                        <select 
                          class="form-control fp" 
                          name="tipo_telefone1"   
                          data-placeholder="Selecione o tipo de fato."
                        >
                          <option value="" selected disabled>Selecione</option>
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
                    </div>
                    
                    <div class="col d-flex flex-row justify-content-center">
                      <div class="form-group mr-4">
                        <label>Telefone (2):</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="telefone2" 
                            value="{{ $militar->dados->telefone2 }}"
                          />
                        </div>
                      </div>
                      <div class="form-group">
                        <label>Tipo de telefone:</label>
                        <select 
                          class="form-control fp" 
                          name="tipo_telefone2"   
                          data-placeholder="Selecione o tipo de fato."
                        >
                          <option value="" selected disabled>Selecione</option>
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

                    <div class="col d-flex flex-row justify-content-center">
                      <div class="form-group mr-4">
                        <label>Telefone (3):</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="telefone3" 
                            value="{{ $militar->dados->telefone3 }}"
                          />
                        </div>
                      </div>
                      <div class="form-group">
                        <label>Tipo de telefone:</label>
                        <select 
                          class="form-control fp" 
                          name="tipo telefone3"   
                          data-placeholder="Selecione o tipo de fato."
                        >
                          <option value="" selected disabled>Selecione</option>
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
              <div class="card border border-dark w-100">
                <div 
                  class="card-header border-bottom border-dark" 
                  style="background: #A08F63"
                >
                  <h3 class="text-center text-uppercase">Habilidades</h3>
                </div>
                <div class="card-body">
                  <div class="row d-flex justify-content-center">
                    <div class="col-6">
                      <div class="input-group">
                        <textarea 
                          class="fp w-100" 
                          name="habilidades" 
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
              <!-- Fim Habilidades  -->

              <!-- Veiculos -->
              <div class="card border border-dark w-100">
                <div 
                  class="card-header border-bottom border-dark" 
                  style="background: #A08F63"
                >
                  <h3 class="text-center text-uppercase">Veículos</h3>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-sm-12 col-md-2">
                      <div class="form-group">
                        <label>Marca:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="marca_veiculo1" 
                            value="{{ $militar->dados->marca_veiculo1 }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12 col-md-2">
                      <div class="form-group">
                        <label>Cor:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="cor_veiculo1" 
                            value="{{ $militar->dados->cor_veiculo1 }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12 col-md-5">
                      <div class="form-group">
                        <label>Modelo:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="modelo_veiculo1" 
                            value="{{ $militar->dados->modelo_veiculo1 }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12 col-md-3">
                      <div class="form-group">
                        <label>Placa:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="placa_veiculo1" 
                            value="{{ $militar->dados->placa_veiculo1 }}"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-sm-12 col-md-2">
                      <div class="form-group">
                        <label>Marca:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="marca_veiculo2" 
                            value="{{ $militar->dados->marca_veiculo2 }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12 col-md-2">
                      <div class="form-group">
                        <label>Cor:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="cor_veiculo2" 
                            value="{{ $militar->dados->cor_veiculo2 }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12 col-md-5">
                      <div class="form-group">
                        <label>Modelo:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="modelo_veiculo2" 
                            value="{{ $militar->dados->modelo_veiculo2 }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12 col-md-3">
                      <div class="form-group">
                        <label>Placa:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="placa_veiculo2" 
                            value="{{ $militar->dados->placa_veiculo2 }}"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Fim Veiculos  -->

              <!-- Armamento -->
              <div class="card border border-dark w-100">
                <div 
                  class="card-header border-bottom border-dark" 
                  style="background: #A08F63"
                >
                  <h3 class="text-center text-uppercase">Armamento</h3>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-sm-12 col-md-2">
                      <div class="form-group">
                        <label>Marca:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="marca_armamento1" 
                            value="{{ $militar->dados->marca_armamento1 }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12 col-md-3">
                      <div class="form-group">
                        <label>Modelo:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="modelo_armamento1" 
                            value="{{ $militar->dados->modelo_armamento1 }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12 col-md-3">
                      <div class="form-group">
                        <label>N° Série:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="serial_armamento1" 
                            value="{{ $militar->dados->serial_armamento1 }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12 col-md-4">
                      <div class="form-group">
                        <label>CRAF:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="craf_armamento1" 
                            value="{{ $militar->dados->craf_armamento1 }}"
                          />
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-sm-12 col-md-2">
                      <div class="form-group">
                        <label>Marca:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="marca_armamento2" 
                            value="{{ $militar->dados->marca_armamento2 }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12 col-md-3">
                      <div class="form-group">
                        <label>Modelo:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="modelo_armamento2" 
                            value="{{ $militar->dados->modelo_armamento2 }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12 col-md-3">
                      <div class="form-group">
                        <label>N° Série:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="serial_armamento2" 
                            value="{{ $militar->dados->serial_armamento2 }}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12 col-md-4">
                      <div class="form-group">
                        <label>CRAF:</label>
                        <div class="input-group">
                          <input 
                            type="text" 
                            class="form-control fp" 
                            name="craf_armamento2" 
                            value="{{ $militar->dados->craf_armamento2 }}"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Fim Armamento  -->
            </div>
            <div class="row d-flex justify-content-center">
              <input type="submit" class="btn btn-salvar col-2" value="Salvar">
            </div>
          </form>
        </div>
      @endif
    </div>
  </div>
@stop

@section('js')
<script type="text/javascript">

  $(document).ready(function() {
    $('.js-roles').select2();

    $('#estado_atual_id').on('change', function(){
      $.post('{{ route("json-cidades") }}', {
          "_token": "{{ csrf_token() }}",
        'estado_id': $("#estado_atual_id option:selected").val()
      }, function(retorno){
        var json = JSON.parse(retorno);
        var select = "";
          $(json).each(function(item, key){
            console.log(key);
            select += "<option value=\""+key.id+"\">"+key.nome+"</option>";
          });
          select += "<option value=\"0\">Selecione a cidade...</option>";
          $('#cidade_atual_id').html(select);
      }, 'html');
    });

    $('#estado_origem_id').on('change', function(){
      $.post('{{ route("json-cidades") }}', {
          "_token": "{{ csrf_token() }}",
        'estado_id': $("#estado_origem_id option:selected").val()
      }, function(retorno){
        var json = JSON.parse(retorno);
        var select = "";
          $(json).each(function(item, key){
            console.log(key);
            select += "<option value=\""+key.id+"\">"+key.nome+"</option>";
          });
          select += "<option value=\"0\">Selecione a cidade...</option>";
          $('#cidade_origem_id').html(select);
      }, 'html');
    });

    $('#curso_id').on('change', function(){
      $.post('{{ route("json-pelotoes") }}', {
          "_token": "{{ csrf_token() }}",
        'curso_id': $("#curso_id option:selected").val()
      }, function(retorno){
        var json = JSON.parse(retorno);
        var select = "";
          $(json).each(function(item, key){
            console.log(key);
            select += "<option value=\""+key.id+"\">"+key.titulo+"</option>";
          });
          select += "<option value=\"0\" selected>Selecione o pelotão...</option>";
          $('#pelotao_id').html(select);
      }, 'html');
    });

  });
</script>
@stop
