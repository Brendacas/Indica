<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController ;
use App\Http\Controllers\RoleController ;
use App\Http\Controllers\RelacionamentoController ;
use App\Http\Controllers\VisaoController ;
use App\Http\Controllers\CsvController;
use App\Http\Controllers\PdfController;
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


/*ROTAS PARA O PROJETO INDICA*/
Route::get("/", "App\Http\Controllers\ProjetoController@index");
Route::get("/metodologia", "App\Http\Controllers\ProjetoController@metodologia");
Route::get("/contato", "App\Http\Controllers\ProjetoController@contato");
Route::get("/equipe", "App\Http\Controllers\ProjetoController@equipe");

/*ROTAS PARA O BOLETIM*/
Route::get("/boletim/indica", "App\Http\Controllers\BoletimController@boletim");
Route::get("/boletim/indica/corpo/editorial", "App\Http\Controllers\BoletimController@corpo_editorial");
Route::get("/boletim/indica/contato", "App\Http\Controllers\BoletimController@contato_boletim");
Route::get("/boletim/indica/edicao/atual", "App\Http\Controllers\BoletimController@edicao_atual");
Route::get("/boletim/indica/edicoes/anteriores", "App\Http\Controllers\BoletimController@edicoes_anteriores");

/* ROTAS PARA BAIXAR OS BOLETINS */
Route::get('/download_boletins/{file}', 'App\Http\Controllers\BoletimController@download_boletim');

/* ROTAS PARA AUTENTICACAO E PROFILE */
//Route::get('/home', 'App\Http\Controllers\AuthController@index')->name('home');
Route::get('/boletim_trimestral', 'App\Http\Controllers\AuthController@boletim_trimestral')->name('boletim_trimestral');
Route::get('/lista_csv', 'App\Http\Controllers\AuthController@lista_csv')->name('lista_csv');
Route::get('/boletim_anual', 'App\Http\Controllers\AuthController@boletim_anual')->name('boletim_anual');
Route::get('/home', 'App\Http\Controllers\AuthController@home')->name('home');
Route::get('/alterar_senha', 'App\Http\Controllers\AuthController@alterar_senha')->name('alterar_senha');
Route::get('/lista_trimestral', 'App\Http\Controllers\AuthController@lista_trimestral')->name('lista_trimestral');
Route::get('/lista_anual', 'App\Http\Controllers\AuthController@lista_anual')->name('lista_anual');
Route::delete('/lista_trimestral/{id}', [uploadController::class, 'destroyTrimestral']);
Route::delete('/lista_anual/{id}', [uploadController::class, 'destroyAnual']);
Route::delete('/lista_csv/{id}', [CsvController::class, 'destroyCSV']);
Route::delete('/gerenciar_contas/{id}', [AuthController::class, 'destroySolicitacao']);
Route::post('/gerenciar_contas_aprove/{id}', [UserController::class, 'store']);
//Route::put('/gerenciar_contas/update/{id}', [uploadController::class, 'editUser']);
Route::get('/gerenciar_contas', [AuthController::class, 'gerenciar_contas']);
Route::get('/gerenciar_contas_cadastradas', [AuthController::class, 'gerenciar_contas_cadastradas']);
Route::delete('/gerenciar_contas_cadastradas/{id}', [UserController::class, 'destroy']);

Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

/* ROTAS PARA UPLOAD DOS BOLETINS */
Route::post('/uploadTrimestral', [uploadController::class, 'uploadTrimestral']);
Route::post('/uploadCSV', [CsvController::class, 'uploadCSV']);
Route::post('/uploadAnual', [uploadController::class, 'uploadAnual']);
Route::post('/solicitacao_pendente', [uploadController::class, 'enviarSolicitacao']);
Route::get('/solicitacao_enviada', [uploadController::class, 'solicitacao_enviada']);

//Route::post('/uploadAnual', [uploadController::class, 'uploadAnual']);



Route::post('/aprovar_conta', [AuthController::class, 'aprovar_conta']);
Route::get('/solicitacao', 'App\Http\Controllers\AuthController@solicitacao')->name('solicitacao');
/*
Route :: group ([ 'middleware' => [ 'auth' ]], function () {
    Route :: resource ( 'roles' , RoleController :: class );
    Route :: resource ( 'gerenciar_contas' , UserController :: class );
    Route :: resource ( 'products' , ProductController :: class );
});

*/
Route::get('/consultas', [RelacionamentoController::class, 'consultas'])->name('consultas');
Route::get('/relacionamento', [RelacionamentoController::class, 'relacionamento'])->name('relacionamento');
Route::get('/visao', [VisaoController::class, 'visao'])->name('visao');

Route::get('/enviar/arquivo_csv', [CsvController::class, 'arquivo_csv'])->name('arquivo_csv');
Route::post('/enviar/arquivo_csv/{id}', [CsvController::class, 'store'])->name('store');
Route::get('/csv_reader', [UploadController::class, 'readerCsv'])->name('readerCsv');


Route::get('/municipio', [CsvController::class, 'municipioShow'])->name('municipioShow');
Route::post('/enviar/municipio', [CsvController::class, 'municipioStore'])->name('municipioStore');

Route::get('/pdf', [PdfController::class, 'createPdf'])->name('createPdf');
Route::get('/gerarTabela', [relacionamentoController::class, 'gerarTabela'])->name('gerarTabela');
