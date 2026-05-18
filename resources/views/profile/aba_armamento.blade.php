<form 
  id="form-armamento" 
  action=" {{ route('update-armamentos') }}" 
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
  <!-- Armamento -->
  <div class="row">
    <div class="card border border-dark w-100">
      <div 
        class="card-header border-bottom border-dark" 
        style="background: #A08F63"
      >
        <h3 class="text-uppercase text-center">
          armamentos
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
                  name="marca_armamento1" 
                  value="{{ $militar->dados->marca_armamento1 }}"
                  required 
                />
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-3">
            <div class="form-group">
              <label>Modelo:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="modelo_armamento1" 
                  value="{{ $militar->dados->modelo_armamento1 }}"
                  required 
                />
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-3">
            <div class="form-group">
              <label>N° Série:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="serial_armamento1" 
                  value="{{ $militar->dados->serial_armamento1 }}"
                  required 
                />
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-4">
            <div class="form-group">
              <label>CRAF:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="craf_armamento1" 
                  value="{{ $militar->dados->craf_armamento1 }}"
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
                  name="marca_armamento2" 
                  value="{{ $militar->dados->marca_armamento2 }}"
                  required 
                />
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-3">
            <div class="form-group">
              <label>Modelo:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="modelo_armamento2" 
                  value="{{ $militar->dados->modelo_armamento2 }}"
                  required 
                />
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-3">
            <div class="form-group">
              <label>N° Série:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="serial_armamento2" 
                  value="{{ $militar->dados->serial_armamento2 }}"
                  required 
                />
              </div>
            </div>
          </div>

          <div class="col-sm-12 col-md-4">
            <div class="form-group">
              <label>CRAF:</label>
              <div class="input-group">
                <input 
                  type="text" 
                  class="form-control fp" 
                  name="craf_armamento2" 
                  value="{{ $militar->dados->craf_armamento2 }}"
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
        href="Javascript:void(0)" 
        class="btn btn-salvar salvar-fichaPessoal mr-4" 
        id="salvar-armamento"
      >
        Salvar
      </a>
      <a 
        href="Javascript:void(0)" 
        class="btn btn-cancelar cancelar-fichaPessoal" 
        style="margin-right:15px"
      >
        Cancelar
      </a>
    </div>
  </div>
  <!-- Fim Armamento  -->
</form>