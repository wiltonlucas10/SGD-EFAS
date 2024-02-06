<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Events\Dispatcher;
use JeroenNoten\LaravelAdminLte\Events\BuildingMenu;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;
use App\Fato;
use App\Mensagem;
use App\Viagem;
use App\Report;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(Dispatcher $events)
    {
      setlocale(LC_ALL, 'pt_BR.utf-8', 'ptb', 'pt_BR', 'portuguese-brazil', 'portuguese-brazilian', 'bra', 'brazil', 'br');
      setlocale(LC_TIME, 'pt_BR.utf-8', 'ptb', 'pt_BR', 'portuguese-brazil', 'portuguese-brazilian', 'bra', 'brazil', 'br');

      // Carbon::setLocale($this->app->getLocale());
      //Adiciona Menus iterativos
      $events->listen(BuildingMenu::class, function (BuildingMenu $event) {

        //Seleciona o curso que o militar está ligado
        $user = Auth::user();
        if($user->militar != null && $user->militar->curso_id != null){ //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso;
          $curso = $user->militar->curso_id;
        }else{
          $curso = null;
        }
        // Fim da seleção de curso


          if(Gate::allows('validar-fato')){
            $fato = new Fato();
            $fatocount = $fato->countValidar();
            $menuValidarCFA['text'] = 'Validar CFA';
            $menuValidarCFA['topnav_right'] = true;
            $menuValidarCFA['route'] = 'validar-fato';
            $menuValidarCFA['icon'] = 'fas fa-check';
            $menuValidarCFA['label_color'] = 'danger';
            if($fatocount > 0){
              $menuValidarCFA['label'] = $fatocount;
            }
            $event->menu->addAfter('menu-cfa', $menuValidarCFA);
          }elseif(Gate::allows('read-validar-fato')){
              $fato = new Fato();
              $fatocount = $fato->countValidar();
              $menuValidarCFA['text'] = 'CFAs Aguardando Validação';
              $menuValidarCFA['topnav_right'] = true;
              $menuValidarCFA['route'] = 'validar-fato';
              $menuValidarCFA['icon'] = 'fas fa-check';
              $menuValidarCFA['label_color'] = 'danger';
              if($fatocount > 0){
                $menuValidarCFA['label'] = $fatocount;
              }
              $event->menu->addAfter('menu-cfa', $menuValidarCFA);
          }

          if(Gate::allows('validar-viagem')){
            $viagem = new Viagem();
            $countViagem = $viagem->countValidar();
            $menuValidarViagem['text'] = 'Validar Viagem';
            $menuValidarViagem['topnav_right'] = true;
            $menuValidarViagem['route'] = 'validar-viagens';
            $menuValidarViagem['icon'] = 'far fa-calendar-check';
            $menuValidarViagem['label_color'] = 'warning';
            if($countViagem > 0){
              $menuValidarViagem['label'] = $countViagem;
            }
            $event->menu->add( $menuValidarViagem );
          }

          // if(Gate::allows('adpe')){
          //   $menuADPE['text'] = '';
          //   $menuADPE['route'] = 'adpes';
          //   $menuADPE['icon'] = 'fas fa-chart-line';
          //   $event->menu->add( $menuADPE );
          // }

          if(Gate::allows('reports')){
            $report = new Report();
            $countReports = $report->countNovos();

            $menuReports['text'] = 'Reports';
            $menuReports['topnav_right'] = true;
            $menuReports['route'] = 'validar-reports';
            $menuReports['icon'] = 'fas fa-exclamation-triangle';
            $menuReports['label_color'] = 'warning';

            if($countReports > 0){
              $menuReports['label'] = $countReports;
            }
            $event->menu->add( $menuReports );
          }


          $msg = new Mensagem();
          $msgCount = $msg->countNovas();
          $menuMsg = [
              'topnav_right' => true,
              'text' => 'Mensagens',
              'url' => 'mensagens',
              'icon' => 'fas fa-envelope',
              'label_color' => 'success',
              'can' => 'mensagens'
          ];
          if($msgCount > 0 && $msgCount < 1000){
            $menuMsg['label'] = $msgCount;
          }elseif($msgCount > 0){
            $menuMsg['label'] = '+999';
          }
          $event->menu->add($menuMsg);

          $funcional = strtolower(Auth::user()->nome);
          $nameMenu = [
              'topnav_right' => true,
              'text' => (Auth::user()->militar == null?'':Auth::user()->militar->pgrad->sigla). " " .ucwords($funcional),
              // 'route' => '',
              'icon' => '',
          ];
          $event->menu->add($nameMenu);


          if(Gate::allows('super-super')){

          }else{
              $bugsMenu = [
                  'route' => 'report-bugs',
                  'text' => 'Reportar Falhas',
                  'icon' => 'fas fa-bug'
              ];
              $event->menu->add($bugsMenu);
              $bugsMenu = [
                  'route' => 'report-sugestoes',
                  'text' => 'Sugestões',
                  'icon' => 'fas fa-edit'
              ];
              $event->menu->add($bugsMenu);
          }

          $gde = \App\AdpeAvaliacao::where('status', 'aberta')->where('curso_id', 'like', is_null($curso)?'%':$curso)->first();
          if($gde != null && Gate::allows('lanca-dados-gde')){
            $menuLacamentoGDE['text'] = 'Lançar dados GDE';
            $menuLacamentoGDE['route'] = 'adpe-lancar-dados';
            // $menuLacamentoGDE['icon'] = 'fas fa-check';lanca-dados-gde
            // $menuLacamentoGDE['can'] = 'lanca-dados-gde';
            $event->menu->add($menuLacamentoGDE);
          }

          $gde_pre = \App\AdpeAvaliacao::where('status', 'revisao')->where('curso_id', 'like', is_null($curso)?'%':$curso)->first();
          if($gde_pre != null && Gate::allows('gde-revisao')){
            $menuRevisaoGDE['text'] = $gde_pre->titulo;
            $menuRevisaoGDE['route'] = 'adpe-revisao';
            $menuRevisaoGDE['icon'] = 'fas fa-chart-line';
            $menuRevisaoGDE['label'] = 'Em revisão';
            $menuRevisaoGDE['label_color'] = 'danger';
            $event->menu->add($menuRevisaoGDE);
          }

          $gde = \App\AdpeAvaliacao::where('status', 'publicada')->where('curso_id', 'like', is_null($curso)?'%':$curso)->first();
          if($gde != null && Gate::allows('gde-publicada')){
            $menuLacamentoGDE['text'] = $gde->titulo;
            $menuLacamentoGDE['route'] = 'adpe-publicada';
            $menuLacamentoGDE['icon'] = 'fas fa-chart-line';
            $event->menu->add($menuLacamentoGDE);
          }

      });

    }
}
