@extends('layouts.layout')

@section('title', 'Setting')

@section('content')
<div class="card mb-4">
  <div class="card-body">
    
    <div class="col-xl-12">
      <h6 class="text-muted">Setting</h6>
      <div class="nav-align-top mb-4">
        <ul class="nav nav-pills mb-3" role="tablist">
          <li class="nav-item">
            <button
              type="button"
              class="nav-link active"
              role="tab"
              data-bs-toggle="tab"
              data-bs-target="#tab-profile"
              aria-controls="tab-profile"
              aria-selected="true">
              Profile
            </button>
          </li>
          <li class="nav-item">
            <button
              type="button"
              class="nav-link"
              role="tab"
              data-bs-toggle="tab"
              data-bs-target="#tab-shortcut-menu"
              aria-controls="tab-shortcut-menu"
              aria-selected="false">
              Shortcut Menu
            </button>
          </li>
          <li class="nav-item">
            <button
              type="button"
              class="nav-link"
              role="tab"
              data-bs-toggle="tab"
              data-bs-target="#tab-menu"
              aria-controls="tab-menu"
              aria-selected="false">
              Menu
            </button>
          </li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane fade show active" id="tab-profile" role="tabpanel">
            Profile
          </div>
          <div class="tab-pane fade" id="tab-shortcut-menu" role="tabpanel">
            Shortcut Menu
          </div>
          <div class="tab-pane fade" id="tab-menu" role="tabpanel">
            <div id="jstree-checkbox"></div>


            <button class="btn btn-primary mt-4 float-end" @click="saveData"><i class="fa fa-save"></i>&nbsp; Save</button>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
        
@push('scripts')
<script src="{{ asset('assets') }}/vendor/libs/jstree/jstree.js"></script>
  <script>

    
    var theme = $('html').hasClass('light-style') ? 'default' : 'default-dark'
    $(document).ready(function() {

        getMenu()

      })

      function getMenu(){
        $('#jstree-checkbox').jstree({
          core: {
            themes: { name: theme },
            data: {
              url: 'detail_config',
              data:{
                jenis : 'getMenuByUser'
              },
              headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
              type: "POST",
              dataType: 'json'
            }
          },
          plugins: ['types', 'checkbox', 'wholerow'],
          types: {
            default: { icon: 'ti ti-folder' },
            html:    { icon: 'ti ti-brand-html5 text-danger' },
            css:     { icon: 'ti ti-brand-css3 text-info' },
            img:     { icon: 'ti ti-photo text-success' },
            js:      { icon: 'ti ti-brand-javascript text-warning' },
            file:    { icon: 'ti ti-link' },
            caption: {
              icon: false,
              li_attr: { 'class': 'jstree-caption' }
            }
          }
        });

        $('#jstree-checkbox').on('ready.jstree', function () {
          $(this).jstree(true).close_all();
        });

      }

      function saveData(){
          var tree = $('#jstree-checkbox').jstree(true);

          var checkedIds = tree.get_checked();

          var allNodes = tree.get_json('#', { flat: true });

          var uncheckedNodes = allNodes.filter(function (n) {
            return checkedIds.indexOf(n.id) === -1 && tree.is_leaf(n.id);
          });

          var uncheckedIds   = uncheckedNodes.map(function (n) { return n.id; });

          showLoading();
          
          $.ajax({
            url: "save_config",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: "POST",
            data: { 
              jenis:'updateMenuByUser',
              id : uncheckedIds
            },
            dataType: "JSON",
            success: function (data) {
              hideLoading()

              if(data.status){
                notif('success',data.message)
              }else{
                notif('warning',data.message)
              }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                hideLoading()
                notif('error',jqXHR)
            },
        });
      }
  </script>
@endpush