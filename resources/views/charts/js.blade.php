{{-- <script type="text/javascript">


  window.onload = function() {
      
    $.get('{{ route('chart-pie-positivas-cas') }}').done(function(data){
      
      var pieChartCanvas = $('#chart-pie-positivas-cas').get(0).getContext('2d');
      //console.log(data);
      var pieData = data;
      var pieOptions = {
        maintainAspectRatio : false,
        responsive : true,
      }

      var pieChart = new Chart(pieChartCanvas, {
        type: 'pie',
        data: pieData,
        options: pieOptions
      });

      $('#total-positivas').text(data.totalPositivas);
    });

    $.get('{{ route('chart-pie-negativas-cas') }}').done(function(data){
      var pieChartCanvas = $('#chart-pie-negativas-cas').get(0).getContext('2d');
      //console.log(data);

      var pieData = data;
      var pieOptions = {
        maintainAspectRatio : false,
        responsive : true,
      }

      var pieChart = new Chart(pieChartCanvas, {
          type: 'pie',
          data: pieData,
          options: pieOptions
      });

      // Atualiza o total no DOM
      $('#total-negativas').text(data.totalNegativas);
    });


    var pieChartCanvas = $('#pieNegativas').get(0).getContext('2d')
    var pieDataNEG = {!! (new \App\Http\Controllers\ChartsController)->tiposFatosNegativos() !!};
    console.log('pieDataNEG', pieDataNEG)
    var pieOptions = {
      maintainAspectRatio : false,
      responsive : true,
    }

    var pieChart = new Chart(pieChartCanvas, {
      type: 'pie',
      data: pieDataNEG,
      options: pieOptions
    })

  };

$.get('{{ route('chart-bar-pelotoes')}}').done(function(areaChartData) {
  console.log('teste ---> ', areaChartData);
  var barChartCanvas = document.getElementById('chart-bar-pelotoes').getContext('2d');

  // Substituindo jQuery.extend por structuredClone
  var barChartData = structuredClone(areaChartData);

  var temp0 = areaChartData.datasets[0];
  var temp1 = areaChartData.datasets[1];
  barChartData.datasets[0] = temp1;
  barChartData.datasets[1] = temp0;

  var barChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    datasetFill: false
  };

  var barChart = new Chart(barChartCanvas, {
    type: 'bar',
    data: barChartData,
    options: barChartOptions
  });
});


 
</script> --}}


