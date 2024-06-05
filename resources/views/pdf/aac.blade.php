<style>
  p {

    font-family: Arial, Helvetica, sans-serif;
  }

  @page {
    margin: 50px 15px 50px 15px;
  }

  table {
    width: 100%;
    border-style: solid;
    border-width: thin;
    border-collapse: collapse;
  }

  /* th, td {
    border: 1px solid #ddd;
    font-family: Arial, Helvetica, sans-serif;
    height: 10px;
  } */
  .container {
    width: 100%;
  }

  .header {
    position: relative;
  }

  .cabecalho {
    display: block;
    width: 490px;
    height: 150px;
    float: left;
    text-align: center;
    margin-top: 0px;
    padding-top: 0px;
    text-transform: UPPERCASE;
  }

  .cabecalho p {
    line-height: 1.8;
    font-weight: bold;
    font-size: 17px;
  }

  .logo-apm {
    padding-top: 28px;
    display: block;
    background-color: #FFFFFF;
    width: 150px;
    height: 100px;
    float: left;
  }

  .logo-efsd {
    padding-top: 24px;
    display: block;
    background-color: #FFFFFF;
    width: 150px;
    height: 100px;
    float: left;
  }

  .logo-efsd img {
    width: 100px;
  }

  .logo-apm img {
    width: 100px;
  }

  header {
    position: fixed;
    top: -60px;
    left: 0px;
    right: 0px;
    height: 50px;
    background-color: #03a9f4;
    color: white;
    text-align: center;
    line-height: 35px;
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
  }

  .center-text {
    text-align: center;
  }

  table thead tr th {
    font-family: Arial, Helvetica, sans-serif;
    border: 4px solid;
    background-color: #DDDDDD;
    border-color: #FFF;
    text-align: center;
    font-size: 9px;
  }

  table tbody tr td {
    font-family: Arial, Helvetica, sans-serif;
    border: 2px solid;
    background-color: #DDDDDD;
    border-color: #FFF;
    text-align: center;
    height: 15px;
    font-size: 12px;
    overflow: hidden;
    white-space: nowrap;
  }

  .deleted {
    font-family: Arial, Helvetica, sans-serif;
    border: 4px solid;
    background-color: #FFF;
    border-color: #FFF;
    color: #AAAAAA;
    text-align: center;
    font-size: 12px;
  }

  table thead tr th {
    border: 4px solid #FFF;
    background-color: #555555;
    color: white;
    padding-top: 3px;
    text-align: center;
    text-transform: uppercase;
  }

  .headerData {
    background-color: #555555;
    color: white;
    padding-top: 3px;
    text-align: center;
    text-transform: lowercase;
  }

  .bg-danger {
    background-color: #b71c1c;
    color: #FFF;
  }
</style>

<body>

  <footer>
    Gerado por {{ \Illuminate\Support\Facades\Auth::user()->militar->pgrad->sigla }} {!! \App\Util::negritoFuncional(
    \Illuminate\Support\Facades\Auth::user()->militar->nome_completo, \Illuminate\Support\Facades\Auth::user()->nome )
    !!} - {{ strftime('%d%H%M', strtotime('now')).''.ucwords(strftime('%b', strtotime('now'))).''.strftime('%y-',
    strtotime('now')).''.ucwords(strftime('%a', strtotime('now'))) }} - SGD EFSd
  </footer>


  <div class="container">
    <!--<div class="col-12" style="text-align:center;" class="header">
      <div class="logo-apm">
          <img src="{{ asset('img/logo-apm.png')}}" alt="">
        </div>

      <div class="cabecalho">
        <p> Polícia Militar de Minas Gerais
          <br> Academia de Polícia Militar
          <br> Escola de Formação de Soldados
        </p>
      </div>

      <div class="logo-efsd">
          <img src="{{ asset('img/logo-efsd.png')}}" alt="">
        </div>
    </div>-->

    <div style="clear: both;"></div>

    <div>
      <div class="row ">
        <div class="col-12" style="text-align:center; text-decoration:underline">
          <strong style="font-family: Arial, Helvetica, sans-serif;">ESCALA AAC - {{
            $militaresEscalados[0]->pelotao->curso->titulo }}</strong>
        </div>
      </div>
      <br>
      <table class="col-12" id="table">
        <thead>
          <tr>
            <th colspan="8" class="headerData" style="font-size:14px;"> {{ strftime('%A, %d de %B de %Y',
              strtotime($aac->data_hora)) }} </th>
          </tr>
          <tr>
            <th width="20px" style="padding:2px"> ord </th>
            <th width="50px">chamada</th>
            <th>funçao</th>
            <th width="15px">T.</th>
            <th width="60px">n° PM</th>
            <th width="60px">Grad.</th>
            <th>Discente</th>
            <th width="60px">Corpo de Alunos</th>
          </tr>
        </thead>
        <tbody>
          @forelse($militaresEscalados as $m)
          <tr>
            <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">{{ $count++ }}</td>
            <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">{{ $aac->data_hora->format('H\Hi') }}</td>
            <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">AAC - EFSD @if($m->funcao_pm == 'xerife')- XERIFE
              @endif</input></td>
            <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">{{ str_replace('TURMA', '',$m->pelotao->titulo)
              }}</td>
            <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">{{ $m->user->nro_policia }}</td>
            <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">{{ $m->pgrad->sigla }} PM</td>
            <td style="text-align:left" class="@if($m->funcao_pm == 'xerife')bg-danger @endif">{!!
              \App\Util::negritoFuncional($m->nome_completo,$m->user->nome ) !!}</td>
            <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif"></td>
          </tr>
          @empty
          <tr>
            <td colspan="9">Nenhum militar cadastrado para esta ACC.</td>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>


    </div>
</body>