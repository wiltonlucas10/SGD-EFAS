<style>
  @page {
    /* margin: 100px 25px 25px 25px; */
  }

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
</style>

<body>

  <footer>
    Gerado por {{ \Illuminate\Support\Facades\Auth::user()->militar->pgrad->sigla }} {!! \App\Util::negritoFuncional(
    \Illuminate\Support\Facades\Auth::user()->militar->nome_completo, \Illuminate\Support\Facades\Auth::user()->nome )
    !!} - {{ strftime('%d%H%M', strtotime('now')).''.ucwords(strftime('%b', strtotime('now'))).''.strftime('%y-',
    strtotime('now')).''.ucwords(strftime('%a', strtotime('now'))) }} - SGD EFSd
  </footer>


  <div class="container">
    <div class="header">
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
    </div>
    <div style="clear: both;"></div>

    <div>
      <!-- BODY -->
    </div>
</body>