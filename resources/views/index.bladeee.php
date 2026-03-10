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
       <nav class="navbar navbar-expand-lg navbar-dark bg-transparent fixed-on-scroll">
            <div class="container">
                <a class="navbar-brand" href="index.html"><img src="assets/images/logo.svg" alt="logo"></a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#miriUiKitNavbar"
                    aria-controls="navbarSupportedContent2" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="mdi mdi-menu"></span>
                </button>
            
                <div class="collapse navbar-collapse" id="miriUiKitNavbar">
                    <div class="navbar-nav ml-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="http://bootstrapdash.com/demo/miri-ui-kit-free/documentation/documentation.html" target="_blank">Docs</span></a>
                        </li>
            
                        <li class="nav-item">
                            <a class="nav-link" href="index.html">UI Kits</a>
                        </li>

                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                                Example Pages
                            </a>
                            <div class="dropdown-menu dropdown-menu-right ">
                                <a href="landing.html" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-shape-outline"></i>Landing Page</a>
                                <a href="login.html" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-lock-outline"></i>Login Page</a>
                                <a href="profile.html" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-shield-account-outline"></i>Profile Page</a>
                            </div>
                        </li>
            
                        <li class="nav-item">

                            <a class="nav-link nav-icon icon-fb" href="#"><i class="mdi mdi-facebook-box"></i></a>

                            <a class="nav-link nav-icon icon-twitter" href="#"><i class="mdi mdi-twitter-box"></i></a>
    
                            <a class="nav-link nav-icon icon-insta" href="#"><i class="mdi mdi-instagram"></i></a>
                            
                        </li>
            
                        <form action="https://www.bootstrapdash.com/product/miri-ui-pro/" target="_blank"class="form-inline ml-lg-3">
                            <button class="btn btn-danger">Upgrade to Pro</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
        <div
            class="miri-ui-kit-header-content text-center text-white d-flex flex-column justify-content-center align-items-center">
            <h1 class="display-3 text-white">DINKOPUMDAG X MERCYCORPS</h1>
            <!-- <p class="h3 font-weight-light text-white">A beautiful premium bootstrap 4 developed by bootstrapdash.</p> -->
            <p class="mt-4">
                <button class="btn btn-danger btn-pill mr-2">Register</button>
                <button class="btn btn-success btn-pill">Cek No UMKM</button>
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