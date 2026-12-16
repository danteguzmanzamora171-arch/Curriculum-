<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Services\Jwt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class AuthController {
    public function captcha() {
        $a=random_int(1,10);
        $b=random_int(1,10);
        $id=bin2hex(random_bytes(16));
        Cache::put("captcha:$id", $a+$b, 300);
        return response()->json(compact('id','a','b'))->header('Cache-Control','no-store');
    }

    public function login(Request $r) {
        $challenge=$r->validate([
            'captcha_id'=>'required|string|size:32|alpha_num:ascii',
            'respuesta'=>'required|integer'
        ], ['captcha_id.*'=>'Solicita una suma nueva.', 'respuesta.*'=>'Escribe el resultado de la suma.']);
        $key='captcha:'.$challenge['captcha_id'];
        $expected=Cache::lock("lock:$key", 5)->get(fn()=>Cache::pull($key));
        if(!is_int($expected) || $expected!==(int)$challenge['respuesta']){
            $message=is_int($expected)?'Suma incorrecta. Resuelve la nueva suma.':'La suma venció o ya se usó. Resuelve la nueva suma.';
            return response()->json(['message'=>$message],422);
        }
        $data=$r->validate(['usuario'=>'required|string|alpha_num:ascii|max:64','password'=>'required|string']);
        $user=User::where('email',strtolower($data['usuario']).'@cv.test')->first();
        if(!$user || !Hash::check($data['password'],$user->password)) return response()->json(['message'=>'Credenciales incorrectas'],401);
        return response()->json(['token'=>Jwt::create($user->id),'expires_in'=>3600]);
    }
    public function me(Request $r) { return response()->json($r->user()->load('perfil')); }
    public function logout(Request $r) { $c=$r->attributes->get('jwt'); DB::table('tokens_revocados')->insertOrIgnore(['jti'=>$c['jti'],'exp'=>$c['exp']]); return response()->json(['message'=>'Sesión cerrada']); }
}
