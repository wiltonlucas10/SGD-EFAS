
	var barChartData2 = {
		labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July','January', 'February', 'March', 'April', 'May', 'June', 'July'],
		datasets: [{
			label: 'Alfa',
			backgroundColor: '#1a237e',
			data: [
				1,
				45,
				23,
				19,
				66,
				14,
				27,
				1,
				45,
				23,
				19,
				66,
				14,
				27
			]
		}, {
			label: 'Bravo',
			backgroundColor: '#fbc02d',
			data: [
				0,
				24,
				12,
				34,
				66,
				14,
				27,
				0,
				24,
				12,
				34,
				66,
				14,
				27
			]
		}, {
			label: 'Charlie',
			backgroundColor: '#b71c1c',
			data: [
				0,
				24,
				23,
				57,
				0,
				14,
				27,
				0,
				24,
				12,
				34,
				66,
				14,
				27
			]
		}]

	};

		var ctx3 = document.getElementById('visao-geral-cas-grupos').getContext('2d');
		var ctx4 = document.getElementById('visao-geral-cas-2-grupos').getContext('2d');

		window.myBar3 = new Chart(ctx3, {
			type: 'bar',
			data: barChartData2,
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

		window.myBar4 = new Chart(ctx4, {
			type: 'bar',
			data: barChartData2,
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
