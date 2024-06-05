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
    <!--s<div class="header">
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
            <img class="profile-user-img" id="foto" style="margin:0 auto;" src="{{ asset($monitor->getUrlFoto()) }}"
              alt="User profile picture">
          </td>
          <td>
            <table>
              <tr>
                <th>
                  Nome:
                </th>
                <td style="font-size:14px">{{ $monitor->pgrad->sigla }} {!!
                  \App\Util::negritoFuncional($monitor->nome_completo, $monitor->user->nome) !!}</td>
                <th></th>
              </tr>
            </table>
            <table>
              <tr>
                <th>Fatos positivos:</th>
                <td>

                </td>
                <th>Fatos negativos:</th>
                <td>

                </td>
                <th>Fatos neutros:</th>
                <td>

                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>


      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th>Turma</th>
            <th>Positivas</th>
            <th>Negativas</th>
            <th>Total </th>
          </tr>
        </thead>
        <tbody>
          <?php $total_positivas = 0; $total_negativas = 0; ?>
          @forelse(App\Pelotao::where('titulo', 'like', '%TURMA%')->get() as $p)
          <?php
          // <!-- Conta os fatos positivos arquivados com registro. -->
          $qtd_positivas = App\Fato::where('tipo_fato_id', 1)->where('status_fato_id', 2)->
          join('militars', 'militars.id', '=', 'fatos.comunicado_id')->
          join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')->

          where('pelotaos.id', $p->id)->
          where('fatos.comunicante_id', $monitor->id)
          ->where('data_hora', '>', $data_inicio != null?$data_inicio:'0000-00-00')
          ->where('data_hora', '<', $data_final)
          ->count();
          // <!-- Conta os fatos negativos que não foram arquivados sem registro. -->
          $qtd_negativas = App\Fato::where('tipo_fato_id', 2)->where('status_fato_id','<>', 3)->
          join('militars', 'militars.id', '=', 'fatos.comunicado_id')->
          join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')->
          where('pelotaos.id', $p->id)->
          where('fatos.comunicante_id', $monitor->id)
          ->where('data_hora', '>', $data_inicio != null?$data_inicio:'0000-00-00')
          ->where('data_hora', '<', $data_final)
          ->count();
          $total = $qtd_positivas + $qtd_negativas;

          //calcula a quantidade total, para isso acrescenta a quantidade de positivas e negativas nas respectivas variaveis
          $total_positivas += $qtd_positivas;
          $total_negativas += $qtd_negativas;

         ?>
          <tr>
            <th> <a
                href="{{ route('relatorio-cfas-monitor-detalhado', array('monitor' => $monitor->id, 'pelotao'=> $p->id, 'data_inicio' => $data_inicio, 'data_final' => $data_final )) }}">{{
                $p->titulo }}</a> </th>
            <td>{{ $qtd_positivas }}</td>
            <td>{{ $qtd_negativas }}</td>
            <td>{{ $total }}</td>
          </tr>
          @empty
          @endforelse

          <tr>
            <th>Total</th>
            <td>{{ $total_positivas }}</td>
            <td>{{ $total_negativas }}</td>
            <td>{{ $total_positivas + $total_negativas}}</td>
          </tr>
        </tbody>
      </table>

    </div>
</body>