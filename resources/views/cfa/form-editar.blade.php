
@extends('sgd-page')

@section('content_header')
    <h1>CFA <small>{{$fato->name}}</small></h1>
@stop

@section('content')
  <div class="card">
    <div class="card-header
    @switch($fato->tipo_fato_id)
      @case(1)
        bg-success
      @break
      @case(2)
        bg-danger
      @break
      @case(3)
        bg-dark
      @break
    @endswitch

    " id="titulo" ><strong><h2 class="card-title">Cadastro de fato acadêmico</h2></strong></div>

    <div class="card-body">
      <div class="row">
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
          </div><br />
        @endif
      </div>
      <form method="post" action="{{ route('update-fato', [ $fato->id ]) }}">
          @method('PATCH')
          @csrf
          <br>
            <div class="row">
              <div class="col-md-4"><strong>Comunicante</strong>: {{ $fato->comunicante->pgrad->sigla }} {{ $fato->comunicante->user->nome }}</div>
              <div class="col-md-4">
                @can('editar-status-cfa')
                  <label for="status_fato">Status do Fato</label>
                  <select class="js-tipo_fato form-control" name="status_fato_id" id="status_fato"  data-placeholder="Selecione o status do fato.">
                    @forelse($status_fatos as $status)
                      @if($fato->status->id == $status->id))
                        <option value="{{ $status->id }}" selected>{{ $status->titulo }}</option>
                      @else
                        <option value="{{ $status->id }}">{{ $status->titulo }}</option>
                      @endif
                    @empty
                    <option value="0" disabled>Nenhum tipo de fato disponível</option>
                    @endforelse
                  </select>
                @endcan
              </div>
              <div class="col-md-4">
                <label for="tipo_fato">Tipo de Fato</label>
                <select class="js-tipo_fato form-control" name="tipo_fato" id="tipo_fato"  data-placeholder="Selecione o tipo de fato.">
                  @forelse($tipos_fato as $tipo_fato)
                    @if($fato->tipo_fato->id == $tipo_fato->id))
                      <option value="{{ $tipo_fato->id }}" selected>{{ $tipo_fato->titulo }}</option>
                    @else
                      <option value="{{ $tipo_fato->id }}">{{ $tipo_fato->titulo }}</option>
                    @endif
                  @empty
                  <option value="0" disabled>Nenhum tipo de fato disponível</option>
                  @endforelse
                </select>
              </div>
            </div>

              <hr>
              <div class="row">
                <div class="col-12">
                  <div class="form-group">
                    <label>Comunicado: </label> N°{{ $fato->comunicado->user->nro_policia }}, {{ $fato->comunicado->pgrad->sigla }} {{ $fato->comunicado->user->nome}}
                  </div>
                  <!-- /.form-group -->
                </div>
                <!-- /.col -->
              </div>

            <div class="row">
              <!-- <div class="col-md-4">
                <div class="form-group">
                  <label for="testemunha">Testemunha:</label>
                  <input type="text" class="form-control" id="testemunha" name="testemunha" placeholder="N° de Policia" value="">
                </div>
              </div> -->
              <div class="col-md-8" id="dados-testemunha"></div>
            </div>

            <div class="row">
              <div class="col-md-3">
                <!-- Date dd/mm/yyyy -->
                <div class="form-group">
                  <label>Data do fato:</label>

                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                    </div>
                    <input required name="data" type="date" class="form-control" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" value="{{ $fato->data_hora->format('Y-m-d') }}" data-mask>
                  </div>
                  <!-- /.input group -->
                </div>
                <!-- /.form group -->
              </div>

                <div class="col-md-3">
                  <!-- Date dd/mm/yyyy -->
                  <div class="form-group">
                    <label>Hora do fato:</label>

                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text"><i class="far fa-clock"></i></span>
                      </div>
                      <input required type="time" name="hora" class="form-control" data-inputmask-alias="time" data-inputmask-inputformat="HH:mm" value="{{ $fato->data_hora->format('H:i') }}" data-mask>
                    </div>
                    <!-- /.input group -->
                  </div>
                  <!-- /.form group -->
                </div>

                <div class="col-md-6">
                  <!-- Date dd/mm/yyyy -->
                  <div class="form-group">
                    <label>Local do fato:</label>

                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-map"></i></span>
                      </div>
                      <input required type="text" name="local" class="form-control" value="{{ $fato->local }}">
                    </div>
                    <!-- /.input group -->
                  </div>
                  <!-- /.form group -->
                </div>

              </div>
              <div class="row">
                <div class="col-md-12">
                  <!-- Date dd/mm/yyyy -->
                  <div class="form-group">
                    <label>Descrição do fato:</label>

                    <div class="input-group">
                      <textarea required class="form-control" name="descricao"> {{ $fato->descricao }}</textarea>
                    </div>
                    <!-- /.input group -->
                  </div>
                  <!-- /.form group -->
                </div>
              </div>
              <hr>
              <div class="row">
                <div class="col-md-12">
                  <!-- Date dd/mm/yyyy -->
                  <div class="form-group">
                    <label>Comunicado foi interpelado?</label>

                    <div class="input-group">
                      <input id="intepelacao-checkbox" name="intepelacao" type="checkbox" checked data-bootstrap-switch data-on-text="Sim" data-off-text="Não">
                    </div>
                    <!-- /.input group -->
                  </div>
                  <!-- /.form group -->
                </div>
            </div>

            <div class="row" id="interpelacao-form">
              <div class="col-md-6">
                <!-- Date dd/mm/yyyy -->
                <div class="form-group">
                  <label>Qual a pergunta feita ao Comunicado?</label>

                  <div class="input-group">
                    <textarea name="pergunta_comunicante" class="form-control">{{ $fato->pergunta_comunicante }}</textarea>
                  </div>
                  <!-- /.input group -->
                </div>
                <!-- /.form group -->
              </div>
              <div class="col-md-6">
                <!-- Date dd/mm/yyyy -->
                <div class="form-group">
                  <label>Qual a resposta?</label>

                  <div class="input-group">
                    <textarea name="resposta_comunicante" class="form-control">{{ $fato->resposta_comunicante }}</textarea>
                  </div>
                  <!-- /.input group -->
                </div>
                <!-- /.form group -->
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <!-- Date dd/mm/yyyy -->
                <div class="form-group">
                  <label>Existe alguma outra informação importante? Escreva aqui.</label>

                  <div class="input-group">
                    <textarea name="observacoes"  class="form-control">{{ $fato->observacoes }}</textarea>
                  </div>
                  <!-- /.input group -->
                </div>
                <!-- /.form group -->
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <!-- Date dd/mm/yyyy -->
                <div class="form-group">
                  <label>Motivo da alteração:</label>

                  <div class="input-group">
                    <textarea name="justificativa" required  class="form-control"></textarea>
                  </div>
                  <!-- /.input group -->
                </div>
                <!-- /.form group -->
              </div>
            </div>

            <div class="row">

              <div class="col-12">
                <a href="{{ route('fatos') }}" class="btn btn-default">Cancelar</a>
                <button type="submit" class="btn btn-primary">Salvar</a>
              </div>
            </div>
          </div><!--   /.card -->

          </div>
      </form>
    </div>
  </div>


