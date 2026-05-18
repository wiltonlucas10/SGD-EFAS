@extends('sgd-page')

@section('content_header')
  @if(session()->get('success'))
    <div class="alert alert-success"  role="alert">
      {!! session()->get('success') !!}
    </div><br />
  @endif

  @if(session()->get('danger'))
    <div class="alert alert-danger"  role="alert">
      {!! session()->get('danger') !!}
    </div><br />
  @endif
@stop

@section('content')

<div class="card">
  <div class="card-header bg-primary">
    <h4 class="text-center text-uppercase font-weight-bold">
      validar viagens
    </h4>
  </div>

  <div class="card-body">
    <form action="{{ route($route) }}" method="get">
      <div class="d-flex flex-column my-1">
        <div class="row justify-content-center mb-4">
          <select 
            class="form-control col-2 text-center" 
            name="search_pelotao_id"
          >
            <option value="">TODAS</option>
            @forelse($pelotoes as $p)
              <option 
                value="{{ $p->id }}" 
                @if($search_pelotao_id == $p->id) 
                  selected 
                @endif
              >
                {{ $p->titulo }}
              </option>
            @empty
              <option value="" disabled>
                Nenhuma turma disponível
              </option>
            @endforelse
          </select>
          <input 
            class="form-control col-3 ml-2 mr-1" 
            type="text" 
            placeholder="Nome funcional sem P/Grad" 
            name="search_militar" 
            value="{{ $search_militar != '' ? $search_militar : '' }}"
          />
          <button type="submit" class="btn btn-primary">
            <i class="fa fa-filter" aria-hidden="true"></i>
          </button>
        </div>
        <!-- <input type="hidden" name="search" value="buscar" class="col"> -->
      </div>
    </form>
   

    <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
      <table class="table table-hover w-100" style="table-layout: fixed;">
        <thead 
          class="bg-dark text-uppercase text-white text-center align-middle" 
          style="
            position: sticky; 
            top: 0; 
            z-index: 1
          "
        >
          <tr>
            <th style="width: 10%">Pelotão</th>
            <th>Nome</th>
            <th style="width: 10%">Data Ida</th>
            <th style="width: 15%">Data Retorno</th>
            <th>Destino</th>
            <th>
              <div class="d-flex justify-content-around">
                <a 
                class="btn btn-success aprovar-todas mr-2 text-white"
                id="validarTodas"
                style="display: none; font-size: 0.9em" 
                >
                  todas <i class="fas fa-thumbs-up text-white"></i>
                </a>
                 <a 
                  class="btn btn-danger reprovar-todas mr-2 text-white"
                  id="reprovarTodas"
                  style="display: none; font-size: 0.9em" 
                >
                  todas <i class="fas fa-thumbs-down text-white"></i>
                </a>
              </div>
            </th>
            <th style="width: 10%">Ficha</th>
          </tr>
        </thead>
        <tbody>
          @forelse($viagens as $v)
            <tr class="text-center text-uppercase">
              <td class="align-middle">
                {{ $v->militar->pelotao->titulo }}
              </td>
              <td class="align-middle">
                {{ $v->militar->pgrad->sigla }} 
                {!! 
                  \App\Util::negritoFuncional(
                    $v->militar->nome_completo, $v->militar->user->nome
                  ) 
                !!}
              </td>
              <td class="align-middle">
                {{ $v->data_ida->format('d/m/Y') }}
              </td>
              <td class="align-middle">
                {{ $v->data_volta->format('d/m/Y') }}
              </td>
              <td class="align-middle">{{ $v->destino }}</td>
              <td class="align-middle">
                <div class="d-flex justify-content-center align-items-center">
                  @if($v->status->id == 1)
                    <a 
                      href="javascript:void(0)" 
                      class="btn btn-default aprovar mr-2" 
                      viagem-id="{{ $v->id }}" 
                      pelotao-id="{{ $v->militar->pelotao->id }}" 
                      data-toggle="tooltip" 
                      title="Aprovar"
                    >
                      <i class="fas fa-thumbs-up text-success"></i>
                    </a>
                    <a 
                      href="{{ route('reprovar-viagem', $v->id) }}" 
                      class="btn btn-default" 
                      data-toggle="tooltip" 
                      title="Reprovar"
                    >
                      <i class="fas fa-thumbs-down text-danger"></i>
                    </a>
                  @endif
                </div>
              </td>
              <td class="align-middle">
                <a 
                  href="{{ route('viagem', $v->id) }}"
                  target="_blank" 
                  class="btn btn-default"
                  data-toggle="tooltip" 
                  data-placement="top" 
                  title="Dados da Solicitação" 
                >
                  <i class="fa fa-eye"></i>
                </a> 
              </td>

            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center">Nenhuma viagem solicitada.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@section('plugins.Datatables', true)

