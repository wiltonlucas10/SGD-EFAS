@extends('sgd-page')

@section('content_header')
@stop

@section('content')
<div class="card">
    <div class="card-header bg-danger" id="titulo"><strong>
            <h2 class="card-title">Cadastro de Ata</h2>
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
        <form method="post" action="{{ route('store-ata') }}">
            @method('POST')
            @csrf
            <br>
            <div class="row">
                <div class="col-md-8"><strong>Responsável pela criação da Ata</strong>: {{ Auth::user()->nome }}</div>
                <div class="col-md-4">

                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <!-- Date dd/mm/yyyy -->
                    <div class="form-group">
                        <label>Data da Ata</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                            </div>
                            <input required name="data" type="date" class="form-control" autocomplete="false"
                                data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask>
                        </div>
                        <!-- /.input group -->
                    </div>
                    <!-- /.form group -->
                </div>
                <div class="col-md-3">
                    <!-- Date dd/mm/yyyy -->
                    <div class="form-group">
                        <label>Hora da Ata</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="far fa-clock"></i></span>
                            </div>
                            <input required type="time" name="hora" class="form-control" data-inputmask-alias="time"
                                data-inputmask-inputformat="HH:mm" data-mask>
                        </div>
                        <!-- /.input group -->
                    </div>
                    <!-- /.form group -->
                </div>
                <div class="col-md-3">
                    <!-- Date dd/mm/yyyy -->
                    <div class="form-group">
                        <label>Local do fato</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-map"></i></span>
                            </div>
                            <input required type="text" name="local" class="form-control" data-inputmask-alias="time"
                                data-inputmask-inputformat="HH:mm" data-mask>
                        </div>
                        <!-- /.input group -->
                    </div>
                    <!-- /.form group -->
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Curso</label>
                        <select class="form-control" name="curso">
                            <option value="">TODOS</option>
                            <option value="9">CFSD RMBH</option>
                        </select>
                    </div>

                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="data_inicio">Orador</label>
                        <select class="form-control" name="id_monitor">
                            <option value="">Selecione...</option>
                            <option value="">3 Sgt</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-9">
                    <!-- Date dd/mm/yyyy -->
                    <div class="form-group">
                        <label>Título da ata</label>
                        <div class="input-group">
                            <input required class="form-control" name="descricao"></input>
                        </div>
                        <!-- /.input group -->
                    </div>
                    <!-- /.form group -->
                </div>
            </div>
            <div class="row">
                <div class="col-md  ">
                    <!-- Date dd/mm/yyyy -->
                    <div class="form-group">
                        <label>Descrição</label>

                        <div class="input-group">
                            <textarea required class="form-control" he name="conteudo"></textarea>
                        </div>
                        <!-- /.input group -->
                    </div>
                    <!-- /.form group -->
                </div>
            </div>
            <div class="row">

                <div class="col-12">
                    <a href="{{ route('atas') }}" class="btn btn-default">Cancelar</a>
                    <input type="hidden" name="curso" value="{{ $curso }}">
                    <button type="submit" class="btn btn-primary">Enviar</a>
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
        $.post("{{ route('buscabynpm') }}", {
                "_token": "{{ csrf_token() }}",
                'nro_policia': nro_policia
            })
            .done(function(data) {
                console.log(data);
                var item = data;
                var html =
                    '<div class="user-block">  <img class="img-circle" src="https://www.unipulse.tokyo/en/wp-content/plugins/all-in-one-seo-pack/images/default-user-image.png" alt="User Image"><span class="username"><a href="javascript:void(0)" class="linkNumeroPM" idmilitar="' +
                    item.nro_policia + '">' + item.militar.pgrad_id + ' ' + item.nome +
                    '</a></span><span class="description">' + item.nro_policia + ', ' + item.militar.nome_completo +
                    '</span></div>';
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





    $("#tipo_aac").on('change', function() {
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

    $("input[data-bootstrap-switch]").each(function() {
        // $(this).bootstrapSwitch('state', $(this).prop('checked'));
        $(this).bootstrapSwitch('state', false);
        $('#interpelacao-form').hide();
    });

    $('#intepelacao-checkbox').on('switchChange.bootstrapSwitch', function(event, state) {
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