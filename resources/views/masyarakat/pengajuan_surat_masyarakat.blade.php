@extends('layout.masyarakat')

@section('nav')

    <li class="nav-item">
        <a class="nav-link" href="{{ route('masyarakat.home') }}">Beranda</a>
    </li>
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('pengajuan_surat') }}">Pengajuan</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('pengaduan_layanan') }}">Pengaduan</a>
    </li>

@endsection

@section('content')
    </br></br>
    <section class="card-feature">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card shadow-sm">
                                <h5 class="card-header">Formulir Pengajuan Surat</h5>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('pengajuanproses') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" class="form-control" id="created_by" name="created_by"
                                            value=" {{ Session::get('id') }}">

                                        <div class="form-group">
                                            <label for="jenis_surat">Silahkan Pilih Surat</label>
                                            <select class="form-control" name="jenis_surat" id="jenis_surat" required>
                                                <option disabled selected value>- Pilih jenis Surat -</option>
                                                <optgroup label="Surat Pengantar:">
                                                    <option value="surat_pembuatan_ektp">Surat Pembuatan E-KTP</option>
                                                    <option value="surat_pembuatan_skck">Surat Pembuatan SKCK</option>
                                                    <option value="surat_pembuatan_kartu_keluarga">Surat Pembuatan Kartu keluarga (KK)</option>
                                                </optgroup>
                                                <optgroup label="Surat Keterangan:">
                                                    <option value="surat_keterangan_tinggal_sementara">Surat Keterangan Tinggal Sementara (SKTS)</option>
                                                    <option value="surat_keterangan_masuk_penduduk">Surat Keterangan Masuk Penduduk</option>
                                                    <option value="surat_keterangan_pindah_penduduk">Surat Keterangan Pindah Penduduk</option>
                                                    <option value="surat_keterangan_kelahiran">Surat Keterangan Kelahiran</option>
                                                    <option value="surat_keterangan_kematian">Surat Keterangan Kematian</option>
                                                </optgroup>
                                                <optgroup label="Surat Permohonan:">
                                                    <option value="surat_permohonan_akta_kelahiran">Surat Permohonan Akta Kelahiran</option>
                                                    <option value="surat_permohonan_akta_kematian">Surat Permohonan Akta Kematian</option>
                                                </optgroup>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="kebutuhan">Kebutuhan</label>
                                            <textarea class="form-control" id="kebutuhan" name="kebutuhan" rows="3" value="{{ old('kebutuhan') }}"
                                                required></textarea>
                                        </div>
                                        {{-- Lampiran 1 --}}
                                        <div class="form-group" id="lampiran1_group">
                                            <label id="label-lampiran-1" for="lampiran1">Lampiran 1</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input @error('lampiran1') is-invalid @enderror" id="lampiran1" name="lampiran1">
                                                <label class="custom-file-label" for="lampiran1">Pilih File</label>
                                            </div>
                                        </div>

                                        {{-- Lampiran 2 --}}
                                        <div class="form-group" id="lampiran2_group">
                                            <label id="label-lampiran-2" for="lampiran2">Lampiran 2</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input @error('lampiran2') is-invalid @enderror" id="lampiran2" name="lampiran2">
                                                <label class="custom-file-label" for="lampiran2">Pilih File</label>
                                            </div>
                                        </div>

                                        {{-- Lampiran 3 --}}
                                        <div class="form-group" id="lampiran3_group">
                                            <label id="label-lampiran-3" for="lampiran3">Lampiran 3</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input @error('lampiran3') is-invalid @enderror" id="lampiran3" name="lampiran3">
                                                <label class="custom-file-label" for="lampiran3">Pilih File</label>
                                            </div>
                                        </div>

                                        {{-- Lampiran 4 --}}
                                        <div class="form-group" id="lampiran4_group">
                                            <label id="label-lampiran-4" for="lampiran4">Lampiran 4</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input @error('lampiran4') is-invalid @enderror" id="lampiran4" name="lampiran4">
                                                <label class="custom-file-label" for="lampiran4">Pilih File</label>
                                            </div>
                                        </div>


                                            @if ($errors->any())
                                            @foreach ($errors->all() as $error)   @endforeach
                                              
                                              
                                                <div class="alert alert-danger">{{ "Mohon periksa ekstensi dan ukuran file" }}</div>
                                               
                                          
                                            @endif  
                                      

                                        <div class="form-group">
                                            <div>
                                                <button type="submit" class="btn btn-danger btn-block">Buat Pengajuan
                                                    Surat</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="card shadow-sm">
                                <h5 class="card-header">Daftar Pengajuan Surat</h5>
                                <div class="card-body">
                                    @php
                                        $jumlahpengajuan = 0;
                                    @endphp
                                    @foreach ($data as $item)
                                        @if ($item->user->username == Session::get('username'))
                                            @php
                                                $jumlahpengajuan++;
                                            @endphp
                                            <div class="row mb-4">
                                                <div class="col-6">
                                                    <a href="#" class="card-link text-style text-dark">
                                                        {{ $item->created_date->format('d/m/Y') }}
                                                        <br>
                                                        <small class="text-muted">{{ $item->jenis_surat }}</small>
                                                    </a>
                                                </div>
                                                @foreach ($item->transworkflow as $data2)
                                                @endforeach
                                                <div class="col-6 text-right">
                                                    <a href="#" class="card-link text-style text-dark">
                                                        {{ $data2->wf_reference->status }}
                                                        <br>
                                                        @if ($data2->wf_reference->status == 'Success')
                                                            <a href={{ route('getsuratmasyarakat', $item->id) }}><span
                                                                    class="badge badge-info">Download Surat</span></a>
                                                        @endif
                                                    </a>
                                                </div>
                                            </div>



                                        @endif
                                    @endforeach
                                    @if ($jumlahpengajuan == 0)
                                        <p> Belum ada data pengajuan
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card shadow-sm">
                                <h5 class="card-header">Track Record Pengajuan Surat</h5>
                                <div class="card-body">
                                    <form>
                                        <div class="form-group">
                                            <label for="exampleFormControlSelect1">Silahkan pilih surat </label>
                                            <select class="form-control" id="jenissurat" name="jenissurat">
                                                <option>- Pilih data surat -</option>
                                                @php
                                                    $no = 1;
                                                @endphp
                                                @foreach ($data as $item => $value)
                                                    @if ($value->user->username == Session::get('username'))
                                                        <option value="{{ $value->id }}">[{{ $no++ }}] -
                                                            {{ $value->jenis_surat }}</option>
                                                    @endif
                                                @endforeach

                                            </select>
                                        </div>
                                    </form>
                                    <div id="tracing">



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

