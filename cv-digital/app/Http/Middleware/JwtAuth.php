<?php
namespace App\Http\Middleware;
use App\Models\User;
use App\Services\Jwt;
use Illuminate\Support\Facades\DB;
class JwtAuth {
    public function handle($request, \Closure $next) {
        try { $claims=Jwt::verify($request->bearerToken()??''); } catch (\RuntimeException $e) { return response()->json(['message'=>'Token inválido o expirado'],401); }
        if(DB::table('tokens_revocados')->where('jti',$claims['jti'])->exists() || !($user=User::find($claims['sub']))) return response()->json(['message'=>'No autorizado'],401);
        $request->setUserResolver(fn()=> $user); $request->attributes->set('jwt',$claims);
        return $next($request);
    }
}