@stop

@section('js')
<script type="text/javascript">
    $(document).ready(function() {
        //Bootstrap Duallistbox
        $('.duallistbox').bootstrapDualListbox();

        // $('#intepelacao-checkbox').change(function () {
        //   console.log('teste');
        // });

        $("input[data-bootstrap-switch]").each(function(){
          // $(this).bootstrapSwitch('state', $(this).prop('checked'));
          $(this).bootstrapSwitch('state', false);
          $('#interpelacao-form').hide();
        });

        @if($fato->interpelacao_comunicante == 'on')
          $('#intepelacao-checkbox').bootstrapSwitch('state', true);
          $('#interpelacao-form').show();
        @endif

        $('#intepelacao-checkbox').on('switchChange.bootstrapSwitch', function (event, state) {
          console.log("teste: "+state);
          if(!state){
            $('#interpelacao-form').hide();
          }else{
            $('#interpelacao-form').show();
          }
        });

        $("#tipo_fato").on('change', function(){
          var select = $(this).val();
          switch (select) {
            case '1':
              $('#titulo').addClass('bg-success');
              $('#titulo').removeClass('bg-danger');
              $('#titulo').removeClass('bg-dark');
              break;
            case '2':
              $('#titulo').addClass('bg-danger');
              $('#titulo').removeClass('bg-success');
              $('#titulo').removeClass('bg-dark');
              break;
            default:
              $('#titulo').addClass('bg-dark');
              $('#titulo').removeClass('bg-danger');
              $('#titulo').removeClass('bg-success');
          }
        });

    });
</script>
@stop
