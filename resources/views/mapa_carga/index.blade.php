
@extends('sgd-page')
@section('title', 'Militares')

@section('content_header')

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
      </ul>
    </div><br />
  @endif
  @if(session()->get('success'))
    <div class="alert alert-success">
      {{ session()->get('success') }}
    </div><br />
  @endif

  <h1>
    Mapa Carga
  </h1>

@stop

@section('content2')
  <div class="card" >

    <div class="card-body">
      {!! $table !!}
    </div>
  </div>
@stop

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">
    $(document).ready(function() {
      $('.table').DataTable();
      $('.delete').click(function(e){
            e.preventDefault() // Don't post the form, unless confirmed
            if (confirm('Tem certeza que quer excluir este Militar?')) {
                // Post the form
                $(e.target).closest('form').submit() // Post the surrounding form
            }
        });

        function resetSenha(){
          $('.btn-resetar-senha').on('click', function(){
            var user_id = $(this).attr('user_id');
            console.log(user_id);
            Swal.fire({
              title: 'Tem certeza?',
              text: "A senha deste militar voltará a ser o N° PM.",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#263238',
              cancelButtonColor: '#d33',
              cancelButtonText: 'Cancelar',
              confirmButtonText: 'Sim, resetar a senha.',
              preConfirm: function(result) {
                  return new Promise(function(resolve, reject) {
                      if (result) {
                          $.post("{{ route('resetar-senha') }}", {
                            'user_id' : user_id ,
                            "_token": "{{ csrf_token() }}"
                          })
                          .then(function(response){

                            Swal.fire(
                                  'Concluido',
                                  'A senha foi alterada para o N° PM',
                                  'success'
                                );
                          })
                          .catch(function(error){
                              Swal.fire(
                                  'Concluido',
                                  'ERRO:'+error.responseJSON.msg,
                                  'error'
                                );
                              console.log(error);
                          })
                      }

                  });
              },
              allowOutsideClick: () => !this.$swal.isLoading(),
            })
          });
        }
        resetSenha();
      $('input[type=search]').on('keyup', function(){
        resetSenha();
      });

    });
    </script>
@stop
