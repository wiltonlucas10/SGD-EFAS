<script type="text/javascript">


  window.onload = function() {
        //-------------
        //- PIE CHART -
        //-------------
        // Get context with jQuery - using jQuery's .get() method.
        $.get('{{ route('chart-pie-positivas-cas') }}').done(function(data){
          var pieChartCanvas = $('#chart-pie-positivas-cas').get(0).getContext('2d')
          // data = JSON.parse(object data);
          console.log(data);
          var pieData        =  data;
          var pieOptions     = {
            maintainAspectRatio : false,
            responsive : true,
          }
          //Create pie or douhnut chart
          // You can switch between pie and douhnut using the method below.
          var pieChart = new Chart(pieChartCanvas, {
            type: 'pie',
            data: pieData,
            options: pieOptions
          })
        })
        $.get('{{ route('chart-pie-negativas-cas') }}').done(function(data){
          var pieChartCanvas = $('#chart-pie-negativas-cas').get(0).getContext('2d')
          // data = JSON.parse(object data);
          console.log(data);
          var pieData        =  data;
          var pieOptions     = {
            maintainAspectRatio : false,
            responsive : true,
          }
          //Create pie or douhnut chart
          // You can switch between pie and douhnut using the method below.
          var pieChart = new Chart(pieChartCanvas, {
            type: 'pie',
            data: pieData,
            options: pieOptions
          })
        })

        //-------------
        //- PIE CHART -
        //-------------
        // Get context with jQuery - using jQuery's .get() method.
        var pieChartCanvas = $('#pieNegativas').get(0).getContext('2d')
        var pieDataNEG        =  {!! (new \App\Http\Controllers\ChartsController)->tiposFatosNegativos() !!};
        console.log(pieDataNEG)
        var pieOptions     = {
          maintainAspectRatio : false,
          responsive : true,
        }
        //Create pie or douhnut chart
        // You can switch between pie and douhnut using the method below.
        var pieChart = new Chart(pieChartCanvas, {
          type: 'pie',
          data: pieDataNEG,
          options: pieOptions
        })

  };
</script>
