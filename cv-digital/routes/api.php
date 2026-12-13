<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,PerfilController,RecursoController};
Route::get('captcha',[AuthController::class,'captcha'])->middleware('throttle:30,1,captcha');
Route::post('login',[AuthController::class,'login'])->middleware('throttle:10,1');
Route::get('perfiles',[PerfilController::class,'index']);
Route::get('perfiles/{id}',[PerfilController::class,'show']);
Route::middleware('jwt')->group(function(){
    Route::post('logout',[AuthController::class,'logout']);
    Route::get('me',[AuthController::class,'me']);
    Route::put('perfiles/{id}',[PerfilController::class,'update']);
    foreach(['cursos','habilidades','experiencias','proyectos'] as $tipo) {
        Route::get($tipo,[RecursoController::class,'index'])->defaults('tipo',$tipo);
        Route::post($tipo,[RecursoController::class,'store'])->defaults('tipo',$tipo);
        Route::put($tipo.'/{id}',[RecursoController::class,'update'])->defaults('tipo',$tipo);
        Route::delete($tipo.'/{id}',[RecursoController::class,'destroy'])->defaults('tipo',$tipo);
    }
});
