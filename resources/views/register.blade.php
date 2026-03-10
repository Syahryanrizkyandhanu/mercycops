<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="<?php echo url("assets/images/logo_dinkop.png")?>" type="image/x-icon">
    <title>Dinkopumdag Kota Surabaya</title>

    <!-- Vendor css -->
    <link rel="stylesheet" href="<?php echo url("assets/src/vendors/@mdi/font/css/materialdesignicons.min.css")?>">

    <!-- Base css with customised bootstrap included -->
    <link rel="stylesheet" href="<?php echo url("assets/src/css/miri-ui-kit-free.css")?>">

    <!-- Stylesheet for demo page specific css -->
    <link rel="stylesheet" href="<?php echo url("assets/css/demo.css")?>">
</head>

<body>
    <header class="miri-ui-kit">
        <nav class="navbar navbar-expand-lg navbar-dark bg-transparent fixed-on-scroll">
            <div class="container">
                <a class="navbar-brand" href="<?php echo url('')?>"><img alt="logo"></a>
            </div>
        </nav>
    </header>

    <section class="miri-ui-kit-section contact-section">
        <div class="container text-dark">

            <h2 class="text-center mb-4 text-dark">Register UMKM</h2>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow">
                        <div class="card-body text-dark">
                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            @if(session('data_umkm'))
                            <script>

                            let data = @json(session('data_umkm'));

                            Swal.fire({
                                title: "DATA UMKM TERDAFTAR",
                                background:"#ffffff",
                                html: `
                                    <b>DINKOPUMDAG KOTA SURABAYA</b>
                                    <hr>
                                        <b>Nama :</b> ${data.nama} <br>
                                        <b>Nama Usaha :</b> ${data.nama_usaha} <br>
                                        <b>Alamat :</b> ${data.alamat}
                                    <hr>
                                    <center>
                                        <b>Nomor UMKM</b><br>
                                        <h3>${data.token}</h3>
                                    </center>
                                    <hr>
                                    <center>✔ Status : Terdaftar</center>
                                `,
                                icon: "success",
                                confirmButtonText: "Tutup"
                            });
                            </script>
                            @endif
                            <form action="/daftar-umkm" method="POST" class="contact-form text-dark">
                                @csrf

                                <div class="row">

                                    <!-- NIK -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">NIK Kependudukan</label>
                                        <input type="text"
                                            onkeyup="search_nik(this.value)"
                                            name="nik"
                                            id="nik"
                                            minlength="16"
                                            maxlength="16"
                                            required
                                            class="form-control text-dark"
                                            placeholder="NIK">
                                    </div>

                                    <!-- Nama -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nama</label>
                                        <input type="text"
                                            name="nama"
                                            oninput="this.value = this.value.toUpperCase();"
                                            id="nama"
                                            required
                                            class="form-control text-dark"
                                            placeholder="NAMA KTP">
                                    </div>

                                    <!-- Alamat KTP -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Alamat KTP</label>
                                        <input type="text"
                                            name="alamat"
                                            oninput="this.value = this.value.toUpperCase();"
                                            required
                                            class="form-control text-dark"
                                            placeholder="ALAMAT KTP">
                                    </div>

                                    <!-- Nama Usaha -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nama Usaha</label>
                                        <input type="text"
                                            name="nama_usaha"
                                            oninput="this.value = this.value.toUpperCase();"
                                            required
                                            class="form-control text-dark"
                                            placeholder="NAMA USAHA">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">Kecamatan</label>

                                        <select name="kecamatan" id="kecamatan" class="form-control text-dark">
                                            <option value="">Pilih Kecamatan</option>

                                            @foreach($kecamatan as $kec)
                                            <option value="{{ $kec->ID_KECAMATAN }}">
                                            {{ $kec->NM_KECAMATAN }}
                                            </option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">Kelurahan</label>

                                    <select name="kelurahan" id="kelurahan" class="form-control text-dark">
                                        <option value="">Pilih Kelurahan</option>
                                    </select>

                                    </div>

                                    <!-- Status Rumah -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Status Rumah</label>
                                        <select name="status_rumah" class="form-control text-dark">
                                            <option value="">Pilih</option>
                                            <option value="Milik Sendiri">Milik Sendiri</option>
                                            <option value="Milik Orang Tua/Wali">Milik Orang Tua/Wali</option>
                                            <option value="Kontrak/Sewa">Kontrak/Sewa</option>
                                            <option value="Rumah Dinas">Rumah Dinas</option>
                                        </select>
                                    </div>

                                    <!-- NPWP -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">NPWP Usaha</label>

                                        <div class="d-flex align-items-center">
                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="npwp_status" id="npwp_ada" value="ada">
                                                <label class="form-check-label" for="npwp_ada">Ada</label>
                                            </div>

                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="npwp_status" id="npwp_tidak" value="tidak">
                                                <label class="form-check-label" for="npwp_tidak">Tidak</label>
                                            </div>

                                            <input type="text"
                                                name="npwp_nomor"
                                                id="nomor_npwp"
                                                class="form-control text-dark"
                                                placeholder="Masukkan Nomor NPWP"
                                                style="max-width:260px; display:none;">
                                        </div>
                                    </div>

                                    <!-- Akta -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">Akta Pendirian</label>

                                        <div class="d-flex align-items-center">
                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="akta_status" id="akta_ada" value="ada">
                                                <label class="form-check-label" for="akta_ada">Ada</label>
                                            </div>

                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="akta_status" id="akta_tidak" value="tidak">
                                                <label class="form-check-label" for="akta_tidak">Tidak</label>
                                            </div>

                                            <input type="text"
                                                name="akta_nomor"
                                                id="akta_nomor"
                                                class="form-control text-dark"
                                                placeholder="Masukkan Nomor Akta"
                                                style="max-width:260px; display:none;">
                                        </div>
                                    </div>

                                    <!-- SK Kemenkumham -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">SK Kemenkumham (AHU)</label>

                                        <div class="d-flex align-items-center">
                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sk_kemenkumham_status" id="sk_ada" value="ada">
                                                <label class="form-check-label" for="sk_ada">Ada</label>
                                            </div>

                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sk_kemenkumham_status" id="sk_tidak" value="tidak">
                                                <label class="form-check-label" for="sk_tidak">Tidak</label>
                                            </div>

                                            <input type="text"
                                                name="sk_kemenkumham_nomor"
                                                id="nomor_sk"
                                                class="form-control text-dark"
                                                placeholder="Masukkan Nomor SK Kemenkumham"
                                                style="max-width:260px; display:none;">
                                        </div>
                                    </div>

                                    <!-- Surat Keterangan Domisili Usaha -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">Surat Keterangan Domisili Usaha</label>

                                        <div class="d-flex align-items-center">
                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="surat_domisili_status" id="surat_ada" value="ada">
                                                <label class="form-check-label" for="surat_ada">Ada</label>
                                            </div>

                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="surat_domisili_status" id="surat_tidak" value="tidak">
                                                <label class="form-check-label" for="surat_tidak">Tidak</label>
                                            </div>

                                            <input type="text"
                                                name="surat_domisili_nomor"
                                                id="nomor_surat_domisili"
                                                class="form-control text-dark"
                                                placeholder="Masukkan Nomor Surat Keterangan Domisili Usaha"
                                                style="max-width:260px; display:none;">
                                        </div>
                                    </div>

                                    <!-- Sertifikat Merek -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">Sertifikat Merek</label>

                                        <div class="d-flex align-items-center">
                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_merek_status" id="sertifikat_ada" value="ada">
                                                <label class="form-check-label" for="sertifikat_ada">Ada</label>
                                            </div>

                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_merek_status" id="sertifikat_tidak" value="tidak">
                                                <label class="form-check-label" for="sertifikat_tidak">Tidak</label>
                                            </div>

                                            <input type="text"
                                                name="sertifikat_merek_nomor"
                                                id="nomor_sertifikat_merek"
                                                class="form-control text-dark"
                                                placeholder="Masukkan Nomor Sertifikat Merek"
                                                style="max-width:260px; display:none;">
                                        </div>
                                    </div>

                                    <!-- Sertifikat Halal -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">Sertifikat Halal</label>

                                        <div class="d-flex align-items-center">
                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_halal_status" id="sertifikat_halal_ada" value="ada">
                                                <label class="form-check-label" for="sertifikat_halal_ada">Ada</label>
                                            </div>

                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_halal_status" id="sertifikat_halal_tidak" value="tidak">
                                                <label class="form-check-label" for="sertifikat_halal_tidak">Tidak</label>
                                            </div>

                                            <input type="text"
                                                name="sertifikat_halal_nomor"
                                                id="nomor_sertifikat_halal"
                                                class="form-control text-dark"
                                                placeholder="Masukkan Nomor Sertifikat Halal"
                                                style="max-width:260px; display:none;">
                                        </div>
                                    </div>
                                    <!-- Sertifikat PIRT -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">Sertifikat PIRT</label>

                                        <div class="d-flex align-items-center">
                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_pirt_status" id="sertifikat_pirt_ada" value="ada">
                                                <label class="form-check-label" for="sertifikat_pirt_ada">Ada</label>
                                            </div>

                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_pirt_status" id="sertifikat_pirt_tidak" value="tidak">
                                                <label class="form-check-label" for="sertifikat_pirt_tidak">Tidak</label>
                                            </div>

                                            <input type="text"
                                                name="sertifikat_pirt_nomor"
                                                id="nomor_sertifikat_pirt"
                                                class="form-control text-dark"
                                                placeholder="Masukkan Nomor Sertifikat PIRT"
                                                style="max-width:260px; display:none;">
                                        </div>
                                    </div>
                                    <!-- Sertifikat LAIK HYGIENE -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">Sertifikat LAIK HYGIENE</label>

                                        <div class="d-flex align-items-center">
                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_laik_hygiene_status" id="sertifikat_laik_hygiene_ada" value="ada">
                                                <label class="form-check-label" for="sertifikat_laik_hygiene_ada">Ada</label>
                                            </div>

                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_laik_hygiene_status" id="sertifikat_laik_hygiene_tidak" value="tidak">
                                                <label class="form-check-label" for="sertifikat_laik_hygiene_tidak">Tidak</label>
                                            </div>

                                            <input type="text"
                                                name="sertifikat_laik_hygiene_nomor"
                                                id="nomor_sertifikat_laik_hygiene"
                                                class="form-control text-dark"
                                                placeholder="Masukkan Nomor Sertifikat LAIK HYGIENE"
                                                style="max-width:260px; display:none;">
                                        </div>
                                    </div>
                                    <!-- Sertifikat SNI -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">Sertifikat SNI</label>

                                        <div class="d-flex align-items-center">
                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_sni_status" id="sertifikat_sni_ada" value="ada">
                                                <label class="form-check-label" for="sertifikat_sni_ada">Ada</label>
                                            </div>

                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_sni_status" id="sertifikat_sni_tidak" value="tidak">
                                                <label class="form-check-label" for="sertifikat_sni_tidak">Tidak</label>
                                            </div>

                                            <input type="text"
                                                name="sertifikat_sni_nomor"
                                                id="nomor_sertifikat_sni"
                                                class="form-control text-dark"
                                                placeholder="Masukkan Nomor Sertifikat SNI"
                                                style="max-width:260px; display:none;">
                                        </div>
                                    </div>
                                    <!-- Sertifikat BPPOM -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">Sertifikat BPPOM</label>

                                        <div class="d-flex align-items-center">
                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_bppom_status" id="sertifikat_bppom_ada" value="ada">
                                                <label class="form-check-label" for="sertifikat_bppom_ada">Ada</label>
                                            </div>

                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_bppom_status" id="sertifikat_bppom_tidak" value="tidak">
                                                <label class="form-check-label" for="sertifikat_bppom_tidak">Tidak</label>
                                            </div>

                                            <input type="text"
                                                name="sertifikat_bppom_nomor"
                                                id="nomor_sertifikat_bppom"
                                                class="form-control text-dark"
                                                placeholder="Masukkan Nomor Sertifikat BPPOM"
                                                style="max-width:260px; display:none;">
                                        </div>
                                    </div>                                    
                                    <!-- Sertifikat HACCP -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">Sertifikat HACCP</label>

                                        <div class="d-flex align-items-center">
                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_haccp_status" id="sertifikat_haccp_ada" value="ada">
                                                <label class="form-check-label" for="sertifikat_haccp_ada">Ada</label>
                                            </div>

                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_haccp_status" id="sertifikat_haccp_tidak" value="tidak">
                                                <label class="form-check-label" for="sertifikat_haccp_tidak">Tidak</label>
                                            </div>

                                            <input type="text"
                                                name="sertifikat_haccp_nomor"
                                                id="nomor_sertifikat_haccp"
                                                class="form-control text-dark"
                                                placeholder="Masukkan Nomor Sertifikat HACCP"
                                                style="max-width:260px; display:none;">
                                        </div>
                                    </div>
                                    <!-- Sertifikat Uji Nutrisi -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-dark">Sertifikasi Uji Nutrisi</label>

                                        <div class="d-flex align-items-center">
                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_uji_nutrisi_status" id="sertifikat_uji_nutrisi_ada" value="ada">
                                                <label class="form-check-label" for="sertifikat_uji_nutrisi_ada">Ada</label>
                                            </div>

                                            <div class="form-check mx-2">
                                                <input class="form-check-input" type="radio" name="sertifikat_uji_nutrisi_status" id="sertifikat_uji_nutrisi_tidak" value="tidak">
                                                <label class="form-check-label" for="sertifikat_uji_nutrisi_tidak">Tidak</label>
                                            </div>

                                            <input type="text"
                                                name="sertifikat_uji_nutrisi_nomor"
                                                id="nomor_sertifikat_uji_nutrisi"
                                                class="form-control text-dark"
                                                placeholder="Masukkan Nomor Sertifikat Uji Nutrisi"
                                                style="max-width:260px; display:none;">
                                        </div>
                                    </div>

                                    <!-- Jenis Mesin -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jenis Mesin</label>
                                        <input type="text" name="jenis_mesin" class="form-control text-dark">
                                    </div>

                                    <!-- Jumlah Mesin -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jumlah Mesin</label>
                                        <input type="number" name="jumlah_mesin" class="form-control text-dark">
                                    </div>

                                    <!-- Bahan Bakar -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Bahan Bakar</label>
                                        <input type="text" name="bahan_bakar" class="form-control text-dark">
                                    </div>

                                    <!-- Intensitas -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Intensitas Produksi</label>
                                        <input type="text" name="intensitas_produksi" class="form-control text-dark">
                                    </div>

                                    <!-- Volume -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Volume Produksi</label>
                                        <input type="text" name="volume_produksi" class="form-control text-dark">
                                    </div>

                                    <!-- Komoditas -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Komoditas</label>
                                        <input type="text" name="komoditas" class="form-control text-dark">
                                    </div>

                                    <!-- Kebutuhan -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jumlah Kebutuhan per Bulan</label>
                                        <input type="text" name="kebutuhan_bulanan" class="form-control text-dark">
                                    </div>

                                    <!-- Modal -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jumlah Modal Usaha</label>
                                        <input type="number" name="modal_usaha" class="form-control text-dark">
                                    </div>

                                    <!-- Sumber Modal -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Sumber Permodalan</label>
                                        <input type="text" name="sumber_permodalan" class="form-control text-dark">
                                    </div>

                                    <!-- Jenis Modal -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jenis Permodalan</label>
                                        <input type="text" name="jenis_permodalan" class="form-control text-dark">
                                    </div>

                                </div>

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary px-5">Kirim</button>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <footer class="pt-5 mt-2">
        <div class="container">
            <nav class="navbar navbar-dark bg-transparent navbar-expand d-block d-sm-flex text-center justify-content-center">
                <div class="d-flex">
                    <p>© <?php echo date('Y') ?> <span>Copyright</span> <strong class="px-1 sitename">Dinkopumdag Kota Surabaya</strong> <span>All Rights Reserved</span></p>
                </div>
            </nav>
        </div>
    </footer>
    <script>
    document.addEventListener("DOMContentLoaded", function () {

        const fields = [
            ["npwp_ada","npwp_tidak","nomor_npwp"],
            ["akta_ada","akta_tidak","akta_nomor"],
            ["sk_ada","sk_tidak","nomor_sk"],
            ["surat_ada","surat_tidak","nomor_surat_domisili"],
            ["sertifikat_ada","sertifikat_tidak","nomor_sertifikat_merek"],
            ["sertifikat_halal_ada","sertifikat_halal_tidak","nomor_sertifikat_halal"],
            ["sertifikat_pirt_ada","sertifikat_pirt_tidak","nomor_sertifikat_pirt"],
            ["sertifikat_laik_hygiene_ada","sertifikat_laik_hygiene_tidak","nomor_sertifikat_laik_hygiene"],
            ["sertifikat_sni_ada","sertifikat_sni_tidak","nomor_sertifikat_sni"],
            ["sertifikat_bppom_ada","sertifikat_bppom_tidak","nomor_sertifikat_bppom"],
            ["sertifikat_haccp_ada","sertifikat_haccp_tidak","nomor_sertifikat_haccp"],
            ["sertifikat_uji_nutrisi_ada","sertifikat_uji_nutrisi_tidak","nomor_sertifikat_uji_nutrisi"]
        ];

        fields.forEach(function(field){

            let ada    = document.getElementById(field[0]);
            let tidak  = document.getElementById(field[1]);
            let input  = document.getElementById(field[2]);

            if(!ada || !tidak || !input) return;

            ada.addEventListener("change", function(){
                input.style.display = "block";
            });

            tidak.addEventListener("change", function(){
                input.style.display = "none";
            });

        });

    });
    </script>
    <script>
        document.getElementById("kecamatan").addEventListener("change", function(){

            let id_kecamatan = this.value;

            fetch("/get-kelurahan/" + id_kecamatan)
            .then(response => response.json())
            .then(data => {

                let kelurahan = document.getElementById("kelurahan");

                kelurahan.innerHTML = '<option value="">Pilih Kelurahan</option>';

                data.forEach(function(item){

                    kelurahan.innerHTML +=
                    `<option value="${item.ID_KELURAHAN}">
                    ${item.NM_KELURAHAN}
                    </option>`;

                });

            });

        });

    </script>

    

    <script src="<?php echo url("assets/src/vendors/jquery/dist/jquery.min.js")?>"></script>
    <script src="<?php echo url("assets/src/vendors/popper.js/dist/umd/popper.min.js")?>"></script>
    <script src="<?php echo url("assets/src/vendors/bootstrap/dist/js/bootstrap.min.js")?>"></script>
    <script src="<?php echo url("assets/src/js/miri-ui-kit.js")?>"></script>
</body>

</html>