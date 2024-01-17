@extends('adpe.adpe-page')

@section('css2')
  <style media="screen">
    table thead tr th{
      text-transform: uppercase;
    }
    table tbody tr td{
      text-align: center;
      height: 10px !important;
      padding: 0px !important;
    }
  </style>
@stop


@section('content')
@if($adpe->status == 'revisao')
  @include('adpe.revisao')
@endif
<div class="row">
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ URL::previous() }}">Voltar</a>
  </div>
</div>
<br>
  <div class="row justify-content-md-center">
    <div class="cal-md-12">
      <div class="card">
        <div class="ribbon-wrapper">
          <div class="ribbon
               {{ $adpeLancada->getColor() }}
          ">
          @if($adpeLancada != null){{ $adpeLancada->nota() }}@endif
          </div>
        </div>
        <div class="card-header" style="text-align:center">
          <h2>
            <img class="img-circle img-bordered-sm center" src="{{ $discente->getUrlFoto() }}" style="height:80px;" alt="User Image">
            {{ $discente->pgrad->sigla }} {!! \App\Util::negritoFuncional($discente->nome_completo, $discente->user->nome) !!}
          </h2>
          @can('adpe_lancar_dados')
            <a target="_blank" class="btn btn-success float-right" href="{{ route('adpe-lancamento', ['adpe_id' => $adpe->id, 'militar_id' => $discente->id]) }}">Lançar dados</a>
          @endcan

          <span class="float-right" >&nbsp;</span>

          @can('adpe_revisar_dados')
            <!-- <a class="btn btn-success float-right" href="{{ route('adpe-lancamento-auditoria', ['adpe_id' => $adpe->id, 'militar_id' => $discente->id]) }}">Revisar dados</a> -->
          @endcan
        </div>
        <div class="card-body">
            <div class="">
              @if($funcoesDesempenhadas != null)
              <table  class="table table-hover table-striped">
                <thead>
                  <tr>
                    <th>Funções desempenhadas</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($funcoesDesempenhadas as $item)
                    <tr>
                      <td>{{ $item->funcao->titulo }}</td>
                      <td>{{ $item->funcao->pontuacao }}</td>
                    </tr>
                  @empty
                  @endforelse
                </tbody>
              </table>
              @endif

              <table class="table table-hover table-striped">
                <thead>
                  <tr>
                    <th>Item avaliado</th>
                    <th>Quantidade</th>
                    <th>Nota</th>
                    <th>Lançado por</th>
                    <!-- <th>Auditado por</th> -->
                  </tr>
                </thead>
                <tbody>

                  @if(!empty($adpeLancada))
                    @foreach($adpeLancada->dados as $dados)
                      <tr>
                        <td style="text-align:left"> {{ $dados->campo->titulo }} </td>
                        <td>{{ $dados->valor }}</td>
                        <td>{{ ($dados->valor * $dados->pontuacao) }}</td>
                        <td>{{ $dados->criador->pgrad->sigla }} {!! \App\Util::negritoFuncional($dados->criador->nome_completo, $dados->criador->user->nome) !!}</td>
                        <!-- <td>@if($dados->auditor != null){{ $dados->auditor->pgrad->sigla }} {!! \App\Util::negritoFuncional($dados->auditor->nome_completo, $dados->auditor->user->nome) !!} @endif</td> -->
                      </tr>
                    @endforeach
                  @else
                    @forelse($adpe->lista_campos as $lc)
                      <tr>
                        <td style="text-align:left"> {{ $lc->campo->titulo }} </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <!-- <td></td> -->
                      </tr>
                    @empty

                    @endforelse
                  @endif
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@stop
