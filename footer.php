 <footer id="pq-footer">
      <div class="pq-footer-style-1">
         <div class="pq-subscribe align-items-center">
            <div class="container">
               <div class="row align-items-center">
                  <div class="col-lg-12">
                     <div class="pq-subscribe-bg">
                        <div class="row align-items-center">
                           <div class="col-lg-5">
                              <div class="pq-subscribe-block"> <img src="images/Subscribe.png" class="pq-subscribe-img img-fluid" alt="img">
                                 <div class="pq-subscribe-details">
                                    <h5>Latest Updates Subscribe To Our Newsletter</h5>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-7 align-self-center">
                              <div class="pq-subscribe-from">
                                 <form id="form" class="form">
                                    <div class="form-fields">
                                       <input class="w-100 pq-bg-transparent" type="email" name="EMAIL" placeholder="Enter Your Email" required="">
                                       <input class="" type="submit" value="Sign up">
                                    </div>
                                 </form>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="pq-footer-top">
            <div class="container">
               <div class="row">
                  <div class="col-xl-3 col-md-6">
                     <div class="pq-footer-block d-flex align-items-center">
                        <img src="images/logo.png" class="pq-footer-logo img-fluid" alt="logo">


                     </div>
                  </div>

                  <div class="col-xl-3  col-md-6">
                     <div class="pq-footer-block">
                        <div class="menu-useful-links-container">
                           <ul id="menu-useful-links" class="menu">
                              <li><a href="index.php">Home</a></li>
                              <li><a href="services.php">Services</a></li>
                              <li><a href="contact.php">Contact Us</a></li>
                              <li><a href="about.php">About Us</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  
                  <div class="col-xl-3  col-md-6">
                     <div class="pq-footer-block">
                        <div class="menu-useful-links-container">
                           <ul id="menu-useful-links" class="menu">
                              <li><a href="business-setup.php">Business Setup</a></li>
                              <li><a href="visa-services.php">Visa Services</a></li>
                              <li><a href="attestation-translation.php">Attestation</a></li>
                              <li><a href="tour-packages.php">Tour Packages</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>

                  <div class="col-xl-3  col-md-6">
                     <div class="pq-footer-block">
                        <div class="row">
                           <div class="col-sm-12">
                              <ul class="pq-contact">

                                 <li> <a href="mailto:info@mosbizuae.com"><i class="fas fa-envelope"></i><span>info@mosbizuae.com</span></a> </li>
                                 <li> <i class="fas fa-location"></i><span>Burjuman Business Center, Dubai, UAE</span> </li>
                              </ul>
                           </div>
                        </div>

                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="pq-copyright-footer">
            <div class="container">
               <div class="row">
                  <div class="col-md-12 text-center "> <span class="pq-copyright"> © All Rights Reserved | Developed by <a href="https://www.mostech.ae" style="color:#D4AF37;">Mostech Business Solutions</a>
                     </span> </div>
               </div>
            </div>
         </div>
      </div>
   </footer>
   <!--Footer End-->

   <!--Back To Top start-->
   <div id="back-to-top">
      <a class="topbtn" id="top" href="#top"> <i class="ion-ios-arrow-up"></i> </a>
   </div>
   <!--Back To Top End-->
   <!--jquery js-->
   <script src="js/jquery.min.js"></script>
   <!--bootstrap js-->
   <script src="js/bootstrap.min.js"></script>
   <!--owl-carousal-->
   <script src="js/owl.carousel.min.js"></script>
   <!--progress-bar js-->
   <script src="js/progressbar.js"></script>
   <!--isotope js-->
   <script src="js/isotope.pkgd.min.js"></script>
   <!--countTo js-->
   <script src="js/jquery.countTo.min.js"></script>
   <!--Maginfic-Popup js-->
   <script src="js/jquery.magnific-popup.min.js"></script>
   <!-- Animation JS -->
   <script src="js/wow.min.js"></script>
   <!-- Rev-Slider -->
   <script src="rev/js/rbtools.min.js"></script>
   <script src="rev/js/rs6.min.js"></script>
   <script src="js/rev-custom.js"></script>
   <!--custom js-->
   <script src="js/custom.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick.js"></script>
   <script type="text/javascript" src="js/qcslider.jquery.js"></script>
   <script type="text/javascript">
      $(document).ready(function($) {
         $("#slider").QCslider({
            duration: 7000
         });
      });
   </script>


   <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
   </script>
   <script>
      $('.clients-carousel').owlCarousel({
         autoplay: true,
         loop: true,
         margin: 15,
         dots: false,
         slideTransition: 'linear',
         autoplayTimeout: 4000,
         autoplayHoverPause: false,
         autoplaySpeed: 4000,
         responsive: {
            0: {
               items: 2
            },
            500: {
               items: 3
            },
            600: {
               items: 4
            },
            800: {
               items: 4
            },
            1200: {
               items: 4
            }

         }
      });
   </script>
   <script>
      const slider = document.querySelector('.slider');
      const slides = document.querySelector('.slides');
      const slideCount = document.querySelectorAll('.slide').length;
      let slideWidth = slider.clientWidth;
      let currentIndex = 0;

      function goToSlide(index) {
         slides.style.transform = `translateX(-${index * slideWidth}px)`;
         currentIndex = index;
      }

      setInterval(() => {
         currentIndex = (currentIndex + 1) % slideCount;
         goToSlide(currentIndex);
      }, 3000);
   </script>
   <script>
      jQuery(window).on('load', function(e) {
         jQuery(".pq-applyform .form-btn").click(function() {
            var first_name = jQuery('#first-name').val();
            var doctor_name = jQuery('#doctor-name').val();
            var disease_name = jQuery('#disease-name').val();
            var email = jQuery('#e-mail').val();

            var result;

            jQuery('.pq-applyform .pq-message').remove();
            jQuery('.pq-applyform .pq-thank-you-message').remove();

            if (first_name == '' || first_name == undefined) {
               jQuery("<span class='pq-name-error-message pq-message'>Please fill the field</span>").insertAfter('.pq-applyform .name-field');
               result = false;
            } else {
               jQuery('.pq-name-error-message').remove();
               result = true;
            }

            if (email == '' || email == undefined) {
               jQuery("<span class='pq-email-error-message pq-message'>Please fill the field</span>").insertAfter('.pq-applyform .e-mail-field');
               result = false;
            } else {
               jQuery('.pq-email-error-message').remove();
               result = true;
            }

            if (doctor_name == '' || doctor_name == undefined) {
               jQuery("<span class='pq-doctor-name-error-message pq-message'>Please fill the field</span>").insertAfter('.pq-applyform .doctor-name-field');
               result = false;
            } else {
               jQuery('.pq-doctor-name-error-message').remove();
               result = true;
            }

            if (disease_name == '' || disease_name == undefined) {
               jQuery("<span class='pq-disease-name-error-message pq-message'>Please fill the field</span>").insertAfter('.pq-applyform #disease-name');
               result = false;
            } else {
               jQuery('.pq-disease-name-error-message').remove();
               result = true;
            }

            if (result == true) {
               var email = jQuery("#email").text();
               event.preventDefault();
               jQuery.ajax({
                  type: "POST",
                  url: "mail.php",
                  data: {
                     'email': email
                  },
                  success: function() {
                     jQuery("<span class='pq-thank-you-message pq-text-white ms-5'> Thank You For Filling The form</span>").insertAfter('.pq-applyform .pq-button');
                  }
               });
            }
         });
      });
   </script>

   <script>
      // JavaScript for sliding the images
      let currentIndex = 0;
      const images = document.querySelectorAll('.banner-image');
      const totalImages = images.length;

      setInterval(() => {
         images[currentIndex].style.transform = 'translateX(-100%)';
         currentIndex = (currentIndex + 1) % totalImages;
         images[currentIndex].style.transform = 'translateX(0)';
      }, 3000); // Change image every 3 seconds
   </script>


</body>

</html>