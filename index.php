<?php include('header.php'); ?>
<!--==============
         Header end 
         =================-->
<div class="banner-container1">

   <section class="slide">
      <div class="slider-container">
         <ul class="slider-wrapper" id="slider">
            <!-- 2027 New Year slide -->
            <li class="slide-current">
               <picture style="display: contents;">
                  <source media="(max-width: 767px)" srcset="images/Golden%20New%20Year%20Skyline%202027.webp">
                  <img class="banner-image1" src="images/newyear2027_2480x733.webp" alt="Happy New Year 2027" style="object-fit: cover; background: #3a1a06; filter: none;">
               </picture>
            </li>
            <li>
               <img class="banner-image1" src="images/slide1.jpg" alt="Banner">
               <div class="capa">
                  <div class="captionarea">
                     <h1 class="banner-text text-white">Your Reliable Partner for <font class="text-color">Business & Visa Solutions in Dubai</font>
                     </h1>
                     <!-- <p class="text-black mt-4 text-white">From company formation to visas and compliance, MOSBIZ Corporate Services delivers end-to-end support with precision, transparency, and expert guidance—so you can grow with confidence.</p> -->
                     <!-- <a href="qprobe.php">Read More</a> -->
                  </div>
               </div>
            </li>
            <li>
               <img class="banner-image2" src="images/slide2.jpg" alt="Banner">
               <div class="capa">
                  <div class="captionarea contentright">
                     <h2 class="banner-text text-white">Seamless UAE Visa & Corporate Services, <br><font class="text-color"> All in One Place</font>
                     </h2>
                     <!-- <p class="text-black mt-4 text-white">Whether it’s family visas, employment permits, Golden Visa guidance, or business support, MOSBIZ ensures smooth processing and dependable results—handled by experienced professionals.</p> -->
                     <!-- <a href="services.php">Read More</a> -->
                  </div>
               </div>
            </li>
            <li>
               <img class="banner-image3" src="images/slide3.jpg" alt="Banner">
               <div class="capa">
                  <div class="captionarea">
                     <h2 class="banner-text text-white">Simplifying Processes.
                        <font class="text-color"> Empowering Your Success in the UAE
                        </font>
                     </h2>
                     <!-- <p class="text-black mt-4 text-white">At MOSBIZ Corporate Services, we manage the complexities of business setup, documentation, and travel support—delivering personalized solutions that put your goals first.</p> -->
                     <!-- <a href="genebot.php">Read More</a> -->
                  </div>
               </div>
            </li>
            <!--<li class="video" data-type="video" data-video="https://www.jqueryscript.net/dummy/1.mp4" data-muted="true"></li>
				<li class="video" data-type="youtube" data-video="c9g4SK-iYKM" data-muted="true"></li>
				<li class="video" data-type="youtube" data-video="AcixoJTGejA" data-muted="true"></li>
				<li class="video" data-type="youtube" data-video="sciFPlDs9XI" data-muted="true"></li>-->
         </ul>
         <div class="drt-control control-left" id="lft-control">
         </div>
         <div class="drt-control control-right" id="rht-control">></div>
         <ul class="slider-controls" id="slider-controls"></ul>
         <div class="tempo-bar" id="barra"></div>
      </div>
   </section>
</div>




<center>
   <style>
      .slidersay {
         width: 100%;
         height: 70px;
      }

      .slidersay ul {
         display: flex;
         animation: cambio 20s linear infinite;
      }

      .slidersay li {
         padding: 15px 40px;
         list-style: none;
      }

      .slidersay img {
         max-width: 100%;
         /* Ensure images are responsive */
         height: 100%;
      }

      @keyframes cambio {
         0% {
            transform: translateX(100%);
         }

         100% {
            transform: translateX(-100%);
         }
      }

      .owl-carousel .owl-item img {
         width: auto;
      }
   </style>




   <section class="pq-bg-primary-dark pt-2 pb-2">
      <div class="container">
         <div class="row">
            <div class="col-xl-7">
               <h2 class="pq-company-title text-white">Check out our <b>company profile</b></h2>
            </div>
            <div class="col-xl-5 d-xl-flex justify-content-xl-end align-items-center text-left">
               <a class="pq-button pq-button-flat pq-company-button" href="#" target="_blank">
                  <div class="pq-button-block"> <span class="pq-color">Download Now</span> <i class="ion ion-archive"></i> </div>
               </a>
            </div>
         </div>
      </div>
   </section>


</center>


