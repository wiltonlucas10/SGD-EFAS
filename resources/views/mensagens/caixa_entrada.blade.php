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

<div class="row">
  <div class="col-sm-12 col-md-10">
    <h1>
      Caixa de entrada
    </h1>
  </div>
  <div class="col-sm-12 col-md-2 ">
    <!-- <a class="btn btn-primary float-right" href="{{ URL::previous() }}">Voltar</a> -->
  </div>
</div>

@stop

@section('content')
<div class="card">

  <div class="card-body">
    <table id="table-mensagens" class="table table-hover" width="100%">
      <thead>
        <tr>
          <th>
            <input type="checkbox" class="mainCheckBox" />
          </th>
          <th>
            Rementente
          </th>
          <th>
            Assunto
          </th>
          <th>
            data
          </th>
          <th style="text-align:center; padding-right: 0.75rem;">
            @can('mensagens')
            <a style="cursor: pointer; color: red;" class="button deleteSelected"><span
                class="fas fa-trash fa-sm"></span></a>
            @endcan
          </th>
        </tr>
      </thead>
      <tbody>
        @forelse($msgs as $m)
        <tr style="@if($m->visualizacao == null)font-weight:bold;@endif">
          <td>
            <input type="checkbox" class="subCheckBox" name="msg" value="<?php echo $m->id; ?>" />
          </td>
          <td>
            <a href="{{ route('view-mensagem', [$m->id]) }}" style="color:black">{{ $m->remetente->nome_completo }}, {{
              $m->remetente->pgrad->sigla }}</a>
          </td>
          <td>
            <a href="{{ route('view-mensagem', [$m->id]) }}" style="color:black">{{ $m->assunto }}</a>
          </td>
          <td>
            {{ $m->created_at->format('d/m/Y H:i') }}
          </td>
          <td style="text-align: center;">
            <form action="{{ route('delete-mensagem', $m->id)}}" method="post">
              @csrf
              @method('DELETE')

              &nbsp
              @can('mensagens')
              <a style="cursor: pointer;" class="button delete"><span class="fas fa-trash fa-sm"></span></a>
              @endcan
            </form>
          </td>
        </tr>
        @empty
        <tr style="text-align: center">
          <td colspan="4">
            Caixa de entrada vazia!
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@stop

@section('plugins.Datatables', true)
@section('js')
<script type="text/javascript">
  $(document).ready(function () {
    $('#table-mensagens').DataTable({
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
      "columnDefs": [
        { "orderable": false, "targets": [0] }
      ],
    });

    $('.delete').click(function (e) {
      e.preventDefault();
      if (confirm('Tem certeza que quer excluir esta mensagem?')) {
        $(e.target).closest('form').submit();
      }
    });

    $('.deleteSelected').click(function (e) {
      e.preventDefault();
      var checkboxes = document.getElementsByName("msg");

      if (checkboxes.length > 0) {
        if (confirm('Deseja excluir as mensagens selecionadas?')) {
          var selectedValues = [];
          for (var i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].checked) {
              selectedValues.push(checkboxes[i].value);
            }
          }

          var csrfToken = $('meta[name="csrf-token"]').attr('content');
          $.ajax({
            type: 'POST',
            url: '{{ route("delete-selected") }}',
            data: {
              selectedValues: selectedValues,
              _token: csrfToken
            },
            success: function (response) {
              if (response.success) {
                location.reload();
              }
            },
            error: function (error) {
              console.error('Erro ao excluir: ', error);
            }
          });
        }
      }
    });

    $('.mainCheckBox').click(function () {
      $('.subCheckBox').prop('checked', $(this).prop('checked'));
    });

    $('.subCheckBox').click(function () {
      if ($('.subCheckBox:checked').length == $('.subCheckBox').length) {
        $('.mainCheckBox').prop('checked', true);
      } else {
        $('.mainCheckBox').prop('checked', false);
      }
    });

  });
</script>
@stop