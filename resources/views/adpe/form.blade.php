@extends('adpe.adpe-page')

@section('content')
<div class="row">
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ route('adpe-lista-discentes', [ 'adpe_id' => $adpe->id , 'pelotao_id' => $discente->pelotao_id ]) }}">Voltar</a>
  </div>
</div>
<br>
  <div class="row justify-content-md-center">
    <div class="cal-md-12">
      <div class="card">
        <div class="card-header" style="text-align:center">
          <h2>
            <img class="img-circle img-bordered-sm center" src="{{ $discente->getUrlFoto() }}" style="height:80px;" alt="User Image">
            {{ $discente->pgrad->sigla }} {!! \App\Util::negritoFuncional($discente->nome_completo, $discente->user->nome) !!}
          </h2>

          <span class="float-right" >&nbsp;</span>

          @can('adpe_revisar_dados')
            <!-- <a class="btn btn-success float-right" href="{{ route('adpe-lancamento-auditoria', ['adpe_id' => $adpe->id, 'militar_id' => $discente->id]) }}">Revisar dados</a> -->
          @endcan
        </div>
        <div class="card-body">
            <div class="">

              <form class="row" action="{{ route('adpe-lancamento-store') }}" method="post">
                @csrf
                <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                <input type="hidden" name="militar_id" value="{{ $discente->id }}">
                <table class="table table-hover table-striped">
                  <thead>
                    <tr>
                      <th>Item avaliado</th>
                      <th>Quantidade</th>
                      <!-- <th>Auditado por</th> -->
                    </tr>
                  </thead>
                  <tbody>

                    @forelse($itens_form as $item)
                    <tr>
                      <td>{{ $item->titulo }}</td>
                      <td><input required type="number" name="{{$item->id}}" class="item" id="{{$item->id}}" adpe_militar_campos="{{ $item->adpe_militar_campos_id }}" pontos="{{$item->pontuacao}}"

                        @if( $item->id == 5 )
                        <?php //Se for o campo positivas == 5, carrega o valor ?>
                         value="{{ $positivas }}"

                        @elseif( $item->id == 4 )
                        <?php //Se for o campo negativas == 4, carrega o valor ?>
                         value="{{ $negativas }}"

                        @else
                         value="{{ is_null($item->valor)?0:$item->valor }}"
                        @endif
                        style="width:80px; margin-top:4px" /></td>
                    </tr>
                    @empty
                      <tr>
                        <td colspan="2">
                          Nenhum item cadastrado
                        </td>
                      </tr>
                    @endforelse
                    @can('lanca-funcoes-gde')
                    <tr>
                      <td colspan="2">
                        <div class="form-group">
                          <label for="funcoes_desempenhadas[]">Selecione as funções desempenhadas</label>
                          <select multiple class="form-control js-roles" name="funcoes_desempenhadas[]" id="funcoes_desempenhadas" required>
                            @forelse(\App\AdpeFuncao::all() as $item)
                            <option value="{{ $item->id }}" @if($adpesMilitar != null && !is_null(\App\AdpeMilitarFuncaos::where('adpes_militar', $adpesMilitar->id)->where('adpe_funcaos_id',$item->id)->first())) selected @endif>{{ $item->titulo }}</option>
                            @empty

                            @endforelse
                          </select>
                        </div>
                      </td>
                    </tr>
                    @endcan
                    <tr>
                      <td colspan="2"><button href="#" class="btn btn-success float-right"  name="">SALVAR</button></td>
                    </tr>
                  </tbody>
                </table>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@stop

@section('plugins.Select2', true)
  @section('js')
  <script type="text/javascript">
      $(document).ready(function() {
          $('.js-roles').select2();
      });
  </script>
  @stop
