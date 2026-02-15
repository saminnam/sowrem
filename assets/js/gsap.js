$(document).ready(function() {
    gsap.registerPlugin(ScrollTrigger);

    // Create the timeline
    const portalTl = gsap.timeline({
        scrollTrigger: {
            trigger: ".portal-wrapper",
            start: "top top",
            end: "+=150%", 
            pin: true,     
            scrub: 1,      
            anticipatePin: 1, // Smooths out the pinning transition
            invalidateOnRefresh: true, // Recalculates if window is resized
        }
    });

    // Explicitly define from and to states so it knows how to go back
    portalTl.fromTo(".services-card-section", 
        { 
            clipPath: "circle(0% at 50% 100%)",
            autoAlpha: 1 // Ensures it's visible to be animated
        }, 
        { 
            clipPath: "circle(150% at 50% 100%)",
            ease: "none" 
        }
    );
});