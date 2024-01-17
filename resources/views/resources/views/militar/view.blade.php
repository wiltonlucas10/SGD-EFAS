
@extends('sgd-page')
@section('title', 'Militares')

@section('content_header')
@stop

@section('content')

<!-- Content Wrapper. Contains page content -->
 <div class="content">
   <!-- Content Header (Page header) -->
   <section class="content-header">
     <div class="container-fluid">
       <div class="row mb-2">
         <div class="col-sm-6">
           <h1>Dados do Militar</h1>
         </div>
         <!-- <div class="col-sm-6">
           <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="#">Home</a></li>
             <li class="breadcrumb-item active">User Profile</li>
           </ol>
         </div> -->
       </div>
     </div><!-- /.container-fluid -->
   </section>

   <!-- Main content -->
   <section class="content">
     <div class="container-fluid">
       <div class="row">
         <div class="col-md-3">

           <!-- Profile Image -->
           <div class="card card-primary card-outline">
             <div class="card-body box-profile">
               <div class="text-center">
                 <img class="profile-user-img img-fluid img-circle"
                      src="https://www.unipulse.tokyo/en/wp-content/plugins/all-in-one-seo-pack/images/default-user-image.png"
                      alt="User profile picture">
               </div>

               <h3 class="profile-username text-center">{{ $militar->pgrad->sigla }} {{ $militar->user->nome }}</h3>

               <p class="text-muted text-center">{{ $militar->user->nro_policia }}</p>


               <ul class="list-group list-group-unbordered mb-3">
                 @if($militar->user->roles->contains('id', 1))
                   <li class="list-group-item">
                     <b>Positivas</b> <a class="float-right">{{ $positivos->count() }}</a>
                   </li>
                   <li class="list-group-item">
                     <b>Negativas</b> <a class="float-right">{{ $negativos->count() }}</a>
                   </li>
                   @can('read-user')
                   <li class="list-group-item">
                     <b>Neutro</b> <a class="float-right">{{ $neutros->count() }}</a>
                   </li>
                   @endcan
                 @endif
                 <!-- <li class="list-group-item">
                   <b>Devendo ACC </b> <a class="float-right">{{ $devendoAcc }}</a>
                 </li> -->
               </ul>
               <p class="text-muted text-center" ><strong>{{ $militar->pelotao != null?$militar->pelotao->titulo:'' }}</strong></p>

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
                 {{$militar->user->formacao}}
               </p>

               <hr>

               <strong><i class="fas fa-map-marker-alt mr-1"></i> Location</strong>

               <p class="text-muted">
                   {{$militar->user->endereco}}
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
           <div class="card">
             <div class="card-header p-2">
               <ul class="nav nav-pills">
                 <!-- <li class="nav-item"><a class="nav-link " href="#dados" data-toggle="tab">Dados</a></li> -->
                 <li class="nav-item"><a class="nav-link active" href="#timeline" data-toggle="tab">Linha do Tempo</a></li>
                 @can('edit-user')<li class="nav-item"><a class="nav-link" href="#settings" data-toggle="tab">Configurações</a></li>@endcan
               </ul>
             </div><!-- /.card-header -->
             <div class="card-body">
               <div class="tab-content">
                 <div class=" tab-pane" id="dados">

                 </div>
                 <!-- /.tab-pane  dados-->
                 <div class="active tab-pane" id="timeline">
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

                   @if($militar->data_inclusao != null && $militar->data_inclusao->format('d-m-Y') != '30-11--0001')
                     <div>
                       <i class="far fa-flag bg-gray"></i>
                       <div class="timeline-item">
                         <span class="time"><i class="far fa-calendar"></i> {{ $militar->data_inclusao->format('d-m-Y') }}</span>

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
        $('.js-responsavels').select2();
        var change = false;
        $('.js-responsavels').on('change', function(){
          change = true;
        });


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

    });
</script>
@stop
