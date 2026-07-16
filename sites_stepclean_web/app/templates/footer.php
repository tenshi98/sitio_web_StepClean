
        <!-- ======= Footer ======= -->
        <footer id="footer">

            <div class="footer-top">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-4 col-md-6 footer-contact">
                            <h3><?php echo $data['SiteData']['Titulo']; ?></h3>
                            <p>
                                <?php
                                if(isset($data['SiteData']['Direccion1'])&&$data['SiteData']['Direccion1']!=''){
                                    echo '<i class="fa fa-map-marker-alt me-3"></i> '.$data['SiteData']['Direccion1'];
                                }
                                if(isset($data['SiteData']['Direccion2'])&&$data['SiteData']['Direccion2']!=''){
                                    echo '<br><i class="fa fa-map-marker-alt me-3"></i> '.$data['SiteData']['Direccion2'];
                                }
                                if(isset($data['SiteData']['FonoCall1'])&&$data['SiteData']['FonoCall1']!=''){
                                    echo '<br><i class="fa fa-phone-alt me-3"></i> <strong>Fono 1:</strong> <a href="tel:'.$data['SiteData']['FonoCall1'].'" class="mb-2">'.$data['SiteData']['FonoPrint1'].'</a>';
                                }
                                if(isset($data['SiteData']['FonoCall2'])&&$data['SiteData']['FonoCall2']!=''){
                                    echo '<br><i class="fa fa-phone-alt me-3"></i> <strong>Fono 2:</strong> <a href="tel:'.$data['SiteData']['FonoCall2'].'" class="mb-2">'.$data['SiteData']['FonoPrint2'].'</a>';
                                }
                                if(isset($data['SiteData']['Email'])&&$data['SiteData']['Email']!=''){
                                    echo '<br><i class="fa fa-envelope me-3"></i> <strong>Email:</strong> <a href="mailto:'.$data['SiteData']['Email'].'" class="mb-2">'.$data['SiteData']['Email'].'</a>';
                                }
                                ?>
                            </p>
                        </div>

                        <?php if(isset($data['SiteData']['Col1_Title'])&&$data['SiteData']['Col1_Title']!=''){ ?>
                            <div class="col-lg-4 col-md-6 footer-links">
                                <h4><?php echo $data['SiteData']['Col1_Title']; ?></h4>
                                <ul>
                                    <?php if(isset($data['SiteData']['Col1_Link1_Link'])&&$data['SiteData']['Col1_Link1_Link']!=''){ ?><li><a href="<?php echo $data['SiteData']['Col1_Link1_Link']; ?>" target="_blank" rel="noopener noreferrer"><i class="bx bx-chevron-right"></i> <?php echo $data['SiteData']['Col1_Link1_Title']; ?></a></li><?php } ?>
                                    <?php if(isset($data['SiteData']['Col1_Link2_Link'])&&$data['SiteData']['Col1_Link2_Link']!=''){ ?><li><a href="<?php echo $data['SiteData']['Col1_Link2_Link']; ?>" target="_blank" rel="noopener noreferrer"><i class="bx bx-chevron-right"></i> <?php echo $data['SiteData']['Col1_Link2_Title']; ?></a></li><?php } ?>
                                    <?php if(isset($data['SiteData']['Col1_Link3_Link'])&&$data['SiteData']['Col1_Link3_Link']!=''){ ?><li><a href="<?php echo $data['SiteData']['Col1_Link3_Link']; ?>" target="_blank" rel="noopener noreferrer"><i class="bx bx-chevron-right"></i> <?php echo $data['SiteData']['Col1_Link3_Title']; ?></a></li><?php } ?>
                                    <?php if(isset($data['SiteData']['Col1_Link4_Link'])&&$data['SiteData']['Col1_Link4_Link']!=''){ ?><li><a href="<?php echo $data['SiteData']['Col1_Link4_Link']; ?>" target="_blank" rel="noopener noreferrer"><i class="bx bx-chevron-right"></i> <?php echo $data['SiteData']['Col1_Link4_Title']; ?></a></li><?php } ?>
                                    <?php if(isset($data['SiteData']['Col1_Link5_Link'])&&$data['SiteData']['Col1_Link5_Link']!=''){ ?><li><a href="<?php echo $data['SiteData']['Col1_Link5_Link']; ?>" target="_blank" rel="noopener noreferrer"><i class="bx bx-chevron-right"></i> <?php echo $data['SiteData']['Col1_Link5_Title']; ?></a></li><?php } ?>
                                    <?php if(isset($data['SiteData']['Col1_Link6_Link'])&&$data['SiteData']['Col1_Link6_Link']!=''){ ?><li><a href="<?php echo $data['SiteData']['Col1_Link6_Link']; ?>" target="_blank" rel="noopener noreferrer"><i class="bx bx-chevron-right"></i> <?php echo $data['SiteData']['Col1_Link6_Title']; ?></a></li><?php } ?>
                                </ul>
                            </div>
                        <?php } ?>
                        <?php if(isset($data['SiteData']['Col1_Title'])&&$data['SiteData']['Col1_Title']!=''){ ?>
                            <div class="col-lg-4 col-md-6 footer-links">
                                <h4><?php echo $data['SiteData']['Col2_Title']; ?></h4>
                                <ul>
                                    <?php if(isset($data['SiteData']['Col2_Link1_Link'])&&$data['SiteData']['Col2_Link1_Link']!=''){ ?><li><a href="<?php echo $data['SiteData']['Col2_Link1_Link']; ?>" target="_blank" rel="noopener noreferrer"><i class="bx bx-chevron-right"></i> <?php echo $data['SiteData']['Col2_Link1_Title']; ?></a></li><?php } ?>
                                    <?php if(isset($data['SiteData']['Col2_Link2_Link'])&&$data['SiteData']['Col2_Link2_Link']!=''){ ?><li><a href="<?php echo $data['SiteData']['Col2_Link2_Link']; ?>" target="_blank" rel="noopener noreferrer"><i class="bx bx-chevron-right"></i> <?php echo $data['SiteData']['Col2_Link2_Title']; ?></a></li><?php } ?>
                                    <?php if(isset($data['SiteData']['Col2_Link3_Link'])&&$data['SiteData']['Col2_Link3_Link']!=''){ ?><li><a href="<?php echo $data['SiteData']['Col2_Link3_Link']; ?>" target="_blank" rel="noopener noreferrer"><i class="bx bx-chevron-right"></i> <?php echo $data['SiteData']['Col2_Link3_Title']; ?></a></li><?php } ?>
                                    <?php if(isset($data['SiteData']['Col2_Link4_Link'])&&$data['SiteData']['Col2_Link4_Link']!=''){ ?><li><a href="<?php echo $data['SiteData']['Col2_Link4_Link']; ?>" target="_blank" rel="noopener noreferrer"><i class="bx bx-chevron-right"></i> <?php echo $data['SiteData']['Col2_Link4_Title']; ?></a></li><?php } ?>
                                    <?php if(isset($data['SiteData']['Col2_Link5_Link'])&&$data['SiteData']['Col2_Link5_Link']!=''){ ?><li><a href="<?php echo $data['SiteData']['Col2_Link5_Link']; ?>" target="_blank" rel="noopener noreferrer"><i class="bx bx-chevron-right"></i> <?php echo $data['SiteData']['Col2_Link5_Title']; ?></a></li><?php } ?>
                                    <?php if(isset($data['SiteData']['Col2_Link6_Link'])&&$data['SiteData']['Col2_Link6_Link']!=''){ ?><li><a href="<?php echo $data['SiteData']['Col2_Link6_Link']; ?>" target="_blank" rel="noopener noreferrer"><i class="bx bx-chevron-right"></i> <?php echo $data['SiteData']['Col2_Link6_Title']; ?></a></li><?php } ?>
                                </ul>
                            </div>
                        <?php } ?>

                    </div>
                </div>
            </div>

            <div class="container d-md-flex py-4">

                <div class="me-md-auto text-center text-md-start">
                    <div class="copyright">&copy; Copyright <strong><span><?php echo $data['SiteData']['Titulo']; ?></span></strong>. Todos los derechos reservados.</div>
                    <div class="credits">Creado por <a href="https://www.digitalcreations.cl/">DigitalCreations</a></div>
                </div>

                <div class="social-links text-center text-md-right pt-3 pt-md-0">
                    <?php if(isset($data['SiteData']['LinkTwitter'])&&$data['SiteData']['LinkTwitter']!=''){ ?>     <a class="twitter"   href="<?php echo $data['SiteData']['LinkTwitter']; ?>"   target="_blank"><i class="bx bxl-twitter"></i></a><?php } ?>
                    <?php if(isset($data['SiteData']['LinkFacebook'])&&$data['SiteData']['LinkFacebook']!=''){ ?>   <a class="facebook"  href="<?php echo $data['SiteData']['LinkFacebook']; ?>"  target="_blank"><i class="bx bxl-facebook"></i></a><?php } ?>
                    <?php if(isset($data['SiteData']['LinkLinkedin'])&&$data['SiteData']['LinkLinkedin']!=''){ ?>   <a class="linkedin"  href="<?php echo $data['SiteData']['LinkLinkedin']; ?>"  target="_blank"><i class="bx bxl-linkedin"></i></a><?php } ?>
                    <?php if(isset($data['SiteData']['LinkInstagram'])&&$data['SiteData']['LinkInstagram']!=''){ ?> <a class="instagram" href="<?php echo $data['SiteData']['LinkInstagram']; ?>" target="_blank"><i class="bx bxl-instagram"></i></a><?php } ?>
                    <?php if(isset($data['SiteData']['LinkYoutube'])&&$data['SiteData']['LinkYoutube']!=''){ ?>     <a class="youtube"   href="<?php echo $data['SiteData']['LinkYoutube']; ?>"   target="_blank"><i class="bx bxl-youtube"></i></a><?php } ?>
                </div>
            </div>
        </footer><!-- End Footer -->

        <div id="preloader"></div>
        <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

        <!-- Vendor JS Files -->
        <script src="<?php echo $BASE.'/assets/vendor/purecounter/purecounter_vanilla.js'; ?>"></script>
        <script src="<?php echo $BASE.'/assets/vendor/bootstrap/js/bootstrap.bundle.min.js'; ?>"></script>
        <script src="<?php echo $BASE.'/assets/vendor/glightbox/js/glightbox.min.js'; ?>"></script>
        <script src="<?php echo $BASE.'/assets/vendor/swiper/swiper-bundle.min.js'; ?>"></script>
        <script src="<?php echo $BASE.'/assets/vendor/php-email-form/validate.js'; ?>"></script>

        <!-- Template Main JS File -->
        <script src="<?php echo $BASE.'/assets/js/main.js'; ?>"></script>

    </body>

</html>


