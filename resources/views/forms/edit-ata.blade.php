@extends('sgd-page')

@section('content_header')
@stop

@section('content')

<div class="card">
    <div class="card-header bg-danger" id="titulo">
        <strong>
            <h2 class="card-title">Edição de Ata</h2>
        </strong>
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
            </div><br />
            @endif
        </div>
        
        <form method="post" action="{{ route('update-ata', ['id' => $ata->id ]) }}">
            @method('PATCH')
            @csrf
            <br>
            
            <div class="row">
                <div class="col-md-8">
                    <strong>Redator editor da ata</strong>: {{ Auth::user()->nome }}
                </div>
                <div class="col-md-4">

                </div>
            </div>

            <br>
            <br>

            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Data da Ata:</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                            </div>
                            <input value="{{ $ata->data_hora->format('Y-m-d') }}" required name="data" type="date"
                                class="form-control" autocomplete="false" data-inputmask-alias="datetime"
                                data-inputmask-inputformat="dd/mm/yyyy" data-mask disabled>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Hora da AAC:</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="far fa-clock"></i></span>
                            </div>
                            <input value="{{ $ata->data_hora->format('H:i') }}" required type="time" name="hora"
                                class="form-control" data-inputmask-alias="time" data-inputmask-inputformat="HH:mm"
                                data-mask disabled>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Local da ata</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-map"></i></span>
                            </div>
                            <input value="{{ $ata->local }}" 
                            disabled type="text" name="local" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Curso</label>

                        <input value="{{ $curso->titulo }}" 
                        disabled type="text" name="curso" class="form-control">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="data_inicio">Responsável pela ata</label>
                        <input value="{{ $orador->nome_completo }}" 
                        disabled type="text" name="curso" class="form-control">
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="form-group">
                        <label>Título da ata</label>
                        <div class="input-group">
                            <input value="{{ $ata->descricao }}"
                            required class="form-control" name="descricao">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Descrição</label>
                        <div class="input-group">
                            <textarea id="textConteudo" style="height: 250px;"
                            required class="form-control" name="conteudo"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <a href="{{ route('atas') }}" class="btn btn-default">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar </button>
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
$(document).ready(function() {

    $("input[data-bootstrap-switch]").each(function() {
        $(this).bootstrapSwitch('state', false);
    });

    var conteudo = <?php echo json_encode(nl2br($ata->conteudo)); ?>;
    var replacedConteudo = conteudo.replace(/<br \/>/g, '');

    document.getElementById("textConteudo").value = replacedConteudo;
});
</script>
@stop