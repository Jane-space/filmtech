// Global Variables
let currentSlide = 0;
let cart = [];
let isLoggedIn = false;
let currentUser = null;

// Sample laptop data
const laptops = [
    {
        id: 1,
        name: "MacBook Pro M3",
        category: "ultrabook",
        price: 250000,
        image: "💻",
        description: "Apple's latest MacBook Pro with M3 chip, perfect for professionals and creators."
    },
    {
        id: 2,
        name: "Dell XPS 13",
        category: "business",
        price: 120000,
        image: "💼",
        description: "Ultra-portable business laptop with premium build quality and long battery life."
    },
    {
        id: 3,
        name: "ASUS ROG Strix",
        category: "gaming",
        price: 180000,
        image: "🎮",
        description: "High-performance gaming laptop with RTX graphics and RGB lighting."
    },
    {
        id: 4,
        name: "HP Spectre x360",
        category: "ultrabook",
        price: 140000,
        image: "✨",
        description: "2-in-1 convertible laptop with stunning display and premium design."
    },
    {
        id: 5,
        name: "Lenovo ThinkPad X1",
        category: "business",
        price: 160000,
        image: "🏢",
        description: "Legendary business laptop with excellent keyboard and security features."
    },
    {
        id: 6,
        name: "MSI Gaming GE76",
        category: "gaming",
        price: 220000,
        image: "🔥",
        description: "Ultimate gaming powerhouse with latest Intel CPU and NVIDIA RTX graphics."
    },
    {
        id: 7,
        name: "Surface Laptop 5",
        category: "ultrabook",
        price: 130000,
        image: "🖥️",
        description: "Microsoft's premium laptop with touchscreen and elegant design."
    },
    {
        id: 8,
        name: "Acer Predator Helios",
        category: "gaming",
        price: 150000,
        image: "⚡",
        description: "Gaming laptop with advanced cooling and customizable RGB keyboard."
    }
};

