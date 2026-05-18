@extends('sgd-page')
@section('title', 'AAC')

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
  @can('create-aac')
    <div class="row d-flex justify-content-end mr-1">
      <a class="btn btn-primary" href="{{ route('new-aac') }}">
        Adicionar nova ACAc
      </a>
    </div>
   
  @endcan

  <style>
    .btn-add, .btn-remove {
    width: 32px;
    height: 32px;
    padding: 0;
    font-weight: bold;
    font-size: 20px;
    line-height: 1;
    text-align: center;
    display: flex;
    justify-content: center;
    align-items: center;
  }

.modal-content {
  height: 90vh; /* limita altura total do modal */
  display: flex;
  flex-direction: column;
}

.modal-header,
.modal-footer {
  flex-shrink: 0; /* mantém fixo o header e footer */
}

.modal-body {
  flex-grow: 1; /* ocupa todo espaço restante */
  overflow-y: auto; /* scroll interno */
  padding-right: 15px; /* evita "scroll escondido" */
}

  </style>
@stop

@section('content2')
  <div class="card">
    <div 
      class="
        card-header 
        bg-titulo 
        text-uppercase 
        d-flex justify-content-center
      "
      >
      <h3 class="m-0">atividades de complemetação acadêmica</h3>
    </div>
    <div class="card-body">
      <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
        <table 
          id="table-aacs" 
          class="table table-striped w-100" 
        >
          <thead
            class="bg-dark text-uppercase text-white text-center align-middle" 
            style="
              position: sticky; 
              top: 0; 
              z-index: 1
            "
          >
            <tr class="text-center text-uppercase">
              <th class="align-middle" style="width: 10%">id</th>
              <th class="align-middle" style="width: 10%">data</th>
              <th class="align-middle" style="width: 10%">hora</th>
              <th class="align-middle" style="width: 40%">descrição</th>
              <th class="align-middle" style="width: 10%">status</th>
              <th class="align-middle" style="width: 20%">ferramentas</th>
            </tr>
          </thead>
          <tbody>
            @forelse($aacs as $aac)
              <tr class="text-center text-uppercase">
                <td class="align-middle">{{ $aac->id }}</td>

                <td class="align-middle">
                  {{ $aac->data_hora->format('d/m/Y') }}
                </td>

                <td class="align-middle">
                  {{ $aac->data_hora->format('H\Hi\m\i\n') }}
                </td>

                <td class="align-middle">
                  {{ $aac->descricao }}
                </td>

                <td class="align-middle">
                  <span style="font-size:15px" class="badge
                    @if ($aac->status->id == 1) bg-primary
                    @elseif ($aac->status->id == 2) bg-success
                    @elseif ($aac->status->id == 3) bg-secondary
                    @else bg-info @endif">
                    @if(
                      Carbon\Carbon::parse(
                        $aac->data_hora
                      ) > Carbon\Carbon::parse(now())
                    )
                      @if($aac->status->id == 2) Aguardando execução
                      @else {{ $aac->status->titulo }} @endif
                    @else {{ $aac->status->titulo }} @endif
                  </span>
                </td>

                <td class="align-middle">
                  
                  {{-- <a href="#" class="button">
                    <span class="fas fa-eye-open fa-lg"></span>
                  </a> --}}
                  @if($aac->status->id == 2 && $loop->first)
                    <a 
                      {{-- href="{{ route('profile-id', ['id' => $user->id ]) }}"  --}}
                      class="btn btn-default"
                      data-toggle="tooltip" 
                      data-placement="top" 
                      title="Gerar O.S."
                      data-id="{{ $aac->id }}"
                      onclick="abrirModalOS(this)"
                    >
                      <i class="fa fa-book fa-lg" aria-hidden="true"></i>
                    </a>
                  @endif

                  &nbsp
                  <a href="{{ route('edit-aac', [$aac->id]) }}" class="button">
                    <i class="fas fa-edit fa-lg text-dark"></i>
                  </a>
                  &nbsp

                  @if ($aac->status->id == 2)
                    <a 
                      href="{{ route('pdf-aac', [$aac->id])}}" 
                      target="_blank" 
                      class="button" 
                      data-toggle="tooltip" 
                      data-placement="top" 
                      title="Gerar PDF"
                    >
                      <i class="fas fa-file-pdf fa-lg text-danger"></i>
                    </a>
                  @endif

                  @if ($aac->status->id == 1 || $aac->status->id == 4)
                    @can('aac-especial')
                        <a 
                          href="#" 
                          class="button" 
                          data-toggle="modal" 
                          data-target="#aacModal-{{ $aac->id }}" 
                          data-toggle="tooltip" 
                          data-placement="top" 
                          title="Área Restrita SAdm"
                        >
                          <i class="fas fa-lock fa-lg text-dark"></i>
                        </a>
                    @else
                        <a 
                          id="notAccEspecial" 
                          href="#" 
                          class="button" 
                          data-toggle="tooltip" 
                          data-placement="top"
                          title="Área Restrita SAdm"
                        >
                          <i class="fas fa-lock fa-lg text-dark"></i>
                        </a>
                    @endcan
                  @endif
                </td>
              </tr>

              @can('aac-especial')
                @if ($aac->status->id == 1 || $aac->status->id == 4)
                  <div 
                    class="modal fade" 
                    id="aacModal-{{ $aac->id }}" 
                    tabindex="-1" 
                    role="dialog" 
                    aria-labelledby="aacModalLabel-{{ $aac->id }}" 
                    aria-hidden="true"
                  >
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 
                            class="modal-title" 
                            id="aacModalLabel-{{ $aac->id }}"
                          >
                            ACAc Especial
                          </h5>
                          <button 
                            type="button" 
                            class="close" 
                            data-dismiss="modal" 
                            aria-label="Close"
                          >
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <form 
                          action="{{ route('aac-especial', [$aac->id]) }}" 
                          method="POST"
                        >
                          <div class="modal-body">
                        
                            @csrf
                            <input 
                              type="hidden" 
                              name="aac_id" 
                              value="{{ $aac->id }}"
                            />
                            <div class="form-group">
                              <label for="militaresDropdown-{{ $aac->id }}">
                                Selecione o militar
                              </label>
                              <select 
                                id="militaresDropdown-{{ $aac->id }}" 
                                name="militar" 
                                class="form-control militaresDropdown"
                              >
                                <option value="" selected disabled>
                                  Selecione um militar
                                </option>
                                @foreach ($militares as $m)
                                  <option value="{{ $m->id }}">
                                    {{ $m->nro_policia }} - {{ $m->nome }}
                                  </option>
                                @endforeach
                              </select>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Enviar</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                @endif
              @endcan
            @empty
              <p> Nenhuma ACAc cadastrada.</p>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
 
