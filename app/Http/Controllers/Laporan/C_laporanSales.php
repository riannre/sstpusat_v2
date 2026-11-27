<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Services\MyAPI;
use Illuminate\Http\Request;

use Mpdf\Mpdf;

class C_laporanSales extends Controller
{
    public function __construct(protected MyAPI $my_api) {}

    function LapSales_Cabang()
    {
        $cabang = $this->my_api->getAPI('/getCabang')->json()['data'];
        $divisi = $this->my_api->getAPI('/getDivisi')->json()['data'];
        
        return view('laporan.v_laporanSales_Cabang')->with([
            'cabang' => $cabang,
            'divisi' => $divisi
        ]);
    }
    
    function LapSales_Prins()
    {
        $Prinsipal = $this->my_api->getAPI('/getPrinsipal')->json()['data'];
        $divisi = $this->my_api->getAPI('/getDivisi')->json()['data'];
        
        return view('laporan.v_laporanSales_Prins')->with([
            'Prinsipal' => $Prinsipal,
            'divisi' => $divisi
        ]);
    }

    function getLapSales_Cabang(Request $request)
    {
        $input = $request->only(['Cabang', 'tgl', 'tipe', 'nm_divisi']);

        


        $data = [
            'Cabang'    => $input['Cabang'],
            'DivisiProduk'    => $input['nm_divisi'],
            'Periode'    => $input['tgl'],
            'SumberPT'    => $input['tipe'],
        ];

        $response = $this->my_api->postAPI('/getLapSales_Cabang', $data);

        return response()->json($response->json());
    }
    
    function getLapSales_Prinsipal(Request $request)
    {
        $input = $request->only(['Prinsipal', 'tgl', 'tipe', 'nm_divisi']);

        


        $data = [
            'Prinsipal'    => $input['Prinsipal'],
            'DivisiProduk'    => $input['nm_divisi'],
            'Periode'    => $input['tgl'],
            'SumberPT'    => $input['tipe'],
        ];

        $response = $this->my_api->postAPI('/getLapSales_Prinsipal', $data);

        return response()->json($response->json());
    }

    public function LapSales_pdf(Request $request)
    {   

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => storage_path('app/mpdf'),
        ]);

        $html = 
            '<h3 style="text-align:center">'.$request->judul.'</h3>'.
             $request->txt;

        $mpdf->WriteHTML($html);

        return response($mpdf->Output($request->judul, 'S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="'.$request->judul.'.pdf"');
    }
}
