@extends('layouts.layout')

@section('title', 'Laporan Sales Prinsipal')

@section('content')
  <div class="row">
    
    <div class="col-12">
      <div class="card shadow-none bg-transparent border border-primary mb-3">
        <div class="card-body">

          <div class="row">
            <label class="col-md-2 col-form-label text-sm">Prinsipal</label>
            <div class="col-md-5">
               <select
                            id="Prinsipal"
                            class="selectpicker w-100 form-select form-select-sm"
                            data-style="btn-default"
                            data-live-search="true"
                            multiple
                            data-actions-box="true"
                            data-selected-text-format="count > 1">

                @foreach ($Prinsipal as $c)
                  <option value="{{ $c['Prinsipal'] }}">{{ $c['Prinsipal'] }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-5">
              
            </div>
          </div>

          <div class="row">
            <label class="col-md-2 col-form-label text-sm">Divisi Produk</label>
            <div class="col-md-5">
              <select
                            id="nm_divisi"
                            class="selectpicker w-100 form-select form-select-sm"
                            data-style="btn-default"
                            data-live-search="true"
                            multiple
                            data-actions-box="true"
                            data-selected-text-format="count > 1">

                <option value="" selected>kosong</option>
                @foreach ($divisi as $c)
                  <option value="{{ $c['gol_warna'] }}" selected>{{ $c['gol_warna'] }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-5">
              
            </div>
          </div>

          <div class="row">
            <label class="col-md-2 col-form-label text-sm">Periode</label>
            <div class="col-md-5">
              <input class="form-control form-control-sm" type="date" value="{{ date('Y-m-d') }}" id="periode">
            </div>
            <div class="col-md-5">
              
            </div>
          </div>

          <div class="row">
            <label class="col-md-2 col-form-label text-sm">Sumber PT</label>
            <div class="col-md-5">
                <select  class="form-select form-select-sm" id="tipe">
                  <option value="PT Fix">PT Fix</option>
                  <option value="PT Sementara">PT Sementara</option>
                </select>
            </div>
            <div class="col-md-5">
              
            </div>
          </div>

          <div class="row">
            <div class="col-md-3">
               
            </div>
            <div class="col-md-5">
              <button type="button" class="btn btn-outline-primary btn-sm mt-3" @click="load_data">Tampilkan</button>
            </div>
          </div>

        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card">
        <h5 class="card-header">List Data</h5>
        <div class="card-body">
          <div class="btn-group" id="btn-export" style="display: none">
            <button
              type="button"
              class="btn btn-outline-primary btn-sm dropdown-toggle mb-2"
              data-bs-toggle="dropdown"
              data-trigger="hover"
              id="btn-export" style="display: none">
              <i class="ti ti-file-export me-sm-1"></i>
              Export
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="javascript:void(0);" @click="cetak_pdf"><i class="ti ti-printer me-1"></i> PDF</a></li>
              <li><a class="dropdown-item" href="javascript:void(0);" @click="f_excel"><i class="ti ti-file-text me-1"></i> Excel</a></li>
            </ul>
          </div>
          <div id="box-list-data" class="table2excel_with_colors table-responsive text-nowrap">
                                
          </div>

          <div id="box-list-data-hidden" style="display:none;">
              
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
      function load_data(){
         
        
        $("#btn-export").hide()
        $("#box-list-data").empty()
        $("#box-list-data-hidden").empty()
        
        tgl = $("#periode").val()
        Prinsipal = $("#Prinsipal").val()
        nm_divisi = $("#nm_divisi").val()
        tipe = $("#tipe").val()
        
        if (Prinsipal.length == 0) {
          notif('info', `Silahkan Pilih Prinsipal`);
          return
        }
        
        if (nm_divisi.length == 0) {
          notif('info', `Silahkan Pilih Divisi Produk`);
          return
        }
        showLoading();
          
        $.ajax({
          url: "getLapSales_Prinsipal",
          headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
          type: "POST",
          data: { Prinsipal , tgl ,tipe, nm_divisi},
          dataType: "JSON",
          success: function (data) {
            hideLoading()

            if(!data.status){

              notif('info',data.message)
            }

            data = data.data
            $("#btn-export").show()

              
            nm_bulan = data[0].bulan
               

            var arr_td_row = []

            $.each(data,function(index, value){
                arr_td_row.push
                ({
                    'Region': value.Region,
                    'Prinsipal': value.Prinsipal,
                    'Cabang': value.Cabang,
                    'target': value.target,
                    'sales_komulatif': value.sales_komulatif,
                    'persen': value.persen,
                    'OT': value.OT,
                    'sales_akhir': value.sales_akhir,
                    'OT_tgl_akhir': value.OT_tgl_akhir,
                });
                
                
            });

            
            for (var i = 0; i < Prinsipal.length; i++) {
                Prinsipal_ = Prinsipal[i]
                td_body = '';

                var tot_target = 0
                var tot_sales_komulatif = 0
                var tot_persen = 0
                var tot_OT = 0 
                var tot_tgl_akhir = 0
                var tot_OT_tgl_akhir = 0

                var nourut = 1;
                for (var j = 0; j < arr_td_row.length; j++) {
                    if (Prinsipal_ == arr_td_row[j].Prinsipal) {

                        persen = parseFloat(arr_td_row[j].persen);
                        style_persen = "";

                        if (persen < 100 ) {
                            style_persen = "#ff000070"
                        }

                        td_body +=
                            `
                            <tr>
                                <td>${arr_td_row[j].Region}</td>
                                <td>${arr_td_row[j].Cabang}</td>
                                <td>${formatMoney(arr_td_row[j].target)}</td>
                                <td>${formatMoney(arr_td_row[j].sales_komulatif)}</td>
                                <td style="background-color:${style_persen}">${formatMoney(persen)}</td>
                                <td>${(arr_td_row[j].OT)}</td>
                                <td>${formatMoney(arr_td_row[j].sales_akhir)}</td>
                                <td>${(arr_td_row[j].OT_tgl_akhir)}</td>
                                <td>${nourut}</td>
                            </tr>`

                        tot_target += parseFloat(arr_td_row[j].target)
                        tot_sales_komulatif += parseFloat(arr_td_row[j].sales_komulatif)
                        tot_persen += parseFloat(arr_td_row[j].persen)
                        tot_OT += parseFloat(arr_td_row[j].OT)
                        tot_tgl_akhir += parseFloat(arr_td_row[j].sales_akhir)
                        tot_OT_tgl_akhir  += parseFloat(arr_td_row[j].OT_tgl_akhir)

                        nourut++;
                    }else{
                        nourut = 1
                    }

                }

                tot_persen = Math.round(tot_sales_komulatif / tot_target  * 100)
                style_tot_persen =''
                if (tot_persen < 100 ) {
                    style_tot_persen = "#ff000070"
                }

                value_div = `<table width="50%" class="table">
                        <tr class="table-info">
                            <td width="50%">PRINSIPAL</td>
                            <td width="50%">${Prinsipal_}</td>
                        </tr>
                        <tr>
                            <td>Periode Sampai Dengan</td>
                            <td>${tgl}</td>
                        </tr>
                    </table>
                    <table>
                        <tr><td><br>&nbsp;</td></tr>
                    </table>
                    <table width="100%" class="table table-bordered text-sm" border="1" cellspacing="0" cellpadding="5">
                        <thead class="table-light">
                            <tr>
                                <th width="17%"><center>Region</th>
                                <th width="17%"><center>Cabang</th>
                                <th width="17%"><center>Target</th>
                                <th width="17%"><center>Sales Komulatif</th>
                                <th width="8%"><center>%</th>
                                <th width="8%"><center>OT ${nm_bulan}</th>
                                <th width="17%"><center>${tgl}</th>
                                <th width="8%"><center>OT ${tgl}</th>
                                <th width="8%"><center>Rank</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${td_body}
                            <tr>
                                <td collspan="9"  style="height:15px"></td>
                            </tr>
                            <tr class="table-light">
                                <td colspan="2">Total</td>
                                <td>${formatMoney(tot_target)}</td>
                                <td>${formatMoney(tot_sales_komulatif)}</td>
                                <td style="background-color:${style_tot_persen}">${formatMoney(tot_persen)}</td>
                                <td>${formatMoney(tot_OT)}</td>
                                <td>${formatMoney(tot_tgl_akhir)}</td>
                                <td>${formatMoney(tot_OT_tgl_akhir)}</td>
                                <td></td>
                            </tr>
                            
                        </tbody>
                    </table>

                    <table>
                        <tr><td><br>&nbsp;</td></tr>
                    </table>`

                $("#box-list-data").append(value_div)
                $("#box-list-data-hidden").append(value_div)

            }
          },
          error: function (jqXHR, textStatus, errorThrown) {
                hideLoading();
                notif('error',jqXHR)
            },
        });

      }

    function f_excel()
    {
        tgl = $("#periode").val()

        $('#box-list-data').table2excel({
            exclude:".noExl",
            name:`Laporan Sales Prinsipal - ${tgl}`,
            filename: `Laporan Sales Prinsipal - ${tgl}`
        });
    }

    function cetak_pdf(){
        $('#box-list-data-hidden table').removeClass( "table table-bordered" )
        $('#box-list-data-hidden table').css({ 'font-size': '15px' });

        tgl = $("#periode").val()

        var form = document.createElement("form");
        form.setAttribute("method", "post");
        form.setAttribute("action", '/LapSales_pdf');

        // setting form target to a window named 'formresult'
        form.setAttribute("target", "formresult");

        var hiddenField = document.createElement("input");              
        hiddenField.setAttribute("name", "txt");
        hiddenField.setAttribute("value", $('#box-list-data-hidden').html());           
        
        form.appendChild(hiddenField);
        document.body.appendChild(form);
        hiddenField.type = 'hidden'

        var hiddenField = document.createElement("input");              
        hiddenField.setAttribute("name", "judul");
        hiddenField.setAttribute("value", `Laporan Sales Prinsipal - ${tgl}`);
        form.appendChild(hiddenField);

        var tokenField = document.createElement("input");
        tokenField.setAttribute("type", "hidden");
        tokenField.setAttribute("name", "_token");
        tokenField.setAttribute("value", $('meta[name="csrf-token"]').attr('content'));
        form.appendChild(tokenField);

        document.body.appendChild(form);
        hiddenField.type = 'hidden'

        // creating the 'formresult' window with custom features prior to submitting the form
        window.open('test.html', 'formresult');

        form.submit();
       
    }
        
  </script>
@endpush