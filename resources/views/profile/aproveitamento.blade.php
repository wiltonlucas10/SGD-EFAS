
                   <div class="tab-pane" id="aproveitamento">

                     <?php $adpeLancada = $user->getAdpePublicada();
                     $funcoesDesempenhadas = null;

                     ?>
                     <!-- Viagens -->
                     <div class="row">
                       <div class="card col-12">
                         @if($adpeLancada != null)
                         <div class="card-header {{ $user->getAdpePublicada()->getColor() }}">
                           <h3>Última GDE Publicada:
                             {{ $user->getAdpePublicada()->nota() }}</h3>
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
                         @endif
                       </div>
                     </div>
                     <!-- Fim Viagens  -->
                   </div>
