<div class="tab-pane" id="veiculos">
  <form 
    id="form-veiculo" 
    action=" {{ route('update-veiculos') }}" 
    method="POST"
  >
    @method('POST')
    @csrf
    <input 
      type="hidden" 
      name="dados_id" 
      value="{{ $militar->dados->id }}"
    />
    <div class="row">
      <div class="col-12">
        <a 
          href="Javascript:void(0)" 
          class="btn btn-primary float-right editar-fichaPessoal" 
          data-toggle="tooltip" 
          data-placement="top" 
          title="Editar dados"
          style="margin-bottom:10px" 

        > 
          Editar dados <i class="fas fa-edit"></i>
        </a>
      </div>
    </div>

                      
    <div class="row">
      <div class="card border border-dark w-100">
        <div 
          class="card-header border-bottom border-dark" 
          style="background: #A08F63"
        >
          <h3 class="text-uppercase text-center">
            veículos
          </h3>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-sm-12 col-md-2">
              <div class="form-group">
                <label>Marca:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="marca_veiculo1" 
                    value="{{ $militar->dados->marca_veiculo1 }}"
                    required 
                  />
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-2">
              <div class="form-group">
                <label>Cor:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="cor_veiculo1" 
                    value="{{ $militar->dados->cor_veiculo1 }}"
                    required 
                  />
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-5">
              <div class="form-group">
                <label>Modelo:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="modelo_veiculo1" 
                    value="{{ $militar->dados->modelo_veiculo1 }}"
                    required 
                  />
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-3">
              <div class="form-group">
                <label>Placa:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="placa_veiculo1" 
                    value="{{ $militar->dados->placa_veiculo1 }}"
                    required 
                  />
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-12 col-md-2">
              <div class="form-group">
                <label>Marca:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="marca_veiculo2" 
                    value="{{ $militar->dados->marca_veiculo2 }}"
                    required 
                  />
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-2">
              <div class="form-group">
                <label>Cor:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="cor_veiculo2" 
                    value="{{ $militar->dados->cor_veiculo2 }}"
                    required 
                  />
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-5">
              <div class="form-group">
                <label>Modelo:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="modelo_veiculo2" 
                    value="{{ $militar->dados->modelo_veiculo2 }}"
                    required 
                  />
                </div>
              </div>
            </div>

            <div class="col-sm-12 col-md-3">
              <div class="form-group">
                <label>Placa:</label>
                <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control fp" 
                    name="placa_veiculo2" 
                    value="{{ $militar->dados->placa_veiculo2 }}"
                    required 
                  />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12 d-flex justify-content-center">
        <a 
          href="#" 
          class="btn btn-salvar salvar-fichaPessoal mr-4" 
          id="salvar-veiculo"
        >
          Salvar
        </a>
        <a 
          href="#" 
          class="btn btn-cancelar cancelar-fichaPessoal" 
          style="margin-right:15px"
        >
          Cancelar
        </a>
      </div>
    </div>
                      
  </form>
</div>