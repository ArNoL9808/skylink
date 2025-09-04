<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Auth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(auth()->check()){
            /* $module   = $request->segment(1,false); 
            $function = $request->segment(2,false);
            if($module && $function){
                if(validate_acces_web($module,$function)){
                    return $next($request);
                }else{
                    return redirect('/');
                }
            }else{ */
                return $next($request);
            /* } */
        }else{
            abort(403);
        }
    }
}