<!-- Modal -->
<div class="modal fade" id="formModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
    <div class="modal-content d-flex flex-column" style="height: 90vh;">

      <!-- Header fixo -->
      <div class="modal-header flex-shrink-0">
        <h5 class="modal-title">Dados da Ordem de Serviço - <span id="os_id_text"></span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- Formulário completo -->
      <form id="osForm" class="d-flex flex-column flex-grow-1" style="min-height: 0;">
        <div class="modal-body flex-grow-1" style="overflow-y: auto; min-height: 0;">

          <input type="hidden" name="aac_id" id="aac_id" />
          

          <div class="custom-control custom-switch my-3">
            <input 
              type="checkbox" 
              class="custom-control-input" 
              id="comte_responsavel"
              name="comte_responsavel"
              value="true"
            >
            <label 
              class="custom-control-label" 
              for="comte_responsavel"
            >
              O Subcomandante está respondento pelo comando?
            </label>
          </div>

          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="num_os">Número da O.S.</label>
              <input 
                type="number" 
                class="form-control" 
                id="num_os" 
                name="num_os" 
                required 
              />
            </div>
            <div class="form-group col-md-6">
              <label for="fardamento_acac">Fardamento da ACAC</label>
              <input 
                type="text" 
                class="form-control" 
                id="fardamento_acac" 
                name="fardamento_acac" required 
              />
            </div>
          </div>
            

          <div class="form-row">
            <div class="form-group col-md-4">
              <label for="data_acac">Data da ACAC</label>
              <input 
                type="date" 
                class="form-control" 
                id="data_acac" 
                name="data_acac" 
                required 
              />
            </div>

            <div class="form-group col-md-4">
              <label for="hora_acac_inicial">Hora de Início</label>
              <input 
                type="time" 
                class="form-control" 
                id="hora_acac_inicial" 
                name="hora_acac_inicial" 
                required 
              />
            </div>

            <div class="form-group col-md-4">
              <label for="hora_acac_final">Hora de Término</label>
              <input 
                type="time" 
                class="form-control" 
                id="hora_acac_final" 
                name="hora_acac_final" required 
              />
            </div>
          
          </div>


          <div class="custom-control custom-switch my-3">
            <input 
              type="checkbox" 
              class="custom-control-input" 
              id="intervalo" 
              name="intervalo"
            >
            <label class="custom-control-label" for="intervalo">
              Haverá intervalos periódicos?
            </label>
          </div>



          <div id="instrucao-container">
            <div class="form-row instrucao-row mb-2">
              <div class="form-group col-md-6">
                <label for="tema_instrucao_0">Tema da Instrução</label>
                <input 
                  type="text" 
                  class="form-control" 
                  id="tema_instrucao_0" 
                  name="tema_instrucao[]"
                />
              </div>
              <div class="form-group col-md-3">
                <label for="ministrante_tema_0">Ministrante</label>
                <select 
                  class="form-control" 
                  id="ministrante_tema_0" 
                  name="ministrante_tema[]"
                />
                  <option value="">Carregando...</option>
                </select>
              </div>
              <div class="form-group col-md-2">
                <label for="duracao_instrucao_0">Duração Minutos</label>
                <input 
                  type="text" 
                  class="form-control" 
                  id="duracao_instrucao_0" 
                  name="duracao_instrucao[]"
                  placeholder="Padrão - 20min"
                />
              </div>
              <div class="form-group col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-success btn-add">
                  +
                </button>
              </div>
            </div>
          </div>

        </div>

        <!-- Footer fixo -->
        <div class="modal-footer flex-shrink-0">
          <button type="submit" class="btn btn-primary">Enviar</button>
        </div>
      </form>
    </div>
  </div>