// Detailed Brand Laptop Data
const brandLaptops = {
    hp: [
        {
            id: 'hp1',
            name: 'HP Pavilion Gaming 15',
            image: 'images/laptops/hp-pavilion.jpg',
            price: 95000,
            specs: {
                processor: 'AMD Ryzen 5 5600H',
                ram: '8GB DDR4',
                storage: '512GB SSD',
                display: '15.6" FHD IPS',
                graphics: 'NVIDIA GTX 1650',
                battery: 'Up to 8 hours',
                weight: '2.23 kg'
            },
            description: 'Perfect gaming laptop with powerful AMD processor and dedicated NVIDIA graphics'
        },
        {
            id: 'hp2',
            name: 'HP Envy x360 13',
            image: 'images/laptops/hp-envy.jpg',
            price: 120000,
            specs: {
                processor: 'AMD Ryzen 7 5700U',
                ram: '16GB DDR4',
                storage: '512GB SSD',
                display: '13.3" FHD Touch',
                graphics: 'AMD Radeon Graphics',
                battery: 'Up to 17 hours',
                weight: '1.32 kg'
            },
            description: '2-in-1 convertible laptop with premium build and all-day battery life'
        },
        {
            id: 'hp3',
            name: 'HP EliteBook 840 G8',
            image: 'images/laptops/hp-elitebook.jpg',
            price: 180000,
            specs: {
                processor: 'Intel Core i7-1165G7',
                ram: '16GB DDR4',
                storage: '1TB SSD',
                display: '14" FHD IPS',
                graphics: 'Intel Iris Xe',
                battery: 'Up to 12 hours',
                weight: '1.36 kg'
            },
            description: 'Business-grade laptop with enterprise security and premium design'
        }
    ],
    dell: [
        {
            id: 'dell1',
            name: 'Dell Inspiron 15 3000',
            image: 'images/laptops/dell-inspiron.jpg',
            price: 65000,
            specs: {
                processor: 'Intel Core i5-1035G1',
                ram: '8GB DDR4',
                storage: '256GB SSD',
                display: '15.6" FHD',
                graphics: 'Intel UHD Graphics',
                battery: 'Up to 6 hours',
                weight: '2.18 kg'
            },
            description: 'Affordable everyday laptop perfect for work and entertainment'
        },
        {
            id: 'dell2',
            name: 'Dell XPS 13 9320',
            image: 'images/laptops/dell-xps.jpg',
            price: 160000,
            specs: {
                processor: 'Intel Core i7-1260P',
                ram: '16GB LPDDR5',
                storage: '512GB SSD',
                display: '13.4" FHD+ InfinityEdge',
                graphics: 'Intel Iris Xe',
                battery: 'Up to 12 hours',
                weight: '1.27 kg'
            },
            description: 'Premium ultrabook with stunning InfinityEdge display and compact design'
        },
        {
            id: 'dell3',
            name: 'Dell Alienware m15 R7',
            image: 'images/laptops/dell-alienware.jpg',
            price: 280000,
            specs: {
                processor: 'Intel Core i9-12900HF',
                ram: '32GB DDR5',
                storage: '1TB SSD',
                display: '15.6" QHD 240Hz',
                graphics: 'NVIDIA RTX 3080 Ti',
                battery: 'Up to 4 hours',
                weight: '2.69 kg'
            },
            description: 'Ultimate gaming powerhouse with top-tier specs and alien design'
        }
    ],
    acer: [
        {
            id: 'acer1',
            name: 'Acer Aspire 5 A515',
            image: 'images/laptops/acer-aspire.jpg',
            price: 58000,
            specs: {
                processor: 'AMD Ryzen 5 5500U',
                ram: '8GB DDR4',
                storage: '256GB SSD',
                display: '15.6" FHD IPS',
                graphics: 'AMD Radeon Graphics',
                battery: 'Up to 8 hours',
                weight: '1.8 kg'
            },
            description: 'Budget-friendly laptop with solid performance for everyday tasks'
        },
        {
            id: 'acer2',
            name: 'Acer Predator Helios 300',
            image: 'images/laptops/acer-predator.jpg',
            price: 140000,
            specs: {
                processor: 'Intel Core i7-12700H',
                ram: '16GB DDR4',
                storage: '512GB SSD',
                display: '15.6" FHD 144Hz',
                graphics: 'NVIDIA RTX 3060',
                battery: 'Up to 6 hours',
                weight: '2.5 kg'
            },
            description: 'Gaming laptop with high-refresh display and advanced cooling'
        },
        {
            id: 'acer3',
            name: 'Acer Swift 3 SF314',
            image: 'images/laptops/acer-swift.jpg',
            price: 75000,
            specs: {
                processor: 'AMD Ryzen 7 5700U',
                ram: '8GB DDR4',
                storage: '512GB SSD',
                display: '14" FHD IPS',
                graphics: 'AMD Radeon Graphics',
                battery: 'Up to 11 hours',
                weight: '1.2 kg'
            },
            description: 'Ultra-portable laptop with premium metal design and long battery life'
        }
    ]
};

// DOM Elements
const slides = document.querySelectorAll('.slide');
const productsGrid = document.getElementById('productsGrid');

// Initialize the website
document.addEventListener('DOMContentLoaded', function() {
    initializeBrandCarousel();
    initializeSlideshow();
    loadProducts();
    setupEventListeners();
});

// Add a selector for the container
const brandSlides = document.querySelectorAll('.brand-slide');
const navDots = document.querySelectorAll('.nav-dot');
// CRITICAL: New selector for the container
const carouselContainer = document.querySelector('.carousel-container');


function initializeBrandCarousel() {
    // FIX: 1000ms (1 second) is too fast for a user. Changed to 6000ms (6 seconds).
    setInterval(() => {
        // Use modulus to loop the slides (already correct)
        goToBrandSlide((currentBrandSlide + 1) % brandSlides.length);
    }, 6000); 
    
    // CRITICAL: Call goToBrandSlide(0) to ensure the first slide is positioned correctly 
    // when the carousel loads, especially if slides don't have an initial 'active' class.
    goToBrandSlide(0); 
}

