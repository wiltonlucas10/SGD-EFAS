<div class="card border border-dark w-100">
  <div 
    class="card-header border-bottom border-dark" 
    style="background: #A08F63"
  >
    <h3 class="text-uppercase text-center">
      anotações
    </h3>
  </div>
  <div class="card-body">
    <div class="timeline timeline-inverse">
      @for($i = 0; $i < $fatos->count(); $i++)
        <!--Modificação feita no dia 25/02/25 [Giovanelli, Alexsander]-->
        <!--Condicional que exibe somente os fatos com status de não excluído (status_fato_id != 10)-->
        <!--Modificação feita no dia 06/03/25 [Giovanelli, Alexsander]-->
        <!--Condicional que exibe somente os fatos com status de não pendente (status_fato_id != 1)-->

        @if(
          $fatos[$i]->status_fato_id != 10 && ($fatos[$i]->status_fato_id != 1 || $fatos[$i]->tipo_fato_id == 2)
        )
        
          {{-- @if(
            ($i == 0 || $fatos[$i]->data_hora->format('d/m/Y')) != $fatos[$i-1]->data_hora->format('d/m/Y')
          )

            <div class="time-label">
              <span class="bg-default" style="text-transform:capitalize">
                {{ $fatos[$i]->data_hora->format('d/m/Y')}}
              </span>
            </div>
          @endif --}}

          @if(
            $i == 0 || 
            $fatos[$i]->data_hora->format('d/m/Y') != $fatos[$i-1]->data_hora->format('d/m/Y')
          )
            <div class="time-label">
              <span class="bg-default" style="text-transform:capitalize">
                {{ $fatos[$i]->data_hora->format('d/m/Y')}}
              </span>
            </div>
          @endif


          <div>
            <i 
              class="
                fas
                @switch($fatos[$i]->tipo_fato_id)
                  @case('1')
                    fa-plus bg-success
                  @break
                  @case('2')
                    fa-minus bg-danger
                  @break
                  @case('3')
                    fa-exclamation bg-dark
                  @break
                @endswitch
              "
            >
            </i>

            <div class="timeline-item">
              <span class="time" style="color:white"><i class="far fa-clock" ></i> 
                {{ $fatos[$i]->data_hora->format('H:i') }}
              </span>
              <h3 
                class="
                  timeline-header
                  @switch($fatos[$i]->tipo_fato_id)
                    @case('1')
                      bg-success
                    @break
                    @case('2')
                      bg-danger
                    @break
                    @case('3')
                      bg-dark
                    @break
                  @endswitch
                " 
                style="font-weight:bold; text-transform:uppercase"
              >
                @if($fatos[$i]->comunicante != null)
                  {{ $fatos[$i]->comunicante->nome_completo }}, 
                  {{ $fatos[$i]->comunicante->pgrad->sigla . " PM" }}
                @endif  
              </h3>

              <div class="timeline-body text-justify text-uppercase">
                <a 
                  style="color:grey;" 
                  href="{{ route('view-fato', [$fatos[$i]->id]) }}"
                >
                  <div class="p-3">
                    {{ $fatos[$i]->descricao }} 
                  @if($fatos[$i]->tipo_fato_id == 2)
                    
                    @if($fatos[$i]->justificativa_comunicado != '')
                      <hr>
                      <span 
                        class="font-weight-bold text-dark mr-1" 
                        style="text-decoration: underline;"
                      >
                        justificativa do discente:
                      </span> 
                      {{ $fatos[$i]->justificativa_comunicado }}
                    @endif
                  @endif
                  </div>
                  
                </a>
              </div>
            </div>
          </div>
        @endif
      @endfor

      @if(
        $user->militar->data_inclusao != null && 
        $user->militar->data_inclusao->format('d-m-Y') != '30-11--0001'
      )
        <div>
          <i class="far fa-flag bg-gray"></i>
          <div class="timeline-item">
            <span class="time">
              <i class="far fa-calendar"></i> 
              {{ $user->militar->data_inclusao->format('d-m-Y') }}
            </span>
            <h3 class="timeline-header" style="font-weight:bold">Inclusão</h3>
          </div>
        </div>
      @endif
    </div>
  </div>
</div>
