<style>
  @page {
    /* margin: 100px 25px 25px 25px; */
  }

  td {
    padding: 10px 10px 10px 5px;
    text-align: center;
    font-size: 10px;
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

  .profile-user-img {
    width: 70px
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
      <table>
        <tr>
          <td class="profile-user-img">
            <img class="profile-user-img" id="foto" style="margin:0 auto;" src="{{ asset($discente->getUrlFoto()) }}"
              alt="User profile picture">
          </td>
          <td>
            <table>
              <tr>
                <th>
                  Nome:
                </th>
                <td style="font-size:14px">{{ $discente->pgrad->sigla }} {!!
                  \App\Util::negritoFuncional($discente->nome_completo, $discente->user->nome) !!}</td>
                <th>{{ $discente->pelotao != null?$discente->pelotao->titulo:'Nenhum pelotão' }}</th>
              </tr>
            </table>
            <table>
              <tr>
                <th>Fatos positivos:</th>
                <td>{{ $discente->fatos->where('data_hora', '>', $data_inicio)->where('data_hora', '<', $data_final)->
                    where('tipo_fato_id', 1)->where('status_fato_id', '<>', 1)->count() }}</td>
                <th>Fatos negativos:</th>
                <td>{{ $discente->fatos->where('data_hora', '>', $data_inicio)->where('data_hora', '<', $data_final)->
                    where('tipo_fato_id', 2)->where('status_fato_id', '<>', 1)->count() }}</td>
                <th>Fatos neutros:</th>
                <td>{{ $discente->fatos->where('data_hora', '>', $data_inicio)->where('data_hora', '<', $data_final)->
                    where('tipo_fato_id', 3)->where('status_fato_id', '<>', 1)->count() }}</td>
              </tr>
            </table>
          </td>
        </tr>
      </table>

      <table class="table">
        <thead>
          <tr>
            <th colspan="5" style="text-align:center; text-transform:UPPERCASE"> Relatório de fatos acadêmicos </th>
          </tr>
          <tr>
            <td colspan="5" style="text-align:right; font-size:10px"> De: {{ $data_inicio->format('d/m/Y') }} até: {{
              $data_final->format('d/m/Y') }} @if($limit != null) limitado em {{ $limit }} registros @endif</td>
          </tr>
          <tr>
            <th></th>
            <th>Comunicante</th>
            <th>Data</th>
            <th>descricao</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($fatos as $f)
          <tr>
            <th>{{ $count++ }}</th>
            <td>
              <p>{{ $f->comunicante->pgrad->sigla }} {!! \App\Util::negritoFuncional($f->comunicante->nome_completo,
                $f->comunicante->user->nome) !!}</p>
            </td>
            <td>{{ $f->data_hora->format('d/m/Y') }}</td>
            <td style="text-transform:UPPERCASE">{{ $f->descricao }}</td>
            <td></td>
          </tr>
          @empty
          <tr>
            <th colspan="5">Nenhum fato encontrado.</th>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
</body>