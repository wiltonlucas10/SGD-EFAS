<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Illuminate\Support\Facades\Route;


Route::get('/', function () { return redirect(route('login')); });

Auth::routes();


// Route::get('/atualizar', 'HomeController@atualizaPermissoesDicentes')->middleware('auth');
Route::get('/reset-senha', 'UserController@resetarSenhaView')->middleware('auth');
// Route::get('/reset-all-senhas', 'UserController@resetarTodasAsSenhas')->middleware('auth');
Route::get('/home', 'HomeController@index')->name('home')->middleware('auth');
Route::get('/home/settings', 'HomeController@settings')->name('settings')->middleware('auth');
Route::get('/home/atas', 'HomeController@atas')->name('atas')->middleware('auth');
Route::get('/profile', 'HomeController@profile')->name('profile')->middleware('auth');
Route::get('/profile/{id}', 'HomeController@profileById')->name('profile-id')->middleware('auth');
Route::get('/login/militar/{militar_id}', 'MilitarController@loginMilitar')->name('login-militar')->middleware('auth');

Route::get('/documentacao', 'HomeController@documentacao')->name('documentacao')->middleware('auth');

Route::get('/backup', 'BackupController@index')->name('bakup')->middleware('auth');


//Users
Route::group(['prefix' => 'user', 'middleware' => ['auth']], function () {
  Route::get('/', 'UserController@index')->name('users');
  Route::get('/logoff', 'UserController@logoff')->name('logoff');
  Route::get('/new', 'UserController@newUser')->name('new-user');
  Route::get('/{id}', 'UserController@editUser')->name('edit-user');
  Route::patch('/{id}/update', 'UserController@update')->name('update-user');
  Route::patch('/create', 'UserController@store')->name('create-user');
  Route::post('/altera-senha', 'UserController@alteraSenha')->name('altera-senha');
  Route::post('/altera-senha-login', 'UserController@alteraSenhaComLogin')->name('altera-senha-com-login');
  Route::delete('/{id}/delete', 'UserController@destroy')->name('delete-user');

});
//Fim Users

//Militares
Route::group(['prefix' => 'militar', 'middleware' => ['auth']], function () {
  Route::get('/', 'MilitarController@index')->name('militars');
  Route::get('/discentes/efas', 'MilitarController@discentes')->name('discentes-efas');
  Route::get('/lista/discentes', 'MilitarController@discentes')->name('lista-discentes');

  Route::get('/form/{id}', 'MilitarController@editar')->name('editar-militar');

  // Route::post('/lista/discentes', 'MilitarController@discentes')->name('lista-discentes');
  Route::get('/new', 'MilitarController@new')->name('new-militar');
  Route::get('/{id}', 'MilitarController@view')->name('militar');
  Route::patch('/{id}/update', 'MilitarController@update')->name('update-militar');
  Route::patch('/create', 'MilitarController@store')->name('create-militar');
  Route::delete('/{id}/delete', 'MilitarController@destroy')->name('delete-militar');
  Route::post('/buscabynpm', 'MilitarController@buscarByNPM')->name('buscabynpm');
  Route::post('/buscaOnpm', 'MilitarController@buscarONPM')->name('buscaOnpm');
  Route::post('/upload/avatar', 'MilitarController@uploadFoto')->name('upload-foto');

  //busca moita
  Route::get('/busca/habilidades/', 'MilitarController@buscaHabilidades')->name('busca-habilidades');
  Route::post('/isDisponivelNPM', 'MilitarController@isDisponivelNPM')->name('checkNPM-disponivel');
  Route::post('/reset-senha', 'UserController@resetSenhaPost')->name('resetar-senha');
});
//Fim Militares

//Roles
Route::group(['prefix' => 'role', 'middleware' => ['auth']], function () {
  Route::get('/', 'RoleController@index')->name('roles');
  Route::get('/new', 'RoleController@create')->name('new-role');
  Route::get('/{id}', 'RoleController@edit')->name('edit-role');
  Route::post('/', 'RoleController@store')->name('store-role');
  Route::patch('/{id}', 'RoleController@update')->name('update-role');
  Route::delete('/{id}', 'RoleController@destroy')->name('delete-role');
});

