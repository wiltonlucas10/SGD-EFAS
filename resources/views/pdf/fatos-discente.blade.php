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
  object-fit: cover; /* preenche sem distorcer (suportado amplamente) */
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
    <br><br>
    <div>
      
      <table>
        <tr>

          <td class="profile-user-img">
            <img 
              class="profile-user-img" 
              id="foto" 
              style="margin:0 auto;" 
              src="{{ $discente->getUrlFoto() }}"
              alt="User profile picture"
            />
          </td>

          <td>
            
            <table>
              <tr>
                <td style="font-size:14px">
                  <span 
                    style="font-weight: bold; text-transform:uppercase"
                  >
                    Nome:
                  </span> 
                  {{ $discente->pgrad->sigla }} 
                  {!!
                    \App\Util::negritoFuncional(
                      $discente->nome_completo, 
                      $discente->user->nome
                    ) 
                  !!}
                </td>
                
                <td>
                  {{ 
                    $discente->pelotao != null
                      ? $discente->pelotao->titulo
                      : 'Nenhum pelotão' 
                  }}
                </td>
              
              </tr>
            </table>

            <table>
              <tr>
                <td>
                  Fatos positivos:
                  {{ 
                    $discente->fatos
                      ->where('data_hora', '>', $data_inicio)
                      ->where('data_hora', '<', $data_final)
                      ->where('tipo_fato_id', 1)
                      ->where('status_fato_id', '<>', 1)
                      ->count() 
                  }}
                </td>
                
                
                <td>
                  Fatos negativos:
                  {{ 
                    $discente->fatos
                      ->where('data_hora', '>', $data_inicio)
                      ->where('data_hora', '<', $data_final)
                      ->where('tipo_fato_id', 2)
                      ->where('status_fato_id', '<>', 1)
                      ->count() 
                  }}
                </td>
                <td>
                  Fatos neutros:
                  {{ 
                    $discente->fatos
                      ->where('data_hora', '>', $data_inicio)
                      ->where('data_hora', '<', $data_final)
                      ->where('tipo_fato_id', 3)
                      ->where('status_fato_id', '<>', 1)
                      ->count() 
                  }}
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>

      <br>
      
      <table class="table">
        <thead>
          
          <tr>
            <th 
              colspan="6" 
              style="text-align:center; text-transform:UPPERCASE"
            > 
              <h3>
                Relatório de fatos acadêmicos
                <br> 
                De: {{ $data_inicio->format('d/m/Y') }} 
                até: {{ $data_final->format('d/m/Y') }} 
                @if($limit != null) 
                  limitado em {{ $limit }} registros 
                @endif
              </h3>
            </th>
          </tr>
          
          <tr>
            <th>#</th>
            <th>Comunicante</th>
            <th>Data</th>
            <th>Descricao</th>
            <th>Tipo Fato</th>
            <th>Status Fato</th>
          </tr>
        </thead>
        <tbody>
          @forelse($fatos as $f)
          <tr>
            <td width="5%">{{ $count++ }}</td>
            <td width="15%">
              <p>
                {{ $f->comunicante->pgrad->sigla }} 
                {!! 
                  \App\Util::negritoFuncional(
                    $f->comunicante->nome_completo,
                    $f->comunicante->user->nome
                  ) 
                !!}
              </p>
            </td>
            <td 
              width="5%" 
              style="text-transform: uppercase; font-weight: bold;"
            >
              {{ $f->data_hora->format('d/m/Y') }}
            </td>
            <td
              width="45%" 
              style="text-transform: uppercase; text-align: justify" 
            >
              {{ $f->descricao }}
            </td>
            <td 
              width="12%" 
              style="text-transform: uppercase; font-weight: bold;"
            >
              {{$f->tipo_fato->titulo}}
            </td>
            <td 
              width="18%" 
              style="text-transform: uppercase; font-weight: bold;"
            >
              {{$f->status->titulo}}
            </td>
          </tr>
          @empty
          <tr>
            <th colspan="5">Nenhum fato encontrado.</th>
          </tr>
         
          @endforelse
        </tbody>
      </table>
    </div>
    {{--
      Imprime o que está chegando na view, variável ($fatos) 
      <pre>{{ json_encode($fatos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre> 
    --}}
</body>