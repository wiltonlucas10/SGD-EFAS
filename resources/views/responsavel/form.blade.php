<!-- Stored in resources/views/responsavel/form.blade.php -->
@section('settings')

@endsection

@section('plugins.Select2', true)
@section('js')
<script>
    $(document).ready(function() {
        $('.js-responsavels').select2();
        var change = false;
        $('.js-responsavels').on('change', function(){
          change = true;
        });


        $('#save-responsavel').on('click', function(){

          if(change){
            var selecionados = $('#pelotoes').val();
            var militar_id = {{ $militar->id }};
            console.log(selecionados+" "+militar_id);

            $.post("{{ route('update-responsavel') }}", {
              "_token": "{{ csrf_token() }}",
              'militar_id' : militar_id,
              'pelotoes': selecionados})
            .done(function(data, success){
              if(success == 'success'){
                console.log("OK "+success);
                change = false;
                swal.fire('Alterações salva com sucesso!', 'OK');
              }
            })
            .fail(function(data){
              console.log(data.status_code+" "+success);
            });
          }
        });

    });
</script>
@stop
