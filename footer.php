 <footer class="footer counter-inner">
     <div class="container">
         <div class="row gy-5">
             <!-- Brand -->
             <div class="col-lg-5 col-md-6">
                 <div class="footer-logo">
                     <img src="assets/images/sowrem-logo.svg" alt="" width="200px"
                         style="filter: brightness(0) invert(1);" />
                 </div>

                 <p class="footer-desc">
                     Sowrem Promoters offers Residential Plots and Villas For Sale in
                     Chennai, ECR, Chengalpet and Nilgiris across its prime locations
                     in South India. Sowrem Promoters, a Chennai based company
                     established in 2012.
                 </p>

                 <div class="social-icons d-flex mt-4">
                     <a href="#"><i class="fab fa-facebook-f"></i></a>
                     <a href="#"><i class="fab fa-twitter"></i></a>
                     <a href="#"><i class="fab fa-linkedin-in"></i></a>
                     <a href="#"><i class="fab fa-instagram"></i></a>
                 </div>
             </div>

             <!-- Navigation -->
             <div class="col-lg-2 col-md-6">
                 <h6 class="footer-title">Navigation</h6>
                 <ul class="list-unstyled footer-links">
                     <li><a href="#">Apartments</a></li>
                     <li><a href="#">Villas</a></li>
                     <li><a href="#">Residential Plots</a></li>
                     <li><a href="#">Hospitality</a></li>
                     <li><a href="#">Holiday Homes</a></li>
                 </ul>
             </div>

             <!-- Licence -->
             <div class="col-lg-2 col-md-6">
                 <h6 class="footer-title">Licence</h6>
                 <ul class="list-unstyled footer-links">
                     <li><a href="#">Privacy Policy</a></li>
                     <li><a href="#">Copyright</a></li>
                     <li><a href="#">Email Address</a></li>
                 </ul>
             </div>

             <!-- Contact -->
             <div class="col-lg-3 col-md-6">
                 <h6 class="footer-title">Contact</h6>

                 <div class="contact-item">
                     <i class="fas fa-phone"></i>
                     <span>+91 7604 93 93 93</span>
                 </div>

                 <div class="contact-item">
                     <i class="fas fa-envelope"></i>
                     <span>info@sowrem.com</span>
                 </div>

                 <div class="contact-item">
                     <i class="fas fa-map-marker-alt"></i>
                     <span>
                         Old No:3, New No:14,<br />
                         Flat No: A2, First Floor, Nana Street,<br />
                         T.Nagar, Chennai - 600 017.
                     </span>
                 </div>
             </div>
         </div>
     </div>
 </footer>
 <!-- Bootstrap JS -->


 <script>
const header = document.querySelector("header");
let lastScroll = 0;

window.addEventListener("scroll", () => {
    let currentScroll = window.pageYOffset;

    // Add background after scroll
    if (currentScroll > 50) {
        header.classList.add("scrolled");
    } else {
        header.classList.remove("scrolled");
    }

    // Hide on scroll down, show on scroll up
    if (currentScroll > lastScroll && currentScroll > 100) {
        header.classList.add("hide"); // scrolling down
    } else {
        header.classList.remove("hide"); // scrolling up
    }

    lastScroll = currentScroll;
});
 </script>
 <!-- Owl Carousel JS -->
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
 <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script> -->
 <script src="assets/js/jquery.nice-select.js"></script>
 <script src="assets/js/map.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollTrigger.min.js"></script>
 <script src="https://unpkg.com/lenis@1.3.17/dist/lenis.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

 <!-- <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->
 <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
 <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDWtWx3fNLyRIQQ0LhT4Qr-9vo1XDBy1f8&callback=initMap">
 </script>
 <script src="assets/js/gsap.js"></script>
 <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
 <script src="assets/js/script.js"></script>
 <script>
AOS.init({
    duration: 800,
    once: true,
});


const lenis = new Lenis({
    duration: 1.2,
    smooth: true
});

function raf(time) {
    lenis.raf(time);
    requestAnimationFrame(raf);
}

requestAnimationFrame(raf);



document.addEventListener("DOMContentLoaded", () => {
    const svgs = document.querySelectorAll(".draw-path");

    const observer4 = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("active");
                    observer.unobserve(entry.target); // 👈 run only once per SVG
                }
            });
        }, {
            threshold: 0.4
        }
    );

    svgs.forEach(svg => observer4.observe(svg));
});
 </script>

 <script>
const propertySizes = {
    lereve: [
        "2400 – 5000 sq ft",
        "5000 – 7500 sq ft",
        "7500 – 10000 sq ft"
    ],
    abikrishna: [
        "1200 – 1300 sq ft",
        "1300 – 1400 sq ft",
        "1400 – 1500 sq ft"
    ],
    arcadia: [
        "30 – 50 cent",
        "50 – 75 cent",
        "75 – 100 cent"
    ],
    srnagar: [
        "3 – 5 cent",
        "5 – 7 cent",
        "7 – 9.2 cent"
    ]
};

function updateSizeOptions() {
    const location = document.getElementById("locationSelect").value;
    const sizeSelect = document.getElementById("sizeSelect");

    sizeSelect.innerHTML = '<option value="">-- Select Size --</option>';

    if (location && propertySizes[location]) {
        propertySizes[location].forEach(size => {
            const option = document.createElement("option");
            option.value = size;
            option.textContent = size;
            sizeSelect.appendChild(option);
        });
    }
}
 </script>

 <!-- service card section script start -->

 <script>
