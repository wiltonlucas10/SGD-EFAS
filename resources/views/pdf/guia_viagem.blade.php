<style>
  th,
  td {
    padding: 10px 10px 10px 5px;
  }

  table {
    width: 100%;
    border-style: solid;
    border-width: thin;
    border-collapse: collapse;
  }

  th,
  td {
    border: 1px solid #888;
    /* text-transform: capitalize; */
  }

  .container {
    width: 100%;
  }

  .header {
    position: relative;
  }

  .cabecalho {
    display: block;
    /*width: 380px;*/
    width: 400px;
    height: 150px;
    float: left;
    text-align: center;
    margin-top: 15px;
    padding-top: 4px;
  }

  .cabecalho p {
    line-height: 1.8;
  }

  .cabecalho p {
    font-weight: bold;
    font-size: 17px;
  }

  .logo-apm {
    display: block;
    background-color: #FFFFFF;
    width: 150px;
    height: 150px;
    float: left;
  }

  .logo-efas {
    display: block;
    background-color: #FFFFFF;
    width: 150px;
    height: 150px;
    float: right;
  }

  .logo-efas img {
    margin-top: 25px;
    width: 150px;
  }

  .logo-apm img {
    margin-top: 25px;
    width: 150px;
  }

  .header-table {
    text-transform: UPPERCASE;
    background-color: #DDD
  }

  .observation {
    background: #ffc107;
    padding: 5px 0 5px 0;
    
    text-transform: uppercase;
    text-align: center;
    font-size: 16px;
    font-weight: bold;

    border: 1px solid black;
    border-radius: 10px;

  }

  footer {
    position: fixed;
    bottom: -30px;
    left: 0px;
    right: 0px;
    height: 50px;
    margin-bottom: 10px;

    /** Extra personal styles **/
    /*background-color: #03a9f4;*/
    /*background: gray;*/
    /*color: white;*/
    text-align: center;
    line-height: 35px;
  }
</style>

<body>
  <footer>
      <hr>
      Gerado por {{ \Illuminate\Support\Facades\Auth::user()->militar->pgrad->sigla }} {!!
      \App\Util::negritoFuncional( \Illuminate\Support\Facades\Auth::user()->militar->nome_completo,
      \Illuminate\Support\Facades\Auth::user()->nome ) !!} -
      {{ strftime('%d%H%M', strtotime('now')).''.ucwords(strftime('%b', strtotime('now'))).''.strftime('%y-', strtotime('now')).''.ucwords(strftime('%a', strtotime('now'))) }}
      - SGD EFAS
  </footer>

  <div class="container">
    <div class="header">
      <div class="logo-apm">
        <img src="{{ asset('img/logo-apm.png')}}" alt="">
      </div>
      <div class="cabecalho" style="text-transform:UPPERCASE">
        <p> 
          Polícia Militar de Minas Gerais
          <br> 
          <span> Academia de Polícia Militar</span>
          <br> 
          <span style="font-size: 16px;">Escola de Formação e Aperfeiçoamento de Sargentos</span>
        </p>
      </div>
      <div class="logo-efas">
        <img src="{{ asset('img/logo_efas_red.png')}}" alt="">
      </div>
    </div>

    <div style="clear: both;"></div>

    <div>
      <br>
       <p class="observation">
        A autorização não isenta o militar de conferir as escalas publicadas!
      </p>
      <table style="margin-top: 30px">
        <tr>
          <th colspan="2" class="header-table"> Dados da Solicitação</th>
        </tr>

        <tr>
          <td style="text-transform:capitalize"> 
            <strong>Solicitante: </strong>
            {!! \App\Util::negritoFuncional($viagem->militar->nome_completo, $viagem->militar->user->nome) !!} 
          </td>

          <td width="290px"> 
            <strong>Data Soliciatação: </strong>{{ $viagem->created_at->format('d/m/Y H:i') }}
          </td>
        </tr>

        <tr>
          <td> 
            <strong>Destino: </strong>{{ $viagem->destino }}
          </td>

          <td width="290px"> 
            <strong>Situação da Viagem: </strong>{{ $viagem->status->titulo }}
          </td>
        </tr>

        <tr>
          <td> 
            <strong>Data Saida: </strong>{{ $viagem->data_ida->format('d/m/Y') }} {{ $viagem->hora_ida }}
          </td>

          <td width="290px"> 
            <strong>Data Retorno: </strong>
            {{ $viagem->data_volta->format('d/m/Y') }} {{$viagem->hora_volta }}
          </td>
        </tr>

        @if($viagem->data_despacho != null)
          <tr>
            <td> 
              <strong>Aprovador: </strong>{{ $viagem->despachante->pgrad->sigla }} 
              {!! \App\Util::negritoFuncional($viagem->despachante->nome_completo, $viagem->despachante->user->nome) !!}
            </td>

            <td width="290px"> 
              <strong>Data Aprovação: </strong>{{ $viagem->data_despacho->format('d/m/Y H:i') }}
            </td>
          </tr>
        @endif
      </table>

      <br>
      <br>

      <table>
        <tr>
          <th colspan="3" class="header-table">DADOS INFORMADOS PELO DISCENTE</th>
        </tr>

        <tr>
          <th style="width: 150px;"> - </th>
          <th> Destino </th>
          <th> Retorno </th>
        </tr>

        <tr>
          <th>Data / Hora chegada:</th>
          <td> 
            {{ $viagem->data_destino != null?$viagem->data_destino->format('d/m/Y'):'' }} {{ $viagem->hora_destino }}
          </td>
          <td>
            {{ $viagem->data_retorno_apm != null?$viagem->data_retorno_apm->format('d/m/Y'):'' }} {{$viagem->hora_retorno_apm }} 
          </td>
        </tr>

        <tr>
          <th>Militar Contactado:</th>
          <td> 
            {{ $viagem->nro_militar_destino }} {{ $viagem->nome_militar_destino }} 
          </td>
          <td> 
            {{ $viagem->nro_militar_apm }} {{ $viagem->nome_militar_apm }}
          </td>
        </tr>

        @if($viagem->data_destino == null)
          <tr>
            <th>Assinatura:</th>
            <td></td>
            <td></td>
          </tr>
        @endif
      </table>
    </div>

    @if($viagem->data_destino == null)
      <p style="font-size:12px; font-weight: bold">Obs.: No campo "Militar Contactado", deverá constar o Nº PM e o nome funcional do militar.</p>
      <br>
    @endif
  </div>

</body>