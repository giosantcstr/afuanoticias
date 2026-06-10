/**
 * Afuá Notícias - Main JavaScript
 *
 * @package Afua_Noticias
 */

(function() {
    'use strict';
    
    // DOM Ready
    document.addEventListener('DOMContentLoaded', function() {
        
        // Mobile Menu Toggle
        const menuToggle = document.querySelector('.menu-toggle');
        const navMenu = document.querySelector('.nav-menu');
        
        if (menuToggle && navMenu) {
            menuToggle.addEventListener('click', function() {
                navMenu.classList.toggle('toggled');
                
                const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
                menuToggle.setAttribute('aria-expanded', !expanded);
            });
        }
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (navMenu && navMenu.classList.contains('toggled')) {
                if (!event.target.closest('.main-navigation') && !event.target.closest('.menu-toggle')) {
                    navMenu.classList.remove('toggled');
                    if (menuToggle) {
                        menuToggle.setAttribute('aria-expanded', 'false');
                    }
                }
            }
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                if (href !== '#' && href !== '#0') {
                    const target = document.querySelector(href);
                    
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
        
        // Lazy load images
        if ('IntersectionObserver' in window) {
            const lazyImages = document.querySelectorAll('img[loading="lazy"]');
            
            const imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            });
            
            lazyImages.forEach(function(img) {
                imageObserver.observe(img);
            });
        }
        
        // Add animation class when elements come into view
        const animateOnScroll = document.querySelectorAll('.noticia-card, .noticia-lista-item');
        
        if ('IntersectionObserver' in window && animateOnScroll.length > 0) {
            const animationObserver = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animated');
                    }
                });
            }, {
                threshold: 0.1
            });
            
            animateOnScroll.forEach(function(element) {
                animationObserver.observe(element);
            });
        }
        
        // Search form enhancement
        const searchField = document.querySelector('.search-field');
        
        if (searchField) {
            searchField.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            searchField.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        }
        
        // Newsletter form (basic validation)
        const newsletterForm = document.querySelector('.widget-newsletter form');
        
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                const emailInput = this.querySelector('input[type="email"]');
                
                if (emailInput && !emailInput.value.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
                    e.preventDefault();
                    alert('Por favor, insira um e-mail válido.');
                    emailInput.focus();
                }
            });
        }
        
        // Back to top functionality (if button exists)
        const backToTop = document.querySelector('.back-to-top');
        
        if (backToTop) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    backToTop.classList.add('visible');
                } else {
                    backToTop.classList.remove('visible');
                }
            });
            
            backToTop.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
        
        // Sticky header shadow on scroll
        const header = document.querySelector('.site-header');
        
        if (header) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            });
        }
        
    });
    
})();