</div>




@stop

@section('plugins.Datatables', true)

@section('js')
  <!-- Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <!-- Select2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <script type="text/javascript">
    $(document).ready(function() {
      $('#table-aacs').DataTable({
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
        "aaSorting": [[ 0, 'desc' ]],
        "columnDefs": [
          { "orderable": false, "targets": [3, 4, 5] }
        ],
      });

      $('[data-toggle="tooltip"]').tooltip();

      $('.delete').click(function(e){
        e.preventDefault() // Don't post the form, unless confirmed
        if (confirm('Tem certeza que quer excluir este AAC?')) {
          // Post the form
          $(e.target).closest('form').submit() // Post the surrounding form
        }
      });

      // Inicializa Select2 para todos os dropdowns com a classe .militaresDropdown
      $('.militaresDropdown').select2({
        placeholder: 'Selecione o militar',
        allowClear: true,
        width: '100%'
      });
    });



    //-------------------------------------------------------------------------

    function abrirModalOS(el) {
      var id = $(el).data('id');

      $('#aac_id').val(id);
      $('#os_id_text').text(id);

      // Abre o modal
      $('#formModal').modal('show');

      // Carrega opções no select (essa função faz a requisição AJAX)
      carregarOpcoes('ministrante_tema_0', id);
    }



    let instrucaoIndex = 1; // começa a partir de 1 porque já existe a linha 0

    function carregarOpcoes(selectId, aac_id) {
      $.ajax({
        url: "{{ route('select-ministrantes') }}",
        method: "POST",
        data: {
          _token: '{{ csrf_token() }}',
          id: aac_id  // o backend espera esse nome
        },
        success: function(response) {
          const select = $(`#${selectId}`);
          select.empty().append('<option value="">Selecione</option>');

          if (response.length > 0) {
            response.forEach(item => {
              select.append(`<option value="${item.id}">${item.nome}</option>`);
            });
          }
        },
        error: function(xhr) {
          console.error('Erro ao carregar opções:', xhr.responseText);
        }
      });
    }

    $(document).on('click', '.btn-add', function() {
      // troca todos os "+" anteriores para "-"
      $('.btn-add')
        .removeClass('btn-success btn-add')
        .addClass('btn-danger btn-remove')
        .html('-');

      // cria nova linha
      const newRow = $(`
        <div class="form-row instrucao-row mb-2">
          <div class="form-group col-md-6">
            <label for="tema_instrucao_${instrucaoIndex}">
              Tema da Instrução
            </label>
            <input 
              type="text" 
              class="form-control" 
              id="tema_instrucao_${instrucaoIndex}" 
              name="tema_instrucao[]" 
            />
          </div>
          <div class="form-group col-md-3">
            <label for="ministrante_tema_${instrucaoIndex}">Ministrante</label>
            <select 
              class="form-control" 
              id="ministrante_tema_${instrucaoIndex}" 
              name="ministrante_tema[]" 
            >
            </select>
          </div>
          <div class="form-group col-md-2">
            <label for="duracao_instrucao_${instrucaoIndex}">
              Duração Minutos
            </label>
            <input 
              type="text" 
              class="form-control" 
              id="duracao_instrucao_${instrucaoIndex}" 
              name="duracao_instrucao[]"
              placeholder="Padrão - 20min"
            />
          </div>
          <div class="form-group col-md-1 d-flex align-items-end">
            <button type="button" class="btn btn-success btn-add">+</button>
          </div>
        </div>
      `);

      $('#instrucao-container').append(newRow);

      // pega o aac_id do input hidden (garantindo que não é undefined)
      const aacId = $('#aac_id').val() || null;
      carregarOpcoes(`ministrante_tema_${instrucaoIndex}`, aacId);

      instrucaoIndex++;
    });

    // Botão remover
    $(document).on('click', '.btn-remove', function() {
      $(this).closest('.instrucao-row').remove();

      // Se não existir botão "+", coloca na última linha
      if ($('.btn-add').length === 0) {
        
        const lastRowBtn = 
          $('#instrucao-container .instrucao-row').last().find('button');
        
        lastRowBtn.removeClass('btn-danger btn-remove')
        .addClass('btn-success btn-add')
        .html('+');
      }
    });

    // Envio do formulário
    document.getElementById("osForm").addEventListener("submit", function (e) {
      e.preventDefault();

      const form = this;
      const formData = new FormData(form);
      const dados = {};

      formData.forEach((value, key) => {
        if (dados[key]) {
          if (!Array.isArray(dados[key])) {
            dados[key] = [dados[key]];
          }
          dados[key].push(value);
        } else {
          dados[key] = value;
        }
      });
      console.log(dados);
      // fetch("http://10.44.43.165/aac/os_acac", {
      fetch("{{ route('os-acac') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(dados)
      })
      .then(response => {
      // Extrai o nome do arquivo do header Content-Disposition
      const disposition = response.headers.get('Content-Disposition');
      let filename = 'documento_final.docx'; // fallback

      if (disposition && disposition.indexOf('filename=') !== -1) {
        const matches = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/.exec(disposition);
        if (matches != null && matches[1]) {
          filename = matches[1].replace(/['"]/g, '');
        }
      }

      return response.blob().then(blob => ({ blob, filename }));
    })
    .then(({ blob, filename }) => {
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = filename; // usa o nome vindo do Laravel
      document.body.appendChild(a);
      a.click();
      a.remove();
      window.URL.revokeObjectURL(url);

      $('#formModal').modal('hide');
      form.reset();
    })
      .catch(err => console.error("Erro:", err));
    });

    $('#formModal').on('hidden.bs.modal', function () {
      const form = document.getElementById("osForm");
      form.reset(); // limpa todos os campos do formulário
    });



    /*document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('notAccEspecial').addEventListener('click', function(event) {
            event.preventDefault();
            alert('Você não tem acesso a esta área.');
        });
    });*/
  </script>
@stop