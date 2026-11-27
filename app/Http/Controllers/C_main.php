<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class C_main extends Controller
{
    public function login()
    {
        return view('v_login');
    }

    public function dashboard()
    {

        return view('v_dashboard2');
    }

    public function starter()
    {

        return view('v_starter');
    
        }
    public function starter2()
    {

        return view('v_starter2');
    }

    function doLogin_(){
        $response = Http::baseUrl(config('services.external_api.url'))
        ->withBasicAuth(config('services.external_api.username'), config('services.external_api.password'))
        ->acceptJson()
        ->timeout(10)
        ->get('/doLogin', [
                'username'    => 'pusat',
                'password' => '123',
            ])
        ;

        dd($response->status(), $response->json());
    }

    public function doLogin(Request $request)
    {

        $data = $request->validate([
            'username'    => 'required',
            'password' => 'required',
        ]);

        $response = Http::baseUrl(config('services.external_api.url'))
            ->withBasicAuth(
                config('services.external_api.username'),
                config('services.external_api.password')
            )
            ->acceptJson()
            ->timeout(10)
            ->get('/doLogin', $data);

        if ($response->failed()) {
            return back()
                ->withErrors(['email' => 'Login gagal, periksa username dan password.'])
                ->onlyInput('username');
        }

        // Sesuaikan key dengan respons API kamu
        $request->session()->regenerate();
        $request->session()->put('user', $response->json('data'));
        
        if(session()->get('user')['config'] == '' || session()->get('user')['config']['navbar'] == '' || session()->get('user')['config']['navbar'] == 'TopBar'){
            $request->session()->put('navbar', 'TopBar');
        }else{
            $request->session()->put('navbar', 'SideBar');
        }

        if($request['to'] == '' || $request['to'] == 'logout'){

            return redirect('dashboard');
        }else{
            return redirect($request['to']);
        }
        // return redirect()->intended('/dashboard');
    }

    public function logout(Request $request)
    {
        // $url = $request->fullUrl();
        $request->session()->invalidate();  
        $request->session()->regenerateToken();
        // $request->session()->put('url.intended', $url);

        return redirect()->route('login');
    }

    function test()
    {
        echo session()->get('user')['config'];
    }

    function changeNavbar(Request $request){

        $request->session()->put('navbar', session()->get('navbar') == 'TopBar' ? 'SideBar' : 'TopBar');

        return response()->json([
            'status' => true
        ]);


    }
}
