<!DOCTYPE html>
<html lang="en">

<head>
    <title>Sowrem</title>
    <?php include("head.php") ?>
    <style>
    .form-control {
        height: 65px;
    }
    </style>
</head>

<body>
    <?php include("header.php") ?>


    <div class="portal-wrapper">
        <section class="banner-section py-100 first-section" style="padding-top: 200px;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="text-center">
                            <h3 class="fst-normal" data-aos="fade-up" data-aos-duration="1000">Welcome to</h3>
                            <p class="text-xxl" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="500">
                                India's Largest <br />
                                <span id="element"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="container banner-form-section">
                    <div class="tab-content search-box shadow">
                        <div class="tab-pane fade show active" id="land" role="tabpanel">
                            <form class="row g-3 align-items-end">
                                <div class="w-20">
                                    <label class="form-label">PROPERTY TYPE</label>
                                    <select class="form-select">
                                        <option value="">-- Select Property Type --</option>
                                        <option value="">Residential Plots</option>
                                        <option value="">Apartments</option>
                                        <option value="">Land</option>
                                        <option value="">Commercial Land</option>
                                        <option value="">Holiday Homes</option>
                                        <!-- <option value="">Premium Land Parcels</option> -->
                                    </select>
                                </div>

                                <div class="w-20">
                                    <label class="form-label">LOCATION</label>
                                    <select class="form-select" id="locationSelect" onchange="updateSizeOptions()">
                                        <option value="">-- Select Location --</option>
                                        <option value="lereve">ECR, Panaiyur</option>
                                        <option value="abikrishna">Abi Krishna Nagar – Manapakkam</option>
                                        <option value="arcadia">Kotagiri (Tea Estate)</option>
                                        <option value="srnagar">SR Nagar – Tiruppur</option>
                                    </select>
                                </div>

                                <div class="w-20">
                                    <label class="form-label">PROPERTY SIZE</label>
                                    <select class="form-select" id="sizeSelect">
                                        <option value="">-- Select Size --</option>
                                    </select>
                                </div>

                                <div class="w-20">
                                    <label class="form-label">BUDGET</label>
                                    <select class="form-select">
                                        <option value="">-- Select Budget --</option>
                                        <!-- <option>Below ₹10 Lakhs</option> -->
                                        <option>₹10-25 Lakhs</option>
                                        <option>₹25-50 Lakhs</option>
                                        <option>₹50-75 Lakhs</option>
                                        <option>₹75 Lakhs - ₹1 Cr</option>
                                        <option>₹1-2 Crores</option>
                                        <option>₹2 Crores+</option>
                                        <option>Open Budget</option>
                                    </select>
                                </div>
                                <div class="w-20">
                                    <button class="btn btn-search px-4">Search</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="services-card-section services-card-section pt-100 overflow-hidden">
            <div id="bg-secondary"></div>
            <div id="bg-primary"></div>
            <div class="bg-overlay"></div>

            <div class="container py-5">
                <div class="row text-md-start text-center mt-md-5 mt-0 mb-4 mb-md-0 mb-5">
                    <div class="col-lg-6 text-white" id="service-card-content">
                        <h1 class="display-3 fw-bold mb-3" id="main-title">Residential Plots</h1>
                        <p class="lead mb-4" id="main-desc"> At SOWREM, we believe every great story begins with solid
                            ground. These aren't just plots; they're the opening chapters of multigenerational wealth,
                            the foundation of dreams yet to be built. SOWREM carefully selects parcels where
                            infrastructure whispers promise and opportunity blooms.</p>
                        <div class="mt-5">
                            <a href="#" class="green-btn" id="main-btn">Plant Your Dream</a>
                        </div>
                    </div>
                </div>

                <div class="owl-carousel owl-theme" id="property-carousel" style="z-index: 2;p">
                    <div class="nav-service-card" data-title="Residential Plots"
                        data-desc=" At SOWREM, we believe every great story begins with solid ground. These aren't just plots; they're the opening chapters of multigenerational wealth, the foundation of dreams yet to be built. SOWREM carefully selects parcels where infrastructure whispers promise and opportunity blooms."
                        data-btn="Plant Your Dream" data-bg="assets/images/services/plots.webp">
                        <div class="py-5">
                            <img src="assets/images/services/plots.webp" class="service-card-img">
                            <span>Residential Plots</span>
                        </div>
                    </div>
                    <div class="nav-service-card" data-title="Apartments"
                        data-desc="SOWREM apartments combine superior build quality with strategic locations across Chennai. Premium materials, Vastu-compliant layouts, modern amenities, and timely delivery define every project. Choose from thoughtfully designed 2 & 3 BHK homes offering family comfort and investor confidence. Quality you can see, returns you can measure: 6-8% rental yields guaranteed."
                        data-btn="Build Your Future" data-bg="assets/images/services/apartments.webp">
                        <div class="py-5">
                            <img src="assets/images/services/apartments.webp" class="service-card-img">
                            <span>Apartments</span>
                        </div>
                    </div>
                    <div class="nav-service-card" data-title="Individual Villas"
                        data-desc=" Every milestone deserves space to breathe. SOWREM villas offer independent homes where your family's legacy takes root, combining privacy, prestige, and land ownership. A sanctuary that appreciates as your story unfolds, generation after generation."
                        data-btn="Live Your Legacy" data-bg="assets/images/services/villa.webp">
                        <div class="py-5">
                            <img src="assets/images/services/villa.webp" class="service-card-img">
                            <span>Individual Villas</span>
                        </div>
                    </div>
                    <div class="nav-service-card" data-title="Prop Management"
                        data-desc="Behind every successful property investment is an untold story of meticulous care, and SOWREM writes that story for you. SOWREM becomes the silent protagonist in your wealth story, handling every plot twist from tenant changes to maintenance emergencies, ensuring your investment story has only happy endings."
                        data-btn="Secure your Property" data-bg="assets/images/services/property-management.webp">
                        <div class="py-5">
                            <img src="assets/images/services/property-management.webp" class="service-card-img">
                            <span>Prop Management</span>
                        </div>
                    </div>

                    <div class="nav-service-card" data-title="Hospitality"
                        data-desc=" In the world of hospitality, every guest leaves with a story, and every investor gains a profitable one. SOWREM invites you to become part of Tamil Nadu's booming tourism narrative, where travellers create memories, while your investment builds wealth. SOWREM hospitality assets are settings for countless stories and consistent returns."
                        data-btn="Own Tourism Growth" data-bg="assets/images/services/holiday-homes.webp">
                        <div class="py-5">
                            <img src="assets/images/services/holiday-homes.webp" class="service-card-img">
                            <span>Hospitality</span>
                        </div>
                    </div>


                    <div class="nav-service-card" data-title="Holiday Homes"
                        data-desc=" Every great life story needs chapters of escape and rejuvenation. SOWREM holiday homes offer you the perfect setting for both personal retreats and financial growth. Becomes part of other travellers' stories, generating 12-18% returns. With SOWREM, your vacation home writes two stories simultaneously: one of personal joy, another of financial wisdom."
                        data-btn="Secure your Property" data-bg="assets/images/services/property-management.webp">
                        <div class="py-5">
                            <img src="assets/images/services/property-management.webp" class="service-card-img">
                            <span>Holiday Homes</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <section class="overflow-hidden" style="background: #0d8270;padding-top: 100px; position: relative;">
        <div class="">
            <div class="outline-marquee-reverse">
                <div class="outline-track-reverse">
                    <span>Promises Delivered!</span>
                    <span>Promises Delivered!</span>
                    <span>Promises Delivered!</span>
                    <span>Promises Delivered!</span>
                    <!-- duplicate -->
                    <span>Promises Delivered!</span>
                    <span>Promises Delivered!</span>
                    <span>Promises Delivered!</span>
                    <span>Promises Delivered!</span>
                </div>
            </div>
            <div class="outline-marquee">
                <div class="outline-track">
                    <span>Always On Time!</span>
                    <span>Always On Time!</span>
                    <span>Always On Time!</span>
                    <span>Always On Time!</span>
                    <!-- duplicate -->
                    <span>Always On Time!</span>
                    <span>Always On Time!</span>
                    <span>Always On Time!</span>
                    <span>Always On Time!</span>
                </div>
            </div>

        </div>
    </section>

    <section class="counter-wrapper">
        <div class="container">
            <div class="d-flex gap-3">
                <div class="counter-col" data-end="12" data-height="0.7">
                    <div class="count-text">
                        <span class="num">0</span><span style="color: #eaea98;">+</span>
                    </div>
                    <div class="label-text">Years Experience</div>
                    <div class="growing-box">
                        <div class="bar-fill"></div>
                        <svg class="graph-svg" viewBox="0 0 100 100" preserveAspectRatio="none">
                            <path class="graph-path" d="M0,100 Q25,80 50,50 T100,0" fill="none" stroke="#eaea98"
                                stroke-width="2" />
                        </svg>
                    </div>
                </div>

                <div class="counter-col" data-end="4000" data-height="1.0">
                    <div class="count-text">
                        <span class="num">0</span><span style="color: #eaea98;">+</span>
                    </div>
                    <div class="label-text">Happy Owners</div>
                    <div class="growing-box">
                        <div class="bar-fill"></div>
                        <svg class="graph-svg" viewBox="0 0 100 100" preserveAspectRatio="none">
                            <path class="graph-path" d="M0,100 C20,80 40,90 100,0" fill="none" stroke="#eaea98"
                                stroke-width="2" />
                        </svg>
                    </div>
                </div>

                <div class="counter-col" data-end="35" data-height="0.85">
                    <div class="count-text">
                        <span class="num">0</span><span style="color: #eaea98;">+</span>
                    </div>
                    <div class="label-text">Projects Done</div>
                    <div class="growing-box">
                        <div class="bar-fill"></div>
                        <svg class="graph-svg" viewBox="0 0 100 100" preserveAspectRatio="none">
                            <path class="graph-path" d="M0,100 L100,0" fill="none" stroke="#eaea98" stroke-width="2" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-100 overflow-hidden about-section card-effect">
        <svg width="448" height="375" viewBox="0 0 448 375" class="left-arc draw-path" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M-185 372.463C752.695 185.899 439.9 48.0615 166.291 2.46294" stroke="url(#paint0_linear_52_264)"
                stroke-width="4.99376" />
            <defs>
                <linearGradient id="paint0_linear_52_264" x1="177.45" y1="372.463" x2="82.5498" y2="2.46293"
                    gradientUnits="userSpaceOnUse">
                    <stop stop-color="#00A45A" />
                    <stop offset="0.908654" stop-color="#0C8A76" stop-opacity="0" />
                </linearGradient>
            </defs>
        </svg>
        <svg width="435" height="283" viewBox="0 0 435 283" class="right-arc draw-path d-none d-md-block" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M674.749 13.7006C-279.281 -48.7864 -12.8197 165.312 239.665 280.172"
                stroke="url(#paint0_linear_52_273)" stroke-width="4.99376" />
            <defs>
                <linearGradient id="paint0_linear_52_273" x1="324.649" y1="-80.1084" x2="320.553" y2="301.846"
                    gradientUnits="userSpaceOnUse">
                    <stop stop-color="#00A45A" />
                    <stop offset="0.908654" stop-color="#0C8A76" stop-opacity="0" />
                </linearGradient>
            </defs>
        </svg>

        <div class="container">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-6 text-center text-md-start">
                    <h1 class="fs-large" data-aos="fade-up" data-aos-duration="1000">
                        <span class="text-green">12 Years of Saying <br /> </span>Yes to Your
                        <br>Dreams!
                    </h1>
                    <p class="text-md mt-3 mt-md-0" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="50">
                        They say experience is the best teacher. We say trust is the best currency. Since 2012, SOWREM
                        hasn't just developed real estate; we've developed relationships that span generations.
                    </p>
                    <a href="" class="green-btn mt-2 d-md-inline-block d-none" data-aos="fade-up"
                        data-aos-duration="1000" data-aos-delay="100">Know more</a>
                </div>
                <div class="col-12 col-md-6 col-lg-6 ">
                    <div class="swiper mySwiper-about ms-0 ms-lg-5 mt-4 mt-md-0 ">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide abt-slide">
                                <div class="about-card">
                                    <i class="fa-solid fa-earth-asia"></i>
                                    <h2>90% referrals</h2>
                                    <p class="text-md">
                                        We don't chase customers; they find us through friends and family.
                                    </p>
                                </div>
                            </div>
                            <div class="swiper-slide abt-slide">
                                <div class="about-card">
                                    <i class="fa-solid fa-earth-asia"></i>
                                    <h2>15+ dream destinations</h2>
                                    <p class="text-md">
                                        Multiple cities, one standard of quality to build your dream.
                                    </p>
                                </div>
                            </div>
                            <div class="swiper-slide abt-slide">
                                <div class="about-card">
                                    <i class="fa-solid fa-earth-asia"></i>
                                    <h2>10 years of delivery</h2>
                                    <p class="text-md">
                                        Started with one vision in 2012. Now touching 5000+ lives.
                                    </p>
                                </div>
                            </div>
                            <div class="swiper-slide abt-slide">
                                <div class="about-card">
                                    <i class="fa-solid fa-earth-asia"></i>
                                    <h2>2 lakhs sq ft delivered</h2>
                                    <p class="text-md">
                                        We build relationships, not just properties
                                    </p>
                                </div>
                            </div>
                            <div class="swiper-slide abt-slide">
                                <div class="about-card">
                                    <i class="fa-solid fa-earth-asia"></i>
                                    <h2>Every budget matters</h2>
                                    <p class="text-md">
                                        Whether it's your first home or villa, or your investment property.
                                    </p>
                                </div>
                            </div>
                            <div class="swiper-slide abt-slide">
                                <div class="about-card">
                                    <i class="fa-solid fa-earth-asia"></i>
                                    <h2>Strategic locations always</h2>
                                    <p class="text-md">
                                        We study markets for months before buying land for maximum appreciation.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    <a href="" class="black-btn mt-2 d-inline-block d-md-none">Know more</a>
                </div>
            </div>
        </div>
    </section>

    <section class="property-section property-section-lap py-100 d-none d-md-flex align-items-center"
        style="background-color: #f8f8f8">
        <div class="container">
            <div class="row g-3 align-items-stretch">
                <!-- LEFT LARGE IMAGE -->
                <div class="col-lg-5">
                    <div class="card-img big-img card-img-custom"
                        style="border-top-left-radius: 70px;border-bottom-left-radius: 70px;">
                        <img src="https://dummyimage.com/700x800" alt="" />

                        <div class="img-overlay">
                            <h4 class="mb-1" data-aos="fade-right" data-aos-duration="1000">Beach Villas</h4>
                            <!-- <span class="circle-arrow">
                <i class="fa-solid fa-arrow-right"></i>
              </span> -->
                        </div>
                    </div>
                </div>

                <!-- RIGHT CONTENT -->
                <div class="col-lg-7">
                    <div class="row g-3">
                        <!-- TOP SMALL IMAGE -->
                        <div class="col-md-5 order-lg-1 order-2">
                            <div class="card-img small-im card-img-custom" style="border-top-right-radius: 50px;">
                                <img src="https://dummyimage.com/400x250" alt="" />
                                <div class="img-overlay">
                                    <h4 class="mb-1" data-aos="fade-right" data-aos-duration="1000">Resorts</h4>
                                    <!-- <span class="circle-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                  </span> -->
                                </div>
                            </div>
                        </div>

                        <!-- TEXT BLOCK -->
                        <div class="col-md-7 order-lg-2 order-1">
                            <div class="p-4 text-block">
                                <h4 class="fw-bold" data-aos="fade-up" data-aos-duration="1000">The Geography of
                                    Opportunities!</h4>
                                <p class="text-muted mt-3 mb-1 text-justify" data-aos="fade-up" data-aos-duration="1000"
                                    data-aos-delay="100">
                                    Beach sunrises. Mountain sunsets. City skylines. SOWREM spans Tamil Nadu's most
                                    coveted destinations, crafting opportunities for every lifestyle, ambition, and
                                    budget. Your story finds its setting here.
                                </p>
                                <a href="#" class="all-projects">
                                    <span style="background-color: #f8f8f8;font-size: 18px">All Projects</span>
                                    <span class="circle-arrow green">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>
                                </a>

                            </div>

                        </div>

                        <!-- WIDE IMAGE -->
                        <div class="col-md-7 order-lg-3 order-3">
                            <div class="card-img wide-img card-img-custom">
                                <img src="https://dummyimage.com/800x700" alt="" />
                                <div class="img-overlay">
                                    <h4 class="mb-1" data-aos="fade-right" data-aos-duration="1000">Estates</h4>
                                    <!-- <span class="circle-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                  </span> -->
                                </div>
                            </div>
                        </div>

                        <!-- STACKED RIGHT IMAGES -->
                        <div class="col-md-5 order-lg-4 order-4">
                            <div class="card-img small-img card-img-custom" style="border-top-right-radius: 50px;">
                                <img src="https://dummyimage.com/500x250" alt="" />
                                <div class="img-overlay">
                                    <h4 class="mb-1" data-aos="fade-right" data-aos-duration="1000">Resorts</h4>
                                    <!-- <span class="circle-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                  </span> -->
                                </div>
                            </div>

                            <div class="card-img small-img card-img-custom"
                                style="border-bottom-right-radius: 50px;margin-top: 15px;">
                                <img src="https://dummyimage.com/500x250" alt="" />
                                <div class="img-overlay">
                                    <h4>Plots</h4>
                                    <!-- <span class="circle-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                  </span> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="property-section py-100 d-block d-md-none " style="background-color: #f8f8f8">
        <div class="container">
            <div class="row g-2 align-items-stretch">
                <!-- LEFT LARGE IMAGE -->
                <div class="col-12">
                    <div class="card-img big-img card-img-custom"
                        style="border-top-left-radius: 70px;border-top-right-radius: 70px;">
                        <img src="https://dummyimage.com/800x600" alt="" />

                        <div class="img-overlay" data-aos="fade-right" data-aos-duration="1000">
                            <h6 class="mb-0">Beach Villas</h6>
                            <!-- <span class="circle-arrow">
                <i class="fa-solid fa-arrow-right"></i>
              </span> -->
                        </div>
                    </div>
                </div>


                <div class="col-6">
                    <div class="card-img small-im card-img-custom">
                        <img src="https://dummyimage.com/700" alt="" />
                        <div class="img-overlay" data-aos="fade-right" data-aos-duration="1000">
                            <h6 class="mb-0">Beach Villas</h6>
                            <!-- <span class="circle-arrow">
                <i class="fa-solid fa-arrow-right"></i>
              </span> -->
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card-img small-im card-img-custom"
                        style="width:100%;border-bottom-right-radius: 50px;height: 70%;object-fit: cover;">
                        <img src="https://dummyimage.com/800" alt="" />
                        <div class="img-overlay" data-aos="fade-right" data-aos-duration="1000">
                            <h6 class="mb-0">Beach Villas</h6>
                            <!-- <span class="circle-arrow">
                <i class="fa-solid fa-arrow-right"></i>
              </span> -->
                        </div>
                    </div>
                </div>

                <div class="row g-1">
                    <div class="col-6">
                        <div class="card-img wide-img card-img-custom" style="border-bottom-left-radius: 50px;">
                            <img src="https://dummyimage.com/500x900" alt="" />
                            <div class="img-overlay" data-aos="fade-right" data-aos-duration="1000">
                                <h6 class="mb-0">Estates</h6>
                                <!-- <span class="circle-arrow">
                  <i class="fa-solid fa-arrow-right"></i>
                </span> -->
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-3">
                <div class="card-img wide-img card-img-custom" style="border-bottom-right-radius: 50px;">
                  <img src="https://dummyimage.com/500x900" alt="" />
                  <div class="img-overlay">
                    <h4>Estates</h4>
                    <span class="circle-arrow">
                      <i class="fa-solid fa-arrow-right"></i>
                    </span>
                  </div>
                </div>
              </div> -->

                    <div class="col-6">
                        <div style="transform: translateY(-60px); padding: 10px;">
                            <h4 class="fw-bold" data-aos="fade-up" data-aos-duration="1000">The Geography of
                                Opportunities! </h4>
                            <p class="text-muted small text-justify" data-aos="fade-up" data-aos-duration="1000"
                                data-aos-delay="100">
                                Beach sunrises. Mountain sunsets. City skylines. SOWREM spans Tamil Nadu's most coveted
                                destinations, crafting opportunities for every lifestyle, ambition, and budget. Your
                                story finds its setting here.
                            </p>

                            <a href="#" class="all-projects">
                                <span style="background-color: #f8f8f8;">All Projects</span>
                                <span class="circle-arrow green">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="py-100 position-relative overflow-hidden pb-extra d-block d-md-none card-effect"
        style="background-color: #fff;">
        <svg width="448" height="375" viewBox="0 0 448 375" class="left-arc draw-path" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M-185 372.463C752.695 185.899 439.9 48.0615 166.291 2.46294" stroke="url(#paint0_linear_52_264)"
                stroke-width="4.99376" />
            <defs>
                <linearGradient id="paint0_linear_52_264" x1="177.45" y1="372.463" x2="82.5498" y2="2.46293"
                    gradientUnits="userSpaceOnUse">
                    <stop stop-color="#00A45A" />
                    <stop offset="0.908654" stop-color="#0C8A76" stop-opacity="0" />
                </linearGradient>
            </defs>
        </svg>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6 col-lg-10">
                    <div class="text-xl text-center">
                        <span style="font-weight: 100">Why</span>
                        <br />
                        We <br />
                        Stand Out!
                    </div>
                </div>
            </div>
        </div>
        <div class="container" style="width: 85%">
            <div class="position-relative text-center d-flex justify-content-evenly align-items-center mt-5 line-after">
                <div class="swiper-button-prev-icons custom-nav">
                    <i class="fa-solid fa-arrow-left"></i>
                </div>

                <div class="swiper iconSwiper">
                    <div class="swiper-wrapper py-3">
                        <div class="swiper-slide">
                            <div class="icon-circle">🔍</div>
                        </div>

                        <div class="swiper-slide">
                            <div class="icon-circle">🔍</div>
                        </div>

                        <div class="swiper-slide">
                            <div class="icon-circle">🔍</div>
                        </div>

                        <div class="swiper-slide">
                            <div class="icon-circle">🔍</div>
                        </div>
                    </div>
                </div>

                <div class="swiper-button-next-icons custom-nav">
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </div>
        </div>

        <div class="city-marquee">
            <div class="city-track">
                <img src="assets/images/elements/abu-dhabi.svg" alt="">
                <img src="assets/images/elements/abu-dhabi.svg" alt="">
                <img src="assets/images/elements/abu-dhabi.svg" alt="">
                <img src="assets/images/elements/abu-dhabi.svg" alt="">
            </div>
        </div>



        <div class="container">
            <div class="swiper contentSwiper text-start pb-5">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <h1 class="fw-bold text-green text-center mt-3" style="font-size: 45px">ROI-Obsessed, Not Just
                            Property</h1>
                        <p class="text-muted text-center mt-2">
                            We don't sell properties; we engineer investment portfolios. Our clients achieve 23% higher
                            returns than self-managed investments.
                        </p>
                    </div>

                    <div class="swiper-slide">
                        <h1 class="fw-bold text-green text-center mt-3" style="font-size: 45px">Your Complete Compliance
                            Fortress</h1>
                        <p class="text-muted text-center mt-2">
                            Navigate India's regulatory landscape with confidence. Every project carries RERA
                            registration. Every NRI transaction is FEMA-compliant by design.
                        </p>
                    </div>

                    <div class="swiper-slide">
                        <h1 class="fw-bold text-green text-center mt-3" style="font-size: 45px">Global Standards, Local
                            Expertise</h1>
                        <p class="text-muted text-center mt-2">
                            International-grade transparency meets hyperlocal market intelligence. Our operations mirror
                            global real estate practices with virtual site tours and blockchain-verified documentation.
                        </p>
                    </div>

                    <div class="swiper-slide">
                        <h1 class="fw-bold text-green text-center mt-3" style="font-size: 45px">Your Property, Our
                            Responsibility</h1>
                        <p class="text-muted text-center mt-2">
                            Your property generates income, not anxiety. Comprehensive management covers tenant
                            acquisition, rent collection, maintenance, and monthly reporting.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-100 position-relative overflow-hidden d-none d-md-flex advantage-large  ">
        <svg width="448" class="left-arc-advantage draw-path" height="375" viewBox="0 0 448 375" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M-185 372.463C752.695 185.899 439.9 48.0615 166.291 2.46294" stroke="url(#paint0_linear_52_264)"
                stroke-width="4.99376" />
            <defs>
                <linearGradient id="paint0_linear_52_264" x1="177.45" y1="372.463" x2="82.5498" y2="2.46293"
                    gradientUnits="userSpaceOnUse">
                    <stop stop-color="#00A45A" />
                    <stop offset="0.908654" stop-color="#0C8A76" stop-opacity="0" />
                </linearGradient>
            </defs>
        </svg>

        <!-- <img
        src="assets/images/elements/left-arc.svg"
        alt=""
        class="left-arc-advantage"
      /> -->
        <svg width="435" height="283" class="right-arc-advantage draw-path" viewBox="0 0 435 283" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M674.749 13.7006C-279.281 -48.7864 -12.8197 165.312 239.665 280.172"
                stroke="url(#paint0_linear_52_273)" stroke-width="4.99376" />
            <defs>
                <linearGradient id="paint0_linear_52_273" x1="324.649" y1="-80.1084" x2="320.553" y2="301.846"
                    gradientUnits="userSpaceOnUse">
                    <stop stop-color="#00A45A" />
                    <stop offset="0.908654" stop-color="#0C8A76" stop-opacity="0" />
                </linearGradient>
            </defs>
        </svg>

        <!-- <img
        src="assets/images/elements/right-arc.svg"
        alt=""
        class="right-arc-advantage"
      /> -->
        <!-- <img src="assets/images/elements/abu-dhabi.svg" alt="" class="abudha" /> -->
        <div class="marquee abudha">
            <div class="marquee-track">
                <img src="assets/images/elements/abu-dhabi.png" alt="">
                <img src="assets/images/elements/abu-dhabi.png" alt="">
            </div>
        </div>


        <div class="container">
            <div class="row justify-content-center mb-100">
                <div class="col-12 col-md-6 col-lg-10">
                    <div class="text-xl text-center">
                        <span style="font-weight: 100">Why </span>
                        <br />
                        We
                        Stand Out!
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mt-5">
                <div class="col-lg-6">


                    <div class="swiper advantageSwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="tab-content float">
                                    <h2 class="fw-bold text-start"
                                        style="color: #0e8b77 !important;font-size: 28px;margin-bottom: 18px;">
                                        ROI-Obsessed, Not Just Property
                                    </h2>
                                    <p class="text-muted text-justify" class="advantage">
                                        We don't sell properties; we engineer investment portfolios. Our clients achieve
                                        23% higher returns than self-managed investments.
                                    </p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="tab-content float">
                                    <h2 class="fw-bold text-start"
                                        style="color: #0e8b77 !important;font-size: 28px;margin-bottom: 18px;">
                                        Your Complete Compliance Fortress
                                    </h2>
                                    <p class="text-muted text-justify" class="advantage">
                                        Navigate India's regulatory landscape with confidence. Every project carries
                                        RERA registration. Every NRI transaction is FEMA-compliant by design.
                                    </p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="tab-content float">
                                    <h2 class="fw-bold text-end"
                                        style="color: #0e8b77 !important;font-size: 28px;margin-bottom: 18px;">
                                        Global Standards, Local Expertise
                                    </h2>
                                    <p class="text-muted text-end" class="advantage">
                                        International-grade transparency meets hyperlocal market intelligence. Our
                                        operations mirror global real estate practices with virtual site tours and
                                        blockchain-verified documentation.
                                    </p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="tab-content float">
                                    <h2 class="fw-bold text-end"
                                        style="color: #0e8b77 !important;font-size: 28px;margin-bottom: 18px;">
                                        Your Property, Our Responsibility
                                    </h2>
                                    <p class="text-muted text-end" class="advantage">
                                        Your property generates income, not anxiety. Comprehensive management covers
                                        tenant acquisition, rent collection, maintenance, and monthly reporting.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- <div class="swiper-button-prev adv-prev"></div>
            <div class="swiper-button-next adv-next"></div> -->
                    </div>
                    <!-- <div class="tab-content pt-100">
              <div class="tab-pane fade show active" id="tab1">
                <div class="row align-items-center justify-content-center">
                  <div class="col-lg-6">
                    <div class="tab-content">
                      <h2
                        class="fw-bold text-center text-md-start"
                        style="color: #0e8b77 !important; font-size: 55px"
                      >
                        Transparency
                      </h2>
                      <p class="text-md text-muted text-center text-md-start">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Sed do eiusmod tempor incididunt ut labore et dolore
                        magna aliqua. Lorem ipsum dolor sit amet, consectetur
                        adipiscing elit. Sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua.
                      </p>
                    </div>
                  </div>
                </div>
              </div>

              <div class="tab-pane fade" id="tab2">
                <div class="row align-items-center justify-content-center">
                  <div class="col-lg-6">
                    <div class="tab-content">
                      <h2
                        class="fw-bold text-center text-md-start"
                        style="color: #0e8b77 !important; font-size: 55px"
                      >
                        Transparency
                      </h2>
                      <p class="text-md text-muted text-center text-md-start">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Sed do eiusmod tempor incididunt ut labore et dolore
                        magna aliqua. Lorem ipsum dolor sit amet, consectetur
                        adipiscing elit. Sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="tab3">
                <div class="row align-items-center justify-content-center">
                  <div class="col-lg-6">
                    <div class="tab-content">
                      <h2
                        class="fw-bold text-center text-md-start"
                        style="color: #0e8b77 !important; font-size: 55px"
                      >
                        Transparency
                      </h2>
                      <p class="text-md text-muted text-center text-md-start">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Sed do eiusmod tempor incididunt ut labore et dolore
                        magna aliqua. Lorem ipsum dolor sit amet, consectetur
                        adipiscing elit. Sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="tab4">
                <div class="row align-items-center justify-content-center">
                  <div class="col-lg-6">
                    <div class="tab-content">
                      <h2
                        class="fw-bold text-center text-md-start"
                        style="color: #0e8b77 !important; font-size: 55px"
                      >
                        Transparency
                      </h2>
                      <p class="text-md text-muted text-center text-md-start">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Sed do eiusmod tempor incididunt ut labore et dolore
                        magna aliqua. Lorem ipsum dolor sit amet, consectetur
                        adipiscing elit. Sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div> -->
                </div>
            </div>
            <div class="row">
                <ul class="nav justify-content-center mb-5 custom-tabs custom-pagination" role="tablist">
                    <div class="col-12 col-md-3 ">
                        <li class="nav-item">
                            <button class="nav-link mx-auto custom-dot active" data-bs-toggle="tab"
                                data-bs-target="#tab1" data-slide="0">

                                <div class="circle-button circle-button-1">
                                    <img src="assets/images/elements/circle.webp" alt="" class="" />
                                    <i class="fa fa-location"></i>
                                </div>
                            </button>
                        </li>
                    </div>
                    <div class="col-12 col-md-3">
                        <li class="nav-item">
                            <button class="nav-link mx-auto custom-dot" data-bs-toggle="tab" data-bs-target="#tab2"
                                data-slide="1">
                                <div class="circle-button circle-button-2">
                                    <img src="assets/images/elements/circle.webp" alt="" class="" />
                                    <i class="fa fa-location"></i>
                                </div>
                            </button>
                        </li>
                    </div>
                    <div class="col-12 col-md-3">
                        <li class="nav-item">
                            <button class="nav-link mx-auto custom-dot" data-bs-toggle="tab" data-bs-target="#tab3"
                                data-slide="2">
                                <div class="circle-button circle-button-3">
                                    <img src="assets/images/elements/circle.webp" alt="" class="" />
                                    <i class="fa fa-location"></i>
                                </div>
                            </button>
                        </li>
                    </div>
                    <div class="col-12 col-md-3">
                        <li class="nav-item">
                            <button class="nav-link mx-auto custom-dot" data-bs-toggle="tab" data-bs-target="#tab4"
                                data-slide="3">
                                <div class="circle-button circle-button-4">
                                    <img src="assets/images/elements/circle.webp" alt="" class="" />
                                    <i class="fa fa-location"></i>
                                </div>
                            </button>
                        </li>
                    </div>
                </ul>
            </div>
        </div>
    </section>

    <section class="py-100 overflow-hidden position-relative bg-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <h2 class="faq-title" data-aos="fade-up" data-aos-duration="1000ms">
                        Our footprint
                        spans TamilNadu's
                        <span style="color: #0f8c7a"> finest addresses!</span>
                    </h2>
                    <!-- <p class="mt-4 text-md" data-aos="fade-up" data-aos-duration="1000ms">Across 25+ projects spanning Chennai to Nilgiris, SOWREM has turned blueprints into interesting neighbourhoods. Each completed community proves one thing: when we promise, we deliver. Your legacy begins here.
          </p> -->


                    <!-- swiper slider  -->
                    <div class="swiper mySwiper-projects">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide" data-id="cust_id_1">
                                <div class="property-card position-relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470"
                                        class="img-fluid w-100 h-100 object-fit-cover" alt="Le Rêve" />

                                    <!-- Overlay -->
                                    <div class="property-overlay d-flex flex-column justify-content-end">
                                        <h2 class="property-title">Le Rêve</h2>
                                        <h6 class="property-subtitle">PANAIYUR - RESIDENTIAL PLOTS</h6>

                                        <!-- <p class="property-desc">
                      Lorem ipsum dolor sit amet consectetur. Eleifend eget
                      tortor pellentesque sociis elit at libero consectetur
                    </p> -->

                                        <a href="#" class="btn btn-light property-btn">
                                            Know more <span class="ms-2"><i class="fa-solid fa-arrow-right"></i></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide" data-id="cust_id_2">
                                <div class="property-card position-relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470"
                                        class="img-fluid w-100 h-100 object-fit-cover" alt="Nilamangai" />

                                    <!-- Overlay -->
                                    <div class="property-overlay d-flex flex-column justify-content-end">
                                        <h2 class="property-title">Abi Krishna Nagar</h2>
                                        <h6 class="property-subtitle">MANAPAKKAM - RESIDENTIAL PLOTS</h6>

                                        <!-- <p class="property-desc">
                      Lorem ipsum dolor sit amet consectetur. Eleifend eget
                      tortor pellentesque sociis elit at libero consectetur
                    </p> -->

                                        <a href="#" class="btn btn-light property-btn">
                                            Know more <span class="ms-2"><i class="fa-solid fa-arrow-right"></i></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide" data-id="cust_id_3">
                                <div class="property-card position-relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470"
                                        class="img-fluid w-100 h-100 object-fit-cover" alt="Nilamangai" />

                                    <!-- Overlay -->
                                    <div class="property-overlay d-flex flex-column justify-content-end">
                                        <h2 class="property-title">Indra Avenue</h2>
                                        <h6 class="property-subtitle">ECR - RESIDENTIAL PLOTS</h6>

                                        <!-- <p class="property-desc">
                      Lorem ipsum dolor sit amet consectetur. Eleifend eget
                      tortor pellentesque sociis elit at libero consectetur
                    </p> -->

                                        <a href="#" class="btn btn-light property-btn">
                                            Know more <span class="ms-2"><i class="fa-solid fa-arrow-right"></i></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide" data-id="cust_id_4">
                                <div class="property-card position-relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470"
                                        class="img-fluid w-100 h-100 object-fit-cover" alt="Nilamangai" />

                                    <!-- Overlay -->
                                    <div class="property-overlay d-flex flex-column justify-content-end">
                                        <h2 class="property-title">Nilamangai Estates </h2>
                                        <h6 class="property-subtitle">KOTAGIRI - TEA ESTATE PLOTS</h6>

                                        <!-- <p class="property-desc">
                      Lorem ipsum dolor sit amet consectetur. Eleifend eget
                      tortor pellentesque sociis elit at libero consectetur
                      enim. -->
                                        </p>

                                        <a href="#" class="btn btn-light property-btn">
                                            Know more <span class="ms-2"><i class="fa-solid fa-arrow-right"></i></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide" data-id="cust_id_5">
                                <div class="property-card position-relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470"
                                        class="img-fluid w-100 h-100 object-fit-cover" alt="Nilamangai" />

                                    <!-- Overlay -->
                                    <div class="property-overlay d-flex flex-column justify-content-end">
                                        <h2 class="property-title">SR Nagar</h2>
                                        <h6 class="property-subtitle">TIRUPPUR - RESIDENTIAL PLOTS</h6>

                                        <!-- <p class="property-desc">
                      Lorem ipsum dolor sit amet consectetur. Eleifend eget
                      tortor pellentesque sociis elit at libero consectetur
                    </p> -->

                                        <a href="#" class="btn btn-light property-btn">
                                            Know more <span class="ms-2"><i class="fa-solid fa-arrow-right"></i></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center gap-4 ms-lg-170"
                            style="position: absolute; left: 140px;">
                            <button class="swiper-button-prev-project">
                                <i class="fa-solid fa-arrow-left"></i>
                            </button>
                            <button class="swiper-button-next-project">
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div id="map"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="client-testimonial-section position-relative py-100">
        <svg width="448" height="375" class="left-arc-advantage draw-path" viewBox="0 0 448 375" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M-185 372.463C752.695 185.899 439.9 48.0615 166.291 2.46294" stroke="url(#paint0_linear_52_264)"
                stroke-width="4.99376" />
            <defs>
                <linearGradient id="paint0_linear_52_264" x1="177.45" y1="372.463" x2="82.5498" y2="2.46293"
                    gradientUnits="userSpaceOnUse">
                    <stop stop-color="#00A45A" />
                    <stop offset="0.908654" stop-color="#0C8A76" stop-opacity="0" />
                </linearGradient>
            </defs>
        </svg>


        <svg width="435" height="283" class="right-arc-client draw-path" viewBox="0 0 435 283" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M674.749 13.7006C-279.281 -48.7864 -12.8197 165.312 239.665 280.172"
                stroke="url(#paint0_linear_52_273)" stroke-width="4.99376" />
            <defs>
                <linearGradient id="paint0_linear_52_273" x1="324.649" y1="-80.1084" x2="320.553" y2="301.846"
                    gradientUnits="userSpaceOnUse">
                    <stop stop-color="#00A45A" />
                    <stop offset="0.908654" stop-color="#0C8A76" stop-opacity="0" />
                </linearGradient>
            </defs>
        </svg>


        <div class="container">
            <h2 class="section-title text-center pb-6 pb-md-0">
                Unscripted Words <br>
                <span style="color: #0f8c7a"> Why Clients Choose Sowrem!</span>
            </h2>

            <div class="swiper mySwiper-client2 pt-100 mt-5">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="client-card text-start">
                            <div class="d-flex justify-content-start align-items-center mb-3">
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                            </div>

                            <p class="text-md text-white">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                                Velit corrupti illo molestiae voluptatum! Impedit ad
                                consequatur molestiae .
                            </p>

                            <hr />
                            <div class="d-flex justify-content-start">
                                <img src="https://dummyimage.com/100" alt="" style="width: 50px; height: 50px"
                                    class="rounded-1 me-2 client-image" />
                                <div class="ms-1">
                                    <h5 class="text-white mb-0 mt-1">ArjunRaj</h5>
                                    <p class="text-white small">Proud Owner of Le Reve</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="client-card text-start">
                            <div class="d-flex justify-content-start align-items-center mb-3">
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                            </div>

                            <p class="text-md text-white">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                                Velit corrupti illo molestiae voluptatum! Impedit ad
                                consequatur molestiae .
                            </p>

                            <hr />
                            <div class="d-flex justify-content-start">
                                <img src="https://dummyimage.com/100" alt="" style="width: 50px; height: 50px"
                                    class="rounded-1 me-2 client-image" />
                                <div class="ms-1">
                                    <h5 class="text-white mb-0 mt-1">ArjunRaj</h5>
                                    <p class="text-white small">Proud Owner of Le Reve</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="client-card text-start">
                            <div class="d-flex justify-content-start align-items-center mb-3">
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                            </div>

                            <p class="text-md text-white">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                                Velit corrupti illo molestiae voluptatum! Impedit ad
                                consequatur molestiae .
                            </p>

                            <hr />
                            <div class="d-flex justify-content-start">
                                <img src="https://dummyimage.com/100" alt="" style="width: 50px; height: 50px"
                                    class="rounded-1 me-2 client-image" />
                                <div class="ms-1">
                                    <h5 class="text-white mb-0 mt-1">ArjunRaj</h5>
                                    <p class="text-white small">Proud Owner of Le Reve</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="client-card text-start">
                            <div class="d-flex justify-content-start align-items-center mb-3">
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                            </div>

                            <p class="text-md text-white">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                                Velit corrupti illo molestiae voluptatum! Impedit ad
                                consequatur molestiae .
                            </p>

                            <hr />
                            <div class="d-flex justify-content-start">
                                <img src="https://dummyimage.com/100" alt="" style="width: 50px; height: 50px"
                                    class="rounded-1 me-2 client-image" />
                                <div class="ms-1">
                                    <h5 class="text-white mb-0 mt-1">ArjunRaj</h5>
                                    <p class="text-white small">Proud Owner of Le Reve</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="client-card text-start">
                            <div class="d-flex justify-content-start align-items-center mb-3">
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                            </div>

                            <p class="text-md text-white">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                                Velit corrupti illo molestiae voluptatum! Impedit ad
                                consequatur molestiae .
                            </p>

                            <hr />
                            <div class="d-flex justify-content-start">
                                <img src="https://dummyimage.com/100" alt="" style="width: 50px; height: 50px"
                                    class="rounded-1 me-2 client-image" />
                                <div class="ms-1">
                                    <h5 class="text-white mb-0 mt-1">ArjunRaj</h5>
                                    <p class="text-white small">Proud Owner of Le Reve</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="client-card text-start">
                            <div class="d-flex justify-content-start align-items-center mb-3">
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                                <i class="text-white me-1 d-inline-block fa fa-star"></i>
                            </div>

                            <p class="text-md text-white">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                                Velit corrupti illo molestiae voluptatum! Impedit ad
                                consequatur molestiae .
                            </p>

                            <hr />
                            <div class="d-flex justify-content-start">
                                <img src="https://dummyimage.com/100" alt="" style="width: 50px; height: 50px"
                                    class="rounded-1 me-2 client-image" />
                                <div class="ms-1">
                                    <h5 class="text-white mb-0 mt-1">ArjunRaj</h5>
                                    <p class="text-white small">Proud Owner of Le Reve</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination-client2 d-flex d-md-none justify-content-center align-items-center mt-5">
                </div>
            </div>
        </div>
    </section>

    <div class="overflow-hidden">
        <section class="blog-section text-center counter-inner card-effecting">
            <div class="container">
                <!-- Heading -->
                <div class="mb-5">
                    <div class="section-subtitle mb-2">BLOGS</div>
                    <h2 class="section-title text-white">Stories, Insights <br> & Market Intelligence!</h2>
                    <!-- <p class="section-desc text-white">Best Articles to get started</p> -->
                </div>

                <!-- Cards -->
                <div class="row g-4 justify-content-center">
                    <!-- Card -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card blog-card text-center text-md-start">
                            <div class="blog-card-image">
                                <img src="https://dummyimage.com/1000x800" alt="" />
                            </div>
                            <div class="card-body px-0">
                                <span class="date-badge">DEC 13, 2025</span>
                                <h4 class="blog-title">
                                    Understanding real estate documentation made simple made.
                                </h4>
                                <p class="blog-text">
                                    If your doubts are answered here with clarity and
                                    transparency. From understanding documentation.
                                </p>
                                <a href="#" class="read-more">Read More</a>
                            </div>
                        </div>
                    </div>

                    <!-- Repeat -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card blog-card text-center text-md-start">
                            <div class="blog-card-image">
                                <img src="https://dummyimage.com/1000x800" alt="" />
                            </div>

                            <div class="card-body px-0">
                                <span class="date-badge">DEC 13, 2025</span>
                                <h4 class="blog-title">
                                    Understanding real estate documentation made simple made.
                                </h4>
                                <p class="blog-text">
                                    If your doubts are answered here with clarity and
                                    transparency. From understanding documentation.
                                </p>
                                <a href="#" class="read-more">Read More</a>
                            </div>
                        </div>
                    </div>

                    <!-- Repeat -->
                    <div class="col-12 col-md-6 col-lg-4 d-none d-md-block">
                        <div class="card blog-card text-center text-md-start">
                            <div class="blog-card-image">
                                <img src="https://dummyimage.com/1000x800" alt="" />
                            </div>


                            <div class="card-body px-0">
                                <span class="date-badge">DEC 13, 2025</span>
                                <h4 class="blog-title">
                                    Understanding real estate documentation made simple made.
                                </h4>
                                <p class="blog-text">
                                    If your doubts are answered here with clarity and
                                    transparency. From understanding documentation.
                                </p>
                                <a href="#" class="read-more">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Load More -->
                <div class="mt-5">
                    <button class="load-more-btn">View All</button>
                </div>
            </div>
        </section>
    </div>

    <section class="faq-section py-100" id="faq">
        <div class="container">
            <!-- Header -->
            <div class="row mb-4 align-items-center">
                <div class="col-lg-7">
                    <h2 class="faq-title">
                        Find <br />
                        <span>Your Answers !</span>
                    </h2>
                </div>

                <div class="col-lg-5 text-lg-start">
                    <p>
                        Got questions? We've got answers. From investment basics to NRI compliance, legal documentation
                        to property management, find clarity on everything you need to know about investing with SOWREM.
                    </p>
                    <div class="faq-nav d-md-inline-flex gap-3 d-none">
                        <div class="faq-prev">
                            <i class="fa-solid fa-arrow-left"></i>
                        </div>
                        <div class="faq-next">
                            <i class="fa-solid fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion custom-accordion d-block d-md-none" id="faqAccordion">
                <!-- Item 1 -->
                <div class="accordion-item active">
                    <h2 class="accordion-header">
                        <button class="accordion-button justify-content-center " type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq1">
                            What returns can I expect?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Residential plots: 8-12% appreciation + 3-5% rental yields. Commercial: 6-9% rental returns.
                            Our clients average 23% higher returns through strategic selection and professional
                            management.
                        </div>
                    </div>
                </div>

                <!-- Item 2 (Active) -->
                <div class="accordion-item ">
                    <h2 class="accordion-header">
                        <button class="accordion-button justify-content-center collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faq2">
                            Is ECR still worth investing in?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse " data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Absolutely. Le Reve in Panaiyur offers resort plots on Chennai's premium coastal corridor.
                            Improved infrastructure and IT corridor proximity make ECR perfect for luxury residences or
                            boutique hospitality.
                        </div>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button justify-content-center collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faq3">
                            Are hill station properties good investments?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes. Onyx Paradise in Kodaikanal offers DTCP-RERA plots with 6-8% rental yields during peak
                            seasons and 10-12% annual appreciation. Ideal for vacation rentals or personal retreats.
                        </div>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button justify-content-center collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faq4">
                            What documents do I need as an NRI investor?
                        </button>
                    </h2>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Sale deed, patta, FMB sketch, encumbrance certificate, and all approvals. We handle PAN
                            requirements, NRO/NRE accounts, and complete FEMA compliance for seamless investment.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Swiper -->
            <!-- <div class="swiper faqSwiper d-none d-md-block">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="faq-card">
                <h3 class="faq-card-title">
                  Lorem ipsum dolor sit, amet consectetur adipisicing.
                </h3>
                <p class="faq-card-desc">
                  Yes, all our projects are legally approved by DTCP, CMDA and
                  other statutory authorities. Yes, all our projects are legally
                  approved by DTCP, CMDA and other statutory authorities.
                </p>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="faq-card">
                <h3 class="faq-card-title">
                  Lorem ipsum dolor sit, amet consectetur adipisicing.
                </h3>
                <p class="faq-card-desc">
                  You will receive patta, FMB sketch, sale deed, encumbrance
                  certificate (EC), and all relevant approvals with complete
                  transparency.
                </p>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="faq-card">
                <h3 class="faq-card-title">
                  Lorem ipsum dolor sit, amet consectetur adipisicing.
                </h3>
                <p class="faq-card-desc">
                  Yes, we assist buyers in availing home loans from leading
                  banks and NBFCs. Yes, we assist buyers in availing home loans
                  from leading banks and NBFCs.
                </p>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="faq-card">
                <h3 class="faq-card-title">
                  Lorem ipsum dolor sit, amet consectetur adipisicing.
                </h3>
                <p class="faq-card-desc">
                  Yes, we assist buyers in availing home loans from leading
                  banks and NBFCs. Yes, we assist buyers in availing home loans
                  from leading banks and NBFCs.
                </p>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="faq-card">
                <h3 class="faq-card-title">
                  Lorem ipsum dolor sit, amet consectetur adipisicing.
                </h3>
                <p class="faq-card-desc">
                  Yes, we assist buyers in availing home loans from leading
                  banks and NBFCs. Yes, we assist buyers in availing home loans
                  from leading banks and NBFCs.
                </p>
              </div>
            </div>
            
            <div class="swiper-slide">
              <div class="faq-card">
                <h3 class="faq-card-title">
                  Lorem ipsum dolor sit, amet consectetur adipisicing.
                </h3>
                <p class="faq-card-desc">
                  Yes, we assist buyers in availing home loans from leading
                  banks and NBFCs. Yes, we assist buyers in availing home loans
                  from leading banks and NBFCs.
                </p>
              </div>
            </div>
            
            <div class="swiper-slide">
              <div class="faq-card">
                <h3 class="faq-card-title">
                  Lorem ipsum dolor sit, amet consectetur adipisicing.
                </h3>
                <p class="faq-card-desc">
                  Yes, we assist buyers in availing home loans from leading
                  banks and NBFCs. Yes, we assist buyers in availing home loans
                  from leading banks and NBFCs.
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section> -->





            <div class="container d-none d-md-block">
                <div class="swiper featureSwiper">
                    <div class="swiper-wrapper">

                        <div class="swiper-slide feature-card">
                            <h3>What returns can I expect?</h3>
                            <p>Residential plots: 8-12% appreciation + 3-5% rental yields. Commercial: 6-9% rental
                                returns. Our clients average 23% higher returns through strategic selection and
                                professional management.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Is ECR still worth investing in?</h3>
                            <p>Absolutely. Le Reve in Panaiyur offers resort plots on Chennai's premium coastal
                                corridor. Improved infrastructure and IT corridor proximity make ECR perfect for luxury
                                residences or boutique hospitality.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Are hill station properties good investments?</h3>
                            <p>Yes. Onyx Paradise in Kodaikanal offers DTCP-RERA plots with 6-8% rental yields during
                                peak seasons and 10-12% annual appreciation. Ideal for vacation rentals or personal
                                retreats.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>What documents do I need as an NRI investor?</h3>
                            <p>Sale deed, patta, FMB sketch, encumbrance certificate, and all approvals. We handle PAN
                                requirements, NRO/NRE accounts, and complete FEMA compliance for seamless investment.
                            </p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Are hill station properties good investments?</h3>
                            <p>Yes. Onyx Paradise in Kodaikanal offers DTCP-RERA plots with 6-8% rental yields during
                                peak seasons and 10-12% annual appreciation. Ideal for vacation rentals or personal
                                retreats.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>What documents do I need as an NRI investor?</h3>
                            <p>Sale deed, patta, FMB sketch, encumbrance certificate, and all approvals. We handle PAN
                                requirements, NRO/NRE accounts, and complete FEMA compliance for seamless investment.
                            </p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Are hill station properties good investments?</h3>
                            <p>Yes. Onyx Paradise in Kodaikanal offers DTCP-RERA plots with 6-8% rental yields during
                                peak seasons and 10-12% annual appreciation. Ideal for vacation rentals or personal
                                retreats.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Are hill station properties good investments?</h3>
                            <p>Yes. Onyx Paradise in Kodaikanal offers DTCP-RERA plots with 6-8% rental yields during
                                peak seasons and 10-12% annual appreciation. Ideal for vacation rentals or personal
                                retreats.</p>
                        </div>
                        <div class="swiper-slide feature-card">
                            <h3>What returns can I expect?</h3>
                            <p>Residential plots: 8-12% appreciation + 3-5% rental yields. Commercial: 6-9% rental
                                returns. Our clients average 23% higher returns through strategic selection and
                                professional management.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Is ECR still worth investing in?</h3>
                            <p>Absolutely. Le Reve in Panaiyur offers resort plots on Chennai's premium coastal
                                corridor. Improved infrastructure and IT corridor proximity make ECR perfect for luxury
                                residences or boutique hospitality.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Are hill station properties good investments?</h3>
                            <p>Yes. Onyx Paradise in Kodaikanal offers DTCP-RERA plots with 6-8% rental yields during
                                peak seasons and 10-12% annual appreciation. Ideal for vacation rentals or personal
                                retreats.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>What documents do I need as an NRI investor?</h3>
                            <p>Sale deed, patta, FMB sketch, encumbrance certificate, and all approvals. We handle PAN
                                requirements, NRO/NRE accounts, and complete FEMA compliance for seamless investment.
                            </p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Are hill station properties good investments?</h3>
                            <p>Yes. Onyx Paradise in Kodaikanal offers DTCP-RERA plots with 6-8% rental yields during
                                peak seasons and 10-12% annual appreciation. Ideal for vacation rentals or personal
                                retreats.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>What documents do I need as an NRI investor?</h3>
                            <p>Sale deed, patta, FMB sketch, encumbrance certificate, and all approvals. We handle PAN
                                requirements, NRO/NRE accounts, and complete FEMA compliance for seamless investment.
                            </p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Are hill station properties good investments?</h3>
                            <p>Yes. Onyx Paradise in Kodaikanal offers DTCP-RERA plots with 6-8% rental yields during
                                peak seasons and 10-12% annual appreciation. Ideal for vacation rentals or personal
                                retreats.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Are hill station properties good investments?</h3>
                            <p>Yes. Onyx Paradise in Kodaikanal offers DTCP-RERA plots with 6-8% rental yields during
                                peak seasons and 10-12% annual appreciation. Ideal for vacation rentals or personal
                                retreats.</p>
                        </div>
                        <div class="swiper-slide feature-card">
                            <h3>What returns can I expect?</h3>
                            <p>Residential plots: 8-12% appreciation + 3-5% rental yields. Commercial: 6-9% rental
                                returns. Our clients average 23% higher returns through strategic selection and
                                professional management.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Is ECR still worth investing in?</h3>
                            <p>Absolutely. Le Reve in Panaiyur offers resort plots on Chennai's premium coastal
                                corridor. Improved infrastructure and IT corridor proximity make ECR perfect for luxury
                                residences or boutique hospitality.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Are hill station properties good investments?</h3>
                            <p>Yes. Onyx Paradise in Kodaikanal offers DTCP-RERA plots with 6-8% rental yields during
                                peak seasons and 10-12% annual appreciation. Ideal for vacation rentals or personal
                                retreats.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>What documents do I need as an NRI investor?</h3>
                            <p>Sale deed, patta, FMB sketch, encumbrance certificate, and all approvals. We handle PAN
                                requirements, NRO/NRE accounts, and complete FEMA compliance for seamless investment.
                            </p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Are hill station properties good investments?</h3>
                            <p>Yes. Onyx Paradise in Kodaikanal offers DTCP-RERA plots with 6-8% rental yields during
                                peak seasons and 10-12% annual appreciation. Ideal for vacation rentals or personal
                                retreats.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>What documents do I need as an NRI investor?</h3>
                            <p>Sale deed, patta, FMB sketch, encumbrance certificate, and all approvals. We handle PAN
                                requirements, NRO/NRE accounts, and complete FEMA compliance for seamless investment.
                            </p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Are hill station properties good investments?</h3>
                            <p>Yes. Onyx Paradise in Kodaikanal offers DTCP-RERA plots with 6-8% rental yields during
                                peak seasons and 10-12% annual appreciation. Ideal for vacation rentals or personal
                                retreats.</p>
                        </div>

                        <div class="swiper-slide feature-card">
                            <h3>Are hill station properties good investments?</h3>
                            <p>Yes. Onyx Paradise in Kodaikanal offers DTCP-RERA plots with 6-8% rental yields during
                                peak seasons and 10-12% annual appreciation. Ideal for vacation rentals or personal
                                retreats.</p>
                        </div>

                    </div>
                </div>
            </div>
    </section>

    <section class="contact-section" style="background-color: #f8f8f8;">
        <div class="container">
            <div class="row align-items-start">
                <!-- Left Content -->
                <div class="col-lg-6">
                    <h2 class="faq-title">
                        Every Step <br />
                        <span>of the Way!</span>
                    </h2>

                    <p class="contact-desc mt-3">
                        Questions about properties? Need investment guidance? Want a site visit? Our team is available
                        across multiple channels to ensure you get the support you need, when you need it.
                    </p>

                    <div class="map-bg">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3886.5318158379523!2d80.2431414!3d13.065446!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a5267ab73271a65%3A0x4f3481f3312bbf7c!2sDigital%20Mantraaz!5e0!3m2!1sen!2sin!4v1767418377966!5m2!1sen!2sin"
                            width="100%" height="100%" style="border: 0" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>

                <!-- Right Form -->
                <div class="col-lg-6">
                    <form class="home-form">
                        <div class="mb-4">
                            <input type="text" class="form-control" placeholder="Your Good Name?" />
                        </div>

                        <div class="mb-4">
                            <input type="text" class="form-control" placeholder="Number to Reach You?" />
                        </div>

                        <div class="mb-4">
                            <input type="email" class="form-control" placeholder="Your Email Address?" />
                        </div>

                        <div class="mb-4">
                            <select class="form-control" placeholder="Website">
                                <option value="">What Brings You Here Today? </option>
                                <option value="">Start My Investment Journey</option>
                                <option value="">Get Expert Guidance</option>
                                <option value="">Connect With Our Team</option>
                                <option value="">Find My Perfect Property</option>
                                <option value="">Schedule a Site Visit</option>
                                <option value="">Documentation Support</option>
                                <option value="">Just Have a Question</option>
                            </select>
                        </div>

                        <button type="submit" class="submit-btn w-100">Let's Connect</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php
  include('footer.php');
  ?>
    <script>
    var typed = new Typed('#element', {
        strings: ["Investment Hub", "Trusted Property Dealer", "Real Estate Solutions", "Property Management",
            "Dream Home Finder", "Realty Experts", "Landmark Properties", "Urban Living Specialists",
            "Luxury Estates", "Affordable Housing", "Commercial Property Experts"
        ],
        loop: true,
        typeSpeed: 100,
        fadeOut: true,
        cursorChar: '',
    });

    var swiperclient2 = new Swiper(".mySwiper-client2", {
        effect: "coverflow",
        loop: true,
        grabCursor: true,
        centeredSlides: true,
        coverflowEffect: {
            rotate: 0,
            stretch: 50,
            depth: 450,
            modifier: 1,
            slideShadows: false,
        },
        keyboard: {
            enabled: true
        },
        mousewheel: {
            thresholdDelta: 100
        },
        spaceBetween: 30,
        breakpoints: {
            540: {
                slidesPerView: 1.5
            },
            767: {
                slidesPerView: 2
            },
            1024: {
                slidesPerView: 3
            },
        },
        pagination: {
            el: '.swiper-pagination-client2',
        },
    });

    var swiperclient3 = new Swiper(".about-client2", {
        effect: "coverflow",
        loop: true,
        grabCursor: true,
        centeredSlides: true,
        coverflowEffect: {
            rotate: 0,


            stretch: 50,
            depth: 450,
            modifier: 1,
            slideShadows: false,
        },
        keyboard: {
            enabled: true
        },
        mousewheel: {
            thresholdDelta: 70
        },
        spaceBetween: 30,
        breakpoints: {
            540: {
                slidesPerView: 1.5
            },
            767: {
                slidesPerView: 2
            },
            1024: {
                slidesPerView: 3
            },
        },
        pagination: {
            el: '.swiper-pagination-client2',
        },
    });

    var banner_bg = document.querySelector(".banner-wrapper");


    var swiperContent = new Swiper(".mySwiper-banner-content", {
        slidesPerView: 1,
        speed: 800,
        effect: "fade",
        fadeEffect: {
            crossFade: true
        },
        allowTouchMove: true,
    });

    var swiperImage = new Swiper(".mySwiper-banner", {
        slidesPerView: 5,
        spaceBetween: 30,
        speed: 800,
        slideToClickedSlide: true,
        centeredSlides: true,
        watchSlidesProgress: true,

        breakpoints: {
            0: {
                slidesPerView: 3,
                spaceBetween: 10
            },
            768: {
                slidesPerView: 4,
                spaceBetween: 20
            },
            992: {
                slidesPerView: 5,
                spaceBetween: 30
            },
            1200: {
                slidesPerView: 6,
                spaceBetween: 40
            },
        },
    });

    swiperImage.controller.control = swiperContent;
    swiperContent.controller.control = swiperImage;

    swiperImage.on("click", function() {
        if (typeof swiperImage.clickedIndex !== "undefined") {
            swiperImage.slideTo(swiperImage.clickedIndex);
        }
    });

    swiperContent.on("slideChange", () => {
        const activeSlide =
            swiperContent.slides[swiperContent.activeIndex];

        const bg = activeSlide.getAttribute("data-bg");

        banner_bg.style.backgroundImage = `url(${bg})`;
    });

    // Default on load
    const firstBg =
        swiperContent.slides[0].getAttribute("data-bg");

    banner_bg.style.backgroundImage = `url(${firstBg})`;

    document.addEventListener("DOMContentLoaded", () => {
        function counter(el, start, end, duration = 3000) {
            let startTime = null;

            function animate(timestamp) {
                if (!startTime) startTime = timestamp;
                const progress = Math.min((timestamp - startTime) / duration, 1);
                const value = Math.floor(progress * (end - start) + start);

                el.textContent = value;

                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else {
                    el.textContent = end;
                }
            }

            requestAnimationFrame(animate);
        }
    });

    function mapClickEvent(el) {
        const id = el.dataset.id;
        goToSlideById(id);
    }

    function activeProject(id) {
        const cust_cards = document.getElementsByClassName("cust-info-box");

        Array.from(cust_cards).forEach((card) => {
            card.classList.toggle("active", card.dataset.id == id);
        });
    }

    function goToSlideById(id) {
        const slides = project_slider.slides;
        for (let i = 0; i < slides.length; i++) {
            if (slides[i].dataset.id == id) {
                project_slider.slideToLoop(i); // use slideTo() if not looped
                break;
            }
        }
    }
    // const iconSwiper = new Swiper(".iconSwiper", {
    //   loop: true,
    //   grabCursor: true,
    //   effect: "flip",
    //   navigation: {
    //     nextEl: ".swiper-button-next-icons",
    //     prevEl: ".swiper-button-prev-icons",
    //   },
    // });

    // const contentSwiper = new Swiper(".contentSwiper", {
    //   effect: "fade",
    //   fadeEffect: {
    //     crossFade: true
    //   },
    //   loop: true,
    //   allowTouchMove: true,
    // });

    // iconSwiper.controller.control = contentSwiper;
    // contentSwiper.controller.control = iconSwiper;


    var swiper = new Swiper(".mySwiper-client", {
        loop: true,
        slidesPerView: "auto",
        effect: "cards",
        grabCursor: true,
        rtl: true,
        speed: 600,
        cardsEffect: {
            rotate: false
        },

        pagination: {
            el: ".swiper-pagination-client",
        },
        navigation: {
            nextEl: ".swiper-button-next-client",
            prevEl: ".swiper-button-prev-client",
        },
    });

    // const swiper10 = new Swiper(".featureSwiper", {
    //   slidesPerView: "auto",
    //   centeredSlides: true,
    //   spaceBetween: 10,
    //   slideToClickedSlide: true,
    //   loop: true,
    //   navigation: {
    //     nextEl: ".faq-next",
    //     prevEl: ".faq-prev",
    //   },
    // });


    // gsap.registerPlugin(ScrollTrigger);

    // let fired = false;

    // ScrollTrigger.create({
    //   trigger: "#faq",
    //   start: "center center",
    //   onEnter: () => {
    //     if (!fired) {
    //       swiper10.slideTo(3);
    //       fired = true;
    //     }
    //   }
    // });



    const cards = gsap.utils.toArray(".card-effect");

    // cards.forEach((card, i) => {
    //   ScrollTrigger.create({
    //     trigger: card,
    //     start: "top top",
    //     end: "+=100%",
    //     pin: true,
    //     scrub: true,
    //     pinSpacing: false
    //   });
    // });


    // gsap.registerPlugin(ScrollTrigger);

    gsap.matchMedia().add("(min-width: 1024px)", () => {
        gsap.utils.toArray(".card-effect").forEach(card => {
            ScrollTrigger.create({
                trigger: card,
                start: "top top",
                end: "+=50%",
                pin: true,
                scrub: true
            });
        });


        gsap.utils.toArray(".card-effecting").forEach(card => {

            gsap.fromTo(card, {
                    scale: 1
                }, // start slightly zoomed out
                {
                    scale: 1.1, // zoom to full
                    ease: "none",
                    scrollTrigger: {
                        trigger: card,
                        start: "top top",
                        end: "+=100%", // 100vh scroll
                        pin: false,
                        scrub: true
                    }
                }
            );
        });
    });
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        var swiper30 = new Swiper(".mySwiper-about", {
            effect: "cards",
            grabCursor: true,
            loop: false,
            cardsEffect: {
                rotate: false,
                perSlideOffset: 8,
                perSlideRotate: 2,
                slideShadows: true,
            }
        });

        const project_slider = new Swiper(".mySwiper-projects", {
            loop: true,
            effect: "flip",
            grabCursor: true,
            slidesPerView: 1,
            pagination: {
                el: ".swiper-pagination-project",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next-project",
                prevEl: ".swiper-button-prev-project",
            },
            on: {
                slideChange() {
                    const id = this.slides[this.activeIndex].dataset.id;
                    activeProject(id);
                },
            },
        });

        const swiperAdava = new Swiper(".advantageSwiper", {
            loop: true,
            effect: "fade",
            speed: 1500,
            fadeEffect: {
                crossFade: true
            },
            navigation: {
                nextEl: ".adv-next",
                prevEl: ".adv-prev"
            }
        });

        const dots = document.querySelectorAll(".custom-dot");

        // 👉 Dot click
        dots.forEach((dot, index) => {
            dot.addEventListener("click", () => {
                swiperAdava.slideToLoop(index);
            });
        });

        // 👉 Slide change
        swiperAdava.on("slideChange", () => {
            dots.forEach(dot => dot.classList.remove("active"));
            dots[swiperAdava.realIndex].classList.add("active");
        });

        $('.cust-info-box:first').addClass('active');

        const swiper10 = new Swiper(".featureSwiper", {
            slidesPerView: "auto",
            centeredSlides: true,
            spaceBetween: 10,
            slideToClickedSlide: true,
            loop: true,
            navigation: {
                nextEl: ".faq-next",
                prevEl: ".faq-prev",
            },
        });


        gsap.registerPlugin(ScrollTrigger);

        let fired = false;

        ScrollTrigger.create({
            trigger: "#faq",
            start: "center center",
            onEnter: () => {
                if (!fired) {
                    swiper10.slideTo(3);
                    fired = true;
                }
            }
        });
    });

    const iconSwiper = new Swiper(".iconSwiper", {
        loop: true,
        grabCursor: true,
        effect: "flip",
        navigation: {
            nextEl: ".swiper-button-next-icons",
            prevEl: ".swiper-button-prev-icons",
        },
    });

    const contentSwiper = new Swiper(".contentSwiper", {
        effect: "fade",
        fadeEffect: {
            crossFade: true
        },
        loop: true,
        allowTouchMove: true,
    });

    iconSwiper.controller.control = contentSwiper;
    contentSwiper.controller.control = iconSwiper;
    </script>

</body>

</html>