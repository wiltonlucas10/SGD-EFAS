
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
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Ficha Pessoal - <small>{{$militar->user->nome}}</small></h1>
          </div>
          <div class="col-sm-6 float-right">
            @can('read-user')<a class="btn btn-primary float-right" href="{{ route('profile-id', $militar->user_id) }}">Voltar</a>@endcan
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

@stop

@section('content')

  @if( $militar->dados != null )
    <div class="tab-pane @if(Gate::denies('time-line')) active @endif" id="dados">
     <form id="form-fp" action=" {{ route('update-ficha') }} " method="POST">
       @method('POST')
       @csrf
       <input type="hidden" name="dados_id" value="{{ $militar->dados->id }}">
       <input type="hidden" name="militar_id" value="{{ $militar->id }}">
      <!-- Ficha Pessoal -->

      <div class="row">
        <!-- row -->
      <div class="card col-12">
        <div class="card-header">
          <h3>Dados pessoais</h3>
        </div>

        <div class="card-body row">

            <div class="col-sm-12 col-md-2">
              <div class="form-group">
                <label>Número PM:</label>
                <div class="input-group">
                  <input required type="number" name="nro_policia" class="form-control fp" value="{{$militar->user->nro_policia}}">
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-4">
              <div class="form-group">
                <label>Nome Completo:</label>
                <div class="input-group">
                  <input required type="text" name="nome_completo" class="form-control fp" value="{{$militar->nome_completo}}">
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-2">
              <div class="form-group">
                <label>Nome Funcional:</label>
                <div class="input-group">
                  <input required type="text" name="nome" class="form-control fp" value="{{ $militar->user->nome }}">
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-2">
              <label>Posto / Graduação:</label>
              <select class="js-tipo_fato form-control fp" name="pgrad_id"   data-placeholder="Selecione o posto / graduação.">
                <option value="" disabled selected>Selecione...</option>
                @forelse($pgrads as $p)
                 <option value="{{ $p->id }}" @if ($p->id == $militar->pgrad_id)selected @endif >{{ $p->sigla }}</option>
                @empty
                 <option value="" disabled selected>Nenhum posto ou graduação disponível</option>
                @endforelse
              </select>
            </div>

            <div class="col-sm-12 col-md-2">
              <label>Curso:</label>
              <select class="js-tipo_fato form-control fp" name="curso_id" id="curso_id"   data-placeholder="Selecione o posto / graduação.">
                <option value="" disabled selected>Selecione...</option>
                @forelse($cursos as $c)
                 <option value="{{ $c->id }}" @if ($c->id == $militar->curso_id)selected @endif >{{ $c->titulo }}</option>
                @empty
                 <option value="" disabled selected>Nenhum curso disponível</option>
                @endforelse
              </select>
            </div>

            <div class="col-sm-12 col-md-2">
              <label>Turma / Pelotão:</label>
              <select class="js-tipo_fato form-control fp" name="pelotao_id"  id="pelotao_id"   data-placeholder="Selecione o posto / graduação.">
                <option value="0" selected>Selecione...</option>
                @forelse($pelotoes as $p)
                 <option value="{{ $p->id }}" @if ($p->id == $militar->pelotao_id)selected @endif >{{ $p->titulo }}</option>
                @empty
                 <option value="" disabled selected>Nenhum pelotão disponível</option>
                @endforelse
              </select>
            </div>

            <div class="col-sm-12 col-md-4">
              <div class="form-group">
                <label>Função na Turma:</label>

                <input type="text" name="funcao_pm" class="form-control fp" value="{{ $militar->dados->funcao_pm }}">

              </div>
            </div>

            <div class="col-sm-12 col-md-3">
              <div class="form-group">
                <label>RG:</label>
                <div class="input-group">
                  <input type="text" name="rg" class="form-control fp" value="{{ $militar->dados->rg }}">
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-3">
              <div class="form-group">
                <label>CPF:</label>
                <div class="input-group">
                  <input type="text" name="cpf" class="form-control fp" value="{{ $militar->dados->cpf }}">
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-2">
              <div class="form-group">
                <label>Sexo:</label>
                <div class="input-group">
                  <select class="js-tipo_fato form-control fp" name="sexo" data-placeholder="Selecione o sexo.">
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
              <input type="text" name="naturalidade" class="form-control fp" value="{{ $militar->dados->naturalidade }}">

            </div>

            <div class="col-md-3">
                <div class="form-group">
                  <label>Data de nascimento:</label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                    </div>
                    <input name="data_nascimento" type="date" class="form-control fp" autocomplete="false" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask value="{{ $militar->dados->data_nascimento }}">
                  </div>
                </div>
              </div>

            <div class="col-sm-12 col-md-3">
                <div class="form-group">
                  <label>OPM ORIGEM (Ex: EFSD):</label>
                  <div class="input-group">
                    <input type="text" name="opm_origem" class="form-control fp" value="{{ $militar->dados->opm_origem }}">
                  </div>
                </div>
              </div>

            <div class="col-md-4">
                <label>Estado Civil:</label>
                <select class="js-tipo_fato form-control fp" name="estado_civil_id"   data-placeholder="Selecione o estado civil.">

                  <option value="" disabled selected>Selecione...</option>
                  @forelse($estadosCivis as $ec)
                   <option value="{{ $ec->id }}" @if ($ec->id == $militar->dados->estado_civil_id)selected @endif >{{ $ec->titulo }}</option>
                  @empty
                   <option value="" disabled selected>Nenhuma estado civil disponível</option>
                  @endforelse
                </select>
              </div>

              <div class="col-md-4">
                <label>Categoria CNH:</label>
                <select class="js-tipo_fato form-control fp" name="categoria_cnh"   data-placeholder="Selecione o tipo de fato.">
                   <option value="" selected disabled>Não possui CNH</option>
                   <option value="A" @if($militar->dados->categoria_cnh == 'A') selected @endif>A</option>
                   <option value="B" @if($militar->dados->categoria_cnh == 'B') selected @endif>B</option>
                   <option value="AB" @if($militar->dados->categoria_cnh == 'AB') selected @endif>AB</option>
                   <option value="C" @if($militar->dados->categoria_cnh == 'C') selected @endif>C</option>
                   <option value="AC" @if($militar->dados->categoria_cnh == 'AC') selected @endif>AC</option>
                   <option value="D" @if($militar->dados->categoria_cnh == 'D') selected @endif>D</option>
                   <option value="AD" @if($militar->dados->categoria_cnh == 'AD') selected @endif>AD</option>
                   <option value="E" @if($militar->dados->categoria_cnh == 'E') selected @endif>E</option>
                   <option value="AE" @if($militar->dados->categoria_cnh == 'AE') selected @endif>AE</option>
                   <option value="" @if($militar->dados->categoria_cnh == '') selected @endif>Não possui CNH</option>
                </select>
              </div>

              <div class="col-md-4">
                <label>Credenciado:</label>
                <select class="js-tipo_fato form-control fp" name="categoria_credenciamento"   data-placeholder="Selecione a categoria do credenciamento.">
                  <option value="" selected disable>Nenhum</option>
                  <option value="A" @if($militar->dados->categoria_credenciamento == 'A') selected @endif>A</option>
                  <option value="B" @if($militar->dados->categoria_credenciamento == 'B') selected @endif>B</option>
                  <option value="AB" @if($militar->dados->categoria_credenciamento == 'AB') selected @endif>AB</option>
                  <option value="C" @if($militar->dados->categoria_credenciamento == 'C') selected @endif>C</option>
                  <option value="AC" @if($militar->dados->categoria_credenciamento == 'AC') selected @endif>AC</option>
                  <option value="D" @if($militar->dados->categoria_credenciamento == 'D') selected @endif>D</option>
                  <option value="AD" @if($militar->dados->categoria_credenciamento == 'AD') selected @endif>AD</option>
                  <option value="E" @if($militar->dados->categoria_credenciamento == 'E') selected @endif>E</option>
                  <option value="AE" @if($militar->dados->categoria_credenciamento == 'AE') selected @endif>AE</option>
                  <option value="" @if($militar->dados->categoria_credenciamento == '') selected @endif>Não possui CNH</option>
               </select>
              </div>

              <div class="col-sm-12 col-md-4">
                <div class="form-group">
                  <label>Conjuge:</label>
                  <div class="input-group">
                    <input type="text" name="nome_conjuge" class="form-control fp" value="{{ $militar->dados->nome_conjuge }}">
                  </div>
                </div>
              </div>

              <div class="col-sm-12 col-md-4">
                <div class="form-group">
                  <label>Nome Pai:</label>
                  <div class="input-group">
                    <input type="text" name="nome_pai" class="form-control fp" value="{{ $militar->dados->nome_pai }}">
                  </div>
                </div>
              </div>

              <div class="col-sm-12 col-md-4">
                <div class="form-group">
                  <label>Nome Mãe:</label>
                  <div class="input-group">
                    <input type="text" name="nome_mae" class="form-control fp" value="{{ $militar->dados->nome_mae }}">
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <label>Escolaridade:</label>
                <select class="js-tipo_fato form-control fp" name="escolaridade_id"   data-placeholder="Selecione o tipo de fato.">

                  <option value="" disabled>Selecione...</option>
                  @forelse($escolaridades as $es)
                   <option value="{{ $es->id }}" @if ($es->id == $militar->dados->escolaridade_id)selected @endif >{{ $es->titulo }}</option>
                  @empty
                   <option value="" disabled selected>Nenhuma escolaridade disponível</option>
                  @endforelse
                </select>
              </div>

              <div class="col-sm-12 col-md-6">
                <div class="form-group">
                  <label>Curso:</label>
                  <div class="input-group">
                    <input type="text" name="formacao_academica" class="form-control fp" value="{{ $militar->dados->formacao_academica }}">
                  </div>
                </div>
              </div>
              <div>
            </div>

        </div>
      </div>
        <!-- FIM Ficha Pessoal -->

      <div class="col-12">
         <!-- Endereço Atual -->

         <div class="row">
            <div class="card col-12">
              <div class="card-header">
                <h3>Endereço Atual</h3>
              </div>
              <div class="card-body">
                <div class="row">

                  <div class="col-sm-12 col-md-8">
                    <div class="form-group">
                      <label>Logradouro:</label>
                      <div class="input-group">
                        <input type="text" name="endereco_atual" class="form-control fp" value="{{ $militar->dados->endereco_atual }}">
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                      <label>Complemento:</label>
                      <div class="input-group">
                        <input type="text" name="complemento_atual" class="form-control fp" value="{{ $militar->dados->complemento_atual }}">
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                      <label>Bairro:</label>
                      <div class="input-group">
                        <input type="text" name="bairro_atual" class="form-control fp" value="{{ $militar->dados->bairro_atual }}">
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-12 col-md-4">
                    <label>Estado:</label>
                    <select class="js-tipo_fato form-control fp" id="estado_atual_id" name="estado_atual_id"   data-placeholder="Selecione o tipo de fato.">
                      <option value="" disabled selected>Selecione...</option>
                      @forelse($estados as $es)
                       <option value="{{ $es->id }}" @if ($militar->dados->cidade != null && $es->id == $militar->dados->cidade->estado->id)selected @endif >{{ $es->nome }}</option>
                      @empty
                       <option value="" disabled selected>Nenhuma Estado disponível</option>
                      @endforelse
                    </select>
                  </div>

                  <div class="col-sm-12 col-md-4">
                    <label>Cidade:</label>
                    <select class="js-tipo_fato form-control fp" id="cidade_atual_id" name="cidade_atual_id"   data-placeholder="Selecione o tipo de fato.">
                      @if($militar->dados->cidade != null)
                       <option value="" disabled selected>Nenhuma cidade disponível</option>
                       @forelse($cidades as $c)
                         <option value="{{ $c->id }}" @if ($militar->dados->cidade != null && $c->id == $militar->dados->cidade->id)selected @endif >{{ $c->nome }}</option>
                       @empty

                       @endforelse
                      @else
                       <option value="" disabled selected>Nenhuma cidade disponível</option>
                      @endif
                    </select>
                  </div>
                </div>

              </div>
            </div>
          </div>
          
         <!-- Fim Endereço Atual  -->

         <!-- Endereço Origem -->
         <!--
         <div class="row">
           <div class="card col-12 d-none">
             <div class="card-header">
               <h3>Endereço Origem</h3>
             </div>
             <div class="card-body">
               <div class="row">

                 <div class="col-sm-12 col-md-8">
                   <div class="form-group">
                     <label>Logradouro:</label>
                     <div class="input-group">
                       <input type="text" name="endereco_origem" class="form-control fp" value="{{ $militar->dados->endereco_origem }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-4">
                   <div class="form-group">
                     <label>Complemento:</label>
                     <div class="input-group">
                       <input type="text" name="complemento_origem" class="form-control fp" value="{{ $militar->dados->complemento_origem }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-4">
                   <div class="form-group">
                     <label>Bairro:</label>
                     <div class="input-group">
                       <input type="text" name="bairro_origem" class="form-control fp" value="{{ $militar->dados->bairro_origem }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-4">
                   <label>Estado:</label>
                   <select class="js-tipo_fato form-control fp" name="estado_origem_id"   data-placeholder="Selecione o Estado.">
                     <option value="0" disabled selected>Nenhuma Estado disponível</option>
                   </select>
                 </div>

                 <div class="col-sm-12 col-md-4">
                   <label>Cidade:</label>
                   <select class="js-tipo_fato form-control fp" name="cidade_origem_id "   data-placeholder="Selecione a Cidade.">
                     <option value="0" disabled selected>Nenhuma cidade disponível</option>
                   </select>
                 </div>
               </div>

             </div>
           </div>
         </div> -->

         <!-- Fim Endereço Origem  -->

         <!-- Contatos -->
         <div class="row">
           <div class="card col-12">
             <div class="card-header">
               <h3>Contatos</h3>
             </div>
             <div class="card-body">
               <div class="row">
                 <div class="col-sm-12 col-md-3">
                   <div class="form-group">
                     <label>Telefone (Principal):</label>
                     <div class="input-group">
                       <input type="text" name="telefone1" class="form-control fp" value="{{ $militar->dados->telefone1 }}">
                     </div>
                   </div>
                 </div>
                 <div class="col-sm-12 col-md-3">
                   <label>Tipo de telefone:</label>
                   <select class="form-control fp" name="tipo_telefone1"   data-placeholder="Selecione o tipo de fato.">
                     <option value="" selected disabled>Selecione</option>
                     <option value="celular"  @if($militar->dados->tipo_telefone1 == 'celular') selected @endif>Celular</option>
                     <option value="residencial" @if($militar->dados->tipo_telefone1 == 'residencial') selected @endif>Residencial</option>
                     <option value="outros" @if($militar->dados->tipo_telefone1 == 'outros') selected @endif>Outros</option>
                   </select>
                 </div>

                 <div class="col-sm-12 col-md-3">
                   <div class="form-group">
                     <label>Telefone (2):</label>
                     <div class="input-group">
                       <input type="text" name="telefone2" class="form-control fp" value="{{ $militar->dados->telefone2 }}">
                     </div>
                   </div>
                 </div>
                 <div class="col-sm-12 col-md-3">
                   <label>Tipo de telefone:</label>
                   <select class="form-control fp" name="tipo_telefone2"   data-placeholder="Selecione o tipo de fato.">
                     <option value="" selected disabled>Selecione</option>
                     <option value="celular"  @if($militar->dados->tipo_telefone2 == 'celular') selected @endif>Celular</option>
                     <option value="residencial" @if($militar->dados->tipo_telefone2 == 'residencial') selected @endif>Residencial</option>
                     <option value="outros" @if($militar->dados->tipo_telefone2 == 'outros') selected @endif>Outros</option>
                   </select>
                 </div>
               </div>

               <div class="row">
                 <div class="col-sm-12 col-md-3">
                   <div class="form-group">
                     <label>Telefone (3):</label>
                     <div class="input-group">
                       <input type="text" name="telefone3" class="form-control fp" value="{{ $militar->dados->telefone3 }}">
                     </div>
                   </div>
                 </div>
                 <div class="col-sm-12 col-md-3">
                   <label>Tipo de telefone:</label>
                   <select class="form-control fp" name="tipo telefone3"   data-placeholder="Selecione o tipo de fato.">
                     <option value="" selected disabled>Selecione</option>
                     <option value="celular"  @if($militar->dados->tipo_telefone3 == 'celular') selected @endif>Celular</option>
                     <option value="residencial" @if($militar->dados->tipo_telefone3 == 'residencial') selected @endif>Residencial</option>
                     <option value="outros" @if($militar->dados->tipo_telefone3 == 'outros') selected @endif>Outros</option>
                   </select>
                 </div>
               </div>

             </div>
           </div>
         </div>
         <!-- Fim Contatos  -->

         <!-- Habilidades -->
         <div class="row">
           <div class="card col-12">
             <div class="card-header">
               <h3>Habilidades</h3>
             </div>
             <div class="card-body">
               <div class="row">

                 <div class="col-sm-12 col-md-12">
                     <div class="input-group">
                       <textarea name="habilidades" class="fp" maxlength="250" rows="3" cols="100%">{!! $militar->dados->habilidades !!}</textarea>
                     </div>
                 </div>

               </div>

             </div>
           </div>
         </div>
         <!-- Fim Habilidades  -->

         <!-- Veiculos -->
         <div class="row">
           <div class="card col-12">
             <div class="card-header">
               <h3>Veiculos</h3>
             </div>
             <div class="card-body">
               <div class="row">

                 <div class="col-sm-12 col-md-2">
                   <div class="form-group">
                     <label>Marca:</label>
                     <div class="input-group">
                       <input type="text" name="marca_veiculo1" class="form-control fp" value="{{ $militar->dados->marca_veiculo1 }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-2">
                   <div class="form-group">
                     <label>Cor:</label>
                     <div class="input-group">
                       <input type="text" name="cor_veiculo1" class="form-control fp" value="{{ $militar->dados->cor_veiculo1 }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-5">
                   <div class="form-group">
                     <label>Modelo:</label>
                     <div class="input-group">
                       <input type="text" name="modelo_veiculo1" class="form-control fp" value="{{ $militar->dados->modelo_veiculo1 }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-3">
                   <div class="form-group">
                     <label>Placa:</label>
                     <div class="input-group">
                       <input type="text" name="placa_veiculo1" class="form-control fp" value="{{ $militar->dados->placa_veiculo1 }}">
                     </div>
                   </div>
                 </div>

               </div>

               <div class="row">

                 <div class="col-sm-12 col-md-2">
                   <div class="form-group">
                     <label>Marca:</label>
                     <div class="input-group">
                       <input type="text" name="marca_veiculo2" class="form-control fp" value="{{ $militar->dados->marca_veiculo2 }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-2">
                   <div class="form-group">
                     <label>Cor:</label>
                     <div class="input-group">
                       <input type="text" name="cor_veiculo2" class="form-control fp" value="{{ $militar->dados->cor_veiculo2 }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-5">
                   <div class="form-group">
                     <label>Modelo:</label>
                     <div class="input-group">
                       <input type="text" name="modelo_veiculo2" class="form-control fp" value="{{ $militar->dados->modelo_veiculo2 }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-3">
                   <div class="form-group">
                     <label>Placa:</label>
                     <div class="input-group">
                       <input type="text" name="placa_veiculo2" class="form-control fp" value="{{ $militar->dados->placa_veiculo2 }}">
                     </div>
                   </div>
                 </div>

               </div>

             </div>
           </div>
         </div>
         <!-- Fim Veiculos  -->

         <!-- Armamento -->
         <div class="row">
           <div class="card col-12">
             <div class="card-header">
               <h3>Armamento</h3>
             </div>
             <div class="card-body">

               <div class="row">

                 <div class="col-sm-12 col-md-2">
                   <div class="form-group">
                     <label>Marca:</label>
                     <div class="input-group">
                       <input type="text" name="marca_armamento1" class="form-control fp" value="{{ $militar->dados->marca_armamento1 }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-3">
                   <div class="form-group">
                     <label>Modelo:</label>
                     <div class="input-group">
                       <input type="text" name="modelo_armamento1" class="form-control fp" value="{{ $militar->dados->modelo_armamento1 }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-3">
                   <div class="form-group">
                     <label>N° Série:</label>
                     <div class="input-group">
                       <input type="text" name="serial_armamento1" class="form-control fp" value="{{ $militar->dados->serial_armamento1 }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-4">
                   <div class="form-group">
                     <label>CRAF:</label>
                     <div class="input-group">
                       <input type="text" name="craf_armamento1" class="form-control fp" value="{{ $militar->dados->craf_armamento1 }}">
                     </div>
                   </div>
                 </div>


               </div>

               <div class="row">

                 <div class="col-sm-12 col-md-2">
                   <div class="form-group">
                     <label>Marca:</label>
                     <div class="input-group">
                       <input type="text" name="marca_armamento2" class="form-control fp" value="{{ $militar->dados->marca_armamento2 }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-3">
                   <div class="form-group">
                     <label>Modelo:</label>
                     <div class="input-group">
                       <input type="text" name="modelo_armamento2" class="form-control fp" value="{{ $militar->dados->modelo_armamento2 }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-3">
                   <div class="form-group">
                     <label>N° Série:</label>
                     <div class="input-group">
                       <input type="text" name="serial_armamento2" class="form-control fp" value="{{ $militar->dados->serial_armamento2 }}">
                     </div>
                   </div>
                 </div>

                 <div class="col-sm-12 col-md-4">
                   <div class="form-group">
                     <label>CRAF:</label>
                     <div class="input-group">
                       <input type="text" name="craf_armamento2" class="form-control fp" value="{{ $militar->dados->craf_armamento2 }}">
                     </div>
                   </div>
                 </div>

               </div>

             </div>
           </div>
         </div>

         <!-- Fim Armamento  -->
         <input type="submit" class="btn btn-primary col-sm-12" value="Salvar">
       </div>
   </form>
   <div class="row">
    <div class="col-sm-12">
      &nbsp;
    </div>
   </div>
    <!-- /.tab-pane  dados-->


  @endif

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
