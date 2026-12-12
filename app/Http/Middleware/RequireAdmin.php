<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class RequireAdmin {
public function handle(Request $request,Closure $next){
$hash=(string)config('admin.password_hash');
if(!$hash||!hash_equals(hash('sha256',$hash),(string)$request->session()->get('admin_auth','')))return redirect()->route('admin.login');
return $next($request);
}}