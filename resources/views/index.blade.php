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
    <header class="miri-ui-kit-header landing-header header-bg-2">
       <!--  <nav class="navbar navbar-expand-lg navbar-dark bg-transparent fixed-on-scroll"> -->
       	 <nav class="navbar navbar-expand-lg navbar-dark bg-transparent fixed-on-scroll">
            <div class="container">
                <a class="navbar-brand" href="<?php echo url('')?>"><img alt="logo"></a>
                
            
                
            </div>
        </nav>
        <div class="miri-ui-kit-header-content text-center text-white d-flex flex-column justify-content-center align-items-center">
            <img src="<?php echo url("assets/images/logo_sby.png")?>"><br><h3 class="text-white">X</h3><br><br>
            <img src="<?php echo url("assets/images/mercycorps.jpg")?>">
            <p class="mt-4">
            	<a href="<?php echo url('register') ?>" class="btn btn-danger btn-pill mr-2">Register</a>
            	<a href="/cek-umkm" class="btn btn-success btn-pill">Cek No UMKKM</a>
            </p>
        </div>
    </header>

    
   <footer class="pt-5 mt-2">
        <div class="container">
            <div class="footer-content text-center pb-5">
                <h3 class="">Dinas Koperasi Usaha Kecil Dan Menengah dan Pedagangan</h2>
                <p>Jl. Tunjungan No.1 - 3, Genteng, Kec. Genteng, Surabaya, Jawa Timur 60275</p>
                <p>031-99252288</p>
                <p class="footer-social-links text-center">
                    <!-- <a href="#" class="icon-fb"><i class="mdi mdi-facebook-box"></i></a>
                    <a href="#" class="icon-twitter"><i class="mdi mdi-twitter-box"></i></a> -->
                    <a href="https://www.instagram.com/dinkopdag_surabaya" target="_blank" class="icon-insta"><i class="mdi mdi-instagram"></i></a>
                    <a href="https://dinkopdag.surabaya.go.id/" class="icon-web"><i class="mdi mdi-web"></i></a>
                    <!--<a href="#" class="icon-dribbble"><i class="mdi mdi-dribbble-box"></i></a>
                    <a href="#" class="icon-github"><i class="mdi mdi-github-circle"></i></a> -->
                </p>
            </div>
            <nav class="navbar navbar-dark bg-transparent navbar-expand d-block d-sm-flex text-center justify-content-center">
                <div class="d-flex">
                    <p>© <?php echo date('Y') ?> <span>Copyright</span> <strong class="px-1 sitename">Dinkopumdag Kota Surabaya</strong> <span>All Rights Reserved</span></p>

                </div>
                
            </nav>
        </div>
    </footer>
    
    <script src="<?php echo url("assets/src/vendors/jquery/dist/jquery.min.js")?>"></script>
    <script src="<?php echo url("assets/src/vendors/popper.js/dist/umd/popper.min.js")?>"></script>
    <script src="<?php echo url("assets/src/vendors/bootstrap/dist/js/bootstrap.min.js")?>"></script>
    <script src="<?php echo url("assets/src/js/miri-ui-kit.js")?>"></script>
</body>

</html>