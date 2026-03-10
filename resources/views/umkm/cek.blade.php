<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="{{ asset('assets/images/logo_dinkop.png') }}" type="image/x-icon"> 
    <!-- Vendor CSS --> 
    <link rel="stylesheet" href="{{ asset('assets/src/vendors/@mdi/font/css/materialdesignicons.min.css') }}"> 
    <!-- Base CSS --> 
    <link rel="stylesheet" href="{{ asset('assets/src/css/miri-ui-kit-free.css') }}"> 
    <!-- Demo CSS --> 
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}">
</head>

<body>

    <header class="miri-ui-kit">
        <nav class="navbar navbar-expand-lg navbar-dark bg-transparent fixed-on-scroll">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{ asset('assets/images/logo_dinkop.png') }}" alt="logo" width="60">
                </a>
            </div>
        </nav>
    </header>


    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body text-dark">

        <h2 class="text-center mb-4">Cek Nomor UMKM</h2>
        <form action="/cek-umkm" method="POST">
        @csrf

        <div class="mb-3">
            <label>NIK / Nama / Nama Usaha</label>
            <input type="text" name="keyword" class="form-control" placeholder="Masukkan NIK atau Nama">
        </div>

        <button type="submit" class="btn btn-primary">Cari</button>

        </form>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            @if(session('success'))
            <script>
                Swal.fire({
                title: "Nomor UMKM Anda",
                text: "{{ session('success') }}",
                icon: "success"
                });
            </script>
            @endif

            @if(session('error'))
            <script>
                Swal.fire({
                title: "Data tidak ditemukan",
                text: "Silakan cek kembali NIK anda",
                icon: "error"
                });
            </script>
            @endif
        </div>
    </div>
    


            <script src="{{ asset('assets/src/vendors/jquery/dist/jquery.min.js') }}"></script>
            <script src="{{ asset('assets/src/vendors/popper.js/dist/umd/popper.min.js') }}"></script>
            <script src="{{ asset('assets/src/vendors/bootstrap/dist/js/bootstrap.min.js') }}"></script>
            <script src="{{ asset('assets/src/js/miri-ui-kit.js') }}"></script>
<footer class="pt-5 mt-5">
    <div class="container">
        <nav class="navbar navbar-dark bg-transparent navbar-expand d-block d-sm-flex text-center justify-content-center">
            <div class="d-flex">
                <p>© {{ date('Y') }} <span>Copyright</span> 
                <strong class="px-1 sitename">Dinkopumdag Kota Surabaya</strong> 
                <span>All Rights Reserved</span></p>
            </div>
        </nav>
    </div>
</footer>

</body>
</html>