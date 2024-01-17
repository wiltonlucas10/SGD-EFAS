
	var barChartData = {
		labels: [
			@foreach( $camposAvaliados as $lc)
				'{{ $lc->campo->titulo }}',
			@endforeach
		],
		datasets: [{
			label: 'Alfa',
			backgroundColor: '#1a237e',
			data: [
			@foreach( $camposAvaliadosAlfa as $lc)
				'{{ $lc->qtd }}',
			@endforeach
			]
		}, {
			label: 'Bravo',
			backgroundColor: '#fbc02d',
			data: [
			@foreach( $camposAvaliadosBravo as $lc)
				'{{ $lc->qtd }}',
			@endforeach
			]
		}, {
			label: 'Charlie',
			backgroundColor: '#b71c1c',
			data: [
			@foreach( $camposAvaliadosCharlie as $lc)
				'{{ $lc->qtd }}',
			@endforeach
			]
		}]

	};

		var ctx = document.getElementById('visao-geral-cas').getContext('2d');
		var ctx2 = document.getElementById('visao-geral-cas-2').getContext('2d');

		window.myBar = new Chart(ctx, {
			type: 'horizontalBar',
			data: barChartData,
			options: {
				title: {
					display: true,
					text: 'VISÃO ANALÍTICA POR CORPO DE ALUNOS'
				},
				tooltips: {
					mode: 'index',
					intersect: false
				},
				responsive: true,
				scales: {
					xAxes: [{
						stacked: true,
					}],
					yAxes: [{
						stacked: true
					}]
				},
				plugins: {
		      stacked100: { enable: true }
		    }
			}
		});

		window.myBar2 = new Chart(ctx2, {
			type: 'horizontalBar',
			data: barChartData,
			options: {
				title: {
					display: true,
					text: 'VISÃO ANALÍTICA POR CORPO DE ALUNOS'
				},
				tooltips: {
					mode: 'index',
					intersect: false
				},
				responsive: true
			}
		});
