// ========================================
// CAROUSEL FUNCTIONALITY
// ========================================
const carouselContainer = document.querySelector('.carousel-container');

// Only run carousel code if carousel exists on the page
if (carouselContainer) {
    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel-slide');
    const indicators = document.querySelectorAll('.indicator');
    const totalSlides = slides.length;

    // Auto-play interval (5 seconds)
    let autoPlayInterval;

    function showSlide(index) {
        // Remove active class from all slides and indicators
        slides.forEach(slide => slide.classList.remove('active'));
        indicators.forEach(indicator => indicator.classList.remove('active'));

        // Add active class to current slide and indicator
        slides[index].classList.add('active');
        indicators[index].classList.add('active');
    }

    window.changeSlide = function (direction) {
        currentSlide += direction;

        // Loop around
        if (currentSlide >= totalSlides) {
            currentSlide = 0;
        } else if (currentSlide < 0) {
            currentSlide = totalSlides - 1;
        }

        showSlide(currentSlide);
        resetAutoPlay();
    }

    window.goToSlide = function (index) {
        currentSlide = index;
        showSlide(currentSlide);
        resetAutoPlay();
    }

    function autoPlay() {
        autoPlayInterval = setInterval(() => {
            changeSlide(1);
        }, 5000); // Change slide every 5 seconds
    }

    function resetAutoPlay() {
        clearInterval(autoPlayInterval);
        autoPlay();
    }

    // Start auto-play when page loads
    autoPlay();

    // Pause auto-play on hover
    carouselContainer.addEventListener('mouseenter', () => {
        clearInterval(autoPlayInterval);
    });

    carouselContainer.addEventListener('mouseleave', () => {
        autoPlay();
    });

    // ========================================
    // KEYBOARD NAVIGATION FOR CAROUSEL
    // ========================================
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            changeSlide(-1);
        } else if (e.key === 'ArrowRight') {
            changeSlide(1);
        }
    });

    // ========================================
    // TOUCH SWIPE FOR CAROUSEL (MOBILE)
    // ========================================
    let touchStartX = 0;
    let touchEndX = 0;

    carouselContainer.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
    });

    carouselContainer.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    });

    function handleSwipe() {
        const swipeThreshold = 50;

        if (touchEndX < touchStartX - swipeThreshold) {
            // Swipe left
            changeSlide(1);
        }

        if (touchEndX > touchStartX + swipeThreshold) {
            // Swipe right
            changeSlide(-1);
        }
    }

    // ========================================
    // PERFORMANCE OPTIMIZATION
    // ========================================
    // Preload next slide image
    function preloadNextSlide() {
        const nextSlideIndex = (currentSlide + 1) % totalSlides;
        const nextSlide = slides[nextSlideIndex];
        const nextImage = nextSlide.querySelector('img');

        if (nextImage && nextImage.dataset.src) {
            const img = new Image();
            img.src = nextImage.dataset.src;
        }
    }

    // Call preload after each slide change
    setInterval(preloadNextSlide, 4000);
}

// ========================================
// SCROLL REVEAL ANIMATION
// ========================================
function revealOnScroll() {
    const reveals = document.querySelectorAll('.scroll-reveal');

    reveals.forEach(element => {
        const windowHeight = window.innerHeight;
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < windowHeight - elementVisible) {
            element.classList.add('revealed');
        }
    });
}

// Initial check
revealOnScroll();

// Check on scroll with throttling for better performance
let scrollTimeout;
window.addEventListener('scroll', () => {
    if (scrollTimeout) {
        window.cancelAnimationFrame(scrollTimeout);
    }

    scrollTimeout = window.requestAnimationFrame(() => {
        revealOnScroll();
    });
});

// ========================================
// SMOOTH SCROLL FOR NAVIGATION
// ========================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();

        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            const headerOffset = 80;
            const elementPosition = target.getBoundingClientRect().top;
            const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

            window.scrollTo({
                top: offsetPosition,
                behavior: 'smooth'
            });
        }
    });
});

// ========================================
// HEADER SCROLL EFFECT
// ========================================
let lastScroll = 0;
const header = document.querySelector('.header');

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;

    if (currentScroll <= 0) {
        header.style.boxShadow = '0 10px 15px -3px rgba(0, 0, 0, 0.1)';
    } else {
        header.style.boxShadow = '0 20px 25px -5px rgba(0, 0, 0, 0.3)';
    }

    lastScroll = currentScroll;
});

// ========================================
// LAZY LOADING FOR IMAGES (OPTIONAL)
// ========================================
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src || img.src;
                img.classList.add('loaded');
                observer.unobserve(img);
            }
        });
    });

    // Observe all images in product cards
    document.querySelectorAll('.product-image img').forEach(img => {
        imageObserver.observe(img);
    });
}