// Permissions
Route::group(['prefix' => 'permission', 'middleware' => ['auth']], function () {
  Route::get('/', 'PermissionController@index')->name('permissions');
  Route::get('/new', 'PermissionController@create')->name('new-permission');
  Route::get('/{id}', 'PermissionController@edit')->name('edit-permission');
  Route::post('/', 'PermissionController@store')->name('store-permission');
  Route::patch('/{id}', 'PermissionController@update')->name('update-permission');
  Route::delete('/{id}', 'PermissionController@destroy')->name('delete-permission');
});



// Curso
Route::group(['prefix' => 'curso', 'middleware' => ['auth']], function () {
  Route::get('/', 'CursoController@index')->name('cursos');
  Route::get('/view/{id}', 'CursoController@view')->name('view-curso');
  Route::get('/new', 'CursoController@create')->name('new-curso');
  Route::get('/edit/{id}', 'CursoController@edit')->name('edit-curso');
  Route::post('/', 'CursoController@store')->name('store-curso');
  Route::patch('/{id}', 'CursoController@update')->name('update-curso');
  Route::delete('/{id}', 'CursoController@destroy')->name('delete-curso');
});

// Fato - CFA
Route::group(['prefix' => 'fato', 'middleware' => ['auth']], function () {
  Route::get('/', 'FatoController@index')->name('fatos');
  Route::get('/validar', 'FatoController@validar')->name('validar-fato');
  Route::get('/read-validar', 'FatoController@validar')->name('read-validar-fato');
  Route::get('/validarTodosOsCAs', 'FatoController@validarTodosOsCAs')->name('validar-fato-cas');
  Route::post('/validar', 'FatoController@validarSave')->name('save-validar-fato'); //executa a operação de validacao
  Route::get('/new', 'FatoController@create')->name('new-fato');
  Route::get('/{id}', 'FatoController@edit')->name('edit-fato');
  Route::post('/json', 'FatoController@json')->name('json-fato');
  Route::get('/view/{id}', 'FatoController@view')->name('view-fato');
  Route::post('/justificativa', 'FatoController@justificativa')->name('fato-justificativa');
  Route::post('/', 'FatoController@store')->name('store-fato');
  Route::patch('/{id}', 'FatoController@update')->name('update-fato');
  Route::delete('/{id}', 'FatoController@destroy')->name('delete-fato');
  
});


// Aacs
Route::group(['prefix' => 'aac', 'middleware' => ['auth']], function () {
  Route::get('/', 'AacController@index')->name('aacs');
  Route::get('/new', 'AacController@create')->name('new-aac');
  Route::get('/new-aac-col', 'AacController@createCol')->name('new-aac-col');
  Route::get('/{id}', 'AacController@edit')->name('edit-aac');
  Route::get('/abrir/{id}', 'AacController@abrirACC')->name('abrir-aac');
  Route::get('/fechar/{id}', 'AacController@fecharACC')->name('fechar-aac');
  Route::get('/cancelar/{id}', 'AacController@cancelarACC')->name('cancelar-aac');
  Route::get('/pdf/{id}', 'AacController@getPDF')->name('pdf-aac');



  Route::post('/funcao_pm', 'AacController@atualizaFuncaoPM')->name('funcao-aac');

  Route::post('/aacEspecial/{id}', 'AacController@aacEspecial')->name('aac-especial');

  Route::get('/devendo/acc', 'AacController@listaDevendo')->name('lista-devendo-aac');

  Route::get('/abonadas/acc', 'AacController@listaAbonadas')->name('lista-abonadas-aac');
  Route::post('/abonar/{id}', 'AacController@abonarAac')->name('abonar-aac');
  Route::post('/desabonar/{id}', 'AacController@desabonarAac')->name('desabonar-aac');

  Route::post('/retirar/militar/aac', 'AacController@retirarMilitar')->name('retirar-militar-aac');
  Route::post('/retirar-abonar/militar/aac', 'AacController@retirarAbonarMilitar')->name('retirar-abonar-aac');

  Route::post('/', 'AacController@store')->name('store-aac');
  Route::patch('/{id}', 'AacController@update')->name('update-aac');
  Route::delete('/{id}', 'AacController@destroy')->name('delete-aac');
  


 
 Route::post('/ministrantes', 'AacController@pelotao_acac')->name('select-ministrantes');
 Route::post('/os_acac', 'AacController@os_acac')->name('os-acac');

  //  Route::match(
  //       ['get', 'post'], 
  //       '/minia', 
  //       'RelatorioController@relatorioViagens'
  //   )->name('relatorio-viagens');

});

