<style>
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
  font-size: 0.8rem;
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
    {{ 
      \Illuminate\Support\Facades\Auth::user()->militar->pgrad->sigla 
    }} 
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


  <div class="container" style=" margin-bottom: 60px;">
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
      <table>
        <tr>
          <td colspan="2" style="background-color: #555555;">
            <span 
              style="
                text-align:center; 
                text-transform:UPPERCASE; 
                font-weight: bold;
                font-size: 16px;
                
                color: #FFF;
              "
            >
              relatório de cfa por monitor
            </span>
          </td>
        </tr>
        <tr>
      <td class="profile-user-img" style="vertical-align: middle; text-align: center; height: 150px;">
    <img 
        class="profile-user-img img-fluid img-circle"
        id="foto"
        src="{{ public_path('img/militar.png') }}"
        alt="User profile picture"
        style="width: 70px; height: 70px; object-fit: cover; display: inline-block;"
    />
</td>

           
          <td >
            {{-- <tr>
              <td style="font-size:14px">
                <span 
                  style="font-weight: bold; text-transform:uppercase"
                >
                  monitor:
                </span> 
                {{ $monitor->pgrad->sigla }} 
                {!!
                  \App\Util::negritoFuncional(
                    $monitor->nome_completo, 
                    $monitor->user->nome
                  ) 
                !!}
              </td>
            </tr> --}}
             <!-- Tabela interna para organizar linhas -->
            <table style="width: 100%; border-collapse: collapse;">
              <!-- Linha 1: Nome do monitor -->
              <tr>
                <td style="font-size: 16px;">
                  <span 
                    style="font-weight: bold; text-transform:uppercase"
                  >
                    monitor:
                  </span> 
                  {{ $monitor->pgrad->sigla }} 
                  {!!
                    \App\Util::negritoFuncional(
                      $monitor->nome_completo, 
                      $monitor->user->nome
                    ) 
                  !!}
                </td>
              </tr>

              <!-- Linha 2: Nome do pelotão -->
              <tr>
                <td style="font-size: 16px; font-weight: bold;">
                  {{ $pelotao_titulo }} 
                </td>
              </tr>

              <!-- Linha 3: Positivas, Negativas e Total -->
              <tr>
                <td>
                  <table style="width: 100%; border-collapse: collapse; text-align: center;">
                    <tr style=";text-transform:uppercase">
                      <td style="font-weight: bold; color: green; font-size:16px">Positivas: {{ $total_positivas }}</td>
                      <td style="font-weight: bold; color: red; font-size:16px">Negativas: {{ $total_negativas }}</td>
                      <td style="font-weight: bold; font-size:16px">Total: {{ $total_positivas + $total_negativas }}</td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
            
          </td>
            
     
        </tr>

      </table>


      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th class="w-25">Nome</th>
            <th class="w-25">Positivas</th>
            <th class="w-25">Negativas</th>
            <th class="w-25">Total </th>
          </tr>
        </thead>
        <tbody>
          <?php $total_positivas = 0; $total_negativas = 0; ?>
          @forelse($discentes as $d)

            <tr class="text-uppercase text-center">
              <td class="align-middle"> 
                {{ $d->pgrad->sigla }} {{ $d->user->nome }}
              </td>
              <td class="align-middle"> {{ $d->positivas }}</td>
              <td class="align-middle"> {{ $d->negativas }} </td>
              <td class="align-middle"> {{ $d->positivas + $d->negativas }} </td>
              <?php
                $total_positivas += $d->positivas;
                $total_negativas += $d->negativas;
              ?>
            </tr>
            @empty
          @endforelse
    
        </tbody>
      </table>
    </div>
  </div>
</body>