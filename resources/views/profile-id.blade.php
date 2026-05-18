
@extends('sgd-page')
@section('title', 'SGD')

@section('content_header')
@stop

@section('content')

@if($notification != null)
  @include('notification.message')
@endif

<div class="content">
  <section class="content-header">

    @can('painel-controlador-sgd')
      @include('elements.painel-controlador-sgd')
    @endcan

    {{-- <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Dados do Militar</h1>
        </div>
        <div class="col-sm-6 float-right">
          @can('read-user')
            <a 
              class="btn btn-primary float-right" 
              href="{{ URL::previous() }}"
            >
              Voltar
            </a>
          @endcan
        </div>
      </div>
    </div> --}}
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header bg-titulo">
          <h3 class="text-center text-uppercase">Dados do Militar</h3>
        </div>
        <div class="card-body">
          <div class="row">
        <div class="col-md-3">
          <!-- Profile Image -->
          <div 
            class="card " 
            @if(
              $user->militar->pelotao != null 
              && 
              $user->militar->pelotao->ca != null
            )
              style="
                border-top: 
                  3px 
                  solid 
                  {{
                    $user->militar->pelotao->ca->color!=null
                      ? $user->militar->pelotao->ca->color
                      : '#CCC'
                  }}
              "
            @endif
          >
            <div class="card-body box-profile">
              
              @if($user->getAdpePublicada() != null)
                <div class="ribbon-wrapper">
                  <div 
                    class="
                      ribbon 
                      {{ $user->getAdpePublicada()->getColor() }}
                    "
                  >
                    {{ $user->getAdpePublicada()->nota() }}
                  </div>
                </div>
              @endif
              
              <div class="text-center">
                <form 
                  action="{{URL::to('upload/photo')}}" 
                  class="form-horizontal" 
                  method="POST" 
                  role="form" 
                  enctype="multipart/form-data"
                >
                  <img 
                    class="profile-user-img img-fluid img-circle"
                    id="foto"
                    src="{{ $user->militar->getUrlFoto() }}"
                    alt="User profile picture"
                  />
                  <input type="file" name="foto" id="nova-foto"/>
                  <br>
                  <a 
                    id="btn-nova-foto" 
                    class="text-center btn btn-primary btn-sm" 
                    style="margin-top:5px; padding:0px 2px 0px 2px" href="#"
                  >
                    Alterar foto <i class="fas fa-edit"></i>
                  </a>
                </form>
              </div>

              <h6 class="text-center" style="margin-top:7px">
                {{ $user->militar->pgrad->sigla }} {{ $user->nome }}
              </h6>

              <h6 class="text-muted text-center" style="margin-top:4px">
                N° PM {{ $user->nro_policia }}
              </h6>

              @can('super-user')
                <a 
                  href="{{ route('login-militar', $user->militar->id) }}" 
                  class="btn btn-default text-center center bg-warning" 
                  style="width:100%"
                >
                  Logar como este usuário
                </a>
              @endcan

              <ul class="list-group list-group-unbordered mb-3">
                @if($user->roles->contains('id', 1))
                  <li class="list-group-item">
                    <b>Positivas</b> 
                    <a class="float-right">
                      {{ $user->militar->countPositivos() }}
                    </a>
                  </li>
                  <li class="list-group-item">
                    <b>Negativas</b> 
                    <a class="float-right">
                      {{ $user->militar->countNegativos() }}
                    </a>
                  </li>
                  @can('read-user')           
                    <li class="list-group-item">
                      <b>Neutras</b> 
                      <a class="float-right">
                        {{ $user->militar->countNeutros() }}
                      </a>
                    </li>
                  @endcan
      
               <!--    <li class="list-group-item">
                    <b><span style="color:green">Acacs Pagas</span></b> 
                    <a class="float-right">{{ $acacPagas }}</a>
                  </li>
                  <li class="list-group-item">
                    <b><span style="color:red">Acacs Pendentes</span></b> 
                    <a class="float-right">
                      {{ 
                        ($negativasCount - $acacPagas) < 0 
                          ? 0 
                          : ($negativasCount - $acacPagas) 
                      }}
                      @if(($negativasCount - $acacPagas) < 0 )
                        0
                      @else
                        {{$negativasCount - $acacPagas}}
                      @endif
                    </a> 
                  </li>  -->
                  <!-- <li>{{$negativasCount}} {{$acacPagas}}</li>  -->

                  @can('read-user')
                    <li class="list-group-item">
                      <b>Último acesso</b> 
                      <a class="float-right">
                        {{ 
                          \Carbon\Carbon::parse(
                            $user->last_login
                          )->format('d/m/Y H:i:s') 
                        }}
                      </a>
                    </li>
                  @endcan
                @endif
              </ul>
              <p class="text-muted text-center" >
                <strong>
                  {{ 
                    $user->militar->pelotao != null
                      ? $user->militar->pelotao->titulo
                      : '' 
                  }}
                </strong>
              </p>
            </div>
          </div>

           <!-- About Me Box -->
            {{-- <div class="card card-primary">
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
           </div> --}}
        </div>

        <div class="col-md-9">
          <div 
            class="card" 
            @if(
              $user->militar->pelotao != null 
              && 
              $user->militar->pelotao->ca != null
            )
              style="
                border-top: 
                  3px 
                  solid 
                  {{
                    $user->militar->pelotao->ca->color!=null
                      ? $user->militar->pelotao->ca->color
                      : '#CCC'
                  }}
              "
            @endif
          >
            <div class="card-header p-2">
              {{-- ABA HEADER --}}
              <ul class="nav nav-pills">
                
                <li class="nav-item">
                  <a 
                    class="
                      nav-link 
                      @if(Gate::denies('time-line')) 
                        active 
                      @endif
                    " 
                    href="#dados" 
                    data-toggle="tab"
                  >
                    Ficha Pessoal
                  </a>
                </li>
                
                <li class="nav-item">
                  <a class="nav-link " href="#armamento" data-toggle="tab">
                    Armamentos
                  </a>
                </li>
                
                <li class="nav-item">
                  <a class="nav-link" href="#veiculos" data-toggle="tab">
                    Veiculos
                  </a>
                </li>
                
                <li class="nav-item">
                  <a 
                    class="
                      nav-link 
                      @if(Gate::allows('time-line')) 
                        active 
                      @endif
                    " 
                    href="#timeline" 
                    data-toggle="tab"
                  >
                    Anotações
                  </a>
                </li>

                {{-- NÃO FAZ MUITO SENTIDO EXISTIR --}}
                {{-- @can('edit-user')
                  <li class="nav-item">
                    <a class="nav-link" href="#settings" data-toggle="tab">
                      Pelotões
                    </a>
                  </li>
                @endcan --}}
                
                {{-- @can('read-viagens') --}}
                  <li class="nav-item">
                    <a class="nav-link " href="#viagens" data-toggle="tab">
                      Viagens
                    </a>
                  </li>
                {{-- @endcan --}}

                @can('aproveitamento-discente')
                  <li class="nav-item">
                    <a 
                      class="nav-link" 
                      href="#aproveitamento" 
                      data-toggle="tab"
                    >
                      Aproveitamento
                    </a>
                  </li>
                @endcan

                <li class="nav-item">
                  <a class="nav-link" href="#permissions" data-toggle="tab">
                    Permissões
                  </a>
                </li>

              </ul>


            </div><!-- /.card-header -->
            
            <div class="card-body">
              
              <div class="tab-content">
                @if( $militar->dados != null )
                  @csrf
                 
                  {{-- ABA FICHA PESSOAL --}}
                  <div  class="tab-pane @if(Gate::denies('time-line'))active @endif" id="dados" >
                    @include('profile.aba_ficha_pessoal')
                  </div>
                  {{-- FIM DA ABA FICHA PESSOAL --}}

                  {{-- ABA ARMAMENTO --}}
                  <div class="tab-pane" id="armamento">
                    @include('profile.aba_armamento')
                  </div>
                  {{-- FIM DA ABA ARMAMENTO --}}
                  
                  {{-- ABA VEÍCULOS --}}
                  <div class="tab-pane" id="veiculos">
                    @include('profile.aba_veiculos')
                  </div>
                  {{-- FIM DA ABA VEÍCULOS --}}
                  
                 
                  
                  {{-- ABA VIAGENS --}}
                  <div class="tab-pane" id="viagens">
                    @include('profile.aba_viagens', ['viagens' => $viagens])
                  </div>
                  {{-- FIM DA ABA VIAGENS --}}

                  @can('aproveitamento-discente')
                    @include('profile.aproveitamento')
                  @endcan
                  @endif

                  @include('profile.aba_permissions')

                  {{-- ABA TIMELINE/ANOTAÇÕES --}}
                  <div 
                    id="timeline"
                    class="
                      tab-pane 
                      @if(Gate::allows('time-line')) 
                        active 
                      @endif
                    " 
                  >
                    @include('profile.aba_anotacoes')
                  </div>
                  {{-- FIM DA ABA TIMELINE/ANOTAÇÕES --}}
                  

                  {{-- @can('edit-user')
                    <div class="tab-pane" id="settings">
                      @can('user-manager')
                        <div class="row ">
                          <div class="form-group col-md-12 ">
                            <label for="pelotoes[]" class="col-12 control-label ">Pelotoes</label>
                            <select  
                              style="width: 100% !important;" 
                              id="pelotoes" 
                              class="js-responsavels form-control col-7" 
                              name="pelotoes[]" 
                              multiple="multiple" 
                              data-placeholder="Selecione os pelotões."
                            />
                              @forelse($pelotoes as $p)
                                @if($militar->responsavel_pelotoes->contains('pelotao_id', $p->id))
                                  <option 
                                    value="{{ $p->id }}" 
                                    selected
                                  >
                                    {{ $p->titulo }}
                                  </option>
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
                            <a 
                              href="#" 
                              id="save-responsavel" 
                              class="btn btn-primary col-2"
                            >
                              Salvar
                            </a>
                          </div>
                        </div>
                      @endcan
                    </div>
                  @endcan --}}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
        </div>
      </div>
      
    </div>
  </section>
</div>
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
