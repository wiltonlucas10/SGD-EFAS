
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
    Reports
  </h1>
  <br>

@stop

@section('content2')
  <div class="card" >

    <div class="card-body">
      <table id="table-reports" class="table table-hover" width="100%">
          <thead>
            <tr>
              <th>
                ID
              </th>
              <th>
                Remetente
              </th>
              <th>
                descricao
              </th>
              <th>
                Status
              </th>
              <th>
                Tipo
              </th>
              <th>
                Data
              </th>
              <th>

              </th>
            </tr>
          </thead>
          <tbody>
          @forelse($reports as $rp)
            <tr>
              <td @if($rp->tipo == 'falha' && $rp->status != 'Resolvido') style="background-color:#ffcdd2" @endif>
                {{ $rp->id }}
              </td>
              <td @if($rp->tipo == 'falha' && $rp->status != 'Resolvido') style="background-color:#ffcdd2" @endif>
                {{ $rp->militar->pgrad->sigla }} {{ $rp->militar->user->nome }}
              </td>
              <td  style="text-transform: uppercase; @if($rp->tipo == 'falha' && $rp->status != 'Resolvido') background-color:#ffcdd2; @endif">
                {{ $rp->texto }}
              </td>
              <td  style="text-transform:uppercase; @if($rp->tipo == 'falha' && $rp->status != 'Resolvido') background-color:#ffcdd2; @endif">
                {{ $rp->status }}
              </td>
              <td  style="text-transform:uppercase; @if($rp->tipo == 'falha' && $rp->status != 'Resolvido') background-color:#ffcdd2; @endif">
                {{ $rp->tipo }}
              </td>

              <td  style="text-transform:uppercase; @if($rp->tipo == 'falha' && $rp->status != 'Resolvido') background-color:#ffcdd2; @endif">
                {{ $rp->created_at }}
              </td>

              <td style="text-align:right; @if($rp->tipo == 'falha' && $rp->status != 'Resolvido') background-color:#ffcdd2; @endif">
                <a href="#" class="button send-msg" tipo="{{ $rp->tipo }}" destinatario-id="{{ $rp->militar->id }}" destinatario-nome="{{ ucwords(strtolower($rp->militar->user->nome)) }}" destinatario-pgrad="{{ $rp->militar->pgrad->sigla }}" destinatario-sexo="{{ $rp->militar->sexo }}" data-toggle="modal" data-target="#msgModal"><span class="far fas fa-envelope fa-lg"></span></a>
                &nbsp
                @if($rp->status != 'Resolvido')
                <form action="{{ route('check-report', $rp->id) }}" method="post">
                  @csrf
                  @method('POST')
                  <a class="button check" type="submit"><span class="fas fa-check fa-lg"></span></a>
                </form>
                @endif
                &nbsp
                <!-- <a href="#" class="button"><span class="fas fa-trash fa-lg"></span></a> -->
                <!-- <form action="{{ route('delete-user', $rp->id)}}" method="post">
                  @csrf
                  @method('DELETE')
                  <a class="button" type="submit"><span class="fas fa-trash fa-lg"></span></a>
                </form> -->

              </td>
            </tr>
          @empty
            <p> Nenhum report disponível.</p>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>


<!-- Modal -->
<div class="modal fade" id="msgModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form class="" action="{{ route('send-mensagem') }}" method="post">
      @csrf
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title destinatario">Destinatário:&nbsp;</h5>
        <h5 class="modal-title" id="destinatario"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="remetente_id" value="{{ Illuminate\Support\Facades\Auth::user()->militar != null?Illuminate\Support\Facades\Auth::user()->militar->id:2170 }}" id="remetente_id">
        <input type="hidden" name="destinatario_id" value="" id="destinatario-id">
        <div class="row">
          <div class="form-group col-12">
            <label for="assunto">Assunto:</label>
            <input type="text" name="assunto" value="" id="assunto" style="width:100%">
          </div>
          <div class="form-group col-12">
            <label for="destinatario_id">Texto:</label>
            <textarea name="texto" rows="8" cols="60" id="msg-text" style="width:100%"> </textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="btn-send-mensagem">Enviar Mensagem</button>
      </div>
    </div>

  </form>
  </div>
</div>
@stop

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">
    $(document).ready(function() {
      $('#btn-send-mensagem').click(function(e){
        e.preventDefault() // Don't post the form, unless confirmed
        if (confirm('Tem certeza que deseja enviar esta mensagem?')) {
            // Post the form
            $(e.target).closest('form').submit() // Post the surrounding form
        }
      });

      $('.send-msg').click(function(e){
        // reset dados
        var texto = '{destinatario},<br>\n<br>\nTEXTO\n<br>\n<br>\nRespeitosamente,<br>\n<br>\nEquipe de informática - SGD';
        $('#msg-text').text(texto);

        var sexo = $(this).attr('destinatario-sexo');
        var nome = $(this).attr('destinatario-nome');
        var destinatario = (sexo == 'm'?'Senhor':'Senhora') + " " + $(this).attr('destinatario-pgrad') + " " + nome;
        console.log($(this).attr('destinatario-sexo'));

        $('.destinatario').html(destinatario);
        $('#assunto').val($(this).attr('tipo') == 'falha'?'Resposta falha':'Reposta sugestão');
        $('#destinatario-id').val($(this).attr('destinatario-id'));
        var msg = $('#msg-text').text();
        $('#msg-text').text(msg.replace('{destinatario}', destinatario));

      });

      // $('#msgModal').on('hidden.bs.modal', function () {
      //   // do something…
      // });


      $('.delete').click(function(e){
            e.preventDefault() // Don't post the form, unless confirmed
            if (confirm('Tem certeza que quer excluir este Militar?')) {
                // Post the form
                $(e.target).closest('form').submit() // Post the surrounding form
            }
      });

      $('.check').click(function(e){
            e.preventDefault() // Don't post the form, unless confirmed
            if (confirm('Marcar como resolvido?')) {
                // Post the form
                $(e.target).closest('form').submit() // Post the surrounding form
            }
      });


      $('#table-reports').DataTable({
            "language": {
                "lengthMenu": "Exibindo _MENU_ registros por página",
                "zeroRecords": "Nada encontrado",
                "info": "Exibindo _PAGE_ de _PAGES_",
                "infoEmpty": "Nenhum registro disponível",
                "infoFiltered": "(Total de _MAX_ registros)",
                "search": "Buscar:",
                "previous": "Anterior",
                "next": "Próxima",
            },
            "aaSorting": [ [ 0, 'asc' ], [ 3, 'asc' ]],
            "columnDefs": [
              { "orderable": false, "targets": [1, 4] }
            ],
        });


    });
    </script>
@stop
