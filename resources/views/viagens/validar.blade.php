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
    <div class="card-title">
      {{ $title }}
    </div>
  </div>
  <div class="card-body">
    <table width="100%" class="table  table-hover">
      <thead  class="bg-warning">
          <tr>
            <th width="140px">Turma </th>
            <th>Nome </th>
            <th>Data Ida</th>
            <th>Data Retorno</th>
            <th>Destino</th>
            <th width="150px"></th>
          </tr>
      </thead>
      <tbody>

        <tr>
          <form class="float-right" action="{{ route($route) }}" method="get">
            <td>
              <input type="hidden" name="search" value="buscar">
              <select class="form-control" name="search_pelotao_id">
                <option value="">TODAS</option>
                @forelse($pelotoes as $p)
                  <option value="{{ $p->id }}" @if($search_pelotao_id == $p->id) selected @endif>{{ $p->titulo }}</option>
                @empty
                  <option value="" disabled>Nenhuma turma disponível</option>
                @endforelse
              </select>
            </td>
            <td>
              <input class="form-control" type="text" placeholder="Nome funcional sem P/Grad" name="search_militar" value="{{ $search_militar != ''?$search_militar:'' }}">
            </td>
            <td></td>
            <td></td>
            <td></td>
            <td>
              <input class="form-control btn-primary" type="submit" name="" value="Filtrar">
            </td>
          </form>
        </tr>
        @forelse($viagens as $v)
        <tr>
          <td>{{ $v->militar->pelotao->titulo }}</td>
          <td>{{ $v->militar->pgrad->sigla }} {!! \App\Util::negritoFuncional($v->militar->nome_completo, $v->militar->user->nome) !!}</td>
          <td>{{ $v->data_ida->format('d/m/Y') }}</td>
          <td>{{ $v->data_volta->format('d/m/Y') }}</td>
          <td><a href="{{ route('viagem', $v->id) }}" target="_blank">{{ $v->destino }}</a></td>
          <td width="120px">
            @if($v->status->id == 1)
              <a href="javascript:void(0)" class="btn btn-default aprovar" viagem-id="{{ $v->id }}" data-toggle="tooltip" data-placement="top" title="Aprovar"> <i class="fas fa-thumbs-up text-success fa-lg" ></i></a>
              &nbsp;
              <a href="{{ route('reprovar-viagem', $v->id) }}" class="btn btn-default" data-toggle="tooltip" data-placement="top" title="Reprovar"> <i class="fas fa-thumbs-down text-danger fa-lg" ></i></a>
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="4">Nenhuma viagem soliciatada.</td>
        </tr>
        @endforelse
      </tbody>
    </table>

  </table>
    {{ $viagens->withQueryString()->links() }}
  </div>
</div>
@endsection

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">
    $(document).ready(function() {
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
                    })
                  }
                });
              }
            })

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