function goToBrandSlide(slideIndex) {
    // CRITICAL FIX: The element we transform is the container, not the individual slides.
    const totalSlides = brandSlides.length;
    
    // Safety check
    if (!carouselContainer || totalSlides === 0) return;

    // --- Dot/Indicator Logic (Keep this) ---
    // Remove active class from current dot
    if (navDots[currentBrandSlide]) {
        navDots[currentBrandSlide].classList.remove('active');
    }
    
    // Update current slide index (loop back to 0 if we pass the last slide)
    currentBrandSlide = slideIndex % totalSlides;
    
    // Add active class to new dot
    if (navDots[currentBrandSlide]) {
        navDots[currentBrandSlide].classList.add('active');
    }

    // --- SLIDING LOGIC (The Core Addition) ---
    // Calculate the distance to move the container. 
    // If currentBrandSlide is 1, offset is -100% (moves the container left by one slide width)
    const offset = -100 * currentBrandSlide;
    
    // CRITICAL: Apply the transform to the container element
    carouselContainer.style.transform = `translateX(${offset}%)`;
    
    // You no longer need the brandSlides[currentBrandSlide].classList.add/remove('active')
    // lines unless you are adding other styles (like shadow/border) to the active slide.
}
// Show Brand Page Function
function showBrandPage(brand) {
    const laptopsData = brandLaptops[brand];
    if (!laptopsData) return;
    
    // Create brand page modal
    const modal = document.createElement('div');
    modal.className = 'brand-modal';
    modal.innerHTML = `
        <div class="brand-modal-content">
            <span class="close-brand-modal" onclick="closeBrandModal()">&times;</span>
            <h2>${brand.toUpperCase()} Laptops Collection</h2>
            <div class="brand-laptops-grid">
                ${laptopsData.map(laptop => `
                    <div class="brand-laptop-card">
                        <img src="${laptop.image}" alt="${laptop.name}" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjEyMCIgdmlld0JveD0iMCAwIDIwMCAxMjAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMTIwIiBmaWxsPSIjZjBmMGYwIi8+Cjx0ZXh0IHg9IjEwMCIgeT0iNjAiIGZvbnQtZmFtaWx5PSJBcmlhbCwgc2Fucy1zZXJpZiIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzY2NiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPiR7bGFwdG9wLm5hbWV9PC90ZXh0Pgo8L3N2Zz4='">
                        <div class="laptop-info">
                            <h3>${laptop.name}</h3>
                            <p class="laptop-price">KSh ${laptop.price.toLocaleString()}</p>
                            <p class="laptop-description">${laptop.description}</p>
                            <div class="laptop-specs">
                                <h4>Specifications:</h4>
                                <ul>
                                    <li><strong>Processor:</strong> ${laptop.specs.processor}</li>
                                    <li><strong>RAM:</strong> ${laptop.specs.ram}</li>
                                    <li><strong>Storage:</strong> ${laptop.specs.storage}</li>
                                    <li><strong>Display:</strong> ${laptop.specs.display}</li>
                                    <li><strong>Graphics:</strong> ${laptop.specs.graphics}</li>
                                    <li><strong>Battery:</strong> ${laptop.specs.battery}</li>
                                    <li><strong>Weight:</strong> ${laptop.specs.weight}</li>
                                </ul>
                            </div>
                            <div class="laptop-actions">
                                <button class="add-to-cart-brand" onclick="addBrandLaptopToCart('${laptop.id}', '${brand}')">
                                    ${isLoggedIn ? 'Add to Cart' : 'Sign In to Purchase'}
                                </button>
                                <button class="whatsapp-inquiry" onclick="inquireViaWhatsApp('${laptop.name}', ${laptop.price})">
                                    <i class="fab fa-whatsapp"></i> Inquire
                                </button>
                            </div>
                        </div>
                    </div>
                `).join('')}
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    modal.style.display = 'block';
}

function closeBrandModal() {
    const modal = document.querySelector('.brand-modal');
    if (modal) {
        modal.remove();
    }
}

function addBrandLaptopToCart(laptopId, brand) {
    if (!isLoggedIn) {
        showLogin();
        return;
    }
    
    const laptop = brandLaptops[brand].find(l => l.id === laptopId);
    if (!laptop) return;
    
    const existingItem = cart.find(item => item.id === laptopId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({...laptop, quantity: 1});
    }
    
    updateCartDisplay();
    showSuccessMessage(`${laptop.name} added to cart!`);
}

function inquireViaWhatsApp(laptopName, price) {
    const message = `Hi! I'm interested in the ${laptopName} priced at KSh ${price.toLocaleString()}. Can you provide more details?`;
    const whatsappUrl = `https://wa.me/+254745498167?text=${encodeURIComponent(message)}`;
    window.open(whatsappUrl, '_blank');
}