// Ata
Route::group(['prefix' => 'ata', 'middleware' => ['auth']], function () {
  Route::get('/', 'AtaController@index')->name('atas');
  Route::get('/remover-ata/{id}', 'AtaController@removerAta')->name('remover-ata');
  Route::get('/new', 'AtaController@create')->name('new-ata');
  Route::get('/{id}', 'AtaController@edit')->name('edit-ata');
  Route::get('/pdf/{id}', 'AtaController@getPDF')->name('pdf-ata');

  Route::post('/', 'AtaController@store')->name('store-ata');

  Route::patch('/{id}', 'AtaController@update')->name('update-ata');
  // Route::post('/filtro-atas', 'AtaController@filtroAtas')->name('filtro-atas');
  Route::post('/filtro', 'AtaController@filtroAtas')->name('filtro-atas');

});

// Mensagens
Route::group(['prefix' => 'mensagens', 'middleware' => ['auth']], function () {
  Route::get('/', 'MensagemController@index')->name('mensagens');
  Route::get('/new', 'MensagemController@create')->name('new-mensagem');
  Route::get('/{id}', 'MensagemController@edit')->name('edit-mensagem');
  Route::get('/view/{id}', 'MensagemController@view')->name('view-mensagem');

  Route::post('/', 'MensagemController@store')->name('store-mensagem');
  Route::post('/send', 'MensagemController@send')->name('send-mensagem');
  Route::patch('/{id}', 'MensagemController@update')->name('update-mensagem');

  Route::delete('/{id}', 'MensagemController@destroy')->name('delete-mensagem');
  Route::post('/', 'MensagemController@destroySelected')->name('delete-selected');
});

// Responsavel Pelotao
Route::group(['prefix' => 'responsavel', 'middleware' => ['auth']], function () {
  Route::get('/', 'PelotaoController@index')->name('responsaveis');
  Route::get('/new', 'PelotaoController@create')->name('new-responsavel');
  Route::get('/{id}', 'PelotaoController@edit')->name('edit-responsavel');
  Route::get('/view/{id}', 'PelotaoController@view')->name('view-responsavel');

  Route::post('/', 'PelotaoController@updateResponsavel')->name('update-responsavel');
  Route::delete('/{id}', 'PelotaoController@destroy')->name('delete-responsavel');
});

