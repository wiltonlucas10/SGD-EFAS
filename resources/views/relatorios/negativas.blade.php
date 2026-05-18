
@extends('sgd-page')
@section('title', 'Dashboard')
@can('read-user')
@section('content2')
  <div class="card">
    <div class="card-header bg-primary" >
      <div class="col-12">
         <div class="d-flex justify-content-between align-items-center">
          <h3 class="text-center font-weight-bold text-uppercase m-0 flex-grow-1"
          style="padding-left: 9%">
            painel de fatos acadêmicos negativos
          </h3>
          <div class="d-flex align-items-center">
            <form
              class="form mr-2"
              action="{{ route('pdf-relatorio-negativas') }}"
              method="post"
              target="_blank"
            >
              @csrf
              <button
                type="submit"
                data-toggle="tooltip"
                data-placement="top"
                title="Gerar PDF"
                class="btn btn-default"
              >
                <i class="fas fa-file-pdf fa-lg text-danger"></i>
              </button>
            </form>
            <form
              class="form"
              action="{{ route('csv-negativas') }}"
              method="post"
            >
              @csrf
              <button
                type="submit"
                data-toggle="tooltip"
                data-placement="top"
                title="Gerar CSV"
                class="btn btn-default"
              >
                <i class="fas fa-file-csv fa-lg text-secondary"></i>
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="card-body">
      <form 
        class="form" 
        action="{{ route('relatorio-negativas') }}" 
        method="post" 
      >
        @csrf
        <input type="hidden" name="curso" value="{{ $curso }}">
        <div class="row d-flex justify-content-center mb-2">
          <div class="input-group col-3">
            <div class="input-group-prepend">
              <div 
                class="input-group-text bg-primary text-white"
              >
                Pelotões
              </div>
            </div>
            <select class="form-control" name="pelotao_id">
                <option value="">Todas as turmas</option>
                @forelse($pelotoes as $p)
                  <option 
                    value="{{ $p->id }}" 
                    @if($pelotao_id == $p->id) 
                      selected 
                    @endif
                  >
                    {{ $p->titulo }}
                  </option>
                  @empty
                  <option value="" disabled>
                    Nenhuma turma disponivel
                  </option>
                @endforelse
            </select>
          </div>
          <button type="submit" class="btn btn-primary">
            <i class="fa fa-filter" aria-hidden="true"></i>
          </button>
        </div>
      </form>
      <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
        <table class="table table-hover w-100" style="table-layout: fixed;">
          <thead
            class="
              bg-dark 
              text-white 
              text-uppercase 
              text-center 
              align-middle
            "  
            style="
              position: sticky; 
              top: 0; 
              z-index: 1
            "
          >
            <tr>
              <th>#</th>
              <th>nome</th>
              <th>turma</th>
              <th>negativas</th>
              <th>acac paga</th>
              <th>acac devendo</th>
              <th>ficha</th>      
            </tr>
          </thead>
          <tbody>
            @forelse($discentes as $d)
            <tr>
              <th class="text-center align-middle">
                {{ $count++ }}
              </th>
              <td 
                class="text-center align-middle"
              > 
                {{ $d->sigla }} 
                {!! 
                  \App\Util::negritoFuncional($d->nome_completo, $d->nome) 
                !!}
              </td>
              <td 
                class="text-center align-middle"
              >
                {{ $d->pelotao!=null?$d->pelotao->titulo:'' }}
              </td>
              <td 
                class="text-center align-middle"
              >
                {{ $d->negativas }}
              </td>
              <td 
                class="text-center align-middle"
              >
                {{ $d->aac_paga }}
              </td>
              <td 
                class="text-center align-middle"
              >
                {{ $d->aac_devendo }}
              </td>
              <td class="text-center align-middle">
                <a 
                  href="{{ route('profile-id', ['id' => $d->user_id ]) }}" 
                  class="btn btn-default"
                  data-toggle="tooltip" 
                  data-placement="top" 
                  title="Editar Perfil" 
                >
                  <i class="fa fa-eye"></i>
                </a>
              </td>
            </tr>
            @empty
            @endforelse
          </tbody>
        </table>
      </div>

    </div>
    <div 
      class="
        card-footer 
        d-flex 
        justify-content-center 
        text-uppercase 
        font-weight-bold
        border-top
        border-secondary
      "
    >
      <div class="mr-5 text-danger">
        <span>total de negativas:</span><span> {{ $total_negativas }}</span>
      </div>
      <div class="mr-5  text-danger">
        <span>total de acac's pagas:</span><span> {{ $total_aac_paga }}</span>
      </div>
      <div class="text-danger">
        <span>total de acac's devendo:</span><span> {{ $total_aac_devendo }}</span>
      </div>
    </div>
@stop

@section('js')
    <script></script>
@stop
@endcan