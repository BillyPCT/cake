<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dapur On Cake - Toko Kue Terbaik</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #333;
            background-color: #fefefe;
        }

        /* Header */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border-bottom: 1px solid rgba(212, 165, 116, 0.2);
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg,rgb(0, 0, 0) 0%,rgb(163, 119, 65) 70%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
            position: relative;
        }

        .logo::after {
            content: '🧁';
            position: absolute;
            top: -5px;
            right: -30px;
            font-size: 1.5rem;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-menu li a {
            color: #4a3728;
            text-decoration: none;
            font-weight: 600;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-menu li a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
            transition: left 0.3s ease;
            z-index: -1;
        }

        .nav-menu li a:hover::before {
            left: 0;
        }

        .nav-menu li a:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 165, 116, 0.4);
        }

        .nav-menu li a i {
            font-size: 1rem;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            padding: 0.5rem;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: linear-gradient(135deg, #d4a574 0%, #b8956a 100%);
            margin: 3px 0;
            transition: 0.3s;
            border-radius: 2px;
        }

        /* User Dropdown Styles */
.user-dropdown {
    position: relative;
}

.user-btn {
    display: flex !important;
    align-items: center;
    gap: 0.5rem;
    padding: 0.8rem 1.5rem !important;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 2px solid rgba(212, 165, 116, 0.3);
    border-radius: 25px;
    color: #4a3728 !important;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
    min-width: 180px;
    justify-content: space-between;
}

.user-btn:hover {
    background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
    color: white !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(212, 165, 116, 0.4);
    border-color: rgba(212, 165, 116, 0.6);
}

.user-icon {
    font-size: 1.2rem;
    width: 30px;
    height: 30px;
    background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.user-info {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 0.1rem;
    flex-grow: 1;
}

.username {
    font-size: 0.9rem;
    font-weight: 700;
    line-height: 1.2;
}

.user-role {
    font-size: 0.7rem;
    opacity: 0.8;
    font-weight: 400;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.dropdown-arrow {
    font-size: 0.8rem;
    transition: transform 0.3s ease;
    flex-shrink: 0;
}

.user-dropdown.active .dropdown-arrow {
    transform: rotate(180deg);
}

.user-dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    border: 1px solid rgba(212, 165, 116, 0.2);
    min-width: 200px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    z-index: 1000;
    overflow: hidden;
    margin-top: 0.5rem;
}

.user-dropdown.active .user-dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    color: #4a3728;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
    border-bottom: 1px solid rgba(212, 165, 116, 0.1);
}

.dropdown-item:hover {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    color: #d4a574;
    transform: translateX(5px);
}

.dropdown-item:last-child {
    border-bottom: none;
}

.dropdown-icon {
    font-size: 1rem;
    width: 20px;
    text-align: center;
}

.dropdown-divider {
    height: 1px;
    background: rgba(212, 165, 116, 0.2);
    margin: 0.5rem 0;
}

.logout-btn:hover {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
    color: white;
}

.logout-btn:hover .dropdown-icon {
    color: white;
}

/* Cart Icon Styles */
.cart-icon {
    position: relative;
    margin-right: 1rem;
}

.cart-btn {
    display: flex !important;
    align-items: center;
    justify-content: center;
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 2px solid rgba(212, 165, 116, 0.3);
    border-radius: 50%;
    color: #4a3728 !important;
    font-size: 1.2rem;
    transition: all 0.3s ease;
    cursor: pointer;
    text-decoration: none;
    position: relative;
}

.cart-btn:hover {
    background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
    color: white !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(212, 165, 116, 0.4);
    border-color: rgba(212, 165, 116, 0.6);
}

.cart-count {
    position: absolute;
    top: -8px;
    right: -8px;
    background:rgb(219, 168, 100);
    color: white;
    font-size: 0.75rem;
    font-weight: bold;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.cart-count.empty {
    display: none;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .user-btn {
        min-width: 150px;
        padding: 0.6rem 1rem !important;
    }
    
    .user-info {
        gap: 0.05rem;
    }
    
    .username {
        font-size: 0.8rem;
    }
    
    .user-role {
        font-size: 0.65rem;
    }
    
    .user-dropdown-menu {
        right: -20px;
        left: -20px;
        min-width: auto;
    }
    
    .nav-menu.active .user-dropdown-menu {
        position: static;
        opacity: 1;
        visibility: visible;
        transform: none;
        box-shadow: none;
        border: none;
        background: transparent;
        margin-top: 1rem;
    }
    
    .nav-menu.active .dropdown-item {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border-radius: 8px;
        margin-bottom: 0.5rem;
    }
    
    .nav-menu.active .dropdown-item:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
    }
}

/* Animation for dropdown appearance */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.user-dropdown.active .user-dropdown-menu {
    animation: slideDown 0.3s ease;
}

        /* Hero Section */
        .hero {
            background: url('{{ asset("images/herosection.jpeg") }}');
            padding: 4rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="3" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="80" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
            animation: float 20s infinite linear;
        }

        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-20px) rotate(360deg); }
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 2rem;
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 900;
            color:  #e8c5a0;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            animation: slideInDown 1s ease-out;
        }

        .hero p {
            font-size: 1.2rem;
            color: rgba(216, 172, 77, 0.9);
            margin-bottom: 2rem;
            animation: slideInUp 1s ease-out 0.3s both;
        }

        @keyframes slideInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Contact Section */
        .contact {
            padding: 6rem 0;
            background: linear-gradient(135deg, #faf8f5 0%, #f5f2ed 100%);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            margin-top: 4rem;
        }

        .contact-info {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            padding: 3rem;
            border-radius: 25px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(212, 165, 116, 0.2);
            position: relative;
            overflow: hidden;
        }

        .contact-info::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
        }

        .contact-info h3 {
            color: #4a3728;
            margin-bottom: 2rem;
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .contact-info h3 i {
            color: #d4a574;
            font-size: 2rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            border-radius: 15px;
            background: rgba(212, 165, 116, 0.05);
            transition: all 0.3s ease;
        }

        .contact-item:hover {
            background: rgba(212, 165, 116, 0.1);
            transform: translateX(5px);
        }

        .contact-item i {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .contact-item div {
            flex: 1;
        }

        .contact-item strong {
            color: #4a3728;
            font-weight: 600;
            display: block;
            margin-bottom: 0.2rem;
        }

        .contact-item span {
            color: #666;
            font-size: 0.95rem;
        }

        .contact-map {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            padding: 3rem;
            border-radius: 25px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(212, 165, 116, 0.2);
            position: relative;
            overflow: hidden;
        }

        .contact-map::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
        }

        .contact-map h3 {
            color: #4a3728;
            margin-bottom: 2rem;
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .contact-map h3 i {
            color: #d4a574;
            font-size: 2rem;
        }

        .map-container {
            width: 100%;
            height: 350px;
            border-radius: 20px;
            overflow: hidden;
            border: 3px solid rgba(212, 165, 116, 0.3);
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
            filter: saturate(0.8) contrast(1.1);
        }

        .map-note {
            margin-top: 1.5rem;
            color: #666;
            font-size: 0.9rem;
            text-align: center;
            padding: 1rem;
            background: rgba(212, 165, 116, 0.1);
            border-radius: 10px;
            border-left: 4px solid #d4a574;
        }

        /* Quick Actions */
        .quick-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .quick-action {
            flex: 1;
            padding: 1rem;
            background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
            color: white;
            text-decoration: none;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(212, 165, 116, 0.3);
        }

        .quick-action:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(212, 165, 116, 0.5);
        }

        .quick-action i {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .quick-action span {
            font-size: 0.9rem;
            font-weight: 600;
        }

        /* Footer Base */
        footer {
            background-color: #a2826c; /* warna coklat susu */
            color: white;
            padding: 1.5rem 0;
        }

        /* Container Flex Layout */
        footer .container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            align-items: center;
            justify-content: space-between;
        }

        @media (min-width: 640px) {
            footer .container {
                flex-direction: row;
            }
        }

        /* Teks */
        footer p {
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }

        /* Icon Link Style */
        footer .container a {
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        footer .container a:hover {
            transform: scale(1.1);
            opacity: 0.8;
        }

        /* Icon Size and Color */
        footer svg {
            width: 1.5rem;
            height: 1.5rem;
            fill: white;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path d="M0 0h100v100H0z" fill="none"/><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
            animation: sparkle 10s infinite linear;
        }

        @keyframes sparkle {
            0% { transform: translateX(0) translateY(0); }
            100% { transform: translateX(-100px) translateY(-100px); }
        }

        footer p {
            font-size: 1.1rem;
            position: relative;
            z-index: 2;
        }

        /* Scroll Animation Classes */
        .scroll-animate {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .scroll-animate.animate {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-animate-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .scroll-animate-left.animate {
            opacity: 1;
            transform: translateX(0);
        }

        .scroll-animate-right {
            opacity: 0;
            transform: translateX(50px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .scroll-animate-right.animate {
            opacity: 1;
            transform: translateX(0);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .hamburger {
                display: flex;
            }

            .nav-menu {
                position: fixed;
                top: 100%;
                left: 0;
                width: 100%;
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                flex-direction: column;
                padding: 2rem;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            }

            .nav-menu.active {
                transform: translateX(0);
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .contact-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .contact-info, .contact-map {
                padding: 2rem;
            }

            .map-container {
                height: 250px;
            }

            .quick-actions {
                flex-direction: column;
            }

            .quick-action {
                padding: 1.5rem;
            }
        }

        /* Floating Elements */
        .floating-element {
            position: fixed;
            pointer-events: none;
            z-index: 1;
        }

        .floating-cake {
            font-size: 2rem;
            color: rgba(212, 165, 116, 0.3);
            animation: float-cake 15s infinite ease-in-out;
        }

        @keyframes float-cake {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        /* Particle Effect */
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(212, 165, 116, 0.6);
            border-radius: 50%;
            animation: particle-float 8s infinite ease-in-out;
        }

        @keyframes particle-float {
            0%, 100% { transform: translateY(0) scale(1); opacity: 0; }
            50% { transform: translateY(-100px) scale(1.5); opacity: 1; }
        }
    </style>
</head>
<body>
    <!-- Floating Elements -->
    <div class="floating-element floating-cake" style="top: 20%; left: 5%;">🍰</div>
    <div class="floating-element floating-cake" style="top: 60%; right: 10%; animation-delay: -5s;">🧁</div>
    <div class="floating-element floating-cake" style="top: 80%; left: 15%; animation-delay: -10s;">🍪</div>

    <!-- Header -->
    <header>
        <div class="header-container">
        <a href="#" class="logo">Dapur On Cake</a>
        <nav>
            <ul class="nav-menu">
                <li><a href="dashboard_home">Home</a></li>
                <li><a href="dashboard_menu">Menu</a></li>
                <li><a href="dashboard_contactus">Contact Us</a></li>
                <!-- User Info Dropdown -->
            <li class="user-dropdown">
                <a href="#" class="user-btn" onclick="toggleUserDropdown(event)">
                    <i class="user-icon">👤</i>
                    <span class="user-info">
                        <span class="username">{{ auth()->user()->username  }}</span>
                        <span class="user-role">{{ auth()->user()->role }}</span>
                    </span>
                    <i class="dropdown-arrow">▼</i>
                </a>
                <div class="user-dropdown-menu">
                    <a href="{{route('actionlogout')}}" class="dropdown-item logout-btn">
                        <i class="dropdown-icon">🚪</i>
                        Log Out
                    </a>
                </div>
            </li>
                    <!-- Cart Icon -->
            <li class="cart-icon">
                <a href="dashboard_cart" class="cart-btn" title="Keranjang Belanja">
                    🛒
                    <span class="cart-count" id="cartCount">3</span>
                </a>
            </li>
            </ul>
        </nav>
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Hubungi Kami</h1>
            <p>Kami siap membantu Anda mewujudkan kue impian untuk momen spesial Anda</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <div class="contact-content">
                <div class="contact-info scroll-animate-left">
                    <h3><i class="fas fa-address-book"></i> Informasi Kontak</h3>
                    
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Alamat</strong>
                            <span>Komplek Ruko Springhill, Talang Klp., Kec. Alang-Alang Lebar, Kota Palembang, Sumatera Selatan 30154</span>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong>Telepon</strong>
                            <span>0857 0900 4826</span>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fab fa-whatsapp"></i>
                        <div>
                            <strong>WhatsApp</strong>
                            <span>0857 0900 4826</span>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <strong>Jam Operasional</strong>
                            <span>Senin - Minggu: 10:00 - 20:30</span>
                        </div>
                    </div>

                    <div class="quick-actions">
                        <a href="tel:+6271112345678" class="quick-action">
                            <i class="fas fa-phone"></i>
                            <span>Telepon</span>
                        </a>
                        <a href="https://wa.me/6285709004826" class="quick-action">
                            <i class="fab fa-whatsapp"></i>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>
                
                <div class="contact-map scroll-animate-right">
                    <h3><i class="fas fa-map-marked-alt"></i> Lokasi Kami</h3>
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.580075243723!2d104.69107609999999!3d-2.9363072999999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e3b757b13adb859%3A0xe0b60d91d126d3b0!2sdonat%20oncake!5e0!3m2!1sid!2sid!4v1753289755531!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                            
                    </div>
                    <div class="map-note">
                        <i class="fas fa-info-circle"></i> Klik pada peta untuk membuka di Google Maps dan mendapatkan petunjuk arah ke lokasi kami.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#a2826c] text-white py-6">
        <div class="container mx-auto px-6 flex flex-col sm:flex-row justify-between items-center">
            <p class="text-sm mb-4 sm:mb-0">© 2025 Dapur On Cake. All rights reserved.</p>

            <div class="flex space-x-6">
                <!-- Instagram -->
                <a href="https://instagram.com/donatoncake" target="_blank" class="transform transition duration-300 hover:scale-110 hover:opacity-80">
                    <svg class="w-6 h-6 fill-white" viewBox="0 0 24 24">
                        <path d="M7.75 2h8.5C19.55 2 22 4.45 22 7.75v8.5c0 3.3-2.45 5.75-5.75 5.75h-8.5C4.45 22 2 19.55 2 16.25v-8.5C2 4.45 4.45 2 7.75 2zm0 1.5C5.68 3.5 4 5.18 4 7.25v9.5C4 18.32 5.68 20 7.75 20h8.5c2.07 0 3.75-1.68 3.75-3.75v-8.5C20 5.68 18.32 4 16.25 4h-8.5zM12 7a5 5 0 110 10 5 5 0 010-10zm0 1.5a3.5 3.5 0 100 7 3.5 3.5 0 000-7zm4.88-.75a1.12 1.12 0 110 2.25 1.12 1.12 0 010-2.25z"/>
                    </svg>
                </a>

                <!-- WhatsApp -->
                <a href="https://wa.me/6285709004826" target="_blank" class="transform transition duration-300 hover:scale-110 hover:opacity-80">
                    <svg class="w-6 h-6 fill-white" viewBox="0 0 32 32">
                        <path d="M16 2.933c-7.267 0-13.067 5.867-13.067 13.067 0 2.267 0.533 4.4 1.6 6.4l-1.6 6.667 6.867-1.6c1.867 1.067 4.133 1.6 6.4 1.6 7.2 0 13.067-5.867 13.067-13.067s-5.867-13.067-13.067-13.067zM16 26.667c-2.133 0-4.133-0.533-5.867-1.6l-0.4-0.267-4.8 1.067 1.067-4.8-0.267-0.4c-0.933-1.733-1.467-3.733-1.467-5.867 0-6.267 5.067-11.333 11.333-11.333s11.333 5.067 11.333 11.333-5.067 11.333-11.333 11.333zM22.533 20.4c-0.267-0.133-1.6-0.8-1.867-0.933-0.267-0.133-0.467-0.133-0.667 0.133-0.267 0.267-0.533 0.667-0.8 0.8-0.133 0.133-0.4 0.133-0.667 0-1.867-0.8-3.2-2.133-4-4-0.133-0.267-0.133-0.533 0-0.667 0.267-0.267 0.533-0.533 0.667-0.8 0.133-0.267 0.133-0.4 0.267-0.667 0-0.267 0-0.533-0.133-0.8-0.133-0.267-0.8-2.133-1.067-2.933-0.267-0.8-0.533-0.667-0.8-0.667h-0.667c-0.267 0-0.667 0.133-1.067 0.533-0.4 0.4-1.6 1.6-1.6 4 0 2.267 1.733 4.4 1.867 4.667 0.267 0.267 3.467 5.333 8.267 5.867 0.533 0.133 0.933 0.267 1.333 0.267 1.6 0 2.267-1.6 2.4-2.267 0.133-0.667 0.133-1.333 0-1.467-0.133-0.267-0.4-0.4-0.667-0.533z"/>
                    </svg>
                </a>
            </div>
        </div>
    </footer>

    <script>
        // Scroll Animation
        function isElementPartiallyInViewport(element) {
            const rect = element.getBoundingClientRect();
            return (
                rect.top < (window.innerHeight || document.documentElement.clientHeight) &&
                rect.bottom > 0
            );
        }

        function animateOnScroll() {
            const animateElements = document.querySelectorAll('.scroll-animate, .scroll-animate-left, .scroll-animate-right');
            
            animateElements.forEach(element => {
                if (isElementPartiallyInViewport(element) && !element.classList.contains('animate')) {
                    element.classList.add('animate');
                }
            });
        }

        // Run animation on scroll
        window.addEventListener('scroll', animateOnScroll);
        
        // Run animation on page load
        window.addEventListener('load', animateOnScroll);

        // Mobile menu toggle
        const hamburger = document.querySelector('.hamburger');
        const navMenu = document.querySelector('.nav-menu');

        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
                // Close mobile menu after clicking
                navMenu.classList.remove('active');
            });
        });

        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(255, 255, 255, 0.95)';
                header.style.backdropFilter = 'blur(20px)';
            } else {
                header.style.background = 'rgba(255, 255, 255, 0.95)';
                header.style.backdropFilter = 'blur(20px)';
            }
        });

        // Create floating particles
        function createParticles() {
            const particlesContainer = document.createElement('div');
            particlesContainer.style.position = 'fixed';
            particlesContainer.style.top = '0';
            particlesContainer.style.left = '0';
            particlesContainer.style.width = '100%';
            particlesContainer.style.height = '100%';
            particlesContainer.style.pointerEvents = 'none';
            particlesContainer.style.zIndex = '1';
            document.body.appendChild(particlesContainer);

            setInterval(() => {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 2 + 's';
                particlesContainer.appendChild(particle);

                setTimeout(() => {
                    particle.remove();
                }, 8000);
            }, 2000);
        }

        // Initialize particles on load
        window.addEventListener('load', createParticles);

        // Contact item hover effects
        document.querySelectorAll('.contact-item').forEach(item => {
            item.addEventListener('mouseenter', () => {
                item.style.transform = 'translateX(10px) scale(1.02)';
            });
            
            item.addEventListener('mouseleave', () => {
                item.style.transform = 'translateX(0) scale(1)';
            });
        });

        // Quick action click effects
        document.querySelectorAll('.quick-action').forEach(action => {
            action.addEventListener('click', function(e) {
                // Create ripple effect
                const ripple = document.createElement('span');
                ripple.style.position = 'absolute';
                ripple.style.borderRadius = '50%';
                ripple.style.background = 'rgba(255,255,255,0.6)';
                ripple.style.transform = 'scale(0)';
                ripple.style.animation = 'ripple 0.6s linear';
                ripple.style.left = e.offsetX + 'px';
                ripple.style.top = e.offsetY + 'px';
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

                // User Dropdown Toggle
        function toggleUserDropdown(event) {
            event.preventDefault();
            const dropdown = document.querySelector('.user-dropdown');
            dropdown.classList.toggle('active');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('.user-dropdown');
            if (!dropdown.contains(event.target)) {
                dropdown.classList.remove('active');
            }
        });
        // Update cart count
function updateCartCount(count) {
    const cartCount = document.getElementById('cartCount');
    if (count > 0) {
        cartCount.textContent = count;
        cartCount.classList.remove('empty');
    } else {
        cartCount.classList.add('empty');
    }
}

// Example: Update cart count when items are added
// updateCartCount(5);
    </script>
</body>
</html>