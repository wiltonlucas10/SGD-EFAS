@extends('sgd-page')

@section('content_header')
{{-- <h1>CFA <small>{{$fato->name}}</small></h1> --}}


@stop

@section('content')
  <div class="card">
    <div class="card-header bg-titulo" id="titulo">
      <h3 class="text-uppercase text-center">Cadastro de fato acadêmico</h3>
    </div>

    <div class="card-body">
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
      <form method="post" action="{{ route('store-fato') }}" id="form-cfa">
        @method('POST')
        @csrf
        <br>
        <div class="row">
        
          <div class="col-md-8">
            <span class="font-weight-bold">Comunicante:</span> 
            {{ Auth::user()->nome }}
          </div>
        
          <div class="col-md-4">
            <select 
              class="js-tipo_fato form-control" 
              name="tipo_fato" 
              id="tipo_fato" 
              required
              data-placeholder="Selecione o tipo de fato."
            >
              <option value="" selected disabled>
                Selecione o tipo de fato
              </option>
              @forelse($tipos_fato as $tipo_fato)
                @if(
                  ($fato->tipo_fato != null) && 
                  ($fato->tipo_fato->id == $tipo_fato->id)
                )
                  <option value="{{ $tipo_fato->id }}" selected>
                    {{ $tipo_fato->titulo }}
                  </option>
                @elseif(
                  ($fato->tipo_fato != null) && 
                  ($fato->tipo_fato->id > 3)
                )
                  @can('lancar-missoes')
                    <option value="{{ $tipo_fato->id }}" selected>
                      {{ $tipo_fato->titulo }}
                    </option>
                  @endcan
                @else
                  <option value="{{ $tipo_fato->id }}">
                    {{ $tipo_fato->titulo }}
                  </option>
                @endif
                @empty
                  <option value="0" disabled>
                    Nenhum tipo de fato disponível
                  </option>
              @endforelse
            </select>
          </div>
        </div>

        <hr>

        <div class="row">
          <div class="col-12">
            <div class="form-group">
              <select 
                name="comunicados[]" 
                class="duallistbox" 
                multiple="multiple" 
                id="comunicados" 
                required
              >
                @forelse($militares as $m)
                  <option value="{{ $m->id }}">
                    {{ $m->nro_policia }} - 
                    {{ $m->ca }} - 
                    {{ $m->titulo }} - 
                    {{ $m->sigla }} {{ $m->nome }}
                  </option>
                @empty
                <option value="0" disabled>Nenhum militar disponível</option>
                @endforelse
              </select>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label for="testemunha">Testemunha:</label>
              <div class="input-group input-group-sm">
                <input 
                  type="text" 
                  class="form-control" 
                  id="testemunha" 
                  name="testemunha" 
                  placeholder="N° de Policia"
                  target-npm="true"
                />
                <input 
                  type="text" 
                  id="testemunha_id" 
                  name="testemunha_id"
                  target-militar-id="true"
                  hidden
                />
                <span class="input-group-append">
                  <button 
                    type="button" 
                    class="btn btn-primary btn-lg" 
                    data-toggle="modal" 
                    data-target="#buscaOnpm"
                  >
                    Buscar
                  </button>

                </span>
              </div>
            </div>
          </div>

          <div class="col-md-8 ">
            <div class='card testemunha_card' style="magin-top:5px; ">
              <div class="card-body">
                <div class="user-block" id="dados-testemunha">
                  <img 
                    id="foto-testemunha" 
                    class="img-circle" 
                    src="{{ asset('img/default-user-image.png') }}"
                    alt="User Image"
                  />
                  <span class="username"><a href="#">Sargento Fulano</a></span>
                  <span class="description">NºPM 0000000 - Fulano da Silva Sauro</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-3">
            <!-- Date dd/mm/yyyy -->
            <div class="form-group">
              <label>Data do fato:</label>

              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">
                    <i class="far fa-calendar-alt"></i>
                  </span>
                </div>
                <input 
                  id="data_fato" 
                  name="data" 
                  type="date" 
                  class="form-control"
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
              <label>Hora do fato:</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">
                    <i class="far fa-clock"></i>
                  </span>
                </div>
                <input 
                  type="time" 
                  name="hora" 
                  class="form-control" 
                  data-inputmask-alias="time"
                  data-inputmask-inputformat="HH:mm" 
                  data-mask
                  required 
                />
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label>Local do fato:</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">
                    <i class="fas fa-map"></i>
                  </span>
                </div>
                <input 
                  required 
                  type="text" 
                  name="local" 
                  class="form-control" 
                  data-inputmask-alias="time"
                  data-inputmask-inputformat="HH:mm" 
                  data-mask
                />
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label>Descrição do fato:</label>
              <div class="input-group">
                <textarea required class="form-control" name="descricao">
                </textarea>
              </div>
            </div>
          </div>
        </div>

        <hr>
      
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label>Comunicado foi interpelado?</label>
              <div class="input-group">
                <input 
                  id="intepelacao-checkbox" 
                  name="intepelacao" 
                  type="checkbox" 
                  checked 
                  data-bootstrap-switch
                  data-on-text="Não" 
                  data-off-text="Sim"
                />
              </div>
            </div>
          </div>
        </div>

        <div class="row" id="interpelacao-form">
          <div class="col-md-6">
            <div class="form-group">
              <label>Qual a pergunta feita ao Comunicado?</label>
              <div class="input-group">
                <textarea name="interpelacao_pergunta" class="form-control">
                </textarea>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Qual a resposta?</label>
              <div class="input-group">
                <textarea name="interpelacao_resposta" class="form-control">
                </textarea>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label>
                Existe alguma outra informação importante? Escreva aqui.
              </label>
              <div class="input-group">
                <textarea name="observacoes" class="form-control"></textarea>
              </div>
            </div>
          </div>
        </div>

        <div class="row">

          <div class="col-12">
            <a href="{{ route('fatos') }}" class="btn btn-cancelar">
              Cancelar
            </a>
            <input 
              type="submit" 
              id="salvar" 
              class="btn btn-salvar ml-3" 
              value="Salvar"
            />
          </div>
        </div>

      </form>
    </div>
  </div>

