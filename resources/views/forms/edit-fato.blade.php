
@extends('sgd-page')

@section('content_header')
    <h1>CFA <small>{{$fato->name}}</small></h1>
@stop

@section('content')
  <div class="card">

    <div class="card-body">
      <div class="row">
        <h2 class="card-title">Edição de fato acadêmico</h2>
        <br>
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
      <form method="post" action="{{ route('store-fato') }}">
          @method('POST')
          @csrf
          <br>
            <div class="row">
              <div class="col-md-8"><strong>Comunicante</strong>: {{ $fato->comunicante }}</div>
              <div class="col-md-4">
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
              <div class="col-md-4">
                <div class="form-group">
                  <label for="testemunha">Testemunha:</label>
                  <input type="text" class="form-control" id="testemunha" name="testemunha" placeholder="N° de Policia">
                </div>
              </div>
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
                    <input required name="data" type="date" class="form-control" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask>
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
                      <input required type="time" name="hora" class="form-control" data-inputmask-alias="time" data-inputmask-inputformat="HH:mm" data-mask>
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
                      <input required type="text" name="local" class="form-control" data-inputmask-alias="time" data-inputmask-inputformat="HH:mm" data-mask>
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
                      <textarea required class="form-control" name="descricao"></textarea>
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
                    <textarea name="interpelacao_pergunta" class="form-control"></textarea>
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
                    <textarea name="interpelacao_resposta" class="form-control"></textarea>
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
                  <label>Existe alguma outra informação inportante? Escreva aqui.</label>

                  <div class="input-group">
                    <textarea name="observacoes"  class="form-control"></textarea>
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

        $('#intepelacao-checkbox').on('switchChange.bootstrapSwitch', function (event, state) {
          console.log("teste: "+state);
          if(!state){
            $('#interpelacao-form').hide();
          }else{
            $('#interpelacao-form').show();
          }
        });

    });
</script>
@stop
