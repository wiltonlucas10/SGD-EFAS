<style>

.row {
  width: 100%;
  background: gray
}

p {

    font-family: Arial, Helvetica, sans-serif;
}

@page {
    margin: 50px 15px 50px 15px;
}
.container {
  width: 100%;
  padding: 0 5% 0 10%;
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
    /* text-align: center; */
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
    /* margin-left: 15px!important;
    margin-right: 15px!important; */
    text-align: justify!important;
}

.lista-info {
  font-weight: bold;
  font-family: Arial, Helvetica, sans-serif;
}

.div-lista-info {
  margin-top: -10px;
}

.lista-ata li {
  margin-bottom: 20px;
}


</style>

<body>
  <footer>
    [ Redigido por
    {{ $dados['redator_pgrad'] }} 
    <strong>{{$dados['redator_nome']}}</strong> ]

    Gerado por 
    {{ \Illuminate\Support\Facades\Auth::user()->militar->pgrad->sigla }} 
    {!!
      \App\Util::negritoFuncional( 
        \Illuminate\Support\Facades\Auth::user()->militar->nome_completo,
        \Illuminate\Support\Facades\Auth::user()->nome 
      ) 
    !!} 
    -
    {{ 
      strftime('%d%H%M', strtotime('now')).''.
      ucwords(strftime('%b', strtotime('now'))).''.
      strftime('%y-', strtotime('now')).''.
      ucwords(strftime('%a', strtotime('now'))) 
    }}
    - SGD EFAS
  </footer>


  <div class="container">
    <table width="100%">
      <tr>
        <td width="100" style="text-align:center">
          <img src="{{ public_path('img/escudo_2025.png') }}" height="120" width="120">
        </td>
        <td>
          <p 
            style="
              line-height: 1.5rem; 
              margin: 0; 
              font-size: 0.9rem;
              font-weight: bold;
              text-align: center;
              text-transform: uppercase;
              
            "
            >
            academia de polícia militar de minas gerais<br>
            escola de formação e aperfeiçoamento de sargentos
          </p>
        </td>
      </tr>
    </table>
    <div style="clear: both;"></div>
    <br><br><br>
    <div
      style="
        font-family: Arial, Helvetica, sans-serif; 
        text-align: justify;
        text-transform: uppercase;
        font-size: 1.1rem;
        font-weight: bold;
      "
    >
      ata {{$dados['num_ata']}} do curso de formação de sargentos 
      (cfs)/{{ \Carbon\Carbon::parse($dados['data'])->format('Y') }}
      - efas
    </div>
    <br><br><br>
    <div>
      <span class="lista-info">Convocantes: </span>
      {{$dados['supervisor1']}} e {{$dados['supervisor2']}}
    </div>
    <br>
    <div class="div-lista-info">
      <span class="lista-info">Data: </span>{{ $dados['dataFormatada'] }}
    </div>
    <br>
    <div class="div-lista-info">
      <span class="lista-info">Horário de início: </span>
      {{ \Carbon\Carbon::parse($dados['hora_inicial'])->format('H\hi') . 'min' }}
    </div>
    <br>
    <div class="div-lista-info">
      <span class="lista-info">Horário de término: </span>
      {{ \Carbon\Carbon::parse($dados['hora_final'])->format('H\hi') . 'min' }}
    </div>
    <br>
    <div class="div-lista-info">
      <span class="lista-info">Local: </span>{{$dados['local']}}
    </div>
    <br>
    <div class="div-lista-info">
      <span class="lista-info">Participante: </span>{{$dados['fiscal']}}
    </div>
    <br>
    <div class="div-lista-info">
      <span class="lista-info">Pauta: </span>{{$dados['descricao']}}
    </div>
    <br><br>
    <div id="conteudoDiv">
      {!! $dados['conteudo'] !!}
      {{-- {{ $ata->conteudo }} --}}
    </div>
    <br>
    
    <div>
      <p>As ordens para o dia {{ $dados['dataFormatadaProximaChamada'] }} são:</p>
      <br>
      <ul class="lista-ata">
        <li>Chamada: {{ \Carbon\Carbon::parse($dados['hora_proxima_chamada'])->format('H\hi') . 'min' }}</li>
        <li>Uniforme: {{ $dados['fardamento'] }}</li>
        <li>Local: {{ $dados['local_proxima_chamada'] }}</li>
        <li>Fiscal: {{ $dados['proximo_fiscal'] }}</li>
        <li>Supervisor 1: {{ $dados['proximo_supervisor1'] }}</li>
        <li>Supervisor 2: {{ $dados['proximo_supervisor2'] }}</li>
      </ul>
    </div>
    <br><br>

    <p><strong>Tema da Instrução: </strong> {{ $dados['instrucao'] }}</p>

    
    {{-- <div>
      
      <br>
      <br>
      <br>
      <br>
      <div style="text-align: center;" class="row">
      </div>
    </div> --}}
  </div>
</body>