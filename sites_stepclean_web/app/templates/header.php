<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <title><?php echo $data['SiteData']['Titulo']; ?></title>
        <meta name="description" content="<?php echo $data['SiteData']['Descripcion'] ?? ''; ?>">
        <meta name="author"      content="<?php echo $data['SiteData']['Autor'] ?? ''; ?>">
        <meta name="keywords"    content="<?php echo $data['SiteData']['Keywords'] ?? ''; ?>">

        <!-- Favicons -->
        <link rel="icon"             type="image/png"                    href="<?php echo $BASE.'/assets/img/favicon/mifavicon.png'; ?>">
        <link rel="shortcut icon"    type="image/x-icon"                 href="<?php echo $BASE.'/assets/img/favicon/mifavicon.png'; ?>">
        <link rel="apple-touch-icon" type="image/x-icon"                 href="<?php echo $BASE.'/assets/img/favicon/mifavicon-57x57.png'; ?>">
        <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72"   href="<?php echo $BASE.'/assets/img/favicon/mifavicon-72x72.png'; ?>">
        <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="<?php echo $BASE.'/assets/img/favicon/mifavicon-114x114.png'; ?>">
        <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="<?php echo $BASE.'/assets/img/favicon/mifavicon-144x144.png'; ?>">

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i">

        <!-- Vendor CSS Files -->
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE.'/assets/vendor/fontawesome-free/css/all.min.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE.'/assets/vendor/animate.css/animate.min.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE.'/assets/vendor/bootstrap/css/bootstrap.min.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE.'/assets/vendor/bootstrap-icons/bootstrap-icons.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE.'/assets/vendor/boxicons/css/boxicons.min.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE.'/assets/vendor/glightbox/css/glightbox.min.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE.'/assets/vendor/remixicon/remixicon.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE.'/assets/vendor/swiper/swiper-bundle.min.css'; ?>">

        <!-- Template Main CSS File -->
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE.'/assets/css/style.css'; ?>">

        <!-- Facebook Meta Tags -->
        <meta property="og:url"         content="<?php echo $data['SiteData']['URL'] ?? ''; ?>">
        <meta property="og:type"        content="website">
        <meta property="og:title"       content="<?php echo $data['SiteData']['Titulo'] ?? ''; ?>">
        <meta property="og:description" content="<?php echo $data['SiteData']['Descripcion'] ?? ''; ?>">
        <meta property="og:image"       content="<?php echo $data['SiteData']['Preview'] ?? ''; ?>">

        <!-- Twitter Meta Tags -->
        <meta name="twitter:card"        content="summary_large_image">
        <meta property="twitter:domain"  content="<?php echo $data['SiteData']['Domain'] ?? ''; ?>">
        <meta property="twitter:url"     content="<?php echo $data['SiteData']['URL'] ?? ''; ?>">
        <meta name="twitter:title"       content="<?php echo $data['SiteData']['Titulo'] ?? ''; ?>">
        <meta name="twitter:description" content="<?php echo $data['SiteData']['Descripcion'] ?? ''; ?>">
        <meta name="twitter:image"       content="<?php echo $data['SiteData']['Preview'] ?? ''; ?>">

    </head>

    <body>

        <!-- ======= Top Bar ======= -->
        <div id="topbar" class="d-flex align-items-center fixed-top">
            <div class="container d-flex justify-content-between">
                <div class="contact-info d-flex align-items-center">
                    <?php
                    if(isset($data['SiteData']['Email'])&&$data['SiteData']['Email']!=''){
                        echo '<i class="bi bi-envelope"></i> <a href="mailto:'.$data['SiteData']['Email'].'">'.$data['SiteData']['Email'].'</a>';
                    }
                    if(isset($data['SiteData']['FonoCall1'])&&$data['SiteData']['FonoCall1']!=''){
                        echo '<i class="bi bi-phone"></i> <a href="tel:'.$data['SiteData']['FonoCall1'].'">'.$data['SiteData']['FonoPrint1'].'</a>';
                    }
                    ?>
                </div>
                <div class="d-none d-lg-flex social-links align-items-center">
                    <?php
                    if(isset($data['SiteData']['LinkTwitter'])&&$data['SiteData']['LinkTwitter']!=''){     echo '<a class="twitter"   href="'.$data['SiteData']['LinkTwitter'].'"   target="_blank" rel="noopener noreferrer"><i class="bi bi-twitter"></i></a>';}
                    if(isset($data['SiteData']['LinkFacebook'])&&$data['SiteData']['LinkFacebook']!=''){   echo '<a class="facebook"  href="'.$data['SiteData']['LinkFacebook'].'"  target="_blank" rel="noopener noreferrer"><i class="bi bi-facebook"></i></a>';}
                    if(isset($data['SiteData']['LinkLinkedin'])&&$data['SiteData']['LinkLinkedin']!=''){   echo '<a class="linkedin"  href="'.$data['SiteData']['LinkLinkedin'].'"  target="_blank" rel="noopener noreferrer"><i class="bi bi-linkedin"></i></a>';}
                    if(isset($data['SiteData']['LinkInstagram'])&&$data['SiteData']['LinkInstagram']!=''){ echo '<a class="instagram" href="'.$data['SiteData']['LinkInstagram'].'" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram"></i></a>';}
                    if(isset($data['SiteData']['LinkYoutube'])&&$data['SiteData']['LinkYoutube']!=''){     echo '<a class="youtube"   href="'.$data['SiteData']['LinkYoutube'].'"   target="_blank" rel="noopener noreferrer"><i class="bi bi-youtube"></i></a>';}
                    ?>
                </div>
            </div>
        </div>

        <!-- ======= Header ======= -->
        <header id="header" class="fixed-top">
            <div class="container d-flex align-items-center">

                <a href="<?php echo $BASE.'/index'; ?>" class="logo me-auto"><img src="<?php echo $BASE.'/assets/img/logo.png'; ?>" alt="<?php echo $data['SiteData']['Titulo'] ?? ''; ?>" class="img-fluid"></a>

                <nav id="navbar" class="navbar order-last order-lg-0">
                    <ul>
                        <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
                        <li><a class="nav-link scrollto"        href="#elegirnos">¿Por qué elegirnos?</a></li>
                        <li><a class="nav-link scrollto"        href="#servicios">Servicios</a></li>
                        <li><a class="nav-link scrollto"        href="#acerca">Sobre Nosotros</a></li>
                        <li><a class="nav-link scrollto"        href="#testimonios">Testimonios</a></li>
                        <li><a class="nav-link scrollto"        href="#faq">FAQ</a></li>
                        <li><a class="nav-link scrollto"        href="#contacto">Contacto</a></li>
                    </ul>
                    <i class="bi bi-list mobile-nav-toggle"></i>
                </nav><!-- .navbar -->

                <a href="#appointment" class="appointment-btn scrollto"><span class="d-none d-md-inline">Agenda</span> tu Retiro</a>

            </div>
        </header><!-- End Header -->