<!--Section about-us start-->
<!--Section about-us start-->
<section class="pq-bg-grey pq-pb-45">
   <div class="container">
      <div class="row align-items-center">
         <div class="col-lg-6">

            <div class="w3-content w3-section" style="max-width:500px">

               <img class="mySlides" src="images/img4.jpg" alt="img" style="width:100%">
               <img class="mySlides" src="images/img1.jpg" alt="img" style="width:100%">

            </div>


            <script>
               var myIndex = 0;
               carousel();

               function carousel() {
                  var i;
                  var x = document.getElementsByClassName("mySlides");
                  for (i = 0; i < x.length; i++) {
                     x[i].style.display = "none";
                  }
                  myIndex++;
                  if (myIndex > x.length) {
                     myIndex = 1
                  }
                  x[myIndex - 1].style.display = "block";
                  setTimeout(carousel, 2000); // Change image every 2 seconds
               }
            </script>

         </div>

         <div class="col-lg-6 align-self-center mt-lg-0 mt-4">
            <div class="pq-section pq-style-1 text-left">
               <span class="pq-section-sub-title"> Mosbiz Corporate Services</span>
               <h1 class="pq-section-title"><b>Your Trusted Corporate Solution Partner in Dubai </b>
               </h1><br>
               <p class="pq-section-description mb-0" align="justify">Mosbiz Corporate Services is a one-stop solution provider dedicated to simplifying your business and personal requirements in the UAE. Based in Dubai, we support entrepreneurs, companies, professionals, and families with end-to-end corporate, visa, and support services—delivered with accuracy, transparency, and efficiency.</p>
               <br>
               <p class="pq-section-description mb-0" align="justify">
                  With a team of experienced consultants and administrative professionals, Mosbiz ensures seamless processing, regulatory compliance, and dependable service quality, allowing you to focus on growth while we handle the complexities.
               </p>
            </div>

            <a class="pq-button pq-button-flat mt-3" href="about-us.php">
               <div class="pq-button-block"> <span class="pq-button-text">Read More</span> </div>
            </a>
         </div>
      </div>
   </div>
</section>
<!--Section about-us End-->
<section class="contact-us pq-bg-primary-dark">
   <div class="container-fluid">
      <div class="row mb-5" style="text-align:center;">
         <div class="col-md-12">
            <h1 class="pq-section-title" style="text-align:center;color:#D4AF37;font-size:45px;"><b>Our Core Strengths</b></h2>
         </div>
      </div>
      <div class="row" style="text-align:center;">
         <div class="col-md-3" style="
               padding: 20px;
               border-right: 1px solid #E8D27A;
            ">
            <h4>
               <font color="#fff" style="font-size:28px;"><b>Expert Guidance</b></font>
            </h4><br>
            <p style="color:#fff;">Our consultants provide clear, up-to-date advice aligned with UAE regulations, ensuring every process is smooth and compliant.</p>
         </div>
         <div class="col-md-3" style="
               padding: 20px;
               border-right: 1px solid #E8D27A;
            ">
            <h4>
               <font color="#fff" style="font-size:28px;"><b>Comprehensive Solutions</b></font>
            </h4><br>
            <p style="color:#fff;">From company formation to visas and support services, we manage everything under one roof.</p>
         </div>
         <div class="col-md-3" style="
            padding: 20px;
            border-right: 1px solid #E8D27A;
         ">
            <h4>
               <font color="#fff" style="font-size:28px;"><b>Strategic Partnerships</b></font>
            </h4><br>
            <p style="color:#fff;">We work closely with government authorities and service partners to ensure faster processing and reliable outcomes.</p>
         </div>
         <div class="col-md-3" style="
          padding: 20px;">
            <h4>
               <font color="#fff" style="font-size:28px;"><b>Client-Centric Approach</b></font>
            </h4><br>
            <p style="color:#fff;">Your success is our priority. We deliver personalized solutions tailored to your specific needs.</p>
         </div>
      </div>
   </div>
</section>



<!--Section about-us start-->
<section class="pq-bg-grey">
   <div class="container">
      <div class="row align-items-center">

         <div class="col-lg-6 align-self-center mt-lg-0 mt-4">
            <div class="pq-section pq-style-2 text-left">
               <h1><b>Why Choose
                        Mosbiz?
                  </b>
               </h1><br>
               <p align="justify">With a client-first approach, strong government liaison experience, and a commitment to accuracy and efficiency, we deliver dependable services that simplify processes and build long-term trust.
               </p>
               <ul class="pq-list-check mt-2">
                  <li><i aria-hidden="true" class="ion ion-checkmark-round"></i><span>
                        <font color="black">Experienced consultants & admin team</font>
                     </span></li>
                  <li><i aria-hidden="true" class="ion ion-checkmark-round"></i><span>
                        <font color="black">Accurate documentation & faster processing</font>
                     </span></li>
                  <li><i aria-hidden="true" class="ion ion-checkmark-round"></i><span>
                        <font color="black">Strong understanding of UAE regulations</font>
                     </span></li>
                  <li><i aria-hidden="true" class="ion ion-checkmark-round"></i><span>
                        <font color="black">Reliable, transparent, and professional service</font>
                     </span></li>
               </ul>
            </div>

         </div>
         <div class="col-lg-6"> <img src="images/img2.jpg" class="img-fluid pe-xl-5 wow fadeInLeft" alt="home"> </div>
      </div>
   </div>
