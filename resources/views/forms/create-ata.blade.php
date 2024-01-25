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
                <div class="col-md-8"><strong>Redator da Ata</strong>: {{ Auth::user()->nome }}</div>
                <br>
                <br>
                <br>
                <div class="col-md-4">
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Data da Ata</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                            </div>
                            <input required name="data" type="date" class="form-control" autocomplete="false"
                                data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Hora da Ata</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="far fa-clock"></i></span>
                            </div>
                            <input required type="time" name="hora" class="form-control" data-inputmask-alias="time"
                                data-inputmask-inputformat="HH:mm" data-mask>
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
                            <input required type="text" name="local" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Curso</label>
                        <select class="form-control" name="curso" id="curso">
                            @forelse(\App\Curso::all() as $c)
                            <option value="{{ $c->id }}">{{ $c->titulo }}</option>
                            @empty
                            <option value="" disabled>Nenhum curso cadastrado</option>
                            @endforelse
                        </select>
                    </div>

                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="data_inicio">Reponsável pela ata</label>
                        <select class="form-control" name="orador" id="orador">
                            @forelse(\App\Militar::whereNotIn('pgrad_id', [18])->orderBy('pgrad_id' , 'asc')->orderBy('nome_completo', 'asc')->get() as $o)
                            <option value="{{ $o->id }}">{{ $o->pgrad->sigla }} - {{ $o->nome_completo }}</option>
                            @empty
                            <option value="" disabled>Nenhum orador cadastrado</option>
                            @endforelse
                        </select>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="form-group">
                        <label>Título da ata</label>
                        <div class="input-group">
                            <input required class="form-control" name="descricao"></input>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Descrição</label>
                        <div class="input-group">
                            <textarea style="height: 250px;" required class="form-control" name="conteudo"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <a href="{{ route('atas') }}" class="btn btn-default">Cancelar</a>
                    <input type="hidden" name="curso" value="{{ $curso }}">
                    <button type="submit" class="btn btn-primary">Enviar</a>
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
});
</script>
@stop