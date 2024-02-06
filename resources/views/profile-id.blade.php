
@extends('sgd-page')
@section('title', 'SGD')

@section('content_header')
@stop

@section('content2')

@if($notification != null)
  @include('notification.message')
@endif

<!-- Content Wrapper. Contains page content -->
 <div class="content">
   <!-- Content Header (Page header) -->
   <section class="content-header">

     @can('painel-controlador-sgd')
       @include('elements.painel-controlador-sgd')
     @endcan


     <div class="container-fluid">
       <div class="row mb-2">
         <div class="col-sm-6">
           <h1>Dados do Militar</h1>
         </div>
         <div class="col-sm-6 float-right">
           @can('read-user')<a class="btn btn-primary float-right" href="{{ URL::previous() }}">Voltar</a>@endcan
         </div>
       </div>
     </div><!-- /.container-fluid -->
   </section>

   <!-- Main content -->
   <section class="content">
     <div class="container-fluid">
       <div class="row">
         <div class="col-md-3">

           <!-- Profile Image -->
           <div class="card " @if($user->militar->pelotao != null && $user->militar->pelotao->ca != null)style="border-top: 3px solid {{$user->militar->pelotao->ca->color!=null?$user->militar->pelotao->ca->color:'#CCC'}}"@endif>
             <div class="card-body box-profile">


                @if($user->getAdpePublicada() != null)
                 <div class="ribbon-wrapper">
                   <div class="ribbon
                          {{ $user->getAdpePublicada()->getColor() }}
                   ">
                     {{ $user->getAdpePublicada()->nota() }}
                   </div>
                 </div>
                 @endif
               <div class="text-center">
                 <form action="{{URL::to('upload/photo')}}" class="form-horizontal" method="POST" role="form" enctype="multipart/form-data">
                   <img class="profile-user-img img-fluid img-circle"
                      id="foto"
                      src="{{ $user->militar->getUrlFoto() }}"
                      alt="User profile picture">
                    <input type="file" name="foto" id="nova-foto">
                    <br><a id="btn-nova-foto" class="text-center btn btn-primary btn-sm" style="margin-top:5px; padding:0px 2px 0px 2px" href="#">Alterar foto <i class="fas fa-edit"></i></a>
                 </form>
               </div>

               <h6 class="text-center" style="margin-top:7px">{{ $user->militar->pgrad->sigla }} {{ $user->nome }}</h6>

               <h6 class="text-muted text-center" style="margin-top:4px">N° PM {{ $user->nro_policia }}</h6>

               @can('super-user')
                 <a href="{{route('login-militar', $user->militar->id)}}" class="btn btn-default text-center center bg-warning" style="width:100%">Logar como este usuário</a>
               @endcan


               <ul class="list-group list-group-unbordered mb-3">
                 @if($user->roles->contains('id', 1))
                   <li class="list-group-item">
                     <b>Positivas</b> <a class="float-right">{{ $user->militar->countPositivos() }}</a>
                   </li>
                   <li class="list-group-item">
                     <b>Negativas</b> <a class="float-right">{{ $user->militar->countNegativos() }}</a>
                   </li>
                   @can('read-user')
                   <li class="list-group-item">
                     <b>Neutro</b> <a class="float-right">{{ $user->militar->countNeutros() }}</a>
                   </li>
                   <li class="list-group-item">
                     <b>Último acesso</b> <a class="float-right">{{ \Carbon\Carbon::parse($user->last_login)->format('d/m/Y H:i:s') }}</a>
                   </li>
                   @endcan
                 @endif
               </ul>
               <p class="text-muted text-center" ><strong>{{ $user->militar->pelotao != null?$user->militar->pelotao->titulo:'' }}</strong></p>

             </div>
             <!-- /.card-body -->
           </div>
           <!-- /.card -->

           <!-- About Me Box -->

           <!-- <div class="card card-primary">
             <div class="card-header">
               <h3 class="card-title">Sobre o Militar</h3>
             </div>
             <div class="card-body">
               <strong><i class="fas fa-book mr-1"></i> Formação</strong>

               <p class="text-muted">
                 {{$user->formacao}}
               </p>

               <hr>

               <strong><i class="fas fa-map-marker-alt mr-1"></i> Location</strong>

               <p class="text-muted">
                   {{$user->endereco}}
               </p>

               <hr>

               <strong><i class="fas fa-pencil-alt mr-1"></i> Habilidades</strong>

               <p class="text-muted">
                 <span class="tag tag-danger">UI Design</span>
                 <span class="tag tag-success">Coding</span>
                 <span class="tag tag-info">Javascript</span>
                 <span class="tag tag-warning">PHP</span>
                 <span class="tag tag-primary">Node.js</span>
               </p>

               <hr>

               <strong><i class="far fa-file-alt mr-1"></i> Notes</strong>

               <p class="text-muted"></p>
             </div>
           </div> -->

           <!-- /.card -->
         </div>
         <!-- /.col -->

         <div class="col-md-9">
           <div class="card" @if($user->militar->pelotao != null && $user->militar->pelotao->ca != null)style="border-top: 3px solid {{$user->militar->pelotao->ca->color!=null?$user->militar->pelotao->ca->color:'#CCC'}}"@endif>
             <div class="card-header p-2">
               <ul class="nav nav-pills">
                 <li class="nav-item"><a class="nav-link @if(Gate::denies('time-line')) active @endif" href="#dados" data-toggle="tab">Ficha Pessoal</a></li>
                 <li class="nav-item"><a class="nav-link " href="#armamento" data-toggle="tab">Armamentos</a></li>
                 <li class="nav-item"><a class="nav-link " href="#veiculos" data-toggle="tab">Veiculos</a></li>
                 <li class="nav-item"><a class="nav-link @if(Gate::allows('time-line')) active @endif" href="#timeline" data-toggle="tab">Anotações</a></li>

                 @can('edit-user')<li class="nav-item"><a class="nav-link" href="#settings" data-toggle="tab">Turmas</a></li>@endcan
                 @can('read-viagens')<li class="nav-item"><a class="nav-link " href="#viagens" data-toggle="tab">Viagens</a></li>@endcan

                 @can('aproveitamento-discente')
                  <li class="nav-item"><a class="nav-link " href="#aproveitamento" data-toggle="tab">Aproveitamento</a></li>
                 @endcan
                 <li class="nav-item"><a class="nav-link " href="#permissions" data-toggle="tab">Permissões</a></li>

               </ul>
             </div><!-- /.card-header -->
             <div class="card-body">
               <div class="tab-content">

                 @if( $militar->dados != null )
                   @csrf
                   <div class="tab-pane @if(Gate::denies('time-line')) active @endif" id="dados">
                    <form id="form-fp" action=" {{ route('update-ficha-pessoal') }} " method="POST">
                      @method('POST')
                      @csrf
                      <input type="hidden" name="dados_id" value="{{ $militar->dados->id }}">
                     <!-- Ficha Pessoal -->
                     <div class="row">
                       <div class="col-12">
                         @can('militar-manager')
                          <a href="{{ route('editar-militar', $militar->id )}}" class="btn btn-default float-right" style="margin-bottom:10px" data-toggle="tooltip" data-placement="top" title="Editar dados"> Editar dados <i class="fas fa-edit"></i></a>
                         @else
                          <a href="Javascript:void(0)" class="btn btn-default float-right editar-fichaPessoal" style="margin-bottom:10px" data-toggle="tooltip" data-placement="top" title="Editar dados"> Editar dados <i class="fas fa-edit"></i></a>
                         @endcan
                       </div>
                     </div>
                     <div class="row">
                       <!-- row -->


                       <div class="col-sm-12 col-md-5">
                         <div class="form-group">
                           <label>Nome Completo:</label>
                           <div class="input-group">
                             <input required type="text" name="nome_completo" class="form-control fp" value="{{$militar->nome_completo}}">
                           </div>
                         </div>
                       </div>

                       <div class="col-sm-12 col-md-3">
                         <div class="form-group">
                           <label>Nome Funcional:</label>
                           <div class="input-group">
                             <input required type="text" name="nome" class="form-control fp" value="{{ $militar->user->nome }}">
                           </div>
                         </div>
                       </div>

                       <div class="col-sm-12 col-md-2">
                         <div class="form-group">
                           <label>Posto / Graduação:</label>
                           <div class="input-group">
                             <input required type="text" name="pgrad" class="form-control" disabled value="{{ $militar->pgrad->graduacao }}">
                           </div>
                         </div>
                       </div>

                       <div class="col-sm-12 col-md-2">
                         <div class="form-group">
                           <label>Curso:</label>
                           <div class="input-group">
                             <input required type="text" name="curso" class="form-control" disabled value="{{ $militar->curso!=null?$militar->curso->titulo:'' }}">
                           </div>
                         </div>
                       </div>

                       <div class="col-sm-12 col-md-2">
                         <div class="form-group">
                           <label>Turma:</label>
                           <div class="input-group">
                             <input required type="text" name="pelotao" class="form-control" disabled value="{{ $militar->pelotao->titulo }}">
                           </div>
                         </div>
                       </div>

                       <div class="col-sm-12 col-md-4">
                         <div class="form-group">
                           <label>Função na Turma:</label>

                           <input required type="text" name="funcao_pm" class="form-control fp" value="{{ $militar->dados->funcao_pm }}">

                         </div>
                       </div>

                       <div class="col-sm-12 col-md-3">
                         <div class="form-group">
                           <label>RG:</label>
                           <div class="input-group">
                             <input required type="text" name="rg" class="form-control fp" value="{{ $militar->dados->rg }}">
                           </div>
                         </div>
                       </div>

                       <div class="col-sm-12 col-md-3">
                         <div class="form-group">
                           <label>CPF:</label>
                           <div class="input-group">
                             <input required type="text" name="cpf" class="form-control fp" value="{{ $militar->dados->cpf }}">
                           </div>
                         </div>
                       </div>


                       <div class="col-sm-12 col-md-2">
                         <div class="form-group">
                           <label>Sexo:</label>
                           <div class="input-group">

                             <select class="js-tipo_fato form-control fp" name="sexo"   data-placeholder="Selecione o sexo.">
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
                         <input required type="text" name="naturalidade" class="form-control fp" value="{{ $militar->dados->naturalidade }}">

                       </div>

                         <div class="col-md-3">
                           <div class="form-group">
                             <label>Data de nascimento:</label>
                             <div class="input-group">
                               <div class="input-group-prepend">
                                 <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                               </div>
                               <input required name="data_nascimento" type="date" class="form-control fp" autocomplete="false" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask value="{{ $militar->dados->data_nascimento }}">
                             </div>
                           </div>
                         </div>



                         <div class="col-sm-12 col-md-3">
                           <div class="form-group">
                             <label>OPM ORIGEM:</label>
                             <div class="input-group">
                               <input required type="text" name="opm_origem" class="form-control fp" value="{{ $militar->dados->opm_origem }}">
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
                              <!-- <option value="A" >Nenhum</option>
                              <option value="A" >A</option>
                              <option value="B" >B</option>
                              <option value="AB" >AB</option>
                              <option value="C" >C</option>
                              <option value="AC" >AC</option>
                              <option value="D" >D</option>
                              <option value="AD" >AD</option>
                              <option value="E" >E</option>
                              <option value="AE" >AE</option> -->
                           </select>
                         </div>

                         <div class="col-sm-12 col-md-4">
                           <div class="form-group">
                             <label>Conjuge:</label>
                             <div class="input-group">
                               <input required type="text" name="nome_conjuge" class="form-control fp" value="{{ $militar->dados->nome_conjuge }}">
                             </div>
                           </div>
                         </div>

                         <div class="col-sm-12 col-md-4">
                           <div class="form-group">
                             <label>Nome Pai:</label>
                             <div class="input-group">
                               <input required type="text" name="nome_pai" class="form-control fp" value="{{ $militar->dados->nome_pai }}">
                             </div>
                           </div>
                         </div>

                         <div class="col-sm-12 col-md-4">
                           <div class="form-group">
                             <label>Nome Mãe:</label>
                             <div class="input-group">
                               <input required type="text" name="nome_mae" class="form-control fp" value="{{ $militar->dados->nome_mae }}">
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
                               <input required type="text" name="formacao_academica" class="form-control fp" value="{{ $militar->dados->formacao_academica }}">
                             </div>
                           </div>
                         </div>

                       <!-- .row -->
                     </div>
                     <!-- FIM Ficha Pessoal -->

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
                                   <input required type="text" name="endereco_atual" class="form-control fp" value="{{ $militar->dados->endereco_atual }}">
                                 </div>
                               </div>
                             </div>

                             <div class="col-sm-12 col-md-4">
                               <div class="form-group">
                                 <label>Complemento:</label>
                                 <div class="input-group">
                                   <input required type="text" name="complemento_atual" class="form-control fp" value="{{ $militar->dados->complemento_atual }}">
                                 </div>
                               </div>
                             </div>

                             <div class="col-sm-12 col-md-4">
                               <div class="form-group">
                                 <label>Bairro:</label>
                                 <div class="input-group">
                                   <input required type="text" name="bairro_atual" class="form-control fp" value="{{ $militar->dados->bairro_atual }}">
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
                                  <input required type="text" name="endereco_origem" class="form-control fp" value="{{ $militar->dados->endereco_origem }}">
                                </div>
                              </div>
                            </div>

                            <div class="col-sm-12 col-md-4">
                              <div class="form-group">
                                <label>Complemento:</label>
                                <div class="input-group">
                                  <input required type="text" name="complemento_origem" class="form-control fp" value="{{ $militar->dados->complemento_origem }}">
                                </div>
                              </div>
                            </div>

                            <div class="col-sm-12 col-md-4">
                              <div class="form-group">
                                <label>Bairro:</label>
                                <div class="input-group">
                                  <input required type="text" name="bairro_origem" class="form-control fp" value="{{ $militar->dados->bairro_origem }}">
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
                    </div>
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
                                  <input required type="text" name="telefone1" class="form-control fp" value="{{ $militar->dados->telefone1 }}">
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
                                  <input required type="text" name="telefone2" class="form-control fp" value="{{ $militar->dados->telefone2 }}">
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
                                  <input required type="text" name="telefone3" class="form-control fp" value="{{ $militar->dados->telefone3 }}">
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


                    <div class="row">
                      <div class="col-12">
                        <a href="Javascript:void(0)" class="btn btn-primary float-right salvar-fichaPessoal">Salvar</a>
                        <a href="Javascript:void(0)" class="btn btn-secondary float-right cancelar-fichaPessoal" style="margin-right:15px">Cancelar</a>
                      </div>
                    </div>

                                                                             </form>
                   </div>

                   <!-- /.tab-pane  dados-->

                   <div class="tab-pane" id="veiculos">
                     <form id="form-veiculo" action=" {{ route('update-veiculos') }} " method="POST">
                       @method('POST')
                       @csrf
                       <input type="hidden" name="dados_id" value="{{ $militar->dados->id }}">
                     <div class="row">
                       <div class="col-12">

                          <a href="Javascript:void(0)" class="btn btn-default float-right editar-fichaPessoal" style="margin-bottom:10px" data-toggle="tooltip" data-placement="top" title="Editar dados"> Editar dados <i class="fas fa-edit"></i></a>

                       </div>
                     </div>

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
                                   <input required type="text" name="marca_veiculo1" class="form-control fp" value="{{ $militar->dados->marca_veiculo1 }}">
                                 </div>
                               </div>
                             </div>

                             <div class="col-sm-12 col-md-2">
                               <div class="form-group">
                                 <label>Cor:</label>
                                 <div class="input-group">
                                   <input required type="text" name="cor_veiculo1" class="form-control fp" value="{{ $militar->dados->cor_veiculo1 }}">
                                 </div>
                               </div>
                             </div>

                             <div class="col-sm-12 col-md-5">
                               <div class="form-group">
                                 <label>Modelo:</label>
                                 <div class="input-group">
                                   <input required type="text" name="modelo_veiculo1" class="form-control fp" value="{{ $militar->dados->modelo_veiculo1 }}">
                                 </div>
                               </div>
                             </div>

                             <div class="col-sm-12 col-md-3">
                               <div class="form-group">
                                 <label>Placa:</label>
                                 <div class="input-group">
                                   <input required type="text" name="placa_veiculo1" class="form-control fp" value="{{ $militar->dados->placa_veiculo1 }}">
                                 </div>
                               </div>
                             </div>

                           </div>

                           <div class="row">

                             <div class="col-sm-12 col-md-2">
                               <div class="form-group">
                                 <label>Marca:</label>
                                 <div class="input-group">
                                   <input required type="text" name="marca_veiculo2" class="form-control fp" value="{{ $militar->dados->marca_veiculo2 }}">
                                 </div>
                               </div>
                             </div>

                             <div class="col-sm-12 col-md-2">
                               <div class="form-group">
                                 <label>Cor:</label>
                                 <div class="input-group">
                                   <input required type="text" name="cor_veiculo2" class="form-control fp" value="{{ $militar->dados->cor_veiculo2 }}">
                                 </div>
                               </div>
                             </div>

                             <div class="col-sm-12 col-md-5">
                               <div class="form-group">
                                 <label>Modelo:</label>
                                 <div class="input-group">
                                   <input required type="text" name="modelo_veiculo2" class="form-control fp" value="{{ $militar->dados->modelo_veiculo2 }}">
                                 </div>
                               </div>
                             </div>

                             <div class="col-sm-12 col-md-3">
                               <div class="form-group">
                                 <label>Placa:</label>
                                 <div class="input-group">
                                   <input required type="text" name="placa_veiculo2" class="form-control fp" value="{{ $militar->dados->placa_veiculo2 }}">
                                 </div>
                               </div>
                             </div>

                           </div>

                         </div>
                       </div>
                     </div>
                     <div class="row">
                       <div class="col-12">
                         <a href="#" class="btn btn-primary float-right " id="salvar-veiculo">Salvar</a>
                         <a href="#" class="btn btn-secondary float-right cancelar-fichaPessoal" style="margin-right:15px">Cancelar</a>
                       </div>
                     </div>
                     <!-- Fim Veiculos  -->
                    </form>
                   </div>

                   <div class="tab-pane" id="armamento">
                     <form id="form-armamento" action=" {{ route('update-armamentos') }} " method="POST">
                       @method('POST')
                       @csrf
                       <input type="hidden" name="dados_id" value="{{ $militar->dados->id }}">
                         <div class="row">
                           <div class="col-12">
                             <a href="Javascript:void(0)" class="btn btn-default float-right editar-fichaPessoal" style="margin-bottom:10px" data-toggle="tooltip" data-placement="top" title="Editar dados"> Editar dados <i class="fas fa-edit"></i></a>
                           </div>
                         </div>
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
                                                       <input required type="text" name="marca_armamento1" class="form-control fp" value="{{ $militar->dados->marca_armamento1 }}">
                                                     </div>
                                                   </div>
                                                 </div>

                                                 <div class="col-sm-12 col-md-3">
                                                   <div class="form-group">
                                                     <label>Modelo:</label>
                                                     <div class="input-group">
                                                       <input required type="text" name="modelo_armamento1" class="form-control fp" value="{{ $militar->dados->modelo_armamento1 }}">
                                                     </div>
                                                   </div>
                                                 </div>

                                                 <div class="col-sm-12 col-md-3">
                                                   <div class="form-group">
                                                     <label>N° Série:</label>
                                                     <div class="input-group">
                                                       <input required type="text" name="serial_armamento1" class="form-control fp" value="{{ $militar->dados->serial_armamento1 }}">
                                                     </div>
                                                   </div>
                                                 </div>

                                                 <div class="col-sm-12 col-md-4">
                                                   <div class="form-group">
                                                     <label>CRAF:</label>
                                                     <div class="input-group">
                                                       <input required type="text" name="craf_armamento1" class="form-control fp" value="{{ $militar->dados->craf_armamento1 }}">
                                                     </div>
                                                   </div>
                                                 </div>


                                               </div>

                                               <div class="row">

                                                 <div class="col-sm-12 col-md-2">
                                                   <div class="form-group">
                                                     <label>Marca:</label>
                                                     <div class="input-group">
                                                       <input required type="text" name="marca_armamento2" class="form-control fp" value="{{ $militar->dados->marca_armamento2 }}">
                                                     </div>
                                                   </div>
                                                 </div>

                                                 <div class="col-sm-12 col-md-3">
                                                   <div class="form-group">
                                                     <label>Modelo:</label>
                                                     <div class="input-group">
                                                       <input required type="text" name="modelo_armamento2" class="form-control fp" value="{{ $militar->dados->modelo_armamento2 }}">
                                                     </div>
                                                   </div>
                                                 </div>

                                                 <div class="col-sm-12 col-md-3">
                                                   <div class="form-group">
                                                     <label>N° Série:</label>
                                                     <div class="input-group">
                                                       <input required type="text" name="serial_armamento2" class="form-control fp" value="{{ $militar->dados->serial_armamento2 }}">
                                                     </div>
                                                   </div>
                                                 </div>

                                                 <div class="col-sm-12 col-md-4">
                                                   <div class="form-group">
                                                     <label>CRAF:</label>
                                                     <div class="input-group">
                                                       <input required type="text" name="craf_armamento2" class="form-control fp" value="{{ $militar->dados->craf_armamento2 }}">
                                                     </div>
                                                   </div>
                                                 </div>


                                               </div>

                                             </div>
                                           </div>
                                         </div>

                                         <div class="row">
                                           <div class="col-12">
                                             <a href="Javascript:void(0)" class="btn btn-primary float-right " id="salvar-armamento">Salvar</a>
                                             <a href="Javascript:void(0)" class="btn btn-secondary float-right cancelar-fichaPessoal" style="margin-right:15px">Cancelar</a>
                                           </div>
                                         </div>
                                         <!-- Fim Armamento  -->
                           </form>
                   </div>


                  @include('profile.viagens')

                  @can('aproveitamento-discente')
                    @include('profile.aproveitamento')
                  @endcan
                 @endif

                 @include('profile.permissions')

                 <div class="tab-pane @if(Gate::allows('time-line')) active @endif" id="timeline">
                   <!-- The timeline -->
                   <div class="timeline timeline-inverse">
                   @for($i = 0; $i < $fatos->count(); $i++)
                     <!-- timeline time label -->

                     @if($i == 0 || $fatos[$i]->data_hora->format('d/m/Y') != $fatos[$i-1]->data_hora->format('d/m/Y') )
                       <div class="time-label">
                         <span class="bg-default" style="text-transform:capitalize">
                           {{ $fatos[$i]->data_hora->format('d/m/Y')}}
                         </span>
                       </div>
                     @endif
                     <!-- timeline item -->
                     <div>
                       <i class="fas
                       @switch($fatos[$i]->tipo_fato_id)

                       @case('1')
                        fa-plus bg-success
                        @break
                        @case('2')
                         fa-minus bg-danger
                         @break
                       @case('3')
                        fa-exclamation bg-dark
                        @break
                       @endswitch"></i>

                       <div class="timeline-item">
                         <span class="time" style="color:white"><i class="far fa-clock" ></i> {{ $fatos[$i]->data_hora->format('H:i') }}</span>

                         <h3 class="timeline-header
                          @switch($fatos[$i]->tipo_fato_id)
                          @case('1')
                           bg-success
                           @break
                           @case('2')
                            bg-danger
                            @break
                          @case('3')
                           bg-dark
                           @break
                          @endswitch" style="font-weight:bold; text-transform:uppercase">@if($fatos[$i]->comunicante != null){{ $fatos[$i]->comunicante->nome_completo }}, {{ $fatos[$i]->comunicante->pgrad->sigla }}@endif PM</h3>

                         <div class="timeline-body">
                           <a style="color:grey" href="{{ route('view-fato', [$fatos[$i]->id]) }}">{{ $fatos[$i]->descricao }}</a>
                         </div>
                       </div>
                     </div>
                     <!-- END timeline item -->

                   @endfor

                   @if($user->militar->data_inclusao != null && $user->militar->data_inclusao->format('d-m-Y') != '30-11--0001')
                     <div>
                       <i class="far fa-flag bg-gray"></i>
                       <div class="timeline-item">
                         <span class="time"><i class="far fa-calendar"></i> {{ $user->militar->data_inclusao->format('d-m-Y') }}</span>

                         <h3 class="timeline-header" style="font-weight:bold">Inclusão</h3>

                       </div>
                     </div>
                   @endif
                 </div>

                 </div>
                 <!-- /.tab-pane -->

                 @can('edit-user')
                 <div class="tab-pane" id="settings">
                   @can('user-manager')
                   <div class="row ">
                           <div class="form-group col-md-12 ">
                             <label for="pelotoes[]" class="col-12 control-label ">Pelotoes</label>
                               <select  style="width: 100% !important;" id="pelotoes" class="js-responsavels form-control col-7" name="pelotoes[]" multiple="multiple" data-placeholder="Selecione os pelotões.">
                                 @forelse($pelotoes as $p)
                                   @if($militar->responsavel_pelotoes->contains('pelotao_id', $p->id))
                                     <option value="{{ $p->id }}" selected>{{ $p->titulo }}</option>
                                   @else
                                     <option value="{{ $p->id }}">{{ $p->titulo }}</option>
                                   @endif
                                 @empty
                                 <option value="0" disabled>Nenhum pelotão vinculado.</option>
                                 @endforelse
                               </select>
                               <br>
                           </div>
                   </div>

                   <div class="row">
                     <div class="col-12">
                      <a href="#" id="save-responsavel" class="btn btn-primary col-2">Salvar</a>
                     </div>
                   </div>
                   @endcan
                 </div>
                 @endcan

                 <!-- /.tab-pane settings -->
               </div>
               <!-- /.tab-content -->
             </div><!-- /.card-body -->
           </div>
           <!-- /.nav-tabs-custom -->
         </div>
         <!-- /.col -->
       </div>
       <!-- /.row -->
     </div><!-- /.container-fluid -->
   </section>
   <!-- /.content -->
 </div>
 <!-- /.content-wrapper -->
