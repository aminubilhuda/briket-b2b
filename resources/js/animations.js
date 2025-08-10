// resources/js/animations.js

// Register ScrollTrigger plugin
gsap.registerPlugin(ScrollTrigger);

// Animate elements when they come into view
document.addEventListener('DOMContentLoaded', function() {
    // Animate home page statistics
    const stats = document.querySelectorAll('.stat-item');
    if (stats.length > 0) {
        stats.forEach((stat, index) => {
            gsap.from(stat, {
                scrollTrigger: {
                    trigger: stat,
                    start: "top 80%",
                    toggleActions: "play none none none"
                },
                y: 50,
                opacity: 0,
                duration: 0.8,
                delay: index * 0.2
            });
        });
    }

    // Animate product cards
    const productCards = document.querySelectorAll('.product-card');
    if (productCards.length > 0) {
        productCards.forEach((card, index) => {
            gsap.from(card, {
                scrollTrigger: {
                    trigger: card,
                    start: "top 85%",
                    toggleActions: "play none none none"
                },
                y: 30,
                opacity: 0,
                duration: 0.6,
                delay: index * 0.1
            });
        });
    }

    // Animate process steps
    const processSteps = document.querySelectorAll('.process-step');
    if (processSteps.length > 0) {
        processSteps.forEach((step, index) => {
            gsap.from(step, {
                scrollTrigger: {
                    trigger: step,
                    start: "top 85%",
                    toggleActions: "play none none none"
                },
                x: index % 2 === 0 ? -50 : 50,
                opacity: 0,
                duration: 0.7,
                delay: index * 0.1
            });
        });
    }

    // Animate timeline items
    const timelineItems = document.querySelectorAll('.timeline-item');
    if (timelineItems.length > 0) {
        timelineItems.forEach((item, index) => {
            gsap.from(item, {
                scrollTrigger: {
                    trigger: item,
                    start: "top 80%",
                    toggleActions: "play none none none"
                },
                y: 40,
                opacity: 0,
                duration: 0.8,
                delay: index * 0.2
            });
        });
    }

    // Animate gallery items
    const galleryItems = document.querySelectorAll('.gallery-item');
    if (galleryItems.length > 0) {
        galleryItems.forEach((item, index) => {
            gsap.from(item, {
                scrollTrigger: {
                    trigger: item,
                    start: "top 85%",
                    toggleActions: "play none none none"
                },
                scale: 0.8,
                opacity: 0,
                duration: 0.6,
                delay: index * 0.1
            });
        });
    }
});