// Slideshow Functions
function initializeSlideshow() {
    // Auto-advance slideshow every 5 seconds
    setInterval(nextSlide, 5000);
}

function changeSlide(direction) {
    slides[currentSlide].classList.remove('active');
    
    if (direction === 1) {
        currentSlide = (currentSlide + 1) % slides.length;
    } else {
        currentSlide = currentSlide === 0 ? slides.length - 1 : currentSlide - 1;
    }
    
    slides[currentSlide].classList.add('active');
}

function nextSlide() {
    changeSlide(1);
}

// Product Functions
function loadProducts(filter = 'all') {
    let filteredLaptops = filter === 'all' ? laptops : laptops.filter(laptop => laptop.category === filter);
    
    productsGrid.innerHTML = '';
    
    filteredLaptops.forEach(laptop => {
        const productCard = createProductCard(laptop);
        productsGrid.appendChild(productCard);
    });
}

function createProductCard(laptop) {
    const card = document.createElement('div');
    card.className = 'product-card';
    card.innerHTML = `
        <div class="product-image">${laptop.image}</div>
        <div class="product-info">
            <h3>${laptop.name}</h3>
            <p>${laptop.description}</p>
            <div class="product-price">KSh ${laptop.price.toLocaleString()}</div>
            <button class="add-to-cart" onclick="addToCart(${laptop.id})">
                ${isLoggedIn ? 'Add to Cart' : 'Sign In to Purchase'}
            </button>
        </div>
    `;
    return card;
}

function filterProducts(category) {
    // Update active filter button
    document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Load filtered products
    loadProducts(category);
}

// Cart Functions
function addToCart(laptopId) {
    if (!isLoggedIn) {
        showLogin();
        return;
    }
    
    const laptop = laptops.find(l => l.id === laptopId);
    const existingItem = cart.find(item => item.id === laptopId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({...laptop, quantity: 1});
    }
    
    updateCartDisplay();
    showSuccessMessage('Item added to cart!');
}

function removeFromCart(laptopId) {
    cart = cart.filter(item => item.id !== laptopId);
    updateCartDisplay();
}