{{-- Funcional --}}
{{-- <script>
window.addEventListener('DOMContentLoaded', () => {
  window.dispatchEvent(new Event('resize'));





  // --- Gráfico de pizza positivas ---
  const piePosCanvas = document.getElementById('chart-pie-positivas-cas');
  if (piePosCanvas) {
    fetch('{{ route('chart-pie-positivas-cas') }}')
      .then(res => res.json())
      .then(data => {
        new Chart(piePosCanvas.getContext('2d'), {
          type: 'pie',
          data,
          options: { maintainAspectRatio: false, responsive: true }
        });
        document.getElementById('total-positivas').textContent = data.totalPositivas;
      })
      .catch(err => console.error(err));
  }


  // --- Gráfico de pizza negativas ---
  const pieNegCanvas = document.getElementById('chart-pie-negativas-cas');
  if (pieNegCanvas) {
    fetch('{{ route('chart-pie-negativas-cas') }}')
      .then(res => res.json())
      .then(data => {
        new Chart(pieNegCanvas.getContext('2d'), {
          type: 'pie',
          data,
          options: { maintainAspectRatio: false, responsive: true }
        });
        document.getElementById('total-negativas').textContent = data.totalNegativas;
      })
      .catch(err => console.error(err));
  }

  // --- Gráfico de pizza tipos fatos negativos (Blade) ---
  const pieNEGCanvas = document.getElementById('pieNegativas');
  if (pieNEGCanvas) {
    // const pieDataNEG = @json((new \App\Http\Controllers\ChartsController)->tiposFatosNegativos());
    const pieDataNEG = JSON.parse('@json((new \App\Http\Controllers\ChartsController)->tiposFatosNegativos())');

    new Chart(pieNEGCanvas.getContext('2d'), {
      type: 'pie',
      data: pieDataNEG,
      options: { maintainAspectRatio: false, responsive: true }
    });
  }



  // --- Gráfico de barras Pelotões---
  const barPelCanvas = document.getElementById('chart-bar-pelotoes');
  if (barPelCanvas) {
    fetch('{{ route('chart-bar-pelotoes') }}')
      .then(res => res.json())
      .then(data => {
        const barData = JSON.parse(JSON.stringify(data)); // clone compatível com browsers mais antigos

        // Invertendo datasets
        [barData.datasets[0], barData.datasets[1]] = [barData.datasets[1], barData.datasets[0]];

        new Chart(barPelCanvas.getContext('2d'), {
          type: 'bar',
          data: barData,
          options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            datasetFill: false,
            scales: {
              yAxes: [{
                ticks: {
                  beginAtZero: true,
                  min: 0,
                  stepSize: 20
                }
              }]
            }
          }
        });
      })
      .catch(err => console.error('Erro gráfico de barras pelotoes:', err));
  }

  // --- Gráfico de barras Monitores---
  const barMonCanvas = document.getElementById('chart-bar-monitores');
  if (barMonCanvas) {
    fetch('{{ route('chart-bar-monitores') }}')
      .then(res => res.json())
      .then(data => {
        const barData = structuredClone(data);
        // Invertendo datasets
        [barData.datasets[0], barData.datasets[1]] = [barData.datasets[1], barData.datasets[0]];

        new Chart(barMonCanvas.getContext('2d'), {
          type: 'bar',
          data: barData,
          options: { responsive: true, maintainAspectRatio: false, datasetFill: false }
        });
      })
      .catch(err => console.error('Erro gráfico de barras monitores:', err));
  }

  // --- Gráfico de linhas Fatos por mês ---
  const lineFatosCanvas = document.getElementById('chart-line-fatos');
  if (lineFatosCanvas) {
    fetch('{{ route('chart-line-fatos') }}')
      .then(res => res.json())
      .then(data => {
        new Chart(lineFatosCanvas.getContext('2d'), {
          type: 'line',
          data: data,
          options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
              x: { beginAtZero: true },
              y: { beginAtZero: true }
              
            }
          }
        });
      })
      .catch(err => console.error('Erro gráfico de linhas:', err));
  }

  const doughnutCNH = document.getElementById('chart-doughntu-cnh').getContext('2d');
  if (doughnutCNH) {
    fetch('{{ route('chart-doughnuts-cnh') }}')
    .then(response => response.json())
    .then(data => {
      new Chart(doughnutCNH, {
        type: 'doughnut',
        data: data,
        options: {
          responsive: true,
          plugins: {
            legend: {
              position: 'bottom'
            }
          }
        }
      });
    });
  }

  const doughnutCredenciamento = document.getElementById('chart-doughntu-credenciamento').getContext('2d');
  if (doughnutCredenciamento) {
    fetch('{{ route('chart-doughnuts-credenciamento') }}')
    .then(response => response.json())
    .then(data => {
      new Chart(doughnutCredenciamento, {
        type: 'doughnut',
        data: data,
        options: {
          responsive: true,
          plugins: {
            legend: {
              position: 'bottom'
            }
          }
        }
      });
    });
  }



  const pieVeiculoParticular = document.getElementById('chart-pie-veiculo-particular').getContext('2d');
  if (pieVeiculoParticular) {
    fetch('{{ route('chart-pie-veiculo-particular') }}')
    .then(response => response.json())
    .then(data => {
      new Chart(pieVeiculoParticular, {
        type: 'pie',
        data: data,
        options: {
          responsive: true,
          plugins: {
            legend: {
              position: 'top'
            }
          }
        }
      });
    });
  }
  
  const pieArmaParticular = document.getElementById('chart-pie-arma-particular').getContext('2d');
  if (pieArmaParticular) {
    fetch('{{ route('chart-pie-arma-particular') }}')
    .then(response => response.json())
    .then(data => {
      new Chart(pieArmaParticular, {
        type: 'pie',
        data: data,
        options: {
          responsive: true,
          plugins: {
            legend: {
              position: 'top'
            }
          }
        }
      });
    });
  }

  const barEstadoCivil = document.getElementById('chart-bar-estado-civil');
  if (barEstadoCivil) {
    fetch('{{ route('chart-bar-estado-civil') }}')
      .then(res => res.json())
      .then(data => {
        new Chart(barEstadoCivil.getContext('2d'), {
          type: 'bar',
          data: data,
          options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
              display: false 
            },
            tooltips: {
              enabled: true
            },
            scales: {
              yAxes: [{
                ticks: {
                  beginAtZero: true,
                  precision: 0
                }
              }]
            }
          }
        });
      })
      .catch(err => console.error('Erro gráfico de barras estado civil:', err));
  }

  const barEscolaridade = document.getElementById('chart-bar-escolaridade');
  if (barEscolaridade) {
    fetch('{{ route('chart-bar-escolaridade') }}')
      .then(res => res.json())
      .then(data => {
        new Chart(barEscolaridade.getContext('2d'), {
          type: 'bar',
          data: data,
          options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
              display: false 
            },
            tooltips: {
              enabled: true
            },
            scales: {
              yAxes: [{
                ticks: {
                  beginAtZero: true,
                  precision: 0
                }
              }]
            }
          }
        });
      })
      .catch(err => console.error('Erro gráfico de barras escolaridade:', err));
  }





  const barFaixaIdade = document.getElementById('chart-bar-faixa-idade');
  if (barFaixaIdade) {
    fetch('{{ route('chart-bar-faixa-idade') }}')
      .then(res => res.json())
      .then(data => {
        if (data.error) {
          console.error('Erro gráfico de barras faixa idade:', data.error);
          return;
        }

        new Chart(barFaixaIdade.getContext('2d'), {
          type: 'bar',
          data: data,
          options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: false },
            tooltips: { enabled: true },
            scales: {
              yAxes: [{
                ticks: { beginAtZero: true, precision: 0 }
              }]
            }
          }
        });
      })
      .catch(err => console.error('Erro gráfico de barras faixa idade:', err));
  }

  const pieSexo = document.getElementById('chart-pie-sexo').getContext('2d');
  if (pieSexo) {
    fetch('{{ route('chart-pie-sexo') }}')
    .then(response => response.json())
    .then(data => {
      new Chart(pieSexo, {
        type: 'pie',
        data: data,
        options: {
          responsive: true,
          plugins: {
            legend: {
              position: 'top'
            }
          }
        }
      });
    });
  }

});

