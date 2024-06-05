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
    width: 380px;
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

  .logo-efsd {
    display: block;
    background-color: #FFFFFF;
    width: 150px;
    height: 150px;
    float: left;
  }

  .logo-efsd img {
    width: 150px;
  }

  .logo-apm img {
    width: 150px;
  }

  .header-table {
    text-transform: UPPERCASE;
    background-color: #DDD
  }

  footer {
    position: fixed;
    bottom: -50px;
    left: 0px;
    right: 0px;
    height: 50px;

    /** Extra personal styles **/
    background-color: #03a9f4;
    color: white;
    text-align: center;
    line-height: 35px;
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
    <!--<div class="header">
      <div class="logo-apm">
        <img src="{{ asset('img/logo-apm.png')}}" alt="">
      </div>
      <div class="cabecalho" style="text-transform:UPPERCASE">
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
      <table style="margin-top: 50px">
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

    <br>
    <br>
    <br>
    <br>
    <br>

    @if($viagem->data_destino == null)
      <p style="font-size:12px;">*obs: No Campo Militar Contactado, deverá constar o N°PM e o Nome Funcional do Militar.</p>
      <br>
    @endif
  </div>

</body>