// Gráficos
Route::group(['prefix' => 'chart', 'middleware' => ['auth']], function () {

  // Route::post('/pelotoes', 'ChartsController@byPelotoes')->name('chart-pelotoes');
  // Route::post('/pelotoes30Dias', 'ChartsController@byPelotoes30Dias')->name('chart-pelotoes-30d');
  // Route::get('/monitores', 'ChartsController@byMonitores')->name('chart-monitores');

  // Route::get('/cas/positivas', 'ChartsController@piePositivasCAs')->name('chart-pie-positivas-cas');
  // Route::get('/cas/negativas', 'ChartsController@pieNegativasCAs')->name('chart-pie-negativas-cas');

  Route::get(
        '/pelotoes', 
        'ChartsController@byPelotoes'
    )->name('chart-bar-pelotoes');
    
    Route::post(
        '/pelotoes30Dias', 
        'ChartsController@byPelotoes30Dias'
    )->name('chart-pelotoes-30d');

    Route::get(
        '/monitores', 
        'ChartsController@byMonitores'
    )->name('chart-bar-monitores');

    Route::get(
        '/cas/positivas', 
        'ChartsController@piePositivasCAs'
    )->name('chart-pie-positivas-cas');
  
    Route::get(
        '/cas/negativas', 
        'ChartsController@pieNegativasCAs'
    )->name('chart-pie-negativas-cas');

    Route::get(
        '/lineCharts', 
        'ChartsController@lineFatosPorMes'
    )->name('chart-line-fatos');

    Route::get(
        '/cnhCharts', 
        'ChartsController@doughnutsCNH'
    )->name('chart-doughnuts-cnh');

    Route::get(
        '/credenciamentoCharts', 
        'ChartsController@doughnutsCredenciamento'
    )->name('chart-doughnuts-credenciamento');

    Route::get(
        '/veiculoParticularCharts', 
        'ChartsController@pieVeiculoParticular'
    )->name('chart-pie-veiculo-particular');

    Route::get(
        '/armaParticularCharts', 
        'ChartsController@pieArmaParticular'
    )->name('chart-pie-arma-particular');

    Route::get(
      '/estadoCivilCharts', 
      'ChartsController@barEstadoCivil'
    )->name('chart-bar-estado-civil');

    Route::get(
      '/escolaridadeCharts', 
      'ChartsController@barEscolaridade'
    )->name('chart-bar-escolaridade');

    Route::get(
      '/faixaIdadeCharts', 
      'ChartsController@barFaixaIdade'
    )->name('chart-bar-faixa-idade');

    Route::get(
      '/sexoCharts', 
      'ChartsController@pieSexo'
    )->name('chart-pie-sexo');

});

// Turmas
Route::group(['prefix' => 'turma', 'middleware' => ['auth']], function () {

  Route::get('/', 'PelotaoController@pelotoes')->name('turmas');
  Route::get('/{id}', 'PelotaoController@pelotao')->name('turma');
  Route::post('/remover-militar', 'PelotaoController@removerMilitarTurma')->name('remover-militar-turma');
  Route::get('/new/turma', 'PelotaoController@create')->name('new-pelotao');
  Route::get('/update/turma/{id}', 'PelotaoController@form')->name('form-pelotao');
  Route::post('/update/turma', 'PelotaoController@update')->name('update-pelotao');
  Route::post('/store/pelotao', 'PelotaoController@store')->name('store-pelotao');
  Route::delete('pelotao', 'PelotaoController@delete')->name('delete-pelotao');

  Route::post('/', 'PelotaoController@altera_ca')->name('altera-ca-pelotao');

  //administracao
  Route::get('/manager/turmas', 'PelotaoController@index')->name('admin-turmas');

  //json
  Route::post('/json', 'PelotaoController@json')->name('json-pelotoes');

});

// Guia de viagens
Route::group(['prefix' => 'viagens', 'middleware' => ['auth']], function () {

    Route::get('/', 'ViagemController@index')->name('viagens');
    Route::get('/viagem/{id}', 'ViagemController@view')->name('viagem');
    Route::get('/validar', 'ViagemController@validarViagens')->name('validar-viagens');
    Route::get('/validartodas', 'ViagemController@validarViagensAll')->name('validar-viagens-todas');

    Route::get('/aprovar/{id}', 'ViagemController@aprovar')->name('aprovar-viagem');
    //Aprova e envia mensagem de observação ao discente
    Route::post('/aprovar/{id}', 'ViagemController@aprovarComObservacao')->name('aprovar-viagem-msg'); 
    Route::get('/reprovar/{id}', 'ViagemController@reprovar')->name('reprovar-viagem');
    //Reprova e envia mensagem de observação ao discente
    // Route::post('/reprovar/{id}', 'ViagemController@reprovarComObservacao')->name('reprovar-viagem-msg');

    Route::get('/excluir/{id}', 'ViagemController@excluir')->name('excluir-viagem');
    Route::get('/desistir/{id}', 'ViagemController@desistir')->name('desistir-viagem');
    Route::get('/destino/{id}', 'ViagemController@destino')->name('destino-viagem');
    Route::get('/retorno/{id}', 'ViagemController@retorno')->name('retorno-viagem');
    Route::get('/solicitar', 'ViagemController@solicitar')->name('new-viagem');

    Route::get('/pdf/{id}', 'ViagemController@getPDF')->name('pdf-viagem');

    Route::post('/', 'ViagemController@store')->name('store-viagem');
    Route::post('/destino/{id}', 'ViagemController@store_destino')->name('store-destino');
    Route::post('/retorno/{id}', 'ViagemController@store_retorno')->name('store-retorno');

});

