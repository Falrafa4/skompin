@extends('dashboard.admin.admin')
@section('content')
    <h1>Selamat Datang, Administrator!</h1>
    <hr>
    <p>Tampilan dashboard admin hanya bisa diakses oleh akun Administrator.</p>

    <div class="d-flex mt-5">
        <div class="alert alert-light" role="alert">
            <h4>Notifikasi</h4>
            <div class="list-group bg-warning">
                <a href="#" class="list-group-item list-group-item-warning" aria-current="true">
                    The current link item
                </a>
                <a href="#" class="list-group-item list-group-item-warning">A second link item</a>
                <a href="#" class="list-group-item list-group-item-warning">A third link item</a>
                <a href="#" class="list-group-item list-group-item-warning">A fourth link item</a>
            </div>
        </div>
    </div>
@endsection
