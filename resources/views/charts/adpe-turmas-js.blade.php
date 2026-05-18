
	var barChartData = {
		labels: [
			@foreach($pelotoes as $p)
				'{{$p->titulo}}',
			@endforeach
		],
		datasets: [{
			label: 'Nota média da turma',
			backgroundColor: '#1a237e',
			data: [
			@foreach($pelotoes as $p)
				{{ number_format($p->nota_media, 2, '.', '') }},
			@endforeach
			]
		}
		]

	};

		var ctx = document.getElementById('adpe-turmas').getContext('2d');

		window.myBar = new Chart(ctx, {
			type: 'bar',
			data: barChartData,
			options: {
				title: {
					display: true,
					text: 'VISÃO ANALÍTICA POR PELOTÕES'
				},
				tooltips: {
					mode: 'index',
					intersect: false
				},
				responsive: true
			}
		});