// Relatórios
Route::group(['prefix' => 'relatorios', 'middleware' => ['auth']], function () {

    Route::get('/', 'RelatorioController@index')->name('relatorios');

    Route::get('/positivas', 'RelatorioController@positivas')->name('relatorio-positivas');
    Route::post('/positivas', 'RelatorioController@positivas')->name('relatorio-positivas');

    Route::post(
        '/csv-saldo', 'RelatorioController@geraCsvOrdanadoPorSaldo'
    )->name('csv-saldo');

    Route::get('/negativas', 'RelatorioController@negativas')->name('relatorio-negativas');
    Route::post('/negativas', 'RelatorioController@negativas')->name('relatorio-negativas');
    
    Route::post(
        '/csv-negativas', 'RelatorioController@geraCsvNegativas'
    )->name('csv-negativas');

    Route::get('/fatos/discente', 'RelatorioController@fatosDicente')->name('relatorio-fatos-discente');
    Route::post('/fatos/discente', 'RelatorioController@fatosDicente')->name('relatorio-fatos-discente');

    Route::get('/fatos/turma', 'RelatorioController@fatosTurma')->name('relatorio-fatos-turma');
    Route::post('/fatos/turma', 'RelatorioController@fatosTurma')->name('relatorio-fatos-turma');

    Route::get('/cfas/monitores', 'RelatorioController@monitores')->name('relatorio-cfas-monitores');
    Route::post('/cfas/monitores', 'RelatorioController@monitores')->name('relatorio-cfas-monitores');

 

    Route::get(
        '/cfas/monitores/detalhado/{monitor}/{pelotao}/{data_inicio}/{data_final}',
        'RelatorioController@monitores_detalhado'
    )->name('relatorio-cfas-monitor-detalhado');
  
    Route::match(
        ['get', 'post'], 
        '/relatorio-viagens', 
        'RelatorioController@relatorioViagens'
    )->name('relatorio-viagens');

    Route::get(
        '/csv-relatorio-viagens', 
        'RelatorioController@geraCsvViagens'
    )->name('relatorio-csv-viagens');

});

// PDF
Route::group(['prefix' => 'pdf', 'middleware' => ['auth']], function () {

    Route::get(
        '/', 
        'RelatorioController@index'
    )->name('pdf');

    Route::get(
        '/devendoAcac', 
        'AacController@getDevendoAcac'
    )->name('pdf-devendo-acac');

    Route::post(
        '/positivas', 
        'RelatorioController@pdf_positivas'
    )->name('pdf-relatorio-positivas');

    Route::post(
        '/negativas', 
        'RelatorioController@pdf_negativas'
    )->name('pdf-relatorio-negativas');

    Route::post(
        '/fatos-discente', 
        'RelatorioController@pdf_fatos_discente'
    )->name('pdf-relatorio-fatos-discente');
  
    Route::post(
        '/pdf_cfas_sargentos', 
        'RelatorioController@pdf_cfas_sargentos'
    )->name('pdf-relatorio-cfas-monitor');

    Route::post(
        '/pdf_cfas_monitor_pelotao', 
        'RelatorioController@pdfRelatorioCfasMonitorPelotao'
    )->name('pdf_relatorio_cfas_monitor_pelotao');

    Route::get(
        '/pdf_relatorio_viagens', 
        'RelatorioController@gera_pdf_viagens'
    )->name('pdf_relatorio_viagens');

});

