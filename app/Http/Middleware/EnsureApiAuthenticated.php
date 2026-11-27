<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EnsureApiAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        // $request->session()->invalidate();  
        //         $request->session()->regenerateToken();
        //         abort(498);

        // cek apakah user login menggunakan token atau tidak
        if($request->session()->has('user') && $request->session()->has('token_new_app_time')){
            
            $time = $request->session()->get('token_new_app_time');
            
            if(now()->timestamp - $time >= 50){

                // jika login menggunakan token, cek session token nya

                $request->session()->invalidate();  
                $request->session()->regenerateToken();
                abort(498);
            }
        }

        // dd($request->session()->all());

        if (!$request->session()->has('user')) {
            if($request['token_new_app'] != ''){
                
                $this->login_by_token($request);
                return $next($request);

            }else{
                
                 if($request->ajax()) {
                    abort(498);
                 }else{
                     return redirect('login?to='.request()->path());
                 }
            }
        }

        return $next($request);
    }

    function setToken($id_user, $token){
        return Http::baseUrl(config('services.external_api.url'))
                ->withBasicAuth(
                    config('services.external_api.username'),
                    config('services.external_api.password')
                )
                ->acceptJson()
                ->timeout(10)
                ->post('/setToken', [
                    'id_user'    => $id_user,
                    'token' => $token,
                ]);
    }

    function cekToken($token){
         $response = Http::baseUrl(config('services.external_api.url'))
            ->withBasicAuth(
                config('services.external_api.username'),
                config('services.external_api.password')
            )
            ->acceptJson()
            ->timeout(10)
            ->post('/cekToken', [
                'token'    => $token,
            ]);

        return $response->json('data');
    }

    function login_by_token($request){
        $response = Http::baseUrl(config('services.external_api.url'))
        ->withBasicAuth(
            config('services.external_api.username'),
            config('services.external_api.password')
            )
            ->acceptJson()
            ->timeout(10)
            ->get('/doLogin', [
                'username'    => 'pusat',
                'password' => '123',
                ]);
                
                $cek_token = $this->cekToken($request['token_new_app']);
                
            if($cek_token != null){
                $time = Carbon::parse($cek_token['created_at']);
                
                if (now()->timestamp - $time->timestamp >= 50) {
                    abort(498);
                }
            }

            
            $this->setToken($response->json('data')['id'], $request['token_new_app']);

            $request->session()->regenerate();
            $request->session()->put('user', $response->json('data'));
            $request->session()->put('token_new_app', $request['token_new_app']);
            $request->session()->put('token_new_app_time', now()->timestamp);

                if(session()->get('user')['config'] == '' || session()->get('user')['config']['navbar'] == '' || session()->get('user')['config']['navbar'] == 'TopBar'){
                $request->session()->put('navbar', 'TopBar');
            }else{
                $request->session()->put('navbar', 'SideBar');
            }

        return true;
    }
}