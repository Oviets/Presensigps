@extends('layouts.admin.tabler')
@section('content')
<div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row g-2 align-items-center">
              <div class="col">
                <!-- Page pre-title -->
                
                <h2 class="page-title">
                  Data Departemen
                </h2>
              </div>
             
            </div>
          </div>
        </div>
        <div class="page-body">
            <div class="container-xl">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    @if (Session::get('success'))
                                         <div class="alert alert-success">
                                           {{ Session::get('success') }}
                                         </div>       
                                    @endif

                                    @if (Session::get('warning'))
                                         <div class="alert alert-warning">
                                           {{ Session::get('warning') }}
                                         </div>       
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <a href="#" class="btn btn-primary" id="btnTambahDepartemen">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-plus"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                                        Tambah Data

                                    </a>
                                </div>
                            </div>
                           <div class="row mt-2">
                            <div class="col-12">
                                 <form action="/departemen" method="GET">
                                <div class="row">
                                    <div class="col-10">
                                        <div class="form-group">
                                            <input type="text" name="nama_dept" id="nama_dept" class="form-control" 
                                            placeholder="Departemen" value="{{ Request('nama_dept') }}">
                                        </div>
                                    </div>
                                   
                                    <div class="col-2">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-search"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" />
                                            </svg>
                                            Cari
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            </div>
                           </div>
                           <div class="row mt-2">
                            <div class="col-12">
                            <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                 <th>Kode Dept</th> 
                                  <th>Nama Dept</th>   
                                     <th>Aksi</th>                
                            </tr>
                        </thead>
                        <tbody>  
                            @foreach ($departemen as $d)
                            <tr>
                                <td>{{ $loop->iteration}}</td>
                                <td>{{ $d->kode_dept }}</td>
                                <td>{{ $d->nama_dept }}</td>
                                <td>
                                     <div class="btn-group">
                                         <a href="#" class="edit btn btn-info btn-sm" kode_dept="{{ $d->kode_dept }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-edit"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" /><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415" /><path d="M16 5l3 3" /></svg>
</a>
                                <form action="/departemen/{{ $d->kode_dept }}/delete" method="POST" style="margin-left:10px">
                                    @csrf
                                    <a class="btn btn-danger btn-sm delete-confirm">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>
</a>
                                </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach                        
                        </tbody>
                    </table>         
                        </div>
                            </div>
                           </div>

                    </div>
                    
                </div>
            </div>
</div>
</div>
<div class="modal modal-blur fade" id="modal-inputdepartemen" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Tambah Data Departemen</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form action="/departemen/store" method="POST" id="frmDepartemen">
                @csrf
                <div class="row">
                    <div class="col-12">
                    <div class="input-icon mb-3">
                                <span class="input-icon-addon">
                                  <!-- Download SVG icon from http://tabler-icons.io/i/user -->
                                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M12 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"></path><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path></svg>
                                </span>
                                <input type="text" value="" id="nik" class="form-control" placeholder="Kode Departemen" name="kode_dept">
                              </div>
                              </div>
                </div>
                <div class="row">
                    <div class="col-12">
                    <div class="input-icon mb-3">
                                <span class="input-icon-addon">
                                  <!-- Download SVG icon from http://tabler-icons.io/i/user -->
                                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-abc"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 16v-6a2 2 0 1 1 4 0v6" /><path d="M3 13h4" /><path d="M10 8v6a2 2 0 1 0 4 0v-1a2 2 0 1 0 -4 0v1" /><path d="M20.732 12a2 2 0 0 0 -3.732 1v1a2 2 0 0 0 3.726 1.01" /></svg>
                                </span>
                                <input type="text" value="" id="nama_dept" class="form-control" name="nama_dept" placeholder="Nama Departemen">
                              </div>
                              </div>
                </div>
                
            <div class="row mt-2">
                <div class="col-12">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary w-100"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-send-2"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M4.698 4.034l16.302 7.966l-16.302 7.966a.503 .503 0 0 1 -.546 -.124a.555 .555 0 0 1 -.12 -.568l2.468 -7.274l-2.468 -7.274a.555 .555 0 0 1 .12 -.568a.503 .503 0 0 1 .546 -.124" /><path d="M6.5 12h14.5" /></svg>
                            Simpan
                        </button>
                    </div>
                </div>
            </div>
            </form>
          </div>
          
        </div>
      </div>
    </div>

      

    <div class="modal modal-blur fade" id="modal-editDepartemen" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Edit Data Departemen</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" id="loadeditform">
            
          </div>
          
        </div>
      </div>
    </div>
@endsection

@push('myscript')
<script>
$(function () {

    $("#btnTambahDepartemen").click(function () {
        $("#modal-inputdepartemen").modal("show");
    });

    $(".edit").click(function () {
        var kode_dept = $(this).attr('kode_dept');
       $.ajax({
    type: 'POST',
    url: '/departemen/edit',
    cache: false,
    data: {
        _token: "{{ csrf_token() }}",
        kode_dept: kode_dept
    },
    success: function(respond) {
        $("#loadeditform").html(respond);
    }
});
      $("#modal-editDepartemen").modal("show");
    });

$('.delete-confirm').click(function(e){
    e.preventDefault();

    var form = $(this).closest('form');

    Swal.fire({
        title: "Apakah Anda Yakin?",
        text: "Data Tidak Akan Disimpan Lagi!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Ya, Hapus!"
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
            Swal.fire(
    'TERHAPUS',
    'Data Berhasil Terhapus',
    'success'
)
        }
    });
});

$('#frmDepartemen').submit(function () {

    var kode_dept = $('#nik').val();
    var nama_dept = $('#nama_dept').val();

    if (kode_dept == "") {
        Swal.fire({
            title: 'Oops!',
            text: 'Kode Departemen Harus Diisi',
            icon: 'warning'
        });
        return false;
    }

    if (nama_dept == "") {
        Swal.fire({
            title: 'Oops!',
            text: 'Nama Departemen Harus Diisi',
            icon: 'warning'
        });
        return false;
    }
});
});

</script>
@endpush
                                