// cidades
Route::group(['prefix' => 'cidade', 'middleware' => ['auth']], function () {

  Route::post('/json', 'CidadeController@getJson')->name('json-cidades'); //passar estado_id via post

});

// Reports
Route::group(['prefix' => 'report', 'middleware' => ['auth']], function () {

  Route::get('/sugestoes', 'ReportsController@sugestoes')->name('report-sugestoes');
  Route::get('/bugs', 'ReportsController@bugs')->name('report-bugs');
  Route::post('/store', 'ReportsController@store')->name('store-report');
  Route::post('/check/{id}', 'ReportsController@check')->name('check-report');
  Route::get('/', 'ReportsController@index')->name('validar-reports');

});

// Ficha Pessoal
Route::group(['prefix' => 'ficha-pessoal', 'middleware' => ['auth']], function () {

  Route::post('/ficha', 'MilitarController@update')->name('update-ficha');
  Route::post('/', 'DadosMilitarController@update')->name('update-ficha-pessoal');
  Route::post('/veiculos', 'DadosMilitarController@updateVeiculo')->name('update-veiculos');
  Route::post('/armamentos', 'DadosMilitarController@updateArmamento')->name('update-armamentos');

});

// Avaliação de discentes
Route::group(['prefix' => 'adpe', 'middleware' => ['auth']], function () {

  Route::get('/', 'ADPEController@index')->name('adpes');

  Route::get('/view/{adpe_id}/discentes', 'ADPEController@discentes')->name('adpe-discentes');
  Route::get('/view/{adpe_id}/discentes/{militar_id}', 'ADPEController@discente')->name('adpe-discente');
  Route::post('/delete', 'ADPEController@deleteItemAvaliado')->name('adpe-delete');

  Route::get('/publicada', 'ADPEController@adpe_publicada')->name('adpe-publicada');
  Route::get('/revisao', 'ADPEController@adpe_revisao')->name('adpe-revisao');
  Route::get('/view/{id}', 'ADPEController@view')->name('adpe');
  Route::get('/view/{adpe_id}/turmas', 'ADPEController@turmas')->name('adpe-turmas');
  Route::get('/view/{adpe_id}/turma/{pelotao_id}', 'ADPEController@turma')->name('adpe-turma');

  Route::get('/view/{adpe_id}/cas', 'ADPEController@cas')->name('adpe-cas');
  Route::get('/view/{adpe_id}/cas/{ca_id}/itens_avaliados/{item_id}', 'ADPEController@item_avaliado')->name('adpe-cas-itens-avaliados');

  Route::get('/form', 'ADPEController@create_form')->name('adpe-create');
  Route::get('/edit', 'ADPEController@create_form')->name('adpe-edit');
  Route::get('/campos', 'ADPEController@campos')->name('adpe-campos');
  Route::get('/adpe-campos-create', 'ADPEController@campos_create')->name('adpe-campos-create');
  Route::post('/adpe-campo-store', 'ADPEController@campo_store')->name('adpe-campo-store');
  Route::post('/adpe-campo-update', 'ADPEController@campo_update')->name('adpe-campo-update');
  Route::get('/edit-lista-campos', 'ADPEController@editListaCampos')->name('adpe-edit-lista-campos');

  Route::get('/settings', 'ADPEController@settings')->name('adpe-settings');
  Route::post('/store', 'ADPEController@store')->name('adpe-store');
  Route::post('/abrir', 'ADPEController@abrir')->name('adpe-abrir');
  Route::post('/fechar', 'ADPEController@fechar')->name('adpe-fechar');
  Route::post('/publicar', 'ADPEController@publicar')->name('adpe-publicar');
  Route::post('/revisar', 'ADPEController@revisar')->name('adpe-revisar');
  Route::delete('/delete', 'ADPEController@delete')->name('adpe-delete');
  Route::post('/update', 'ADPEController@update')->name('adpe-update');
  Route::get('/sheet', 'ADPEController@sheet')->name('sheet');

  // Lançamento de dados
  Route::get('/lista-turmas/{adpe_id}', 'ADPEController@listaTurmas')->name('adpe-lista-turmas');
  Route::get('/lista-discentes/{adpe_id}/pelotao/{pelotao_id}', 'ADPEController@listaDiscentes')->name('adpe-lista-discentes');
  Route::get('/lancamento/{adpe_id}/{militar_id}', 'ADPEController@lancamentoDados')->name('adpe-lancamento');
  Route::get('/auditoria/{adpe_id}/{militar_id}', 'ADPEController@lancamentoDadosAuditoria')->name('adpe-lancamento-auditoria');
  Route::post('/lancamento', 'ADPEController@lancamentoDadosStore')->name('adpe-lancamento-store');
  Route::get('/lancamento-dados', 'ADPEController@lancamentoDadosGDEemAberto')->name('adpe-lancar-dados'); //Exibe as turmas para lancamento de dados da GDE em aberto

  //Lançamento automatico
  Route::get('/lancamento-atualiza/{adpe_id}', 'ADPEController@atualizaDadosGDE')->name('atualiza-adpe');
  Route::get('/pontuacao-atualiza/{adpe_id}', 'ADPEController@atualizaPontuacaoGDE')->name('atualiza-pontuacao-adpe');


  //Avaliação de fatos
  Route::get('/avaliar-fatos-gde', 'FatoController@avaliarFatosGDE')->name('avaliar-fatos-gde'); //Exibe as turmas para lancamento de dados da GDE em aberto
  Route::post('/aprovar-fato-gde', 'FatoController@aprovarFatoGDE')->name('aprovar-fato-gde'); //
  Route::post('/reprovar-fato-gde', 'FatoController@reprovarFatoGDE')->name('reprovar-fato-gde'); //


});

