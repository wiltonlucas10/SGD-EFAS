
@extends('sgd-page')

@section('content_header')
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

@stop

@section('content')
  <div class="card">
    <div class="card-header bg-titulo" id="titulo">
      <h3 class="text-uppercase text-center">
        Cadastro de Atividade de Complementação Acadêmica - ACAc
      </h3>
    </div>


    <div class="card-body">
      {{-- <div class="row">
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
          </div><br />
        @endif
      </div> --}}
      <form method="post" action="{{ route('store-aac') }}">
          @method('POST')
          @csrf
          <br>
            <div class="row">
              <div class="col-md-8 mb-2">
                <span class="text-uppercase font-weight-bold">
                  responsável pela criação da atividade: 
                </span> 
                {{ Auth::user()->nome }}
              </div>
              <div class="col-md-4">

              </div>
            </div>
            <div class="row">
              <div class="col-md-3">
                <div class="form-group">
                  <label>Data da ACAc:</label>

                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">
                        <i class="far fa-calendar-alt"></i>
                      </span>
                    </div>
                    <input 
                      required 
                      name="data" 
                      type="date" 
                      class="form-control" 
                      autocomplete="false" 
                      data-inputmask-alias="datetime" 
                      data-inputmask-inputformat="dd/mm/yyyy" 
                      data-mask
                    />
                  </div>
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label>Hora da ACAc:</label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="far fa-clock"></i></span>
                    </div>
                    <input 
                      required 
                      type="time" 
                      name="hora" 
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
                  <label>Descrição da ACAc:</label>
                  <div class="input-group">
                    <textarea required class="form-control" name="descricao">
                    </textarea>
                  </div>
                </div>
              </div>
            </div>

            <hr>
            <div class="row">
              <div class="col-12">
                <div class="form-group">
                  <select 
                    name="escalados[]" 
                    class="duallistbox" 
                    multiple="multiple" 
                    required
                  >
                    @forelse($militares->sortByDesc('qtd') as $m)
                      <option 
                        value="{{ $m->fato_id }}" 
                        style="color: {{ $m->qtd > 4 ? 'red' : 'black' }}"
                      > 
                        {{ $m->user->nro_policia }} - 
                        {{$m->pgrad->sigla }} {{ $m->user->nome }} - 
                        {{ $m->pelotao->titulo }} - 
                        Deve {{ str_pad($m->qtd, 2, 0, STR_PAD_LEFT) }} 
                      </option> 
                    @empty
                      <option value="0" disabled>
                        Nenhum militar disponível
                      </option>
                    @endforelse
                  </select>
                </div>
              </div>
            </div>

            <div class="row mt-3">
              <div class="col-12">
                <a href="{{ route('aacs') }}" class="btn btn-cancelar mr-3">
                  Cancelar
                </a>
                <input type="hidden" name="curso" value="{{ $curso }}">
                <button type="submit" class="btn btn-salvar">Salvar</a>
              </div>
            </div>
          </div>

        </div>
      </form>
    </div>
  </div>
@stop


@section('js')
<script type="text/javascript">

  @include('util.buscabynpmjs')

    function buscaNroPm(nro_policia){
      if(nro_policia.length == 7){
        $.post( "{{ route('buscabynpm') }}", 
          { "_token": "{{ csrf_token() }}", 'nro_policia': nro_policia })
            .done(function( data ) {
              console.log(data);
              var item = data;
              // var html = '<div class="user-block">  <img class="img-circle" src="https://www.unipulse.tokyo/en/wp-content/plugins/all-in-one-seo-pack/images/default-user-image.png" alt="User Image"><span class="username"><a href="javascript:void(0)" class="linkNumeroPM" idmilitar="'+item.nro_policia+'">'+ item.militar.pgrad_id + ' ' + item.nome +'</a></span><span class="description">'+ item.nro_policia + ', ' + item.militar.nome_completo +'</span></div>';
              var html = `
                <div class="user-block">
                  <img 
                    class="img-circle" 
                    src="https://www.unipulse.tokyo/en/wp-content/plugins/all-in-one-seo-pack/images/default-user-image.png" 
                    alt="User Image"
                  />
                  <span class="username">
                    <a 
                      href="javascript:void(0)" 
                      class="linkNumeroPM" 
                      idmilitar="${item.nro_policia}"
                    >
                      ${item.militar.pgrad_id} ${item.nome}
                    </a>
                  </span>
                  <span class="description">
                    ${item.nro_policia}, ${item.militar.nome_completo}
                  </span>
                </div>
              `;

              
              $('#dados-testemunha').html(html);
              $('#testemunha_id').val(data.militar.id);
              $('#dados-testemunha').show();
            });
      }
    };
    $(document).ready(function() {
        $("#dados-testemunha").hide();

        $('#testemunha').on('focusin', function() {
          buscaNroPm($(this).val());
        });
        $('#testemunha').on('keyup', function() {
          buscaNroPm($(this).val());
        });

        //Bootstrap Duallistbox
        $('.duallistbox').bootstrapDualListbox({
          nonSelectedListLabel: 'Lista de discentes aguardando ACAc',
          selectedListLabel: 'Escalados para ACAc',
          moveOnSelect: false,
          infoTextEmpty: '<span class="font-weight-bold" style="font-size: 15px">Lista vazia</span>',
          infoText: '<span class="font-weight-bold" style="font-size: 15px">Mostrando: {0}</span> ',
          filterPlaceHolder: 'Buscar',
          infoTextFiltered: '<span class="font-weight-bold" style="font-size: 15px">Filtrado {0} de {1}</span>'
        });

        $("#tipo_aac").on('change', function(){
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

        $("input[data-bootstrap-switch]").each(function(){
          // $(this).bootstrapSwitch('state', $(this).prop('checked'));
          $(this).bootstrapSwitch('state', false);
          $('#interpelacao-form').hide();
        });

        $('#intepelacao-checkbox').on('switchChange.bootstrapSwitch', function (event, state) {
          // console.log("teste: "+state);
          if(!state){
            $('#interpelacao-form').hide();
          }else{
            $('#interpelacao-form').show();
          }
        });

    });
</script>
@stop

@include('util.buscabynpm')