$(document).ready(function() {
    const $carousel = $('#property-carousel');
    const $bgPrimary = $('#bg-primary');
    const $bgSecondary = $('#bg-secondary');
    let isAnimating = false;

    // Initialize Carousel
    $carousel.owlCarousel({
        center: true,
        loop: true,
        margin: 20,
        dots: false,
        nav: false,
        smartSpeed: 800,
        responsive: {
            0: {
                items: 2
            },
            768: {
                items: 3
            },
            1200: {
                items: 5
            }
        }
    });

    function updateUI() {
        // Find the currently centered element
        const $centerItem = $carousel.find('.owl-item.center .nav-service-card');
        if (!$centerItem.length) return;

        const data = $centerItem.data();

        // 1. Background Crossfade Logic
        const currentBg = $bgPrimary.css('background-image');
        $bgSecondary.css('background-image', currentBg);

        gsap.set($bgPrimary, {
            opacity: 0,
            scale: 1.1
        });
        $bgPrimary.css('background-image', `url(${data.bg})`);

        gsap.to($bgPrimary, {
            opacity: 1,
            scale: 1,
            duration: 1.2,
            ease: "power2.out"
        });

        // 2. Content Animation (Split into Out/In for smoothness)
        const tl = gsap.timeline();
        tl.to("#service-card-content", {
            opacity: 0,
            x: -20,
            duration: 0.3,
            ease: "power2.in",
            onComplete: () => {
                $("#main-title").text(data.title);
                $("#main-desc").text(data.desc);
                $("#main-btn").text(data.btn);
            }
        });
        tl.to("#service-card-content", {
            opacity: 1,
            x: 0,
            duration: 0.5,
            ease: "power2.out"
        });
    }

    // Trigger on slide change
    $carousel.on('changed.owl.carousel', function(event) {
        // Small timeout ensures the 'center' class has been applied by Owl
        setTimeout(updateUI, 50);
    });

    // Better Click Handling
    $(document).on('click', '.nav-service-card', function() {
        const carouselData = $carousel.data('owl.carousel');
        const realIndex = $(this).closest('.owl-item').index();
        const clickedIndex = realIndex - carouselData._clones.length / 2;
        $carousel.trigger('to.owl.carousel', [clickedIndex, 800, true]);
    });
    // Initial Call
    updateUI();

    // --- New Feature: Drag/Swipe on Content to Move Carousel ---
    let touchStartX = 0;
    let touchEndX = 0;

    const $contentArea = $('#service-card-content');

    $contentArea.on('touchstart', function(e) {
        touchStartX = e.changedTouches[0].screenX;
    });

    $contentArea.on('touchend', function(e) {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    });

    // For Mouse Dragging (Optional but good for desktop)
    let isDragging = false;
    let startX;

    $contentArea.on('mousedown', function(e) {
        isDragging = true;
        startX = e.pageX;
    });

    $(document).on('mouseup', function(e) {
        if (!isDragging) return;
        let endX = e.pageX;
        let diff = startX - endX;

        if (Math.abs(diff) > 50) { // Threshold
            if (diff > 0) {
                $carousel.trigger('next.owl.carousel');
            } else {
                $carousel.trigger('prev.owl.carousel');
            }
        }
        isDragging = false;
    });

    function handleSwipe() {
        const threshold = 50; // Minimum distance to trigger slide
        if (touchEndX < touchStartX - threshold) {
            // Swiped Left -> Show Next
            $carousel.trigger('next.owl.carousel');
        }
        if (touchEndX > touchStartX + threshold) {
            // Swiped Right -> Show Previous
            $carousel.trigger('prev.owl.carousel');
        }
    }
});
 </script>

 <script>
$(document).ready(function() {
    const observerOptions = {
        threshold: 0.5
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateSection(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    function animateSection(element) {
        const $col = $(element);
        const endVal = parseInt($col.data('end'));
        const targetHeight = parseFloat($col.data('height')) || 1;
        const $num = $col.find('.num');
        const $bar = $col.find('.bar-fill');
        const $path = $col.find('.graph-path');

        const tl = gsap.timeline();

        // 1. Animate Number and Bar together
        tl.to({
            val: 0
        }, {
            val: endVal,
            duration: 2,
            ease: "power2.out",
            onUpdate: function() {
                // Use toLocaleString for pretty numbers (e.g., 4,000)
                $num.text(Math.ceil(this.targets()[0].val).toLocaleString());
            }
        }, 0);

        tl.to($bar, {
            scaleY: targetHeight,
            duration: 2,
            ease: "power2.out"
        }, 0);

        // 2. Draw the Graph Line (starts halfway through bar rise)
        tl.to($path, {
            strokeDashoffset: 0,
            duration: 1.2,
            ease: "sine.inOut"
        }, "-=1.2");

        // 3. Optional: Add a subtle glow pulse at the end
        tl.to($path, {
            filter: "drop-shadow(0 0 12px rgba(234, 234, 152, 0.9))",
            duration: 0.5,
            yoyo: true,
            repeat: 1
        });
    }

    document.querySelectorAll('.counter-col').forEach(col => {
        observer.observe(col);
    });
});
 </script>