// Notification
Route::group(['prefix' => 'notification', 'middleware' => ['auth']], function () {

  Route::get('/', 'NotificationController@index')->name('notifications');
  Route::get('/new', 'NotificationController@new')->name('new-notification');
  Route::post('/', 'NotificationController@store')->name('store-notification');
  Route::delete('/', 'NotificationController@delete')->name('delete-notification');
  Route::post('/saveVisualizacao', 'NotificationController@saveVisualizacao')->name('notification-viewed');

});


Route::get('/professores', 'UserController@importProfessoresFromCSV')->name('import-professores');

Route::group(['prefix' => 'imports', 'middleware' => ['auth']], function () {
  // Route::get('/professores', 'UserController@importProfessoresFromCSV')->name('import-professores');
  Route::get('/militares', 'UserController@formDiscentesFromCSV')->name('import-militares'); // Exibe
  Route::post('/militares', 'UserController@importDiscentesFromCSV')->name('import-militares'); // Exibe
  Route::get('/ajax/{filename}', 'ImportController@ajax')->name('import-ajax');


  Route::get('/', 'ImportController@index')->name('imports');
  Route::get('/professores', 'UserController@index')->name('import-professores');
  Route::get('/professores', 'UserController@index')->name('import-professores');
  Route::get('/pelotoes', 'ImportController@pelotoesForm')->name('import-pelotoes');

});

Route::group(['prefix' => 'mapa_carga', 'middleware' => ['auth']], function () {

  Route::get('/', 'MCItemController@index')->name('mapa-carga');

});

Route::group(['prefix' => 'tutorial', 'middleware' => ['auth']], function () {

  Route::get('/', 'TutorialController@index')->name('tutoriais');

});

Route::group(['prefix' => 'justicadisciplina', 'middleware' => ['auth']], function () {

  Route::get('/', 'JusticaDisciplinaController@gerarCSV')->name('gerar-csv-justica');

});

Route::group(['prefix' => 'graficos_adm', 'middleware' => ['auth']], function () {

  Route::get('/', 'GraficosAdmController@index')->name('graficos-adm');

});

Route::group(['prefix' => 'turmas', 'middleware' => ['auth']], function () {

  Route::get('/', 'TurmasController@index')->name('minhas-turmas');

});