</script> --}}

<script>
window.addEventListener('DOMContentLoaded', () => {
  window.dispatchEvent(new Event('resize'));

  // ------------------------------
  // Variáveis globais dos gráficos
  // ------------------------------
  let myLineChartFatos;
  const lineFatosCanvas = document.getElementById('chart-line-fatos');

  // ------------------------------
  // Função para criar/atualizar gráfico de linhas
  // ------------------------------
  function atualizarGraficoLinhas(pelotao = '', nome = '') {
    if (!lineFatosCanvas) return;

    fetch(`{{ route('chart-line-fatos') }}?select_pelotao=${pelotao}&nome=${nome}`)
      .then(res => res.json())
      .then(data => {
        if (myLineChartFatos) {
          myLineChartFatos.data.labels = data.labels;
          myLineChartFatos.data.datasets = data.datasets;
          myLineChartFatos.update();
        } else {
          myLineChartFatos = new Chart(lineFatosCanvas.getContext('2d'), {
            type: 'line',
            data: data,
            options: {
              responsive: true,
              maintainAspectRatio: false,
              scales: {
                x: { beginAtZero: true },
                y: { beginAtZero: true }
              }
            }
          });
        }
      })
      .catch(err => console.error('Erro gráfico de linhas:', err));
  }

  // ------------------------------
  // Inicialização do gráfico de linhas
  // ------------------------------
  atualizarGraficoLinhas();

  // ------------------------------
  // Captura do submit do formulário de filtros
  // ------------------------------
  const formFiltro = document.getElementById('chart-line-filtro');
  if (formFiltro) {
    formFiltro.addEventListener('submit', (e) => {
      e.preventDefault();
      const pelotao = document.getElementById('select_pelotao').value;
      const nome = document.getElementById('nome').value;
      atualizarGraficoLinhas(pelotao, nome);
    });
  }

  // ------------------------------
  // Gráfico de pizza positivas
  // ------------------------------
  const piePosCanvas = document.getElementById('chart-pie-positivas-cas');
  if (piePosCanvas) {
    fetch('{{ route('chart-pie-positivas-cas') }}')
      .then(res => res.json())
      .then(data => {
        new Chart(piePosCanvas.getContext('2d'), {
          type: 'pie',
          data,
          options: { maintainAspectRatio: false, responsive: true }
        });
        document.getElementById('total-positivas').textContent = data.totalPositivas;
      })
      .catch(err => console.error(err));
  }

  // ------------------------------
  // Gráfico de pizza negativas
  // ------------------------------
  const pieNegCanvas = document.getElementById('chart-pie-negativas-cas');
  if (pieNegCanvas) {
    fetch('{{ route('chart-pie-negativas-cas') }}')
      .then(res => res.json())
      .then(data => {
        new Chart(pieNegCanvas.getContext('2d'), {
          type: 'pie',
          data,
          options: { maintainAspectRatio: false, responsive: true }
        });
        document.getElementById('total-negativas').textContent = data.totalNegativas;
      })
      .catch(err => console.error(err));
  }

  // ------------------------------
  // Gráfico de pizza tipos fatos negativos (Blade)
  // ------------------------------
  const pieNEGCanvas = document.getElementById('pieNegativas');
  if (pieNEGCanvas) {
    const pieDataNEG = JSON.parse('@json((new \App\Http\Controllers\ChartsController)->tiposFatosNegativos())');
    new Chart(pieNEGCanvas.getContext('2d'), {
      type: 'pie',
      data: pieDataNEG,
      options: { maintainAspectRatio: false, responsive: true }
    });
  }

  // ------------------------------
  // Gráficos de barras (Pelotões, Monitores, Estado Civil, Escolaridade, Faixa Idade)
  // ------------------------------
  const graficosBarras = [
    { id: 'chart-bar-pelotoes', route: '{{ route('chart-bar-pelotoes') }}' },
    { id: 'chart-bar-monitores', route: '{{ route('chart-bar-monitores') }}' },
    { id: 'chart-bar-estado-civil', route: '{{ route('chart-bar-estado-civil') }}', hideLegend: true },
    { id: 'chart-bar-escolaridade', route: '{{ route('chart-bar-escolaridade') }}', hideLegend: true },
    { id: 'chart-bar-faixa-idade', route: '{{ route('chart-bar-faixa-idade') }}', hideLegend: true }
  ];

  graficosBarras.forEach(graf => {
  const canvas = document.getElementById(graf.id);
  if (!canvas) return;

  fetch(graf.route)
    .then(res => res.json())
    .then(data => {
      const barData = structuredClone(data);
      new Chart(canvas.getContext('2d'), {
        type: 'bar',
        data: barData,
        options: {
          responsive: true,
          maintainAspectRatio: false,
          datasetFill: false,
          legend: {
            display: !graf.hideLegend
          },
          scales: {
            yAxes: [{
              ticks: { beginAtZero: true, precision: 0 }
            }]
          }
        }
      });
    })
    .catch(err => console.error(`Erro gráfico ${graf.id}:`, err));
});

  // ------------------------------
  // Gráficos Doughnut / Pie adicionais
  // ------------------------------
  const outrosGraficos = [
    { id: 'chart-doughntu-cnh', type: 'doughnut', route: '{{ route('chart-doughnuts-cnh') }}', legend: 'bottom' },
    { id: 'chart-doughntu-credenciamento', type: 'doughnut', route: '{{ route('chart-doughnuts-credenciamento') }}', legend: 'bottom' },
    { id: 'chart-pie-veiculo-particular', type: 'pie', route: '{{ route('chart-pie-veiculo-particular') }}', legend: 'top' },
    { id: 'chart-pie-arma-particular', type: 'pie', route: '{{ route('chart-pie-arma-particular') }}', legend: 'top' },
    { id: 'chart-pie-sexo', type: 'pie', route: '{{ route('chart-pie-sexo') }}', legend: 'top' }
  ];

  outrosGraficos.forEach(graf => {
    const canvasEl = document.getElementById(graf.id);
    if (!canvasEl) return;
    fetch(graf.route)
      .then(res => res.json())
      .then(data => {
        new Chart(canvasEl.getContext('2d'), {
          type: graf.type,
          data,
          options: {
            responsive: true,
            plugins: { legend: { position: graf.legend } }
          }
        });
      })
      .catch(err => console.error(`Erro gráfico ${graf.id}:`, err));
  });

});
</script>
