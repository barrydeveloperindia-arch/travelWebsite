/**
 * ITO Holidays - Luxury Interactions
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Sticky Navigation Blur Effect
    const navbar = document.getElementById('navbar');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // 2. Smooth Scroll for Anchor Links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if(targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if(targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // 3. Simple Mobile Menu Toggle
    const mobileBtn = document.querySelector('.mobile-menu-btn');
    const navLinks = document.querySelector('.nav-links');

    if(mobileBtn && navLinks) {
        mobileBtn.addEventListener('click', () => {
            // Very simple inline display toggle for mobile
            if(navLinks.style.display === 'flex') {
                navLinks.style.display = 'none';
            } else {
                navLinks.style.display = 'flex';
                navLinks.style.flexDirection = 'column';
                navLinks.style.position = 'absolute';
                navLinks.style.top = '100%';
                navLinks.style.left = '0';
                navLinks.style.width = '100%';
                navLinks.style.background = 'rgba(10, 25, 47, 0.95)';
                navLinks.style.padding = '2rem';
                navLinks.style.backdropFilter = 'blur(10px)';
            }
        });
    }

    // 4. Contact Form Lead Generation
    const leadForm = document.getElementById('lead-form');
    if(leadForm) {
        leadForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('lead-btn');
            btn.innerHTML = 'Sending securely...';
            btn.style.opacity = '0.7';
            
            // Simulate network request (integrate EmailJS/Formspree here)
            setTimeout(() => {
                leadForm.style.display = 'none';
                const successMsg = document.getElementById('lead-success');
                successMsg.style.display = 'block';
                successMsg.classList.add('animate-fade-in');
            }, 1200);
        });
    }
});
