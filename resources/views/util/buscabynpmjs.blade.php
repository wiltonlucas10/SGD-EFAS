
    $(document).ready(function() {

      $("#buscaOnpm-overlay").hide();
      $('#buscaOnpm-input').on('keyup', function () {
        buscaOnpm($(this).val());
      });


      function buscaOnpm(text){
        if(text.length > 3){
          $("#buscaOnpm-overlay").show();
          $.post( "{{ route('buscaOnpm') }}", { "_token": "{{ csrf_token() }}", 'text': text })
              .done(function( data ) {
                var lista = ''
                $.each(data, function(i, item) {
                  lista += '<div class="user-block">  <img class="img-circle" src="'+item.url_foto+'" alt="User Image"><span class="username"><a href="javascript:void(0)" class="linkNumeroPM" militarid="'+item.id+'" militarnpm="'+item.user.nro_policia+'">'+ item.pgrad.sigla + ' ' + item.user.nome +'</a></span><span class="description">'+ item.user.nro_policia + ', ' + item.nome_completo +'</span></div><hr style="margin:50px 10px 10px 10px;">';
                });
                $('#target-buscaOnpm').html(lista);
                $("#buscaOnpm-overlay").hide();

                $('.linkNumeroPM').on('click', function(){
                    $('input[target-npm=true]').val($(this).attr('militarnpm'));
                    $('input[target-militar-id=true]').val($(this).attr('militarid'));
                    $('input[target-npm=true]').focus();
                    $('#buscaOnpm').modal('toggle');
                });
              });
        }
      };

    });