@stop
@section('plugins.Select2', true)
@section('js')
<script>
    $(document).ready(function() {
        @if($notification != null)
          showMessage();
        @endif
        $('#salvar-veiculo').on('click', function(){
          $('#form-veiculo').submit();
        });

        $('#salvar-armamento').on('click', function(){
          $('#form-armamento').submit();
        });

        $('.fp').each(function(i){
          $(this).attr('disabled', 'disabled');
        });

        $('[data-toggle="tooltip"]').tooltip();
        $('.js-responsavels').select2();
        var change = false;
        $('.js-responsavels').on('change', function(){
          change = true;
        });
        form_fp();
        function form_fp(){
          $('.card-fp').each(function(){
            // $(this).hide();
          });


          // console.log(teste);

          $('.editar-fichaPessoal').on('click', function(){
            $('.fp').each(function(i){
              $(this).removeAttr('disabled');
              if($(this).val() == '' || $(this).val() == 0){
                  // $(this).parent().parent().hide();
              }
            });
            $(this).hide();
            $('.salvar-fichaPessoal').fadeIn();
            $('.cancelar-fichaPessoal').fadeIn();
          });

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


          $('.cancelar-fichaPessoal').on('click', function(){
            location.reload();
          });

          $('.salvar-fichaPessoal').hide();
          $('.cancelar-fichaPessoal').hide();

          $('.salvar-fichaPessoal').on('click', function(){

            var json = "{";
            json += ' "_token": "{{ csrf_token() }}", "dados_id" : {{ $militar->dados != null?$militar->dados->id:"" }} }';

            $("#form-fp").submit();

            // $('.fp').each(function(i){
            //   $(this).attr('disabled', 'disabled');
            //   json += '"'+$(this).attr('name')+'" : "'+$(this).val()+'", ';
            //   if($(this).val() == '' || $(this).val() == 0){
            //       // $(this).parent().parent().hide();
            //   }
            // });
            // $.post("{{ route('update-ficha-pessoal') }}", JSON.parse(json)).done( function(data){
            //   console.log(data);
            //   location.reload();
            // });
          });
        }

        $('#save-responsavel').on('click', function(){

          if(change){
            var selecionados = $('#pelotoes').val();
            var militar_id = {{ $militar->id }};
            console.log(selecionados+" "+militar_id);

            $.post("{{ route('update-responsavel') }}", {
              "_token": "{{ csrf_token() }}",
              'militar_id' : militar_id,
              'pelotoes': selecionados})
            .done(function(data, success){
              if(success == 'success'){
                console.log("OK "+success);
                change = false;
                swal.fire('Alterações salva com sucesso!', 'OK');
              }
            })
            .fail(function(data){
              console.log(data.status_code+" "+success);
            });
          }
        });

        $('#nova-foto').hide();
        $('#btn-nova-foto').on('click', function(){
            alterarFoto();
        });

        async function alterarFoto() {
          const { value: file } = await Swal.fire({
            title: 'Selecione a nova foto no fomato .jpg',
            input: 'file',
            inputAttributes: {
              'accept': 'image/*',
              'aria-label': 'Upload your profile picture'
            }
          })


          // $.post("{{ route('upload-foto') }}", {
          //   "_token": "{{ csrf_token() }}",
          //   'foto': 'teste'
          // }).done(function(data){
          //   Swal.fire(data);
          //
          // });

          var formData = new FormData();
          formData.append('foto', file);
          formData.append('nro_policia', {{ $user->nro_policia }});
          formData.append('_token', "{{ csrf_token() }}");
          $.ajax({
            url: "{{ route('upload-foto') }}",
            cache: false,
            contentType: false,
            processData: false,
            data: formData,
            type: 'post',
            statusCode: {
              500: function() {
                alert( "Erro no servidor" );
              }
            },
            success: function(data) {
              if (file) {
                const reader = new FileReader()
                reader.onload = (e) => {
                  Swal.fire({
                    title: 'Sua foto foi atualizada',
                    imageUrl: e.target.result,
                    imageAlt: 'The uploaded picture'
                  })
                  $('#foto').attr('src',e.target.result);
                }
                reader.readAsDataURL(file)
              }
            }
          });
        }
    });
</script>
@stop