@section('script')
    <script type="text/javascript">
        $('#jenissurat').change(function() {
            var surat = $(this).val();
            if (surat) {
                $.ajax({
                    type: "get",
                    url: '/masyarakat/tracing/' + surat + '/pengajuan-surat',


                    success: function(data) {

                        if (data) {

                            $.each(data, function(key, value) {
                                var itemJson = $.parseJSON(value['0'].history)
                                var i;
                                var bodydata = '';
                                for (i = 0; i < itemJson.length; i++) {
                                    bodydata += " <div class='row w-100' >"
                                    bodydata +=
                                        " <div class='col-auto text-center flex-column  d-sm-flex '>";
                                    bodydata += "            <div class='row h-50'>";
                                    bodydata +=
                                        "                <div class='col border-right'>&nbsp;</div>";
                                    bodydata +=
                                        "                        <div class='col'>&nbsp;</div>";
                                    bodydata += "                </div>";
                                    bodydata += "               <h5 class='m-1'>";
                                    bodydata +=
                                        "                   <span class='badge badge-pill bg-dark border'>&nbsp;</span>";
                                    bodydata += "               </h5>";
                                    bodydata += "               <div class='row h-50'>";
                                    bodydata +=
                                        "                    <div class='col border-right'>&nbsp;</div>";
                                    bodydata +=
                                        "                    <div class='col'>&nbsp;</div>";
                                    bodydata += "               </div>";
                                    bodydata += "            </div>";
                                    bodydata += " <div class='col py-2'>";
                                    bodydata += "       <div class='card  w-70'>";
                                    bodydata += "           <div class='card-body' >";
                                    bodydata +=
                                        "                  <h6 class='card-title text-muted' id='tracing_waktu'>" +
                                        itemJson[i] + " </h6>";
                                    bodydata +=
                                        "                  <p class='card-text' id='tracing_jenis'>" +
                                        itemJson[(i + 1)] + "</p>";
                                    bodydata += "           </div>";
                                    bodydata += "       </div>";
                                    bodydata += " </div>";
                                    bodydata += " </div>";


                                    i++;
                                }

                                $("#tracing").empty()
                                $("#tracing").html(bodydata);
                            });
                        }


                    }

                });
            }
        });

    </script>

