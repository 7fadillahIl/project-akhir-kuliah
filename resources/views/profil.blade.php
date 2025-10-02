@extends('layout.landing')


@section('nav')

    <li class="nav-item">
        <a class="nav-link" href="{{ route('landing') }}">Beranda</a>
    </li>
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('profil') }}">Profil</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('informasi') }}">Informasi</a>
    </li>
    <li class="nav-item">
        <a class="nav-link btn btn-danger" href="{{ route('login') }}">masuk</a>
    </li>

@endsection
@section('content')
    <!-- Header -->
    <section class="header">
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-xl-12 text-center">
                    <h1><span style="color: yellow; font-weight: bold;">PROFIL</span></h1>
                    <p>Temukan informasi mengenai Profil Desa Srirahayu.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- End of Header -->

    <section class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-body">

                            <div class="accordion" id="accordionExample">
                                <div class="card">
                                    <div class="card-header" id="headingOne">
                                        <h2 class="mb-0">
                                            <button class="btn btn-link btn-block text-left" type="button"
                                                data-toggle="collapse" data-target="#collapseOne" aria-expanded="true"
                                                aria-controls="collapseOne" style="color: red; font-weight: bold">
                                                Profil Instansi
                                            </button>
                                        </h2>
                                    </div>

                                    <div id="collapseOne" class="collapse" aria-labelledby="headingOne"
                                        data-parent="#accordionExample">
                                        <div class="card-body">
                                            <strong>Nama Instansi:</strong> <br> Desa Srirahayu <br><br>
                                            <strong>Alamat:</strong> <br> Jl. Sawah Bero - Cigereleng No. 1, Kec. Cikancung, Kabupaten Bandung, Jawa Barat 40396
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header" id="headingTwo">
                                        <h2 class="mb-0">
                                            <button class="btn btn-link btn-block text-left collapsed" type="button"
                                                data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false"
                                                aria-controls="collapseTwo" style="color: red; font-weight: bold">
                                                Visi & Misi
                                            </button>
                                        </h2>
                                    </div>
                                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                        data-parent="#accordionExample">
                                        <div class="card-body">
                                            <strong>VISI DESA:</strong> <br> mewujudkan masyarakat yang maju, mandiri, dan berdaya saing, serta menjadi desa unggulan di Kecamatan Cikancung. Misi Desa Srirahayu meliputi peningkatan kesejahteraan masyarakat, peningkatan kualitas SDM, pembangunan infrastruktur, dan peningkatan pelayanan publik <br><br>
                                            <strong>MISI DESA:</strong> <br>
                                            <ul>
                                                <li>
                                                    Peningkatan kesejahteraan masyarakat
                                                </li>
                                                <li>
                                                    Peningkatan kualitas SDM
                                                </li>
                                                <li>
                                                    Pembangunan infrastruktur
                                                </li>
                                                <li>
                                                    Peningkatan pelayanan publik
                                                </li>
                                                <li>
                                                    Pengembangan ekonomi masyarakat.
                                                </li>                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header" id="headingThree">
                                        <h2 class="mb-0">
                                            <button class="btn btn-link btn-block text-left collapsed" type="button"
                                                data-toggle="collapse" data-target="#collapseThree" aria-expanded="false"
                                                aria-controls="collapseThree" style="color: red; font-weight: bold">
                                                Struktur Organisasi
                                            </button>
                                        </h2>
                                    </div>
                                    <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                                        data-parent="#accordionExample">
                                        <div class="card-body">
                                        <img src="assets/img/Struktur_srirahayu.jpg" width="1000" height="800" class="d-inline-block align-top" alt="STRUKTUR">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
