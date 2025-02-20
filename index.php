<!doctype html>
<html lang="en">

<head>
    <title>Atyab Al Hind</title>
    <?php require('required/header.php') ?>
</head>

<body>

    <!-- ===============  Preloder start =============== -->
    <!-- <div class="preloader">
        <div class="loader">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div> -->
    <!-- ===============  Preloder end =============== -->

    <?php require('required/sidebar.php') ?>

    <!-- ===============  Hero area start=============== -->
    <div class="hero-area hero-style-three">
        <img src="assets/images/banner/banner-plane.svg" class="img-fluid banner-plane">
        <div class="hero-main-wrapper position-relative">
            <div class="swiper hero-slider-three ">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="slider-bg-1">
                            <div class="container">
                                <div class="row d-flex justify-content-center align-items-center">
                                    <div class="col-lg-8">
                                        <div class="hero3-content">
                                            <span class="title-top">Wellcome To TuorX Pro</span>
                                            <h1>Journey to Explore World</h1>
                                            <p>Nulla facilisi. Maecenas ac tellus ut ligula interdum convallis. Nullam dapibus on erat in dolor posuere, none hendrerit lectus ornare. Suspendisse sit amet turpina sagittis, ultrices dui et, aliquam urna.</p>
                                            <a href="#" class="button-fill-primary banner3-btn">Book Your Travel</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="slider-bg-3">
                            <div class="container">
                                <div class="row d-flex justify-content-center align-items-center">
                                    <div class="col-lg-8">
                                        <div class="hero3-content">
                                            <span class="title-top">Wellcome To TuorX Pro</span>
                                            <h1>Enjoy Your New Adventure</h1>
                                            <p>Nulla facilisi. Maecenas ac tellus ut ligula interdum convallis. Nullam dapibus on erat in dolor posuere, none hendrerit lectus ornare. Suspendisse sit amet turpina sagittis, ultrices dui et, aliquam urna.</p>
                                            <a href="#" class="button-fill-primary banner3-btn">Book Your Travel</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="slider-arrows text-center d-lg-flex flex-column d-none gap-5">
                <div class="hero-prev3" tabindex="0" role="button" aria-label="Previous slide"><i class="fa-solid fa-arrow-right"></i> </div>
                <div class="hero-next3" tabindex="0" role="button" aria-label="Next slide"><i class="fa-solid fa-arrow-left"></i></div>
            </div>
        </div>
    </div>
    <!-- ===============  Hero area end=============== -->

    <!-- ===============  Search-bar section start============== -->
    <div class="searchbar-section">
        <div class="container">
            <div class="multi-main-searchber">
                <div class="row g-4">
                    <div class="col-lg-10">
                        <div class="row gx-0 gy-4">
                            <div class="col-lg-3 col-md-6">
                                <div class="search-box-single destination-box">
                                    <div class="searchbox-icon">
                                        <i class="bi bi-geo-alt"></i>
                                    </div>

                                    <div class="searchbox-input">
                                        <label for="deatination_drop">Destination</label>
                                        <select data-placeholder="Where Are You Going?" id="deatination_drop">
                                            <option value="">Where Are You Going?</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="search-box-single type-box">
                                    <div class="searchbox-icon">
                                        <i class="bi bi-text-paragraph"></i>
                                    </div>

                                    <div class="searchbox-input">
                                        <label for="activity-dropdown">Travel Type</label>
                                        <select class="defult-select-drowpown" data-placeholder="All Activity"
                                            id="activity-dropdown">
                                            <option value="">All Activity</option>
                                        </select>


                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="search-box-single type-box">
                                    <div class="searchbox-icon">
                                        <i class="bi bi-person-plus"></i>
                                    </div>

                                    <div class="searchbox-input">
                                        <label for="person-dropdown">Person</label>
                                        <select class="defult-select-drowpown" id="person-dropdown">
                                            <option selected value="">Select people</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="search-box-single date-box">
                                    <div class="searchbox-icon">
                                        <i class="fa-solid fa-calendar-days"></i>
                                    </div>
                                    <div class="searchbox-input ">
                                        <label for="datepicker">Date</label>
                                        <input placeholder="Select your date" type="text" name="checkIn" id="datepicker"
                                            value="" class="calendar">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="main-form-submit">
                            <button type="submit">Find Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ===============  Search-bar section end=============== -->

    <!-- ===============  Package area start =============== -->
    <div class="package-area package-style-two pt-110 chain">
        <div class="container">
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-lg-8 col-sm-10">
                    <div class="section-head-alpha">
                        <h2>Best Selling Tours</h2>
                        <p>Duis rutrum nisl urna. Maecenas vel libero faucibus nisi venenatis hendrerit a id lectus. Suspendissendt
                            blandit interdum. Sed pellentesque at nunc eget consectetur.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-10">
                    <div class="package-btn text-lg-end">
                        <a href="package.php" class="button-fill-primary all-package-btn">View All Tour</a>
                    </div>
                </div>
            </div>

            <div class="row d-flex justify-content-center g-4">
                <div class="col-lg-4 col-md-6 col-sm-10  fadeffect">
                    <div class="package-card-beta">
                        <div class="package-thumb">
                            <a href="package-details.php"><img src="assets/images/package/best-s1.png" alt=""></a>
                            <p class="card-lavel">
                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                            </p>
                        </div>
                        <div class="package-card-body">
                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                    Pellentesque habitant morbi.</a></h3>
                            <div class="p-card-bottom">
                                <div class="book-btn">
                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                </div>

                                <div class="p-card-info">
                                    <span>From</span>
                                    <h6>$79.00 <span>Per Person</span></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10  fadeffect">
                    <div class="package-card-beta">
                        <div class="package-thumb">
                            <a href="package-details.php"><img src="assets/images/package/best-s2.png" alt=""></a>
                            <p class="card-lavel">
                                <i class="bi bi-clock"></i> <span>5 Day & 6 night</span>
                            </p>
                        </div>
                        <div class="package-card-body">
                            <h3 class="p-card-title"><a href="package-details.php">varius condimentum consequat frin
                                    Aenean pretium risus eu.</a></h3>
                            <div class="p-card-bottom">
                                <div class="book-btn">
                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                </div>

                                <div class="p-card-info">
                                    <span>From</span>
                                    <h6>$67.00 <span>Per Person</span></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10 fadeffect">
                    <div class="package-card-beta">
                        <div class="package-thumb">
                            <a href="package-details.php"><img src="assets/images/package/best-s3.png" alt=""></a>
                            <p class="card-lavel">
                                <i class="bi bi-clock"></i> <span>4 Day & 3 night</span>
                            </p>
                        </div>
                        <div class="package-card-body">
                            <h3 class="p-card-title"><a href="package-details.php">Praesent sed elit mi. In risus
                                    nullaam
                                    efficitur non elementum eget.</a></h3>
                            <div class="p-card-bottom">
                                <div class="book-btn">
                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                </div>

                                <div class="p-card-info">
                                    <span>From</span>
                                    <h6>$88.00 <span>Per Person</span></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10 fadeffect">
                    <div class="package-card-beta">
                        <div class="package-thumb">
                            <a href="package-details.php"><img src="assets/images/package/best-s4.png" alt=""></a>
                            <p class="card-lavel">
                                <i class="bi bi-clock"></i> <span>5 Day & 6 night</span>
                            </p>
                        </div>
                        <div class="package-card-body">
                            <h3 class="p-card-title"><a href="package-details.php">Sed ultricies sapien arcu, sed cong
                                    feugiat sapien dignissim id. </a></h3>
                            <div class="p-card-bottom">
                                <div class="book-btn">
                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                </div>

                                <div class="p-card-info">
                                    <span>From</span>
                                    <h6>$91.00 <span>Per Person</span></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10 fadeffect">
                    <div class="package-card-beta">
                        <div class="package-thumb">
                            <a href="package-details.php"><img src="assets/images/package/best-s5.png" alt=""></a>
                            <p class="card-lavel">
                                <i class="bi bi-clock"></i> <span>4 Day & 3 night</span>
                            </p>
                        </div>
                        <div class="package-card-body">
                            <h3 class="p-card-title"><a href="package-details.php">Pellentesque habitant morbi malesua
                                    tristique senectus et netus et.</a></h3>
                            <div class="p-card-bottom">
                                <div class="book-btn">
                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                </div>

                                <div class="p-card-info">
                                    <span>From</span>
                                    <h6>$67.00 <span>Per Person</span></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10 fadeffect">
                    <div class="package-card-beta">
                        <div class="package-thumb">
                            <a href="package-details.php"><img src="assets/images/package/best-s6.png" alt=""></a>
                            <p class="card-lavel">
                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                            </p>
                        </div>
                        <div class="package-card-body">
                            <h3 class="p-card-title"><a href="package-details.php">San Francisco Golden Gate Bridge,
                                    cable cars & fog.</a></h3>
                            <div class="p-card-bottom">
                                <div class="book-btn">
                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                </div>

                                <div class="p-card-info">
                                    <span>From</span>
                                    <h6>$67.00 <span>Per Person</span></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="package-page-btn text-center mt-60">
                <a href="package.php" class="button-fill-round">View All</a>
            </div>
        </div>
    </div>
    <!-- ===============  Package area end =============== -->

    <!-- =============== destination area start=============== -->
    <div class="destination-area destination-style-two pt-110 pb-110">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-sm-10 ">
                    <div class="section-head-alpha text-center mx-auto">
                        <h2>Top Destination</h2>
                        <p>Duis rutrum nisl urna. Maecenas vel libero faucibus nisi venenatis hendrerit a id lectus. Suspendissendt blandit interdum.</p>
                    </div>
                </div>
            </div>
            <div class="row d-flex justify-content-center g-4">
                <div class="col-lg-6 col-md-12 col-sm-10 fadeffect">
                    <div class="destination-item">
                        <div class="destination-img">
                            <img src="assets/images/destination/top-ds1.png" alt="">
                        </div>
                        <div class="destination-overlay">
                            <div class="content">

                                <a href="destination-details.php">
                                    <h5>Grand Switzerland</h5>
                                </a>

                                <a href="destination-details.php">
                                    <h6>45 Place</h6>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-10 fadeffect">
                    <div class="destination-item">
                        <div class="destination-img">
                            <img src="assets/images/destination/top-ds2.png" alt="">
                        </div>
                        <div class="destination-overlay">
                            <div class="content">
                                <a href="destination-details.php">
                                    <h5>Paris</h5>
                                </a>
                                <a href="destination-details.php">
                                    <h6>35 Place</h6>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-10 fadeffect">
                    <div class="destination-item">
                        <div class="destination-img">
                            <img src="assets/images/destination/top-ds3.png" alt="">
                        </div>
                        <div class="destination-overlay">
                            <div class="content">
                                <a href="destination-details.php">
                                    <h5>Augsburg</h5>
                                </a>
                                <a href="destination-details.php">
                                    <h6>15 Place</h6>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-10 fadeffect">
                    <div class="destination-item">
                        <div class="destination-img">
                            <img src="assets/images/destination/top-ds4.png" alt="">
                        </div>
                        <div class="destination-overlay">
                            <div class="content">
                                <a href="destination-details.php">
                                    <h5>Paris</h5>
                                </a>
                                <a href="destination-details.php">
                                    <h6>34 Place</h6>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-10 fadeffect">
                    <div class="destination-item">
                        <div class="destination-img">
                            <img src="assets/images/destination/top-ds5.png" alt="">
                        </div>
                        <div class="destination-overlay">
                            <div class="content">
                                <a href="destination-details.php">
                                    <h5>Wiesbaden</h5>
                                </a>
                                <a href="destination-details.php">
                                    <h6>10 Place</h6>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-10 fadeffect">
                    <div class="destination-item">
                        <div class="destination-img">
                            <img src="assets/images/destination/top-ds6.png" alt="">
                        </div>
                        <div class="destination-overlay">
                            <div class="content">
                                <a href="destination-details.php">
                                    <h5>UK</h5>
                                </a>
                                <a href="destination-details.php">
                                    <h6>67 Place</h6>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- =============== destination area start=============== -->

    <!-- =============== upcominmg-tour area start=============== -->
    <div class="upcoming-tour-area pt-110 pb-110 chain">
        <div class="container">
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-lg-5 d-flex justify-content-lg-start justify-content-center">
                    <div class="section-head-alpha text-lg-start text-center">
                        <h2 class="text-white">Upcoming Best Tours</h2>
                        <p class="text-white">Duis rutrum nisl urna maecenas vel libero faucibus nisi vene natis hendrerit aid lectus suspendissendt.</p>
                    </div>
                </div>
                <div class="col-lg-7 d-flex justify-content-lg-end justify-content-center">
                    <div class="slider-arrows text-center d-lg-flex flex-row justify-content-center d-none gap-5">
                        <div class="testi-prev4" tabindex="0" role="button" aria-label="Previous slide"><i class="bi bi-arrow-left"></i></div>
                        <div class="testi-next4" tabindex="0" role="button" aria-label="Next slide"><i class="bi bi-arrow-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-center justify-content-center fadeffect">
                <div class="col-lg-12">
                    <div class="swiper upcoming-tour">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="package-card-beta">
                                    <div class="package-thumb">
                                        <a href="package-details.php"><img src="assets/images/package/best-s1.png" alt=""></a>
                                        <p class="card-lavel">
                                            <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                        </p>
                                    </div>
                                    <div class="package-card-body">
                                        <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                Pellentesque.</a></h3>
                                        <div class="p-card-bottom">
                                            <div class="book-btn">
                                                <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                            </div>

                                            <div class="p-card-info">
                                                <span>From</span>
                                                <h6>$79.00 <span>Per Person</span></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="package-card-beta">
                                    <div class="package-thumb">
                                        <a href="package-details.php"><img src="assets/images/package/best-s2.png" alt=""></a>
                                        <p class="card-lavel">
                                            <i class="bi bi-clock"></i> <span>5 Day & 6 night</span>
                                        </p>
                                    </div>
                                    <div class="package-card-body">
                                        <h3 class="p-card-title"><a href="package-details.php">varius condimentum consequat frin
                                                Aenean.</a></h3>
                                        <div class="p-card-bottom">
                                            <div class="book-btn">
                                                <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                            </div>

                                            <div class="p-card-info">
                                                <span>From</span>
                                                <h6>$67.00 <span>Per Person</span></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="package-card-beta">
                                    <div class="package-thumb">
                                        <a href="package-details.php"><img src="assets/images/package/best-s3.png" alt=""></a>
                                        <p class="card-lavel">
                                            <i class="bi bi-clock"></i> <span>4 Day & 3 night</span>
                                        </p>
                                    </div>
                                    <div class="package-card-body">
                                        <h3 class="p-card-title"><a href="package-details.php">Praesent sed elit mi. In risus
                                                nullaam ultricies sapien.</a></h3>
                                        <div class="p-card-bottom">
                                            <div class="book-btn">
                                                <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                            </div>

                                            <div class="p-card-info">
                                                <span>From</span>
                                                <h6>$88.00 <span>Per Person</span></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="package-card-beta">
                                    <div class="package-thumb">
                                        <a href="package-details.php"><img src="assets/images/package/best-s4.png" alt=""></a>
                                        <p class="card-lavel">
                                            <i class="bi bi-clock"></i> <span>5 Day & 6 night</span>
                                        </p>
                                    </div>
                                    <div class="package-card-body">
                                        <h3 class="p-card-title"><a href="package-details.php">Sed ultricies sapien arcu, sed cong
                                                feugiat sapien dignissim. </a></h3>
                                        <div class="p-card-bottom">
                                            <div class="book-btn">
                                                <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                            </div>

                                            <div class="p-card-info">
                                                <span>From</span>
                                                <h6>$91.00 <span>Per Person</span></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="package-card-beta">
                                    <div class="package-thumb">
                                        <a href="package-details.php"><img src="assets/images/package/best-s5.png" alt=""></a>
                                        <p class="card-lavel">
                                            <i class="bi bi-clock"></i> <span>4 Day & 3 night</span>
                                        </p>
                                    </div>
                                    <div class="package-card-body">
                                        <h3 class="p-card-title"><a href="package-details.php">Pellentesque habitant morbi malesua
                                                tristique senectus.</a></h3>
                                        <div class="p-card-bottom">
                                            <div class="book-btn">
                                                <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                            </div>

                                            <div class="p-card-info">
                                                <span>From</span>
                                                <h6>$67.00 <span>Per Person</span></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row text-center d-flex justify-content-center">
                <div class="col-md-4">
                    <a href="destination.php" class="button-outlined-primary upcoming-btn mt-50">View All Offer</a>
                </div>
            </div>
        </div>
    </div>
    <!-- =============== upcominmg-tour area end=============== -->

    <!-- =============== Offer package area start=============== -->
    <div class="package-area offer-package-style-one pt-110 pb-110">
        <div class="container">
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-lg-6 col-sm-10">
                    <div class="section-head-alpha">
                        <h2>Last Minute Offers</h2>
                        <p>Duis rutrum nisl urna maecenas vel libero faucibus nisi vene natis hendrerit aid lectus suspendissendt.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-10">
                    <div class="package-btn text-lg-end">
                        <a href="package.php" class="button-fill-primary all-package-btn">View All Tour</a>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="offer-switch-button2">
                    <ul class="nav nav-pills mb-3 justify-content-center gap-sm-4 gap-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-offer1" data-bs-toggle="pill"
                                data-bs-target="#pills-offer-tab1" type="button" role="tab"
                                aria-controls="pills-offer-tab1" aria-selected="true">10%</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-offer2" data-bs-toggle="pill"
                                data-bs-target="#pills-offer-tab2" type="button" role="tab"
                                aria-controls="pills-offer-tab2" aria-selected="false">30%</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-offer3" data-bs-toggle="pill"
                                data-bs-target="#pills-offer-tab3" type="button" role="tab"
                                aria-controls="pills-offer-tab3" aria-selected="false">20%</button>
                        </li>
                    </ul>
                </div>
                <div class="offer-single-tabs">
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-offer-tab1" role="tabpanel"
                            aria-labelledby="pills-offer1">
                            <div class="row d-flex justify-content-center g-4">
                                <div class="col-lg-4 col-md-6 fadeffect">
                                    <div class="package-card-beta">
                                        <div class="package-thumb">
                                            <a href="package-details.php"><img src="assets/images/destination/lastoffer1.png" alt=""></a>
                                            <p class="card-lavel">
                                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                            </p>
                                        </div>
                                        <div class="package-card-body">
                                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                    Pellentesque habitant morbi.</a></h3>
                                            <div class="p-card-bottom">
                                                <div class="book-btn">
                                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                                </div>

                                                <div class="p-card-info">
                                                    <span>From</span>
                                                    <h6>$79.00 <span>Per Person</span></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 fadeffect">
                                    <div class="package-card-beta">
                                        <div class="package-thumb">
                                            <a href="package-details.php"><img src="assets/images/destination/lastoffer2.png" alt=""></a>
                                            <p class="card-lavel">
                                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                            </p>
                                        </div>
                                        <div class="package-card-body">
                                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                    Pellentesque habitant morbi.</a></h3>
                                            <div class="p-card-bottom">
                                                <div class="book-btn">
                                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                                </div>

                                                <div class="p-card-info">
                                                    <span>From</span>
                                                    <h6>$79.00 <span>Per Person</span></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 fadeffect">
                                    <div class="package-card-beta">
                                        <div class="package-thumb">
                                            <a href="package-details.php"><img src="assets/images/destination/lastoffer3.png" alt=""></a>
                                            <p class="card-lavel">
                                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                            </p>
                                        </div>
                                        <div class="package-card-body">
                                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                    Pellentesque habitant morbi.</a></h3>
                                            <div class="p-card-bottom">
                                                <div class="book-btn">
                                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                                </div>

                                                <div class="p-card-info">
                                                    <span>From</span>
                                                    <h6>$79.00 <span>Per Person</span></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 fadeffect">
                                    <div class="package-card-beta">
                                        <div class="package-thumb">
                                            <a href="package-details.php"><img src="assets/images/destination/lastoffer4.png" alt=""></a>
                                            <p class="card-lavel">
                                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                            </p>
                                        </div>
                                        <div class="package-card-body">
                                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                    Pellentesque habitant morbi.</a></h3>
                                            <div class="p-card-bottom">
                                                <div class="book-btn">
                                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                                </div>

                                                <div class="p-card-info">
                                                    <span>From</span>
                                                    <h6>$79.00 <span>Per Person</span></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 fadeffect">
                                    <div class="package-card-beta">
                                        <div class="package-thumb">
                                            <a href="package-details.php"><img src="assets/images/destination/lastoffer5.png" alt=""></a>
                                            <p class="card-lavel">
                                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                            </p>
                                        </div>
                                        <div class="package-card-body">
                                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                    Pellentesque habitant morbi.</a></h3>
                                            <div class="p-card-bottom">
                                                <div class="book-btn">
                                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                                </div>

                                                <div class="p-card-info">
                                                    <span>From</span>
                                                    <h6>$79.00 <span>Per Person</span></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 fadeffect">
                                    <div class="package-card-beta">
                                        <div class="package-thumb">
                                            <a href="package-details.php"><img src="assets/images/destination/lastoffer6.png" alt=""></a>
                                            <p class="card-lavel">
                                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                            </p>
                                        </div>
                                        <div class="package-card-body">
                                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                    Pellentesque habitant morbi.</a></h3>
                                            <div class="p-card-bottom">
                                                <div class="book-btn">
                                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                                </div>

                                                <div class="p-card-info">
                                                    <span>From</span>
                                                    <h6>$79.00 <span>Per Person</span></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="package-page-btn text-center mt-60">
                                <a href="package.php" class="button-fill-round">View All Offer</a>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-offer-tab2" role="tabpanel" aria-labelledby="pills-offer2">
                            <div class="row d-flex justify-content-center g-4">

                                <div class="col-lg-4 col-md-6 fadeffect">
                                    <div class="package-card-beta">
                                        <div class="package-thumb">
                                            <a href="package-details.php"><img src="assets/images/destination/lastoffer6.png" alt=""></a>
                                            <p class="card-lavel">
                                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                            </p>
                                        </div>
                                        <div class="package-card-body">
                                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                    Pellentesque habitant morbi.</a></h3>
                                            <div class="p-card-bottom">
                                                <div class="book-btn">
                                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                                </div>

                                                <div class="p-card-info">
                                                    <span>From</span>
                                                    <h6>$79.00 <span>Per Person</span></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 fadeffect">
                                    <div class="package-card-beta">
                                        <div class="package-thumb">
                                            <a href="package-details.php"><img src="assets/images/destination/lastoffer1.png" alt=""></a>
                                            <p class="card-lavel">
                                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                            </p>
                                        </div>
                                        <div class="package-card-body">
                                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                    Pellentesque habitant morbi.</a></h3>
                                            <div class="p-card-bottom">
                                                <div class="book-btn">
                                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                                </div>

                                                <div class="p-card-info">
                                                    <span>From</span>
                                                    <h6>$79.00 <span>Per Person</span></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 fadeffect">
                                    <div class="package-card-beta">
                                        <div class="package-thumb">
                                            <a href="package-details.php"><img src="assets/images/destination/lastoffer2.png" alt=""></a>
                                            <p class="card-lavel">
                                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                            </p>
                                        </div>
                                        <div class="package-card-body">
                                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                    Pellentesque habitant morbi.</a></h3>
                                            <div class="p-card-bottom">
                                                <div class="book-btn">
                                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                                </div>

                                                <div class="p-card-info">
                                                    <span>From</span>
                                                    <h6>$79.00 <span>Per Person</span></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="package-page-btn text-center mt-60">
                                <a href="package.php" class="button-fill-round">View All Offer</a>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-offer-tab3" role="tabpanel" aria-labelledby="pills-offer3">
                            <div class="row d-flex justify-content-center g-4">
                                <div class="col-lg-4 col-md-6 fadeffect">
                                    <div class="package-card-beta">
                                        <div class="package-thumb">
                                            <a href="package-details.php"><img src="assets/images/destination/lastoffer5.png" alt=""></a>
                                            <p class="card-lavel">
                                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                            </p>
                                        </div>
                                        <div class="package-card-body">
                                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                    Pellentesque habitant morbi.</a></h3>
                                            <div class="p-card-bottom">
                                                <div class="book-btn">
                                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                                </div>

                                                <div class="p-card-info">
                                                    <span>From</span>
                                                    <h6>$79.00 <span>Per Person</span></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 fadeffect">
                                    <div class="package-card-beta">
                                        <div class="package-thumb">
                                            <a href="package-details.php"><img src="assets/images/destination/lastoffer6.png" alt=""></a>
                                            <p class="card-lavel">
                                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                            </p>
                                        </div>
                                        <div class="package-card-body">
                                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                    Pellentesque habitant morbi.</a></h3>
                                            <div class="p-card-bottom">
                                                <div class="book-btn">
                                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                                </div>

                                                <div class="p-card-info">
                                                    <span>From</span>
                                                    <h6>$79.00 <span>Per Person</span></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 fadeffect">
                                    <div class="package-card-beta">
                                        <div class="package-thumb">
                                            <a href="package-details.php"><img src="assets/images/destination/lastoffer3.png" alt=""></a>
                                            <p class="card-lavel">
                                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                            </p>
                                        </div>
                                        <div class="package-card-body">
                                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                    Pellentesque habitant morbi.</a></h3>
                                            <div class="p-card-bottom">
                                                <div class="book-btn">
                                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                                </div>

                                                <div class="p-card-info">
                                                    <span>From</span>
                                                    <h6>$79.00 <span>Per Person</span></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 fadeffect">
                                    <div class="package-card-beta">
                                        <div class="package-thumb">
                                            <a href="package-details.php"><img src="assets/images/destination/lastoffer4.png" alt=""></a>
                                            <p class="card-lavel">
                                                <i class="bi bi-clock"></i> <span>3 Day & 2 night</span>
                                            </p>
                                        </div>
                                        <div class="package-card-body">
                                            <h3 class="p-card-title"><a href="package-details.php">Etiam placerat dictum consequat an
                                                    Pellentesque habitant morbi.</a></h3>
                                            <div class="p-card-bottom">
                                                <div class="book-btn">
                                                    <a href="package-details.php">Book Now <i class='bx bxs-right-arrow-alt'></i></a>
                                                </div>

                                                <div class="p-card-info">
                                                    <span>From</span>
                                                    <h6>$79.00 <span>Per Person</span></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="package-page-btn text-center mt-60">
                                <a href="package.php" class="button-fill-round">View All Offer</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ===============  Offer package area end=============== -->

    <!-- =============== testimonial area start=============== -->
    <div class="testimonial-area testimonial-style-three pt-110 pb-110">
        <div class="container-fluid">
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-lg-5 col-sm-10">
                    <div class="section-head-alpha text-lg-start text-center">
                        <h2 class="text-white">Travelers Review</h2>
                        <p class="text-white">Duis rutrum nisl urna maecenas vel libero faucibus nisi vene natis hendrerit aid lectus suspendissendt.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-10 d-flex justify-content-end">
                    <div class="slider-arrows text-center d-lg-flex flex-row d-none gap-5">
                        <div class="testi-prev4" tabindex="0" role="button" aria-label="Previous slide"> <i class="bi bi-arrow-left"></i></div>
                        <div class="testi-next4" tabindex="0" role="button" aria-label="Next slide"><i class="bi bi-arrow-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-12">
                    <div class="swiper testimonial-slider-three">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="testimonial-card-beta mx-auto">
                                    <div class="testimonial-quote-icon">
                                        <img src="assets/images/icons/quote-review.svg" class="img-fluid" />
                                    </div>
                                    <div class="testimonial-card-body">
                                        <div class="testimonial-info">
                                            <div class="reviewr-info">
                                                <div class="single-thumb">
                                                    <img src="assets/images/reviewer/testi31.png" alt="">
                                                </div>
                                                <div class="reviwer-info-cotn">
                                                    <h5 class="reviewer-name">Jims Pull</h5>
                                                    <ul class="reviewer-rating gap-2">
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="review-texts">
                                            <p>
                                                Amazing team, effective solutions that resulted in high rated search optimization & catchy branding. Running our tourist & I am very satisfied and have been a customer.
                                            </p>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="testimonial-card-beta mx-auto">
                                    <div class="testimonial-quote-icon">
                                        <img src="assets/images/icons/quote-review.svg" class="img-fluid" />
                                    </div>
                                    <div class="testimonial-card-body">
                                        <div class="testimonial-info">
                                            <div class="reviewr-info">
                                                <div class="single-thumb">
                                                    <img src="assets/images/reviewer/testi32.png" alt="">
                                                </div>
                                                <div class="reviwer-info-cotn">
                                                    <h5 class="reviewer-name">Shwan Pull</h5>
                                                    <ul class="reviewer-rating gap-2">
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="review-texts">
                                            <p>
                                                Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="testimonial-card-beta mx-auto">
                                    <div class="testimonial-quote-icon">
                                        <img src="assets/images/icons/quote-review.svg" class="img-fluid" />
                                    </div>
                                    <div class="testimonial-card-body">
                                        <div class="testimonial-info">
                                            <div class="reviewr-info">
                                                <div class="single-thumb">
                                                    <img src="assets/images/reviewer/testi33.png" alt="">
                                                </div>
                                                <div class="reviwer-info-cotn">
                                                    <h5 class="reviewer-name">Mixis Pull</h5>
                                                    <ul class="reviewer-rating gap-2">
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                        <li>
                                                            <i class="bi bi-star-fill"></i>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="review-texts">
                                            <p>
                                                Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- =============== testimonial area end=============== -->

    <!-- =============== guide area start =============== -->
    <div class="guide-area guide-style-one pt-110">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-sm-10">
                    <div class="section-head-alpha text-center mx-auto">
                        <h2>Tour Guide</h2>
                        <p>Duis rutrum nisl urna. Maecenas vel libero faucibus nisi venenatis hendrerit a id lectus. Suspendissendt blandit interdum.</p>
                    </div>
                </div>
            </div>

            <div class="row d-flex justify-content-center g-4">
                <div class="col-lg-4 col-md-6 col-md-10">
                    <div class="guide-card-beta">
                        <div class="guide-image">
                            <img src="assets/images/guide/guide31.png" alt="">
                            <ul class="guide-social-links d-flex justify-content-center flex-column gap-3">
                                <li><a href="#"><i class='bx bxl-instagram'></i></a></li>
                                <li><a href="#"><i class='bx bxl-facebook'></i></a></li>
                                <li><a href="#"><i class='bx bxl-twitter'></i></a></li>
                                <li><a href="#"><i class="bx bxl-whatsapp"></i></a></li>


                            </ul>
                        </div>

                        <div class="guide-content">
                            <a href="guide.php">
                                <h4 class="guide-name">Sebastian
                                    Mateo</h4>
                            </a>
                            <h6 class="guide-designation">Tour Guide</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-md-10">
                    <div class="guide-card-beta">
                        <div class="guide-image">
                            <img src="assets/images/guide/guide32.png" alt="">
                            <ul class="guide-social-links d-flex justify-content-center flex-column gap-3">
                                <li><a href="#"><i class='bx bxl-instagram'></i></a></li>
                                <li><a href="#"><i class='bx bxl-facebook'></i></a></li>
                                <li><a href="#"><i class='bx bxl-twitter'></i></a></li>
                                <li><a href="#"><i class="bx bxl-whatsapp"></i></a></li>


                            </ul>
                        </div>

                        <div class="guide-content">
                            <a href="guide.php">
                                <h4 class="guide-name">Theodore
                                    Aiden</h4>
                            </a>
                            <h6 class="guide-designation">Tour Guide</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-md-10">
                    <div class="guide-card-beta">
                        <div class="guide-image">
                            <img src="assets/images/guide/guide33.png" alt="">
                            <ul class="guide-social-links d-flex justify-content-center flex-column gap-3">
                                <li><a href="#"><i class='bx bxl-instagram'></i></a></li>
                                <li><a href="#"><i class='bx bxl-facebook'></i></a></li>
                                <li><a href="#"><i class='bx bxl-twitter'></i></a></li>
                                <li><a href="#"><i class="bx bxl-whatsapp"></i></a></li>

                            </ul>
                        </div>
                        <div class="guide-content">
                            <a href="guide.php">
                                <h4 class="guide-name">Lincoln
                                    Anthony</h4>
                            </a>
                            <h6 class="guide-designation">Tour Guide</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- =============== guide area end =============== -->

    <!-- =============== Blog area start=============== -->
    <div class="blog-area blog-style-two pt-110 pb-110">
        <div class="container">
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-lg-6 col-sm-10">
                    <div class="section-head-alpha">
                        <h2>Recent Post</h2>
                        <p>Duis rutrum nisl urna maecenas vel libero faucibus nisi vene natis hendrerit aid lectus suspendissendt.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-10">
                    <div class="package-btn text-lg-end">
                        <a href="blog-sidebar.php" class="button-fill-primary all-package-btn">View All Post</a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="blog-card-beta">
                        <div class="blog-thumb">
                            <a href="blog-details.php">
                                <img src="assets/images/blog/home3-blog1.png" alt="">
                            </a>

                            <div class="blog-lavel">
                                <a href="#">Novembar 16, 2021</a>
                            </div>
                        </div>
                        <div class="blog-content">
                            <div class="blog-body-top">
                                <a href="#" class="blog-writer"><i class="bi bi-person-circle"></i> By John Smith </a>
                                <a href="#" class="blog-comments"><i class="bi bi-calendar3"></i> Novembar 16, 2021</a>
                            </div>
                            <h4 class="blog-title"><a href="blog-details.php">vitae tempor convallis, mi ligula an
                                    suscipit nunc, ornare suscipit.</a></h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="blog-card-beta">
                        <div class="blog-thumb">
                            <a href="blog-details.php">
                                <img src="assets/images/blog/home3-blog2.png" alt="">
                            </a>

                            <div class="blog-lavel">
                                <a href="#">Novembar 16, 2021</a>
                            </div>
                        </div>
                        <div class="blog-content">
                            <div class="blog-body-top">
                                <a href="#" class="blog-writer"><i class="bi bi-person-circle"></i> By John Smith </a>
                                <a href="#" class="blog-comments"><i class="bi bi-calendar3"></i> Novembar 16, 2021</a>
                            </div>
                            <h4 class="blog-title"><a href="blog-details.php">Mauris commodo massa vel diamnat
                                    feugiat sagittis Nunc maxim.</a></h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="blog-card-beta">
                        <div class="blog-thumb">
                            <a href="blog-details.php">
                                <img src="assets/images/blog/home3-blog3.png" alt="">
                            </a>

                            <div class="blog-lavel">
                                <a href="#">Novembar 16, 2021</a>
                            </div>
                        </div>
                        <div class="blog-content">
                            <div class="blog-body-top">
                                <a href="#" class="blog-writer"><i class="bi bi-person-circle"></i> By John Smith </a>
                                <a href="#" class="blog-comments"><i class="bi bi-calendar3"></i> Novembar 16, 2021</a>
                            </div>
                            <h4 class="blog-title"><a href="blog-details.php">Nulla urna leo, volutpat eu maurisa eget
                                    luctus malesuada urna.</a></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- =============== Blog area end=============== -->

    <!-- =============== more-update area start =============== -->

    <div class="more-update-section">
        <div class="container">
            <div class="row d-flex justify-content-center align-items-center gy-5">
                <div class="col-lg-6 text-lg-start text-center">
                    <div class="more-update-content">
                        <h2>Join Us for More Update</h2>
                        <p>Duis rutrum nisl urna. Maecenas vel libero faucibus nisi venenatis hendrerit a id lectus. Suspendissendt blandit interdum.</p>
                    </div>
                </div>
                <div class="col-lg-3 text-lg-end text-center">
                    <button class="button-fill-primary update-btn">Join Now</button>
                </div>
            </div>
        </div>
    </div>

    <!-- =============== more-update area end =============== -->

    <?php require('required/footer.php') ?>
</body>

</html>