@stop


@section('js')
<script type="text/javascript">

  @include('util.buscabynpmjs')
  var tipo_fato = "NEUTRO";

  function buscaNroPm(nro_policia) {
    if (nro_policia.length == 7) {
      $.post("{{ route('buscabynpm') }}", { 
        "_token": "{{ csrf_token() }}", 
        'nro_policia': nro_policia 
      })
        .done(function (data) {
          if (data && data.militar && data.militar.id) {
            var item = data;
            const html = `
              <div class="user-block">
                <img class="img-circle" src="${item.url_foto}" alt="User Image">
                <span class="username">
                  <a href="javascript:void(0)" class="linkNumeroPM" idmilitar="${item.nro_policia}">
                    ${item.militar.pgrad.sigla} ${item.nome}
                  </a>
                </span>
                <span class="description">
                  ${item.nro_policia}, ${item.militar.nome_completo}
                </span>
              </div>
            `;
           $('#dados-testemunha').html(html).show(); // mostra o card
           $('#testemunha_id').val(data.militar.id);
           $('.testemunha_card').show();
          } else {
            $('#dados-testemunha').hide().empty();
            $('#testemunha_id').val('');
          }
          
          
          
         
        }
      );
    }
  };
  
  $(document).ready(function () {
    $("#dados-testemunha").hide();
    $('.testemunha_card').hide();
    $('#testemunha').on('focusin', function () {
      buscaNroPm($(this).val());
    });
    $('#testemunha').on('keyup', function () {
      buscaNroPm($(this).val());
    });

    $('#data_fato').on('change', function () {
      const agora = new Date()
      const data_fato = new Date($(this).val());
      if (agora.getTime() < data_fato.getTime()) {
        Swal.fire('Erro', 'Você selecionou uma data futura!', 'error');
        $(this).val('');
      }
    });

    var valido = false;
    $('#form-cfa').submit(function (evt) {

      if (!valido) {
        evt.preventDefault();
      }
      // var texto = "<h3>Atenção!</h3><br>Deseja cadastrar um fato <strong>" + tipo_fato + "</strong>"
      var texto = `
        <h3>Atenção!</h3>
        <br>
        <span>Deseja cadastrar um fato</span>
        <span class="font-weight-bold">${tipo_fato}</span>
      `;
      var count = $('#comunicados option:selected').length;
      if (count == 1) {
        texto += ' para o N° <strong>' + 
          $('#comunicados option:selected').text() + 
          '</strong> ?';
      } else {
        texto += ' para <strong>' + 
          $('#comunicados option:selected').length + 
          '</strong> discentes ?';
      }
      console.log(count);
      if (!valido) {
        var btn_color;
        switch (tipo_fato) {
          case 'POSITIVO':
            btn_color = '#1b5e20 ';
            break;
          case 'NEGATIVO':
            btn_color = '#b71c1c';
            break;
          case 'NEUTRO':
            btn_color = '#263238';
            break;
          default:
            btn_color = '#263238';
        }

        Swal.fire({
          title: '<i class=\"fas fa-exclamation-triangle fa-3x\" style="color:#ffc107"></i>',
          html: texto,
          showCancelButton: true,
          confirmButtonColor: btn_color,
          cancelButtonColor: '#d33',
          cancelButtonText: 'Cancelar',
          confirmButtonText: 'Sim, desejo cadastrar!'
        }).then((result) => {
          console.log(result)
          if (result.value) {
            valido = true;
            $('#form-cfa').submit();
          } else if (result.dismiss === Swal.DismissReason.cancel) {
            valido = false;
          }
        })
      }
    });

    //Bootstrap Duallistbox
    $('.duallistbox').bootstrapDualListbox({
      nonSelectedListLabel: 'Lista de Discentes',
      selectedListLabel: 'Comunicados',
      moveOnSelect: false,
      infoTextEmpty: '<span class="font-weight-bold" style="font-size: 15px">Lista vazia</span>',
      infoText: '<span class="font-weight-bold" style="font-size: 15px">Mostrando - {0}</span> ',
      filterPlaceHolder: 'Buscar',
      infoTextFiltered: '<span class="font-weight-bold" style="font-size: 15px">Filtrado {0} de {1}</span>'
    });

    $("#tipo_fato").on('change', function () {
      var select = $(this).val();
      switch (select) {
        case '1':
          tipo_fato = "POSITIVO";
          $('#titulo').addClass('bg-success');
          $('#titulo').removeClass('bg-danger');
          $('#titulo').removeClass('bg-dark');
          break;
        case '2':
          tipo_fato = "NEGATIVO";
          $('#titulo').addClass('bg-danger');
          $('#titulo').removeClass('bg-success');
          $('#titulo').removeClass('bg-dark');
          break;
        case '4':
          tipo_fato = "Missão executada com exito";
          $('#titulo').removeClass('bg-danger');
          $('#titulo').removeClass('bg-success');
          $('#titulo').removeClass('bg-dark');
          break;
        case '5':
          tipo_fato = "Atividade de iniciativa";
          $('#titulo').removeClass('bg-danger');
          $('#titulo').removeClass('bg-success');
          $('#titulo').removeClass('bg-dark');
          break;
        default:
          tipo_fato = "NEUTRO";
          $('#titulo').addClass('bg-dark');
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

  });
</script>
@stop

@include('util.buscabynpm')