function updateCartDisplay() {
    const cartItems = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');
    
    if (cart.length === 0) {
        cartItems.innerHTML = '<p>Your cart is empty</p>';
        cartTotal.textContent = '0';
        return;
    }
    
    let total = 0;
    cartItems.innerHTML = '';
    
    cart.forEach(item => {
        total += item.price * item.quantity;
        const cartItem = document.createElement('div');
        cartItem.className = 'cart-item';
        cartItem.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; border-bottom: 1px solid #eee;">
                <div>
                    <h4>${item.name}</h4>
                    <p>KSh ${item.price.toLocaleString()} x ${item.quantity}</p>
                </div>
                <button onclick="removeFromCart(${item.id})" style="background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer;">Remove</button>
            </div>
        `;
        cartItems.appendChild(cartItem);
    });
    
    cartTotal.textContent = total.toLocaleString();
}

// Authentication Functions
function showLogin() {
    document.getElementById('loginModal').style.display = 'block';
    document.getElementById('registerModal').style.display = 'none';
}

function closeLogin() {
    document.getElementById('loginModal').style.display = 'none';
}

function showRegister() {
    document.getElementById('registerModal').style.display = 'block';
    document.getElementById('loginModal').style.display = 'none';
}

function closeRegister() {
    document.getElementById('registerModal').style.display = 'none';
}

function handleLogin(event) {
    event.preventDefault();
    const form = event.target;
    const email = form.querySelector('input[type="email"]').value;
    const password = form.querySelector('input[type="password"]').value;
    
    // Simple validation (in real app, this would connect to backend)
    if (email && password) {
        isLoggedIn = true;
        currentUser = { email: email, name: email.split('@')[0] };
        
        // Update UI
        updateAuthUI();
        closeLogin();
        showSuccessMessage(`Welcome back, ${currentUser.name}!`);
        
        // Reload products to show cart buttons
        loadProducts();
    } else {
        showErrorMessage('Please fill in all fields');
    }
}

function handleRegister(event) {
    event.preventDefault();
    const form = event.target;
    const name = form.querySelector('input[type="text"]').value;
    const email = form.querySelector('input[type="email"]').value;
    const phone = form.querySelector('input[type="tel"]').value;
    const password = form.querySelector('input[type="password"]').value;
    
    // Simple validation (in real app, this would connect to backend)
    if (name && email && phone && password) {
        isLoggedIn = true;
        currentUser = { name: name, email: email, phone: phone };
        
        // Update UI
        updateAuthUI();
        closeRegister();
        showSuccessMessage(`Welcome to FilmTech Enterprise, ${currentUser.name}!`);
        
        // Reload products to show cart buttons
        loadProducts();
    } else {
        showErrorMessage('Please fill in all fields');
    }
}

function updateAuthUI() {
    const signInLink = document.querySelector('a[onclick="showLogin()"]');
    if (isLoggedIn && currentUser) {
        signInLink.innerHTML = `${currentUser.name} | <span onclick="logout()">Logout</span>`;
    } else {
        signInLink.innerHTML = 'Sign In';
        signInLink.onclick = showLogin;
    }
}

function logout() {
    isLoggedIn = false;
    currentUser = null;
    cart = [];
    updateAuthUI();
    updateCartDisplay();
    loadProducts();
    showSuccessMessage('Logged out successfully!');
}

// Cart Modal Functions
function showCart() {
    document.getElementById('cartModal').style.display = 'block';
    updateCartDisplay();
}

function closeCart() {
    document.getElementById('cartModal').style.display = 'none';
}

function proceedToCheckout() {
    if (cart.length === 0) {
        showErrorMessage('Your cart is empty!');
        return;
    }
    
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const message = `Hi! I'd like to purchase the following laptops from FilmTech Enterprise:\n\n${cart.map(item => `${item.name} x${item.quantity} - KSh ${(item.price * item.quantity).toLocaleString()}`).join('\n')}\n\nTotal: KSh ${total.toLocaleString()}`;
    
    const whatsappUrl = `https://wa.me/+254745498167?text=${encodeURIComponent(message)}`;
    window.open(whatsappUrl, '_blank');
    
    closeCart();
}

// WhatsApp Function
function openWhatsApp() {
    const message = "Hi! I'm interested in your laptop collection. Can you help me find the perfect laptop?";
    const whatsappUrl = `https://wa.me/+254745498167?text=${encodeURIComponent(message)}`;
    window.open(whatsappUrl, '_blank');
}

// Contact Form Function
function submitContactForm(event) {
    event.preventDefault();
    const form = event.target;
    const name = form.querySelector('input[type="text"]').value;
    const email = form.querySelector('input[type="email"]').value;
    const message = form.querySelector('textarea').value;
    
    if (name && email && message) {
        // In a real application, you would send this to your backend
        showSuccessMessage('Thank you for your message! We will get back to you soon.');
        form.reset();
        
        // Optional: Send to WhatsApp
        const whatsappMessage = `New contact form submission:\nName: ${name}\nEmail: ${email}\nMessage: ${message}`;
        const whatsappUrl = `https://wa.me/+254745498167?text=${encodeURIComponent(whatsappMessage)}`;
        // window.open(whatsappUrl, '_blank');
    } else {
        showErrorMessage('Please fill in all fields');
    }
}

// Utility Functions
function scrollToProducts() {
    document.getElementById('products').scrollIntoView({ 
        behavior: 'smooth' 
    });
}

function showSuccessMessage(message) {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'success-message';
    messageDiv.textContent = message;
    messageDiv.style.position = 'fixed';
    messageDiv.style.top = '100px';
    messageDiv.style.right = '20px';
    messageDiv.style.zIndex = '3000';
    messageDiv.style.maxWidth = '300px';
    
    document.body.appendChild(messageDiv);
    
    setTimeout(() => {
        messageDiv.remove();
    }, 3000);
}

function showErrorMessage(message) {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'error-message';
    messageDiv.textContent = message;
    messageDiv.style.position = 'fixed';
    messageDiv.style.top = '100px';
    messageDiv.style.right = '20px';
    messageDiv.style.zIndex = '3000';
    messageDiv.style.maxWidth = '300px';
    
    document.body.appendChild(messageDiv);
    
    setTimeout(() => {
        messageDiv.remove();
    }, 3000);
}

// Event Listeners Setup
function setupEventListeners() {
    // Close modals when clicking outside
    window.addEventListener('click', function(event) {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
    });
    
    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href.startsWith('#') && href.length > 1) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
    
    // Mobile menu toggle
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
    
    // Add cart icon to navigation
    addCartIcon();
}

function addCartIcon() {
    const navMenu = document.querySelector('.nav-menu');
    const cartIcon = document.createElement('li');
    cartIcon.innerHTML = '<a href="#" onclick="showCart()">🛒 Cart (<span id="cartCount">0</span>)</a>';
    navMenu.appendChild(cartIcon);
    
    // Update cart count
    setInterval(() => {
        const cartCount = document.getElementById('cartCount');
        if (cartCount) {
            cartCount.textContent = cart.reduce((sum, item) => sum + item.quantity, 0);
        }
    }, 1000);
}

// Keyboard Navigation
document.addEventListener('keydown', function(event) {
    // Close modals with Escape key
    if (event.key === 'Escape') {
        document.querySelectorAll('.modal').forEach(modal => {
            modal.style.display = 'none';
        });
    }
    
    // Navigate slides with arrow keys
    if (event.key === 'ArrowLeft') {
        changeSlide(-1);
    } else if (event.key === 'ArrowRight') {
        changeSlide(1);
    }
});

// Search Functionality (bonus feature)
function addSearchFunctionality() {
    const searchBar = document.createElement('div');
    searchBar.innerHTML = `
        <div style="text-align: center; margin: 2rem 0;">
            <input type="text" id="searchInput" placeholder="Search laptops..." style="padding: 10px; border: 2px solid #4a90e2; border-radius: 25px; width: 300px; font-size: 1rem;">
            <button onclick="searchLaptops()" style="padding: 10px 20px; background: #4a90e2; color: white; border: none; border-radius: 25px; margin-left: 10px; cursor: pointer;">Search</button>
        </div>
    `;
    
    const productsSection = document.getElementById('products');
    const productsContainer = productsSection.querySelector('.container');
    productsContainer.insertBefore(searchBar, productsContainer.querySelector('.product-filter'));
}

function searchLaptops() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const filteredLaptops = laptops.filter(laptop => 
        laptop.name.toLowerCase().includes(searchTerm) || 
        laptop.description.toLowerCase().includes(searchTerm)
    );
    
    productsGrid.innerHTML = '';
    filteredLaptops.forEach(laptop => {
        const productCard = createProductCard(laptop);
        productsGrid.appendChild(productCard);
    });
    
    if (filteredLaptops.length === 0) {
        productsGrid.innerHTML = '<p style="text-align: center; color: #666; font-size: 1.2rem;">No laptops found matching your search.</p>';
    }
}

// Add search functionality on load
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(addSearchFunctionality, 100);
});

// Performance optimization - Lazy loading for images
function lazyLoadImages() {
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// Initialize lazy loading
document.addEventListener('DOMContentLoaded', lazyLoadImages);