<script>
    $(document).ready(function () {
        $('#jenis_surat').change(function () {
            let jenis = $(this).val();

            // Sembunyikan semua lampiran
            $('#lampiran1_group, #lampiran2_group, #lampiran3_group, #lampiran4_group').hide();

            // Reset label
            $('#label-lampiran-1').text("Lampiran 1");
            $('#label-lampiran-2').text("Lampiran 2");
            $('#label-lampiran-3').text("Lampiran 3");
            $('#label-lampiran-4').text("Lampiran 4");

            switch (jenis) {
                case "surat_pembuatan_ektp":
                    $('#label-lampiran-1').text("Kartu Keluarga (KK) - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-2').text("Akta Kelahiran - PDF/JPG/PNG - MAX 2MB");
                    $('#lampiran1_group, #lampiran2_group').show();
                    break;

                case "surat_pembuatan_skck":
                    $('#label-lampiran-1').text("KTP - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-2').text("KK - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-3').text("Akta Kelahiran - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-4').text("Foto 4x6 (Latar Belakang Merah) - JPG/PNG - MAX 2MB");
                    $('#lampiran1_group, #lampiran2_group, #lampiran3_group, #lampiran4_group').show();
                    break;

                case "surat_pembuatan_kartu_keluarga":
                    $('#label-lampiran-1').text("Surat Keterangan Lahir - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-2').text("Akta Perkawina/Buku Nikah - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-3').text("KTP Anggota Keluarga - PDF/JPG/PNG - MAX 2MB");
                    $('#lampiran1_group, #lampiran2_group, #lampiran3_group').show();
                    break;

                case "surat_keterangan_tinggal_sementara":
                    $('#label-lampiran-1').text("KTP - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-2').text("KK - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-3').text("Pas Foto 2x3 - PDF/JPG/PNG - MAX 2MB");
                    $('#lampiran1_group, #lampiran2_group, #lampiran3_group').show();
                    break;

                case "surat_keterangan_masuk_penduduk":
                    $('#label-lampiran-1').text("KTP - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-2').text("KK - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-3').text("Surat keterangan pindah dari daerah asal - PDF/JPG/PNG - MAX 2MB");
                    $('#lampiran1_group, #lampiran2_group, #lampiran3_group').show();
                    break;   

                case "surat_keterangan_pindah_penduduk":
                    $('#label-lampiran-1').text("KTP - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-2').text("KK - PDF/JPG/PNG - MAX 2MB");;
                    $('#lampiran1_group, #lampiran2_group').show();
                    break;  

                case "surat_keterangan_kelahiran":
                    $('#label-lampiran-1').text("Surat keterangan lahir dari dokter/bidan - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-2').text("KK - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-3').text("KTP Orang Tua - PDF/JPG/PNG - MAX 2MB");
                    $('#lampiran1_group, #lampiran2_group, #lampiran3_group').show();
                    break;  
                
                case "surat_keterangan_kematian":
                    $('#label-lampiran-1').text("Surat keterangan kematian dari dokter/Rumah Sakit - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-2').text("KK dan KTP Almarhum/Almarhumah - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-3').text("KTP Pelapor dan 2 Orang Saksi - PDF/JPG/PNG - MAX 2MB");
                    $('#lampiran1_group, #lampiran2_group, #lampiran3_group').show();
                    break;
            
                case "surat_permohonan_akta_kelahiran":
                    $('#label-lampiran-1').text("Surat keterangan kelahiran dari dokter/bidan - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-2').text("KK dan KTP Orang Tua - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-3').text("KTP 2 Orang Saksi - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-4').text("Buku Nikah orang tua - PDF/JPG/PNG - MAX 2MB");
                    $('#lampiran1_group, #lampiran2_group, #lampiran3_group, #lampiran4_group').show();
                    break;
                    
                case "surat_permohonan_akta_kematian":
                    $('#label-lampiran-1').text("Surat keterangan kematian dari dokter/Rumah Sakit - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-2').text("Surat keterangan kematian dari Desa - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-3').text("KK dan KTP Almarhum/Almarhumah - PDF/JPG/PNG - MAX 2MB");
                    $('#label-lampiran-4').text("KTP Pelapor dan 2 orang saksi - PDF/JPG/PNG - MAX 2MB");
                    $('#lampiran1_group, #lampiran2_group, #lampiran3_group, #lampiran4_group').show();
                    break;
                default:
                    $('#lampiran1_group, #lampiran2_group, #lampiran3_group, #lampiran4_group').show();
            }
        });
    });
</script>


@endsection
