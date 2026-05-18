{{-- <style>
  @page {
    /* margin: 100px 25px 25px 25px; */
  }

  td {
    padding: 10px 10px 10px 5px;
    text-align: center;
    font-size: 12px;
  }

  table {
    width: 100%;
    border-style: solid;
    border-width: thin;
    border-collapse: collapse;
  }

  th,
  td {
    border: 1px solid #ddd;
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

  .logo-pmmg {
    display: block;
    background-color: #FFFFFF;
    width: 300;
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

  .logo-pmmg img {
    width: 200px;
  }

  header {
    position: fixed;
    top: -60px;
    left: 0px;
    right: 0px;
    height: 50px;

    /** Extra personal styles **/
    background-color: #03a9f4;
    color: white;
    text-align: center;
    line-height: 35px;
  }

  footer {
    position: fixed;
    bottom: -50px;
    left: 0px;
    right: 0px;
    height: 50px;

    /** Extra personal styles **/
    text-align: center;
    line-height: 35px;
  }
</style> --}}
<style>
  /* p {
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
    border: 1px solid black;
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
    text-transform: UPPERCASE;
  }



  .cabecalho p {
    line-height: 1.8;
    font-weight: bold;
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

  .logo-pmmg {
    display: flex;
    justify-content: center;
    text-align: center;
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

  }

  footer {
    position: fixed;
    bottom: -60px;
    left: 0px;
    right: 0px;
    height: 50px;

    text-align: center;
    line-height: 35px;
  }

  .center-text {
    text-align: center;
  }

  table thead tr th {
    font-family: Arial, Helvetica, sans-serif;
    background-color: #2C2C2C;
    text-align: center;
  }

  table tbody tr td {
    font-family: Arial, Helvetica, sans-serif;
    border: 1px solid black;
    text-align: center;
    height: 15px;
    font-size: 12px;
    overflow: hidden;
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
    border: 1px solid black;
    color: white;
    text-align: center;
  }

  .headerData {
    background-color: #808080;
    color: black;
    font-weight: bold
    padding-top: 3px;
    text-align: center;
    text-transform: uppercase;
  }

  .bg-danger {
    background-color: #b71c1c;
    color: #FFF;
  } */


  /* Container principal */

  .container {
    width: 100%;
  }

  .header {
    position: relative;
  }
  /* clearfix: evita colapso da altura devido a floats */
  .header::after {              
    content: "";
    display: block;
    clear: both;
  }

  /* Bloco central do cabeçalho (texto) */
  .cabecalho {
    display: block;
    width: 400px;               
    height: 150px;
    float: left;                
    text-align: center;
    margin-top: 15px;
    padding-top: 4px;
  }

  .cabecalho p {
    line-height: 1.8;
    font-weight: bold;
    font-size: 17px;
  }

  .logo-apm,
  .logo-efas {
    display: block;
    background-color: #FFFFFF;
    width: 150px;
    height: 150px;
  }

  /* Lado esquerdo: flutua à esquerda */
  .logo-apm {
    float: left;
  }

  /* Lado direito: flutua à direita */
  .logo-efas {
    float: right;
  }


  .logo-apm img,
  .logo-efas img {
    margin-top: 25px;
    width: 150px;
    height: auto; /* evita distorção da imagem */
    display: block;
  }

  footer {
    position: fixed;
    bottom: -30px;          
    left: 0px;
    right: 0px;
    height: 50px;

    /* Estilos visuais */
    text-align: center;
    line-height: 35px;
    background: #FFFFFF; /* evita transparência sobre o conteúdo */
  }

  .profile-user-img {
    width: 70px;
    height: 70px;
    object-fit: cover; 
  }



  /* 
    =====================
    Tabelas
    ===================== 
  */

  table {
    background-color: #FFF;
    border-color: #FFF;
    border-bottom-width: medium;

    width: 100%;
    border-style: solid;
    border-width: thin;
    border-collapse: collapse;  /* bordas colapsadas: layout consistente */
  }

  table tbody tr td{
    font-family: Arial, Helvetica, sans-serif;
    border: 2px solid;
    background-color: #CCCCCC;
    border-color: #FFF;
    text-align:center;
    padding: 10px 10px 10px 5px;
    font-size: 10px;
  }

  /* 
    Regra genérica de borda para th/td (mantida),
    mas com especificidade menor que a de tbody td acima — não conflita. 
  */
  th,
  td {
    border: 1px solid #ddd;
  }

  /* Cabeçalho da tabela: mantém seu design */
  table thead tr th{
    border: 2px solid #FFF;
    background-color: #555555;
    color: white;
    padding-top: 3px;
    text-align: center;
    text-transform: uppercase;
    font-size: 0.6rem;
  }

  /* =====================
    (Opcional) Ajuste de impressão
    Se você gera PDF/print e precisa do rodapé deslocado,
    deixe como está. Para telas, pode neutralizar o offset:
  ====================== */
  /*
  @media screen {
    footer { bottom: 0; line-height: 50px; }
  }
  */


</style>

<body>

  <footer>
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
    <div class="header">
      <div class="logo-apm">
        <img src="{{ public_path('img/logo_apm.png') }}" alt="">
      </div>
      <div class="cabecalho" style="text-transform:UPPERCASE">
        <p> 
          Polícia Militar de Minas Gerais
          <br> 
          <span> Academia de Polícia Militar</span>
          <br> 
          <span style="font-size: 16px;">
            Escola de Formação e Aperfeiçoamento de Sargentos
          </span>
        </p>
      </div>
      <div class="logo-efas">
        <img src="{{ public_path('img/logo_efas.png') }}" alt="">
      </div>
    </div>

    <div style="clear: both;"></div>
    <br><br><br><br>
    <div>
      <table class="table">
        
        <thead>
          <tr>
            <th 
              colspan="10" 
              style="text-align:center; text-transform:UPPERCASE; font-size: 16px" 
            >
              Relatório de Viagens
            </th>
          </tr>
          <tr>
            <th>#</th>
            <th>Solicitante</th>
            <th>Pelotão</th>
            <th>Pedido</th>
            <th>Ida</th>
            <th>Volta</th>
            <th>Destino</th>
            <th>Despachante</th>
            <th>Despacho</th>
            <th>Status</th>
          </tr>

        </thead>
        <tbody>
          @forelse($viagens as $viagem)
          <tr>
            <td>{{ $countt++ }}</td>
            <td > 
              {{$viagem->pgrad_solicitante}}
              <span style="font-weight: bold; margin-rigth: 3px">
                {{ $viagem->militar_nome}}
              </span>
            </td>
            <td>{{ $viagem->pelotao_titulo }}</td>
            <td>
              {{ 
                \Carbon\Carbon::parse($viagem->created_at)->format('d/m/y') 
              }}
            </td>
            <td>
              {{ 
                \Carbon\Carbon::parse($viagem->data_ida)->format('d/m/y') 
              }}
            </td>
            <td>
              {{ 
                \Carbon\Carbon::parse($viagem->data_volta)->format('d/m/y') 
              }}
            </td>
            <td style="text-transform: UPPERCASE; font-size: 12px">
              {{ $viagem->destino }}
            </td>
            <td>
              {{$viagem->pgrad_despachante}}
              <span style="font-weight: bold; margin-rigth: 3px">
                {{ $viagem->despachante_nome ?? '—' }}
              </span>
            </td>
            <td>
              @if ($viagem->data_despacho)
                {{ 
                \Carbon\Carbon::parse($viagem->data_despacho)->format('d/m/y') 
                }}
              @else
                —
              @endif
            </td>
            <td style="text-transform: UPPERCASE; font-size: 9px">
              @php
                $statusLabels = [
                  1 => ['label' => 'Pendente', 'class' => 'text-secondary'],
                  2 => ['label' => 'Aprovada', 'class' => 'text-success'],
                  5 => ['label' => 'Cancelada', 'class' => 'text-warning'],
                  9 => ['label' => 'Rejeitada', 'class' => 'text-danger'],
                ];

                $status = $statusLabels[$viagem->status_viagem_id] 
                  ?? ['label' => 'Desconhecido', 'class' => 'text-muted'];
              @endphp

              <span class="{{ $status['class'] }}">{{ $status['label'] }}</span>
            </td>
            </td>
          </tr>
          @empty
          @endforelse

        </tbody>
      </table>
    </div>
</body>