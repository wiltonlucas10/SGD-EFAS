@extends('sgd-page')

@section('content_header')
@stop

@section('content')
<div class="card">
  <div class="card-header bg-danger" id="titulo"><strong>
      <h2 class="card-title">Edição de atividade de adequação de comportamento - AAC</h2>
    </strong></div>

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
    <form method="post" action="{{ route('update-aac', ['id' => $aac->id ]) }}">
      @method('PATCH')
      @csrf
      <br>
      <div class="row">
        <div class="col-md-8"><strong>Responsável pela edição da atividade</strong>: {{ Auth::user()->nome }}</div>
        <div class="col-md-4">

        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <!-- Date dd/mm/yyyy -->
          <div class="form-group">
            <label>Data da AAC:</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
              </div>
              <input value="{{ $aac->data_hora->format('Y-m-d') }}" required name="data" type="date"
                class="form-control" autocomplete="false" data-inputmask-alias="datetime"
                data-inputmask-inputformat="dd/mm/yyyy" data-mask>
            </div>
            <!-- /.input group -->
          </div>
          <!-- /.form group -->
        </div>

        <div class="col-md-3">
          <!-- Date dd/mm/yyyy -->
          <div class="form-group">
            <label>Hora da AAC:</label>

            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="far fa-clock"></i></span>
              </div>
              <input value="{{ $aac->data_hora->format('H:i') }}" required type="time" name="hora" class="form-control"
                data-inputmask-alias="time" data-inputmask-inputformat="HH:mm" data-mask>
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
            <label>Descrição do aac:</label>

            <div class="input-group">
              <textarea required class="form-control" name="descricao">{{ $aac->descricao }}</textarea>
            </div>
            <!-- /.input group -->
          </div>
          <!-- /.form group -->
        </div>
      </div>

      <hr>
      <div class="row">
        <div class="col-12">
          <div class="form-group">
            <select name="escalados[]" class="duallistbox" multiple="multiple" required>

              @foreach($militaresEscalados->sortByDesc('qtd') as $m)
                @if(in_array($m->id, $id_escalados))
                <option selected value="{{ $m->fato_id }}" style="color: {{ $m->qtd > 4 ? 'red' : 'black' }}"> {{
                  $m->user->nro_policia }} - {{$m->pgrad->sigla }} {{ $m->user->nome }} - {{ $m->pelotao->titulo }} -
                  @if($m->qtd > 0)Deve {{ str_pad(($m->qtd), 2, 0, STR_PAD_LEFT) }} @endif </option>
                @endif
              @endforeach

              @forelse($militares->sortByDesc('qtd') as $m)
                @if(!in_array($m->id, $id_escalados))
                <option value="{{ $m->fato_id }}" style="color: {{ $m->qtd > 4 ? 'red' : 'black' }}"> {{
                  $m->user->nro_policia }} - {{$m->pgrad->sigla }} {{ $m->user->nome }} - {{ $m->pelotao->titulo }} - Deve
                  {{ str_pad($m->qtd, 2, 0, STR_PAD_LEFT) }} </option>
                @endif
                @empty
                <option value="0" disabled>Nenhum militar disponível</option>
              @endforelse

            </select>
          </div>
          <!-- /.form-group -->
        </div>
        <!-- /.col -->
      </div>


      <div class="row">
        <div style="display: inline-flex;" class="col-12">
          <div style="padding-left: 0;" class="col-6">
            <a href="{{ route('aacs') }}" class="btn btn-default">Cancelar</a>
            <button type="submit" class="btn btn-primary" id="btnSubmit">Salvar </button>
          </div>
          <div id="mensagemAlerta" style="display: none;padding-right:0;" class="col-6">
            <div class="alert alert-warning" style="margin-bottom:0;">
              *É necessário ter ao menos um discente na AAC para poder salva-lá.
            </div>
          </div>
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

  @include('util.buscabynpmjs')

  function buscaNroPm(nro_policia) {
    if (nro_policia.length == 7) {
      $.post("{{ route('buscabynpm') }}", { "_token": "{{ csrf_token() }}", 'nro_policia': nro_policia })
        .done(function (data) {
          console.log(data);
          var item = data;
          var html = '<div class="user-block">  <img class="img-circle" src="https://www.unipulse.tokyo/en/wp-content/plugins/all-in-one-seo-pack/images/default-user-image.png" alt="User Image"><span class="username"><a href="javascript:void(0)" class="linkNumeroPM" idmilitar="' + item.nro_policia + '">' + item.militar.pgrad_id + ' ' + item.nome + '</a></span><span class="description">' + item.nro_policia + ', ' + item.militar.nome_completo + '</span></div>';
          $('#dados-testemunha').html(html);
          $('#testemunha_id').val(data.militar.id);
          $('#dados-testemunha').show();
        });
    }
  };

  $(document).ready(function () {
    $("#dados-testemunha").hide();

    $('#testemunha').on('focusin', function () {
      buscaNroPm($(this).val());
    });
    $('#testemunha').on('keyup', function () {
      buscaNroPm($(this).val());
    });

    //Bootstrap Duallistbox
    $('.duallistbox').bootstrapDualListbox({
      nonSelectedListLabel: 'Lista de discentes aguardando AAC',
      selectedListLabel: 'Escalados para AAC',
      moveOnSelect: false,
      infoTextEmpty: 'Lista vazia',
      infoText: 'Mostrando {0}',
      filterPlaceHolder: 'Buscar',
      infoTextFiltered: '<span class="label label-warning">Filtrado</span> {0} de {1}'
    });

    $("#tipo_aac").on('change', function () {
      var select = $(this).val();
      switch (select) {
        case '1':
          $('#titulo').addClass('bg-success');
          $('#titulo').removeClass('bg-danger');
          $('#titulo').removeClass('bg-secondary');
          break;
        case '2':
          $('#titulo').addClass('bg-danger');
          $('#titulo').removeClass('bg-success');
          $('#titulo').removeClass('bg-secondary');
          break;
        default:
          $('#titulo').addClass('bg-secondary');
          $('#titulo').removeClass('bg-danger');
          $('#titulo').removeClass('bg-success');
      }
    })

    $("input[data-bootstrap-switch]").each(function () {
      // $(this).bootstrapSwitch('state', $(this).prop('checked'));
      $(this).bootstrapSwitch('state', false);
      $('#interpelacao-form').hide();
    });

    $('#intepelacao-checkbox').on('switchChange.bootstrapSwitch', function (event, state) {
      // console.log("teste: "+state);
      if (!state) {
        $('#interpelacao-form').hide();
      } else {
        $('#interpelacao-form').show();
      }
    });

    function verificarOpcoesSelecionadas() {
      var opcoesSelecionadas = $('select[name="escalados[]"]').val();
      var mensagemAlerta = $('#mensagemAlerta');

      if (opcoesSelecionadas && opcoesSelecionadas.length > 0) {
        $('#btnSubmit').show();
        mensagemAlerta.hide();
      } else {
        $('#btnSubmit').hide();
        mensagemAlerta.show();
      }
    }

    verificarOpcoesSelecionadas();
    $('select[name="escalados[]"]').change(verificarOpcoesSelecionadas);
  });
</script>
@stop

@include('util.buscabynpm')