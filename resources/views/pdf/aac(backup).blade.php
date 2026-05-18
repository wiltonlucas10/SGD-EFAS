<style>
  p {

    font-family: Arial, Helvetica, sans-serif;
  }

  @page {
    margin: 50px 15px 50px 15px;
  }

  table {
    /*width: 100%;*/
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
    font-size: 15px;
  }

  .logo-apm {
    padding-top: 28px;
    display: block;
    background-color: #FFFFFF;
    width: 150px;
    height: 100px;
    float: left;
  }

  .logo-efas {
    padding-top: 24px;
    display: block;
    background-color: #FFFFFF;
    width: 150px;
    height: 100px;
    float: left;
  }

  .logo-efas img {
    width: 100px;
  }

  .logo-apm img {
    width: 100px;
  }

  .logo-pmmg img{
    width: 125px;
    height: 50px;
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
    border: 1px solid black;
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
    text-transform: uppercase;
  }

  .bg-danger {
    background-color: #b71c1c;
    color: #FFF;
  }
</style>

<body>

  <footer style="padding-bottom: 20px">
    <hr>
    Gerado por 
    {{ 
      \Illuminate\Support\Facades\Auth::user()->militar->pgrad->sigla 
    }} 
    {!! 
      \App\Util::negritoFuncional(
        \Illuminate\Support\Facades\Auth::user()->militar->nome_completo,
        \Illuminate\Support\Facades\Auth::user()->nome 
      )
    !!} - 
    {{ 
      strftime('%d%H%M', strtotime('now')) . 
      '' . 
      ucwords(strftime('%b', strtotime('now'))) .
      '' .
      strftime('%y-', strtotime('now')) . 
      '' . 
      ucwords(strftime('%a', strtotime('now'))) 
    }} - SGD EFAS
  </footer>


  <div class="container">
    
    
      <div 
      class="header col-12" 
      style="text-align:center;"
      >
        <div class="logo-pmmg">
           <img  src="{{ asset('img/logo-pmmg.png')}}" alt="">
        </div>

        <div class="logo-apm">
            <img src="{{ asset('img/logo-apm.png')}}" alt="">
          </div>

        <div class="cabecalho">
          <p> Polícia Militar de Minas Gerais
            <br> Academia de Polícia Militar
            <br> Escola de Formação e Aperfeiçoamento de Sargentos
          </p>
        </div>

        <div class="logo-efas">
          <img src="{{ asset('img/logo_efas_red.png')}}" alt="">
        </div>
      
      </div>
    
    

    <div style="clear: both;"></div>

    
    <div class="row d-flex justify-content-center">
      
    
      <br>
      <table style="margin: 0 auto" id="table">
        <thead>
          <tr>
            <th 
              colspan="7" 
              class="headerData" 
              style="font-size:14px;"
            > 
              <div class="col" style="text-align:center; text-decoration:underline">
                <strong style="font-family: Arial, Helvetica, sans-serif;">
                  ESCALA ACAc - {{ $militaresEscalados[0]->pelotao->curso->titulo }}
                </strong>
              </div> 
              <!-- {{ strftime('%A, %d de %B de %Y', strtotime($aac->data_hora)) }}  -->
              {{ $aac->data_hora->format('d/m/Y')}} - 
              <!-- {{ $aac->data_hora->formatLocalized('- %A')}} -->
              @switch($aac->data_hora->format('l'))
                @case('Monday')
                  Segunda-Feira
                @break
                @case('Tuesday')
                  Terça-Feira
                @break
                @case('Wednesday')
                  Quarta-Feira
                @break
                @case('Thursday')
                  Quinta-Feira
                @break
                @case('Friday')
                  Sexta-Feira
                @break
                @case('Saturday')
                  Sábado
                @break
                @case('Sunday')
                  Domingo
                @break
              @endswitch
            </th>
          </tr>
          <tr>
            <th width="20px" style="padding:2px">#</th>
            <th width="50px">Chamada</th>
            <th width="40px">Funçao</th>
            <th width="50px">Pelotão</th>
            <th width="60px">N° PM</th>
            <th width="60px">Grad.</th>
            <th>Discente</th>
           <!--  <th width="60px">Corpo de Alunos</th> -->
          </tr>
        </thead>
        <tbody>
          @forelse($militaresEscalados as $m)
            <tr>
              <td 
                class="
                  @if($m->funcao_pm == 'xerife')
                    bg-danger 
                  @endif
                "
              >
                {{ $count++ }}
              </td>
              <td 
                class="
                  @if($m->funcao_pm == 'xerife')
                    bg-danger 
                  @endif
                "
              >
                {{ $aac->data_hora->format('H\Hi') }}
              </td>
              <td 
                class="
                  @if($m->funcao_pm == 'xerife')
                    bg-danger 
                  @endif
                "
              >
                ACAc - EFAS 
                @if($m->funcao_pm == 'xerife')
                  - XERIFE
                @endif
              </td>
              <td 
                class="
                  @if($m->funcao_pm == 'xerife')
                    bg-danger 
                  @endif
                "
              >
                {{ str_replace('PELOTÃO', '',$m->pelotao->titulo) }}

              </td>
              <td 
                class="
                  @if($m->funcao_pm == 'xerife')
                    bg-danger 
                  @endif
                "
              >
                {{ $m->user->nro_policia }}
              </td>
              <td 
                class="
                  @if($m->funcao_pm == 'xerife')
                    bg-danger 
                  @endif
                "
              >
                {{ $m->pgrad->sigla }} PM
              </td>
              <td 
                class="
                  @if($m->funcao_pm == 'xerife')
                    bg-danger 
                  @endif
                "
                style="text-align:left" 
              >
                {!! 
                  \App\Util::negritoFuncional($m->nome_completo,$m->user->nome ) 
                !!}
              </td>
              <!-- <td 
                class="
                  @if($m->funcao_pm == 'xerife')
                    bg-danger 
                  @endif
                "
              >
              </td> -->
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
  </div>
</body>