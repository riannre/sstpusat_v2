<?php

namespace App\Http\Controllers;

use App\Services\MenuService;
use App\Services\MyAPI;
use Illuminate\Http\Request;

class C_konfigurasi extends Controller
{
    public function __construct(
        protected MyAPI $my_api,
        protected MenuService $menuService,
    ) {}

    public function setting()
    {
        return view('v_setting');
    }

    public function detail_data(Request $request)
    {
        $jenis = $request->jenis;

        if ($jenis == 'getMenuByUser') {

            $data = $this->my_api->getAPI('/getMenuByUser', ['id_user' => session()->get('user')['id']])->json()['data'];

        }

        return response()->json($data);
    }

    public function save_data(Request $request)
    {
        $jenis = $request->jenis;
        $response = ['status' => false, 'message' => 'Jenis tidak dikenal'];

        // dd($request->all());
        if ($jenis == 'updateMenuByUser') {

            $input = $request->only(['id']);

            $data = [
                'id_user' => session()->get('user')['id'],
                'id' => $input['id'] ?? [],
            ];

            $response = $this->my_api->postAPI('/updateMenuByUser', $data)->json();

            // Hak akses menu berubah, cache menu harus diambil ulang.
            if (($response['status'] ?? false) === true) {
                $this->menuService->clearCache();
            }
        }

        return response()->json($response);
    }
}