</section>

<section class="contact-us pq-bg-primary-dark">
   <div class="container">
      <div class="row ">
         <div class="col-xl-7 d-flex align-items-center">
            <h4 class="pq-title">
               <font color="#D4AF37" style="font-size:28px;">Mosbiz Corporate Services</font><br>Simplifying Business. <br>Supporting Growth. <br>Delivering Trust..
            </h4>
         </div>
         <div class="col-xl-5 d-flex align-items-center"> <img src="images/img3.jpg" class="img-fluid pe-xl-5 wow fadeInLeft" alt="home"> </div>
      </div>
   </div>
</section>


<!--=================================
         about-us start-->
<section class="about-us pb-0">
   <div class="container">
      <div class="row">
         <div class="col-xl-6 pe-xl-5"> <img src="images/img10.jpg" class="img-fluid wow fadeInLeft" alt="home"> </div>
         <div class="col-xl-6 px-xl-4 mt-4 mt-xl-0 d-flex align-items-center">
            <div class="pq-section pq-style-1 text-left">
                <h1 class="pq-section-title"><b>Service Excellence, Built on Trust and Expertise  </b>
               </h1><br>
                <p class="mt-10 pq-section-description" align="justify">Mosbiz Corporate Services focuses on delivering reliable support that simplifies complex processes in the UAE. Every service is handled with careful attention to detail, ensuring accuracy, compliance, and  smooth execution from start to finish.
                Our team believes in a practical, client-focused approach. 
                </p>
                <p class="mt-2 pq-section-description" align="justify">
                Through consistent service standards and professional integrity, Mosbiz aims to create lasting value for businesses, professionals, and families. Our role is to support progress, reduce complexity, and offer dependable assistance at every stage of your journey in the UAE.
                </p>
                <p class="mt-2 pq-section-description" align="justify">
                Whether supporting businesses, professionals, or families, Mosbiz promises consistent service quality, expert guidance, and timely execution. Our goal is to simplify complex processes, build lasting trust, and provide solutions that allow you to move forward with confidence.
               </p>
            </div>
            

         </div>
      </div>
      </div>
      </section>
      <section class="about-us">
   <div class="container">
      <div class="row">



         <div class="col-md-6 col-lg-4 col-xl-3 d-flex align-items-center">
            <div class="pq-fancy-box pq-style-1 text-left">

               <h2 class="pq-section-title"><B>“Simplified Corporate <span class="text-color">Solutions.” </B></span></h2>

            </div>
         </div>

         <div class="col-md-6 col-lg-4 col-xl-3  pq-lg-border-right">
            <div class="pq-fancy-box pq-style-1 text-center">
               <div class="pq-fancy-box-icon"><i class="ion-eye"></i></div>
               <div class="pq-fancy-box-info">
                  <h4 class="pq-fancy-box-title"><b>OUR VISION</b></h4>
                  <p class="pq-fancybox-description" align="justify"> To become a reliable and preferred corporate services partner in the UAE, supporting businesses and individuals through simplified processes and dependable solutions.

                  </p>

               </div>
            </div>
         </div>
         <div class="col-md-6 col-lg-4 col-xl-3 pq-lg-border-right">
            <div class="pq-fancy-box pq-style-1 text-center">
               <div class="pq-fancy-box-icon"><i class="ion ion-arrow-graph-up-right"></i></div>
               <div class="pq-fancy-box-info">
                  <h4 class="pq-fancy-box-title"><b>OUR MISSION</b></h4>
                  <p class="pq-fancybox-description" align="justify">To provide efficient, compliant, and transparent corporate, visa, and support services, guided by expertise, accuracy, and a strong commitment to client satisfaction.</p>

               </div>
            </div>
         </div>
         <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="pq-fancy-box pq-style-1 text-center">
               <div class="pq-fancy-box-icon"><i class="ion ion-trophy"></i></div>
               <div class="pq-fancy-box-info">
                  <h4 class="pq-fancy-box-title"><b>OUR GOALS </b></h4>
                  <p class="pq-fancybox-description" align="justify">Our goal is to simplify corporate and visa processes while maintaining the highest standards of accuracy and regulatory compliance. </p>

               </div>
            </div>
         </div>


      </div>
   </div>
</section>
<!--=================================
         all services end-->


</main>
<!-- =========================
     Footer start
     ============================== -->

<!-- =========================
     Footer start
     ============================== -->

<?php include('footer.php'); ?>