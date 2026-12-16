<?php
namespace App\Services;
class Jwt {
    private static function b64(string $s): string { return rtrim(strtr(base64_encode($s), '+/', '-_'), '='); }
    private static function decode(string $s): string { $v=base64_decode(strtr($s,'-_','+/'),true); if($v===false) throw new \RuntimeException('JWT inválido'); return $v; }
    private static function sign(string $s): string { return self::b64(hash_hmac('sha256',$s,config('app.key'),true)); }
    public static function create(int $id): string {
        $head=self::b64(json_encode(['alg'=>'HS256','typ'=>'JWT']));
        $body=self::b64(json_encode(['sub'=>$id,'iat'=>time(),'exp'=>time()+3600,'jti'=>bin2hex(random_bytes(16))]));
        return "$head.$body.".self::sign("$head.$body");
    }
    public static function verify(string $token): array {
        $parts=explode('.',$token); if(count($parts)!==3) throw new \RuntimeException('JWT inválido');
        [$h,$b,$s]=$parts;
        if(!hash_equals(self::sign("$h.$b"),$s)) throw new \RuntimeException('Firma inválida');
        $header=json_decode(self::decode($h),true); $claims=json_decode(self::decode($b),true);
        if(($header['alg']??null)!=='HS256' || !is_int($claims['sub']??null) || !is_int($claims['exp']??null) || $claims['exp']<=time() || !is_string($claims['jti']??null)) throw new \RuntimeException('JWT inválido o expirado');
        return $claims;
    }
}
