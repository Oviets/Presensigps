@extends('layouts.admin.tabler')
@section('content')
<div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row g-2 align-items-center">
              <div class="col">
                <!-- Page pre-title -->
                <div class="page-pretitle">
                  Overview
                </div>
                <h2 class="page-title">
                  Dashboard
                </h2>
              </div>
             
            </div>
          </div>
        </div>
        <div class="page-body">
            <div class="container-xl">
                <div class="row">
                   
 <div class="col-md-6 col-xl-3">
                <div class="card card-sm">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="bg-success text-white avatar"><!-- Download SVG icon from http://tabler-icons.io/i/currency-dollar -->
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-fingerprint">
	<path stroke="none" d="M0 0h24v24H0z" fill="none" />
	<path d="M18.9 7a8 8 0 0 1 1.1 5v1a6 6 0 0 0 .8 3" />
	<path d="M8 11a4 4 0 0 1 8 0v1a10 10 0 0 0 2 6" />
	<path d="M12 11v2a14 14 0 0 0 2.5 8" />
	<path d="M8 15a18 18 0 0 0 1.8 6" />
	<path d="M4.9 19a22 22 0 0 1 -.9 -7v-1a8 8 0 0 1 12 -6.95" />
</svg>
                        </span>
                      </div>
                      <div class="col">
                        <div class="font-weight-medium">
                         {{ $rekappresensi->jmlhadir != null ? $rekappresensi->jmlhadir : 0 }} 
                        </div>
                        <div class="text-muted">
                          Pegawai Hadir
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
               <div class="col-md-6 col-xl-3">
                <div class="card card-sm">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="bg-info text-white avatar"><!-- Download SVG icon from http://tabler-icons.io/i/currency-dollar -->
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-files">
	<path stroke="none" d="M0 0h24v24H0z" fill="none" />
	<path d="M15 3v4a1 1 0 0 0 1 1h4" />
	<path d="M18 17h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h4l5 5v7a2 2 0 0 1 -2 2" />
	<path d="M16 17v2a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h2" />
</svg>
                        </span>
                      </div>
                      <div class="col">
                        <div class="font-weight-medium">
                        {{ $rekapizin->jmlizin != null ? $rekapizin->jmlizin : 0 }}
                        </div>
                        <div class="text-muted">
                          Pegawai Izin
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
                <div class="col-md-6 col-xl-3">
                <div class="card card-sm">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="bg-warning text-white avatar"><!-- Download SVG icon from http://tabler-icons.io/i/currency-dollar -->
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-medicine-syrup"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M8 21h8a1 1 0 0 0 1 -1v-10a3 3 0 0 0 -3 -3h-4a3 3 0 0 0 -3 3v10a1 1 0 0 0 1 1" /><path d="M10 14h4" /><path d="M12 12v4" /><path d="M10 7v-3a1 1 0 0 1 1 -1h2a1 1 0 0 1 1 1v3" /></svg>
                        </span>
                      </div>
                      <div class="col">
                        <div class="font-weight-medium">
                          {{ $rekapizin->jmlsakit != null ? $rekapizin->jmlsakit : 0 }}
                        </div>
                        <div class="text-muted">
                          Pegawai Sakit
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-xl-3">
                <div class="card card-sm">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="bg-danger text-white avatar"><!-- Download SVG icon from http://tabler-icons.io/i/currency-dollar -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-alarm">
	<path stroke="none" d="M0 0h24v24H0z" fill="none" />
	<path d="M5 13a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
	<path d="M12 10l0 3l2 0" />
	<path d="M7 4l-2.75 2" />
	<path d="M17 4l2.75 2" />
</svg>
                        </span>
                      </div>
                      <div class="col">
                        <div class="font-weight-medium">
                            {{ $rekappresensi->jmlterlambat != null ? $rekappresensi->jmlterlambat : 0 }} 
                        </div>
                        <div class="text-muted">
                          Pegawai Terlambat
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
                </div>
            </div>
  
        </div>
@endsection