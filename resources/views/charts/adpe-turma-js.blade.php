
	var barChartData = {
		labels: [
			@forelse($discentes as $p)
				'{{$p->pgrad->sigla}} {{$p->user->nome}}',
			@empty

			@endforelse
		],
		datasets: [{
			label: 'Nota média da turma',
			backgroundColor: '#1a237e',
			data: [
			@forelse($discentes as $d)
				{{ number_format($d->nota, 2) }},
			@empty

			@endforelse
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
					text: 'VISÃO ANALÍTICA POR PELOTÃO'
				},
				tooltips: {
					mode: 'index',
					intersect: false
				},
				responsive: true
			}
		});
