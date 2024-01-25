<style>
p {

    font-family: Arial, Helvetica, sans-serif;
}

@page {
    margin: 50px 15px 50px 15px;
}
.container {
    width: 100%;
}

.header {
    position: relative;
}

.cabecalho {
    text-align: center;
    margin-top: -30px;
    margin-bottom: 30px;
    padding-top: 0;
    text-transform: UPPERCASE;
}

.cabecalho p {
    line-height: 1.8;
    font-weight: bold;
    font-size: 15px;
}

.logo-pmmg {
    text-align: center;
    background-color: #FFFFFF;
    height: 100px;
}

.logo-pmmg img {
    width: 120px;
}

header {
    /** Extra personal styles **/
    background-color: #03a9f4;
    color: white;
    text-align: center;
}

footer {
    position: fixed;
    bottom: -60px;
    left: 0px;
    right: 0px;
    height: 50px;

    /** Extra personal styles **/
    text-align: center;
    line-height: 35px;
    font-size: 10px;
}

.center-text {
    text-align: center;
}

.bg-danger {
    background-color: #b71c1c;
    color: #FFF;
}
.spanHeader{
    text-transform: UPPERCASE;
    font-size: 15px;
}
.pHeader{
    margin-left: 15px!important;
    line-height: 0.3!important;
}
.pBottom{
    margin-left: 15px!important;
}
#conteudoDiv{
    margin-left: 15px!important;
    margin-right: 15px!important;
    text-align: justify!important;
}
</style>

<body>

    <footer>
        Gerado por {{ \Illuminate\Support\Facades\Auth::user()->militar->pgrad->sigla }} {!!
        \App\Util::negritoFuncional( \Illuminate\Support\Facades\Auth::user()->militar->nome_completo,
        \Illuminate\Support\Facades\Auth::user()->nome ) !!} -
        {{ strftime('%d%H%M', strtotime('now')).''.ucwords(strftime('%b', strtotime('now'))).''.strftime('%y-', strtotime('now')).''.ucwords(strftime('%a', strtotime('now'))) }}
        - SGD EFSd
    </footer>


    <div class="container">
        <div class="header">
            <div class="logo-pmmg">
                <img src="{{ asset('img/logo-pmmg.png')}}" alt="">
            </div>

            <div class="cabecalho">
                <p style="line-height: 1.0!important;"> 
                    Polícia Militar de Minas Gerais
                    <br> Academia de Polícia Militar
                    <br> Escola de Formação de Soldados
                </p>
            </div>
        </div>
        <div style="clear: both;"></div>

        <div>
            <div style="text-align:right; margin-right: 15px;" class="row">
                <p>Belo Horizonte, {{$dataPadrao}}</p>
            </div>
            <br>
            <div class="row">
                <div class="col-12" style="text-align:center; text-decoration:underline;">
                    <strong style="font-family: Arial, Helvetica, sans-serif;">Ata do Curso de Formação de Soldados 2024 Nº {{$ata->id}}</strong>
                </div>
            </div>
            <br>
            <div class="row">
                <p class="pHeader"><strong>Local da Ata:</strong> <span class="spanHeader">{{$ata->local}}</span></p>
                <p class="pHeader"><strong>Hora da Ata:</strong> <span class="spanHeader">{{$time}}</span></p>
                <p class="pHeader"><strong>Reponsável pela Ata:</strong> <span class="spanHeader">{{$orador->user->nome}}, {{$orador->pgrad->sigla}} PM - {{$orador->user->nro_policia}}</span></p>
            </div>
            <br>
            <br>
            <div id="conteudoDiv" class="row">
                {!! $conteudo !!}
            </div>
            <br>
            <br>
            <br>
            <br>
            <div style="text-align: center;" class="row">
                <p class="pBottom"><span class="spanHeader">{{$orador->user->nome}}, {{$orador->pgrad->sigla}} PM - {{$orador->user->nro_policia}}</span><br><strong>Reponsável pela Ata</strong></p>
                <br>
                <p class="pBottom"><span class="spanHeader">{{$redator->nome}}, {{$redator->militar->pgrad->sigla}} PM  - {{$redator->nro_policia}}</span><br><strong>Redator da Ata</strong></p>
            </div>
        </div>
</body>