// ========================================
// SEARCH FUNCTIONALITY
// ========================================

// Product database - todos los productos disponibles
const products = [
    {
        name: 'Sofá Acero Acanalado',
        description: 'Diseño moderno con acabados acanalados de alta calidad',
        price: 'S/. 2,000.00',
        image: '/images/aceroAcanalado.jpg',
        url: '/producto/sofa-acero-acanalado'
    },
    {
        name: 'Sofá Chesterfield Seccional',
        description: 'Diseño británico único con toques de modernidad',
        price: 'S/. 3,000.00',
        image: '/images/chester.jpg',
        url: '/producto/sofa-chesterfield-seccional'
    },
    {
        name: 'Sofá Curvo',
        description: 'Ideal para espacios al aire libre',
        price: 'S/. 2,500.00',
        image: '/images/curvo.jpg',
        url: '/producto/sofa-curvo'
    },
    {
        name: 'Sofá Lineal Capitoneado',
        description: 'Combina elegancia y comodidad, estilo clásico con toques modernos',
        price: 'S/. 2,500.00',
        image: '/images/linealCapMarfil.jpg',
        url: '/producto/sofa-lineal-capitoneado'
    },
    {
        name: 'Sofá Picoloro',
        description: 'Mueble sencillo diseñado para espacios clásicos, gran comodidad y estilo',
        price: 'S/. 1,800.00',
        image: '/images/picoloro.jpg',
        url: '/producto/sofa-picoloro'
    },
    {
        name: 'Abanico Vintage',
        description: 'Diseño acanalado con estilo fino y de excelente calidad',
        price: 'S/. 1,800.00',
        image: '/images/abanico.jpg',
        url: '/producto/abanico-vintage'
    }
];

// Search modal elements
const searchIcon = document.getElementById('searchIcon');
const searchModal = document.getElementById('searchModal');
const searchModalContent = document.getElementById('searchModalContent');
const closeSearch = document.getElementById('closeSearch');
const searchInput = document.getElementById('searchInput');
const searchResults = document.getElementById('searchResults');

// Open search modal
if (searchIcon) {
    searchIcon.addEventListener('click', () => {
        searchModal.classList.remove('hidden');
        setTimeout(() => {
            searchModal.classList.remove('opacity-0');
            searchModalContent.classList.remove('scale-95');
            searchModalContent.classList.add('scale-100');
            searchInput.focus();
        }, 10);
    });
}

// Close search modal
function closeSearchModal() {
    searchModal.classList.add('opacity-0');
    searchModalContent.classList.remove('scale-100');
    searchModalContent.classList.add('scale-95');
    setTimeout(() => {
        searchModal.classList.add('hidden');
        searchInput.value = '';
        searchResults.innerHTML = '<p class="text-gray-400 text-center py-8">Escribe para buscar productos...</p>';
    }, 300);
}

if (closeSearch) {
    closeSearch.addEventListener('click', closeSearchModal);
}

// Close on outside click
if (searchModal) {
    searchModal.addEventListener('click', (e) => {
        if (e.target === searchModal) {
            closeSearchModal();
        }
    });
}

// Close on ESC key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !searchModal.classList.contains('hidden')) {
        closeSearchModal();
    }
});

// Search functionality
if (searchInput) {
    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();

        if (query === '') {
            searchResults.innerHTML = '<p class="text-gray-400 text-center py-8">Escribe para buscar productos...</p>';
            return;
        }

        // Filter products by name or description
        const filteredProducts = products.filter(product =>
            product.name.toLowerCase().includes(query) ||
            product.description.toLowerCase().includes(query)
        );

        if (filteredProducts.length === 0) {
            searchResults.innerHTML = `
                <div class="text-center py-8">
                    <i class="fa-solid fa-search text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">No se encontraron productos para "${query}"</p>
                </div>
            `;
            return;
        }

        // Display results
        searchResults.innerHTML = `
            <div class="space-y-3">
                ${filteredProducts.map(product => `
                    <a href="${product.url}" class="flex items-center space-x-4 p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                        <img src="${product.image}" alt="${product.name}" class="w-16 h-16 object-cover rounded-lg">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-800 group-hover:text-amber-600 transition-colors">${product.name}</h4>
                            <p class="text-sm text-gray-500 line-clamp-1">${product.description}</p>
                        </div>
                        <p class="font-bold text-amber-600">${product.price}</p>
                    </a>
                `).join('')}
            </div>
        `;
    });
}

console.log('🎨 Cabanillas Estilos - Website loaded successfully!');

