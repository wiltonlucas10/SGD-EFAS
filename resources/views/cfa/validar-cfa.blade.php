
@extends('sgd-page')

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
    @can('validar-fatos')
      Validação de fatos acadêmicos
    @else
      CFAs aguardando validação, somente visualização.
    @endcan
  </h1>
  <br>
@stop

@section('content')
<div class="card" >
  <div class="card-body" >
      <table id="table-fatos" class="table table-hover" width="100%">
          <thead>
            <tr>
              <th>
                id
              </th>
              <th>
                Pelotão
              </th>
              <th>
                Comunicado
              </th>
              <th>
                Comunicante
              </th>
              <th>
                Tipo de Fato
              </th>
              <th>
                Data do fato
              </th>
              <th>
              </th>
              <th>
              </th>
            </tr>
          </thead>
          <tbody>
            @can('validar-fato')
            <tr>
              <form class="float-right" action="{{ route($route) }}" method="get">
                <td></td>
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
                <td>
                  <select class="form-control" name="search_tipo_fato_id">
                    <option value="">TODOS</option>
                    @forelse(\App\TipoFato::where('id', '<', 4)->get() as $p)
                      <option value="{{ $p->id }}" @if($search_tipo_fato_id != null && $search_tipo_fato_id == $p->id) selected @endif>{{ $p->titulo }}</option>
                    @empty
                      <option value="" disabled>Nenhum tipo disponível</option>
                    @endforelse
                  </select>
                </td>
                <td></td>
                <td></td>
                <td>
                  <input class="form-control btn-primary" type="submit" name="" value="Filtrar">
                </td>
              </form>
            </tr>
            @endcan
          @forelse($fatos as $fato)
            <tr style="font-size:13px;" class="
              @if ($fato->tipo_fato->id == 1)
                  bg-success
              @elseif ($fato->tipo_fato->id == 2)
                  bg-danger
              @else
                  bg-default
              @endif

              ">
              <td >
                {{ $fato->id }}
              </td>
              <td >
                {{ $fato->comunicado->pelotao->titulo }}
              </td>
              <td >
                <a style="color:white; font-weight:bold" href="{{ route('profile-id', $fato->comunicado->user_id) }}">{{ $fato->comunicado->pgrad->sigla }} {{ $fato->comunicado->user->nome }}</a>
              </td>
              <td>
                {{ $fato->comunicante->pgrad->sigla }} {{ $fato->comunicante->user->nome }}
              </td>
              <td>
                {{ $fato->tipo_fato->titulo }}
                &nbsp;
                <a href="javascript:void(0)" class="info" fato-id="{{ $fato->id }}"><span class="fas fa-info-circle fa-lg
                  @if ($fato->tipo_fato->id == 1)
                      bg-success
                  @elseif ($fato->tipo_fato->id == 2)
                      bg-danger
                  @else
                      bg-default
                  @endif
                  "></span></a>
              </td>
              <td>
                {{ $fato->data_hora->format('d/m/Y H:i') }}
              </td>
              <td>
                @can('validar-fato')
                <form action="{{ route('save-validar-fato')}}" method="post">
                  @csrf
                  @method('POST')
                  <input type="hidden" name="fato_id" value="{{ $fato->id }}">
                  <select name="decisao_id">
                    @forelse($decisoes as $d)
                      @if(($fato->tipo_fato->titulo == 'Positivo' || $fato->tipo_fato->titulo == 'Neutro') && ($d->titulo == 'ACAC/ACC' || $d->titulo == 'Comunicar'))
                        &nbsp;
                        @else
                        <option value="{{ $d->id }}">{{ $d->titulo }}</option>
                      @endif
                    @empty
                      <p> Nenhuma Decisão cadastrada.</p>
                    @endforelse
                  </select>
                  &nbsp;

                    <a class="validar btn
                    @if ($fato->tipo_fato->id == 1)
                        bg-success
                    @elseif ($fato->tipo_fato->id == 2)
                        bg-danger
                    @else
                        bg-default
                    @endif
                    btn-sm" type="submit">Confirmar</a>
                </form>
                @endcan
              </td>
              <td style="text-align:right;">
                <a href="{{ route('view-fato', [$fato->id]) }}" class="button"><span class="fas fa-eye fa-lg
                @if ($fato->tipo_fato->id == 1)
                    bg-success
                @elseif ($fato->tipo_fato->id == 2)
                    bg-danger
                @else
                    bg-default
                @endif"></span></a>
                &nbsp
              </td>
            </tr>
          @empty
            <p> Nenhuma CFA aguardando validação.</p>
          @endforelse
        </tbody>
      </table>
      <br>
        {{ $fatos->withQueryString()->links() }}
  </div>
</div>
@stop

<div class="modal fade" tabindex="-1" role="dialog" id="modal-info">
  <div class="modal-dialog modal-lg"  role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Descrição do Fato</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-sm-12" id="info-descricao"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">

    $(document).ready(function() {

      $(".info").on('click', function(){
        buscarFato($(this).attr('fato-id'));
        $('#modal-info').modal('toggle');
      });

      function buscarFato(id){
        $("#modal-info-overlay").show();
        $.post( "{{ route('json-fato') }}", { "_token": "{{ csrf_token() }}", 'id':+id })
            .done(function( data ) {
              console.log(data);
              $('#info-descricao').html(data.descricao);
              $("#modal-info-overlay").fadeOut();
            });
      }

      // $('#table-fatos').DataTable(
      //   {
      //       "language": {
      //           "lengthMenu": "Exibindo _MENU_ registros por página",
      //           "zeroRecords": "Nada encontrado",
      //           "info": "Exibindo _PAGE_ de _PAGES_",
      //           "infoEmpty": "Nenhum registro disponível",
      //           "infoFiltered": "(Total de _MAX_ registros)",
      //           "search": "Buscar:",
      //           "previous": "Anterior",
      //           "next": "Próxima",
      //       },
      //       "aaSorting": [[ 5, 'asc' ]],
      //       "columnDefs": [
      //         { "orderable": false, "targets": [6,7] },
      //         { "visible": false, "targets": [0] }
      //       ],
      //   }
      // );
      $('.validar').click(function(e){
            e.preventDefault() // Don't post the form, unless confirmed
            $(e.target).closest('form').submit();
            // if (confirm('Tem certeza que quer excluir este Militar?')) {
            //     // Post the form
            //     $(e.target).closest('form').submit() // Post the surrounding form
            // }
        });

    });
    </script>
@stop
