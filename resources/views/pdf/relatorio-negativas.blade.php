<style>
  @page {
    /* margin: 100px 25px 25px 25px; */
  }

  td {
    text-align: center;
    font-size: 12px;
  }

  table {
    width: 100%;
    border-style: solid;
    border-width: thin;
    border-collapse: collapse;
    height: 10%;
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
    height: 120px;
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
    bottom: -60px;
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
    <!--<div class="header">
      <div class="logo-apm">
        <img src="{{ asset('img/logo-apm.png')}}" alt="">
      </div>
      <div class="logo-pmmg cabecalho">
        <img src="{{ asset('img/logo-pmmg.png') }}" alt="">
      </div>
      <div class="logo-efsd">
        <img src="{{ asset('img/logo-efsd.png')}}" alt="">
      </div>
    </div>-->
    
    <div style="clear: both;"></div>

    <div>
      <table class="table">
        <thead>
          <tr>
            <th colspan="7" style="text-align:center; text-transform:UPPERCASE">
              <h4>Relatório de fatos acadêmicos negativos por discente</h4>
            </th>
          </tr>
          <tr>
            <td colspan="7" style="text-align:right; font-size:8px; padding: 10px 10px 10px 5px;"> De: {{
              $data_inicio->format('d/m/Y') }} até: {{ $data_final->format('d/m/Y') }} @if($limit != null) limitado em
              {{ $limit }} registros @endif</td>
          </tr>
          <tr>
            <th></th>
            <th>Nome</th>
            <th>Turma</th>
            <th>Negativas</th>
            <th>AAC paga</th>
            <th>AAC devendo</th>
            <th>Positivas</th>
          </tr>
        </thead>
        <tbody>
          @forelse($discentes as $d)
          <tr>
            <th>{{ $count++ }}</th>
            <td style="text-align:left"> <a style="color:#000; text-decoration:none"
                href="{{ route('profile-id', ['id' => $d->user_id ]) }}">{{ $d->sigla }} {{ $d->nome }}</a> </td>
            <td>{{ $d->pelotao!=null?$d->pelotao->titulo:'' }}</td>
            <td>{{ $d->negativas }}</td>
            <td>{{ $d->aac_paga }}</td>
            <td>{{ $d->aac_devendo }}</td>
            <td>{{ $d->positivas }}</td>
          </tr>
          @empty
          @endforelse
          <tr>
            <th>Total</th>
            <td></td>
            <td></td>
            <td>{{ $total_negativas }}</td>
            <td>{{ $total_aac_paga }}</td>
            <td>{{ $total_aac_devendo }}</td>
            <td>{{ $total_positivas }}</td>
          </tr>
        </tbody>
      </table>
    </div>
</body>