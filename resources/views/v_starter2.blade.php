@extends('layouts.layout')

@section('title', 'Dashboard')

@section('content')
  <div class="card mb-4">
      <h5 class="card-header">TEST</h5>
      <div class="card-body">

        <div class="mb-3 row">
          <label class="col-md-2 col-form-label">Text</label>
          <div class="col-md-8">
            <input class="form-control form-control-sm required" type="text" value="" id="">
          </div>
        </div>
        <div class="mb-3 row">
          <label class="col-md-2 col-form-label">Search</label>
          <div class="col-md-10">
            <input class="form-control form-control-sm required" type="text" value="" id="">
          </div>
        </div>
        <div class="mb-3 row">
          <label class="col-md-2 col-form-label">Search</label>
          <div class="col-md-10">
            <select
                            id="Prinsipal"
                            class="selectpicker w-100 form-select form-select-sm required"
                            data-style="btn-default"
                            data-live-search="true">

                  <option value="">Pilih</option>
              </select>
          </div>
        </div>
        <div class="mb-3 row">
          <label class="col-md-2 col-form-label">Detail</label>
        </div>
        <div class="mb-3 row">
          <label class="col-md-1 col-form-label"></label>
          <div class="col-md-10">
            <table class="table">
              <thead>
                <tr>
                  <th>Kode Produk</th>
                  <th>Nama Produk</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><input class="form-control form-control-sm required" type="text" value="" name="KodeProduk[]" id=""></td>
                  <td><input class="form-control form-control-sm required" type="text" value="" name="NamaProduk[]" id=""></td>
                </tr>
                <tr>
                  <td><input class="form-control form-control-sm required" type="text" value="" name="KodeProduk[]" id=""></td>
                  <td><input class="form-control form-control-sm required" type="text" value="" name="NamaProduk[]" id=""></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>
      <div class="card-footer">
        <button type="button" class="btn btn-primary" @click=saveData>Save</button>

        <button type="button" class="btn btn-warning" @click=un_validate>Un Validate</button>
        <button type="button" class="btn btn-warning" @click="test2('')">Notif 1</button>
        <button type="button" class="btn btn-warning" @click="test2('Y')">Notif 2</button>
        <button type="button" class="btn btn-warning" @click=showModal>Modal</button>
      </div>
  </div>

  <x-modal id="modalCenter" title="Tambah User" size="lg">
    modal body

    <x-slot:footer>
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" form="formUser" class="btn btn-primary">Save changes</button>
    </x-slot:footer>
</x-modal>
@endsection

@push('scripts')
  <script>
      $(document).ready(function() {
        
        // $("#tour-user-menu").click()
        // startTour()
      })

      function saveData(){
        if(!validate()) return

        console.log('lanjut')
      }

      function test2(tipe){
        notif('info','Harap Lengkapi Form',tipe);
        
      }

      function showModal(){
        $("#modalCenter").modal('show')
      }

      

  </script>
@endpush