@section('js')
  <script type="text/javascript">
    $(document).ready(function() {

      let platoonValue = $('select[name="search_pelotao_id"]').val();
      let selectTravels = @json($viagens);



      if (platoonValue !== "" && selectTravels.total > 1) {
        document.getElementById('validarTodas').style.display = 'block';
        document.getElementById('reprovarTodas').style.display = 'block';
        //document.getElementById('rejeitarTodas').style.display = 'block';
      } 

      // if (platoonValue !== "" && viagens.total > 1) {
      //   $('#validarTodas').removeClass('d-none').show();
      // } else {
      //   $('#validarTodas').addClass('d-none').hide();
      // }

      $('.reprovar-todas').on('click', function(e) {
        const texto = "Deseja acrescentar alguma observação aos discentes, referente à reprovação?";

        Swal.fire({
          title: '<i class="fas fa-envelope-open-text fa-3x" style="color:#333"></i>',
          html: texto,
          showCancelButton: true,
          confirmButtonColor: '#263238',
          cancelButtonColor: '#263238',
          cancelButtonText: 'Não, Reprovar apenas',
          confirmButtonText: 'Sim, acrescentar observação'
        }).then((result) => {
          if (result.value) {
            Swal.fire({
              title: 'Digite a observação no campo abaixo.',
              input: 'text',
              inputPlaceholder: 'Escreva sua observação aqui...'
            }).then((result) => {
              if (result.value !== undefined) {
                const requests = [];

                for (let i = 0; i < selectTravels.data.length; i++) {
                  //console.log("entrei no for")
                  
                  let url = selectTravels.data[i].id;
                  console.log(url);
                  let formData = new FormData();
                  formData.append('obs', result.value);
                  formData.append('_token', '{{ csrf_token() }}');

                  requests.push(
                    $.ajax({
                      url: '{{ route('reprovar-viagem', '') }}/' + url,
                      data: formData,
                      processData: false,
                      contentType: false,
                      type: 'GET'
                    })
                  );
                }

                console.log(requests)

                Promise.all(requests)
                  .then(function(responses) {
                    Swal.fire('OK', 'Todas as viagens foram reprovadas com sucesso!', 'success')
                      .then(() => location.reload());
                  })
                  .catch(function(error) {
                    Swal.fire('Erro', 'Alguma das requisições falhou!', 'error');
                    console.error(error);
                  });

                // console.log(requests);
              }
            });
          }
          // Se o usuário escolher não adicionar observação
          else if (result.dismiss === Swal.DismissReason.cancel) {
            const requests = [];

            for (let i = 0; i < selectTravels.data.length; i++) {
              let url = selectTravels.data[i].id;
              console.log(url)
              let formData = new FormData();
              formData.append('obs', '');
              formData.append('_token', '{{ csrf_token() }}');

              requests.push(
                $.ajax({
                  url: '{{ route('reprovar-viagem', '') }}/' + url,
                  data: formData,
                  processData: false,
                  contentType: false,
                  type: 'GET'
                })
              ); 
            }

            Promise.all(requests)
              .then(function(responses) {
                Swal.fire('OK', 'Todas as viagens foram reprovadas com sucesso!', 'success')
                  .then(() => location.reload());
              })
              .catch(function(error) {
                Swal.fire('Erro', 'Alguma das requisições falhou!', 'error');
                console.error(error);
              });
          }
        });
      });


      $('.aprovar-todas').on('click', function(e) {
        const texto = "Deseja acrescentar alguma observação aos discentes, referente à viagem?";
        
        Swal.fire({
          title: '<i class="fas fa-envelope-open-text fa-3x" style="color:#333"></i>',
          html: texto,
          showCancelButton: true,
          confirmButtonColor: '#263238',
          cancelButtonColor: '#263238',
          cancelButtonText: 'Não, Aprovar apenas',
          confirmButtonText: 'Sim, acrescentar observação'
        }).then((result) => {
    
          // Se o usuário escolher adicionar observação
          if (result.value) {
            Swal.fire({
              title: 'Digite a observação no campo abaixo.',
              input: 'text',
              inputPlaceholder: 'Escreva sua observação aqui...'
            }).then((result) => {
              if (result.value !== undefined) {
                const requests = [];

                for (let i = 0; i < selectTravels.data.length; i++) {
                  console.log("entrei no for")
                  let url = selectTravels.data[i].id;
                  let formData = new FormData();
                  formData.append('obs', result.value);
                  formData.append('_token', '{{ csrf_token() }}');

                  requests.push(
                    $.ajax({
                      url: '{{ route('aprovar-viagem', '') }}/' + url,
                      data: formData,
                      processData: false,
                      contentType: false,
                      type: 'POST'
                    })
                  );
                }

                Promise.all(requests)
                  .then(function(responses) {
                    Swal.fire('OK', 'Todas as viagens foram autorizadas com sucesso!', 'success')
                      .then(() => location.reload());
                  })
                  .catch(function(error) {
                    Swal.fire('Erro', 'Alguma das requisições falhou!', 'error');
                    console.error(error);
                  });

                // console.log(requests);
              }
            });
          }

          // Se o usuário escolher não adicionar observação
          else if (result.dismiss === Swal.DismissReason.cancel) {
            const requests = [];

            for (let i = 0; i < selectTravels.data.length; i++) {
              let url = selectTravels.data[i].id;
              let formData = new FormData();
              formData.append('obs', '');
              formData.append('_token', '{{ csrf_token() }}');

              requests.push(
                $.ajax({
                  url: '{{ route('aprovar-viagem', '') }}/' + url,
                  data: formData,
                  processData: false,
                  contentType: false,
                  type: 'POST'
                })
              );
            }

            Promise.all(requests)
              .then(function(responses) {
                Swal.fire('OK', 'Todas as viagens foram autorizadas com sucesso!', 'success')
                  .then(() => location.reload());
              })
              .catch(function(error) {
                Swal.fire('Erro', 'Alguma das requisições falhou!', 'error');
                console.error(error);
              });
          }

        });
      });


      $('[data-toggle="tooltip"]').tooltip();

      $('.aprovar').on('click', function(e){
            
        var url = $(this).attr('viagem-id');

        texto = "Deseja acrescentar alguma observação ao discente, referente a esta viagem?";
        Swal.fire({
          title: '<i class=\"fas fa-envelope-open-text fa-3x\" style="color:#333"></i>',
          html: texto,
          showCancelButton: true,
          confirmButtonColor: '#263238',
          cancelButtonColor: '#263238',
          cancelButtonText: 'Não, Aprovar apenas',
          confirmButtonText: 'Sim, acrescentar observação'
        }).then((result) => {
          
          console.log(result)
              
          if(result.value){
            
            Swal.fire({
              title:'Digite a observação no campo abaixo.',
              input:'text',
            }).then((result) => {
              console.log(result)
              
              var formData = new FormData()
              formData.append('obs', result.value);
              formData.append('_token', '{{ csrf_token() }}'); //"_token": "{{ csrf_token() }}"
              
              $.ajax({
                url: '{{ route('aprovar-viagem', '') }}/'+url,
                data: formData,
                processData: false,
                contentType: false,
                type: 'POST',
                success: function(data){
                  Swal.fire('OK','Autorizada com sucesso!', 'success').then((result) => {
                    location.reload();
                  })
                }
              });

            });

          }else if (result.dismiss === Swal.DismissReason.cancel) {
            var formData = new FormData()
            formData.append('obs', '');
            formData.append('_token', '{{ csrf_token() }}'); //"_token": "{{ csrf_token() }}"
            $.ajax({
              url: '{{ route('aprovar-viagem', '') }}/'+url,
              data: formData,
              processData: false,
              contentType: false,
              type: 'POST',
              success: function(data){
                Swal.fire('OK','Autorizada com sucesso!', 'success').then((result) => {
                  location.reload();
                });
              }
            });
          }
        });
      });
      
      $('.delete').click(function(e){
        e.preventDefault() // Don't post the form, unless confirmed
        if (confirm('Tem certeza que quer excluir este Militar?')) {
            // Post the form
            $(e.target).closest('form').submit() // Post the surrounding form
        }
      });

    });
  </script>
@stop
