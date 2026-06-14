@extends('layouts.presensi')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Edit Profile</div>
    <div class="right"></div>
</div>
@endsection

@section('content')

<div class="row" style="margin-top:4rem">
    <div class="col">
        @php
            $messagesuccess = Session::get('success');
            $messageerror = Session::get('error');
        @endphp

        @if(Session::get('success'))
            <div class="alert alert-success">
                {{ $messagesuccess }}
            </div>
        @endif

        @if(Session::get('error'))
            <div class="alert alert-danger">
                {{ $messageerror }}
            </div>
        @endif
    </div>
</div>

<form action="/presensi/{{ $karyawan->nik }}/updateprofile" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="col">

        <div class="form-group boxed">
            <div class="input-wrapper">
                <input type="text"
                       class="form-control"
                       value="{{ $karyawan->nama_lengkap }}"
                       name="nama_lengkap"
                       placeholder="Nama Lengkap"
                       autocomplete="off">
            </div>
        </div>

        <div class="form-group boxed">
            <div class="input-wrapper">
                <input type="text"
                       class="form-control"
                       value="{{ $karyawan->no_hp }}"
                       name="no_hp"
                       placeholder="No. HP"
                       autocomplete="off">
            </div>
        </div>

        <div class="form-group boxed">
            <div class="input-wrapper position-relative">

                <input type="password"
                       class="form-control"
                       id="password"
                       name="password"
                       placeholder="Password Baru"
                       autocomplete="off">

                <span onclick="togglePassword()"
                      style="position:absolute;right:15px;top:50%;transform:translateY(-50%);cursor:pointer;z-index:999;">
                    <ion-icon id="eyeicon" name="eye-outline"></ion-icon>
                </span>

            </div>
        </div>

        <div class="custom-file-upload" id="fileUpload1">
            <input type="file" name="foto" id="fileuploadInput" accept=".png, .jpg, .jpeg">
            <label for="fileuploadInput">
                <span>
                    <strong>
                        <ion-icon name="cloud-upload-outline"></ion-icon>
                        <i>Tap to Upload</i>
                    </strong>
                </span>
            </label>
        </div>

        <div class="form-group boxed">
            <div class="input-wrapper">
                <button type="submit" class="btn btn-primary btn-block">
                    <ion-icon name="refresh-outline"></ion-icon>
                    Update
                </button>
            </div>
        </div>

    </div>
</form>

<script>
function togglePassword() {
    let password = document.getElementById('password');
    let eyeicon = document.getElementById('eyeicon');

    if (password.type === 'password') {
        password.type = 'text';
        eyeicon.setAttribute('name', 'eye-off-outline');
    } else {
        password.type = 'password';
        eyeicon.setAttribute('name', 'eye-outline');
    }
}
</script>

@endsection