<div class="card">
  <div class="card-body">
    <div class="row mb-4 d-flex justify-content-center">
      <form id="chart-line-filtro" class="d-flex flex-row">
        <select 
          class="form-control text-uppercase mr-3" 
          id="select_pelotao" 
          name="select_pelotao" 
        >
          <option value="">selecione um pelotão</option>
          @foreach ($pelotoes as $pelotao)
            <option 
              value="{{ $pelotao->id }}" 
              {{ 
                old(
                  'select_pelotao', 
                  $select_pelotao ?? ''
                ) == $pelotao->id ? 'selected' : '' 
              }}
            >
              {{ $pelotao->titulo }}
            </option>
          @endforeach
        </select>
        <input
          type="text" 
          id="nome"
          class="form-control"  
          name="nome"
          {{-- value="
            {{ 
              old(
                'data_ida_inicial', 
                $data_ida_inicial ?? ''
              ) 
            }}
          " --}}
          placeholder="Nome do militar"
        />
        <button type="submit" class="btn btn-primary ml-2"><i class="fa fa-filter" aria-hidden="true"></i></button>
      </form>
    </div>
    <div class="chart">
      <canvas 
        id="chart-line-fatos"
        style="
          min-height: 250px; 
          height: 400px; 
          /* max-height: 250px;  */
        "
      >
      </canvas>
    </div>
  </div>
</div>