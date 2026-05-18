@extends('sgd-page')

@section('title', 'Gráficos ADM')
@section('content_header')

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
      </ul>
    </div><br/>
  @endif

  @if(session()->get('success'))
    <div class="alert alert-success">
      {{ session()->get('success') }}
    </div><br/>
  @endif

  
  <br>
  <div class="d-flex justify-content-start">
    <div>
      <a href="{{ route('home') }}" >
        <button 
          class="btn btn-primary font-weight-bold" 
        >
          <i class="fa fa-arrow-left mr-2"></i> Voltar
        </button>
      </a>  
    </div>
  </div>
@stop

@section('content')


  <div class="card">
    <div class="card-header bg-titulo" >
      <h3 class="text-center text-uppercase">gráficos</h3>
    </div>
    
    <div class="card-body">
      
      @can('dashboard')
      
        <div 
          id="accordionExample" 
          role="tablist" 
          aria-multiselectable="true" 
          class="w-100"
        >
          <!-- Aba 1 -->
          <div class="card">
            <div 
              class="card-header" 
              role="tab" 
              id="headingOne" 
              style="background: #A08F63"
            >
              <h5 class="mb-0">
                <button 
                  class="
                    btn btn-link 
                    text-center text-uppercase text-dark font-weight-bold 
                    d-flex justify-content-between 
                    w-100
                  " 
                  data-toggle="collapse" 
                  data-target="#collapseOne" 
                  aria-expanded="true" 
                  aria-controls="collapseOne"
                >
                  <i class="fas fa-arrows-alt-v text-white"></i>
                  <span style="font-size: 20px">acompanhamento de fatos acadêmicos</span> 
                  <i class="fas fa-arrows-alt-v text-white"></i>
                </button>
              </h5>
            </div>

            <div 
              id="collapseOne" 
              class="collapse show" 
              role="tabpanel" 
              aria-labelledby="headingOne"
            >
              <div class="card-body">
                @include('charts.line_cfa_mes')
              </div>
            </div>
          </div>

          <!-- Aba 2 -->
          <div class="card">
            <div 
              class="card-header" 
              role="tab" 
              id="headingTwo" 
              style="background: #A08F63"
            >
              <h5 class="mb-0">
                <button 
                  class="
                    btn btn-link 
                    text-center text-uppercase text-dark font-weight-bold 
                    d-flex justify-content-between 
                  w-100
                "  
                  data-toggle="collapse" 
                  data-target="#collapseTwo" 
                  aria-expanded="true" 
                  aria-controls="collapseTwo"
                >
                  <i class="fas fa-arrows-alt-v text-white"></i>
                  <span style="font-size: 20px">
                    fatos acadêmicos por pelotões
                  </span> 
                  <i class="fas fa-arrows-alt-v text-white"></i>
                </button>
              </h5>
            </div>

            <div 
              id="collapseTwo" 
              class="collapse show" 
              role="tabpanel" 
              aria-labelledby="headingTwo"
            >
              <div class="card-body">
                  @include('charts.bar_cfa_pelotoes')
              </div>
            </div>
          </div>

          <!-- Aba 3 -->
          <div class="card">
            <div 
              class="card-header" 
              role="tab" 
              id="headingThree" 
              style="background: #A08F63"
            >
              <h5 class="mb-0">
                <button                
                  class="
                    btn btn-link 
                    text-center text-uppercase text-dark font-weight-bold 
                    d-flex justify-content-between 
                    w-100
                  "  
                  data-toggle="collapse" 
                  data-target="#collapseThree" 
                  aria-expanded="true" 
                  aria-controls="collapseThree"
                >
                  <i class="fas fa-arrows-alt-v text-white"></i>
                  <span style="font-size: 20px">
                    maiores lançamentos de cfas - top 10
                  </span>
                  <i class="fas fa-arrows-alt-v text-white"></i>
                </button>
              </h5>
            </div>

            <div 
              id="collapseThree" 
              class="collapse show" 
              role="tabpanel" 
              aria-labelledby="headingThree"
            >
              <div class="card-body">
                @include('charts.bar_cfa_monitores')
              </div>
            </div>
          </div>

          <!-- Aba 4 -->
          <div class="card">
            <div 
              class="card-header" 
              role="tab" 
              id="headingFour" 
              style="background: #A08F63"
            >
              <h5 class="mb-0">
                <button 
                  class="
                    btn btn-link 
                    text-center text-uppercase text-dark font-weight-bold 
                    d-flex justify-content-between 
                    w-100
                  " 
                  data-toggle="collapse" 
                  data-target="#collapseFour" 
                  aria-expanded="true" 
                  aria-controls="collapseFour"
                >
                  <i class="fas fa-arrows-alt-v text-white"></i>
                  <span style="font-size: 20px">
                    fatos acadêmicos por ca
                  </span> 
                  <i class="fas fa-arrows-alt-v text-white"></i>
                </button>
              </h5>
            </div>

            <div 
              id="collapseFour" 
              class="collapse show" 
              role="tabpanel" 
              aria-labelledby="headingFour" 
            >
              <div class="card-body">
                <div class="row">
                 
                  <div class="col-md-6">
                    @include('charts.pie-positivas')
                  </div>
                  
                  <div class="col-md-6">
                    @include('charts.pie-negativas')
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Aba 5 -->
          <div class="card">
            <div 
              class="card-header" 
              role="tab" 
              id="headingFive" 
              style="background: #A08F63"
            >
              <h5 class="mb-0">
                <button 
                  class="
                    btn btn-link 
                    text-center text-uppercase text-dark font-weight-bold 
                    d-flex justify-content-between 
                    w-100
                  " 
                  data-toggle="collapse" 
                  data-target="#collapseFive" 
                  aria-expanded="true" 
                  aria-controls="collapseFive"
                >
                  <i class="fas fa-arrows-alt-v text-white"></i>
                  <span style="font-size: 20px">
                    cnh & credenciamento
                  </span> 
                  <i class="fas fa-arrows-alt-v text-white"></i>
                </button>
              </h5>
            </div>

            <div 
              id="collapseFive" 
              class="collapse show" 
              role="tabpanel" 
              aria-labelledby="headingFive" 
            >
              <div class="card-body d-flex justify-content-between">
                
                <div class="card mr-3 col border border-dark">
                  <div 
                    class="
                      card-header 
                      text-center font-weight-bold 
                      border-bottom border-dark
                    " 
                    style="font-size: 20px">
                    CNH
                  </div>
                  <div class="card-body">
                    <div class="chart">
                      <canvas 
                        id="chart-doughntu-cnh"
                        style="
                          max-width: 700px;  
                          max-height: 700px; 
                          margin: 0 auto; 
                        "
                      >
                      </canvas>
                    </div>
                  </div>
                </div>

                <div class="card col border border-dark">
                  <div 
                    class="
                      card-header 
                      text-center font-weight-bold 
                      border-bottom border-dark
                    " 
                    style="font-size: 20px"
                  >
                    CREDENCIAMENTO
                  </div>
                  <div class="card-body">
                    <div class="chart">
                      <canvas 
                        id="chart-doughntu-credenciamento"
                        style="
                          max-width: 700px;  
                          max-height: 700px; 
                          margin: 0 auto; 
                        "
                      >
                      </canvas>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Aba 6 -->
          <div class="card">
            <div 
              class="card-header" 
              role="tab" 
              id="headingSix" 
              style="background: #A08F63"
            >
              <h5 class="mb-0">
                <button 
                  class="
                    btn btn-link 
                    text-center text-uppercase text-dark font-weight-bold 
                    d-flex justify-content-between 
                    w-100
                  " 
                  data-toggle="collapse" 
                  data-target="#collapseSix" 
                  aria-expanded="true" 
                  aria-controls="collapseSix"
                >
                  <i class="fas fa-arrows-alt-v text-white"></i>
                  <span style="font-size: 20px">
                    veículo particular & armamento particular
                  </span> 
                  <i class="fas fa-arrows-alt-v text-white"></i>
                </button>
              </h5>
            </div>

            <div 
              id="collapseSix" 
              class="collapse show" 
              role="tabpanel" 
              aria-labelledby="headingSix" 
            >
              <div class="card-body d-flex justify-content-between">
                
                <div class="card mr-3 col border border-dark">
                  <div 
                    class="
                      card-header 
                      text-center text-uppercase font-weight-bold 
                      border-bottom border-dark
                    " 
                    style="font-size: 20px">
                    veículo particular
                  </div>
                  <div class="card-body">
                    <div class="chart">
                      <canvas 
                        id="chart-pie-veiculo-particular"
                        style="
                          max-width: 700px;  
                          max-height: 700px; 
                          margin: 0 auto; 
                        "
                      >
                      </canvas>
                    </div>
                  </div>
                </div>

                <div class="card col border border-dark">
                  <div 
                    class="
                      card-header 
                      text-center text-uppercase font-weight-bold 
                      border-bottom border-dark
                    " 
                    style="font-size: 20px"
                  >
                    armamento particular
                  </div>
                  <div class="card-body">
                    <div class="chart">
                      <canvas 
                        id="chart-pie-arma-particular"
                        style="
                          max-width: 700px;  
                          max-height: 700px; 
                          margin: 0 auto; 
                        "
                      >
                      </canvas>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Aba 7 -->
          <div class="card">
            <div 
              class="card-header" 
              role="tab" 
              id="headingSeven" 
              style="background: #A08F63"
            >
              <h5 class="mb-0">
                <button 
                  class="
                    btn btn-link 
                    text-center text-uppercase text-dark font-weight-bold 
                    d-flex justify-content-between 
                    w-100
                  " 
                  data-toggle="collapse" 
                  data-target="#collapseSeven" 
                  aria-expanded="true" 
                  aria-controls="collapseSeven"
                >
                  <i class="fas fa-arrows-alt-v text-white"></i>
                  <span style="font-size: 20px">
                    estado civil & escolaridade
                  </span> 
                  <i class="fas fa-arrows-alt-v text-white"></i>
                </button>
              </h5>
            </div>

            <div 
              id="collapseSeven" 
              class="collapse show" 
              role="tabpanel" 
              aria-labelledby="headingSeven" 
            >
              <div class="card-body d-flex justify-content-between">
                
                <div class="card mr-3 col border border-dark">
                  <div 
                    class="
                      card-header 
                      text-center text-uppercase font-weight-bold 
                      border-bottom border-dark
                    " 
                    style="font-size: 20px">
                    estado civil
                  </div>
                  <div class="card-body">
                    <div class="chart">
                      <canvas 
                        id="chart-bar-estado-civil"
                        style="
                          max-width: 700px;  
                          height: 400px; 
                          margin: 0 auto; 
                        "
                      >
                      </canvas>
                    </div>
                  </div>
                </div>

                <div class="card col border border-dark">
                  <div 
                    class="
                      card-header 
                      text-center text-uppercase font-weight-bold 
                      border-bottom border-dark
                    " 
                    style="font-size: 20px"
                  >
                    escolaridade
                  </div>
                  <div class="card-body">
                    <div class="chart">
                      <canvas 
                        id="chart-bar-escolaridade"
                        style="
                          max-width: 700px;  
                          height: 400px; 
                          margin: 0 auto; 
                        "
                      >
                      </canvas>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

           <!-- Aba 8 -->
          <div class="card">
            <div 
              class="card-header" 
              role="tab" 
              id="headingEight" 
              style="background: #A08F63"
            >
              <h5 class="mb-0">
                <button 
                  class="
                    btn btn-link 
                    text-center text-uppercase text-dark font-weight-bold 
                    d-flex justify-content-between 
                    w-100
                  " 
                  data-toggle="collapse" 
                  data-target="#collapseEight" 
                  aria-expanded="true" 
                  aria-controls="collapseEight"
                >
                  <i class="fas fa-arrows-alt-v text-white"></i>
                  <span style="font-size: 20px">faixa de idade & sexo</span> 
                  <i class="fas fa-arrows-alt-v text-white"></i>
                </button>
              </h5>
            </div>

            <div 
              id="collapseEight" 
              class="collapse show" 
              role="tabpanel" 
              aria-labelledby="headingEight"
            >
              <div class="card-body d-flex justify-content-between">
                <div class="card mr-3 col border border-dark">
                  <div 
                    class="
                      card-header 
                      text-center text-uppercase font-weight-bold 
                      border-bottom border-dark
                    " 
                    style="font-size: 20px">
                    faixa de idade
                  </div>
                  <div class="card-body">
                    <div class="chart">
                      <canvas 
                        id="chart-bar-faixa-idade" 
                        style="

                          height: 400px; 
                          max-width: 100%;
                        "
                      >
                      </canvas>
                    </div>
                  </div>
                </div>
                <div class="card col border border-dark">
                  <div 
                    class="
                      card-header 
                      text-center text-uppercase font-weight-bold 
                      border-bottom border-dark
                    " 
                    style="font-size: 20px">
                    sexo
                  </div>
                  <div class="card-body">
                    <div class="chart">
                      <canvas 
                        id="chart-pie-sexo" 
                        style="

                          height: 400px; 
                          max-width: 100%;
                        "
                      >
                      </canvas>
                    </div>
                  </div>
                </div>
               
               


              </div>
            </div>
          </div>
        </div>

      @endCan
      @include('charts.js')
    </div>
  </div>
@stop
  



@section('js')
@stop
