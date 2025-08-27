<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dapur On Cake - Toko Kue Terbaik</title>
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
            background-size: cover;
            background-position: center;
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
        }

        .hero-content {
            max-width: 800px;
            padding: 0 2rem;
            animation: fadeInUp 1s ease-out;
        }

        .hero h1 {
            color: #e8c5a0;
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero p {
            color: #000000ff;
            font-size: 1.3rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 2px rgba(255, 255, 255, 1);
        }

        .cta-button {
            background: linear-gradient(45deg, #d4a574, #e8c5a0);
            color: #4a3728;
            padding: 1rem 2rem;
            border: none;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(212, 165, 116, 0.3);
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(212, 165, 116, 0.4);
        }

        /* About Section */
        .about {
            padding: 5rem 0;
            background-color: #faf8f5;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about-text h2 {
            font-size: 2.5rem;
            color: #4a3728;
            margin-bottom: 1rem;
        }

        .about-text p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #666;
            margin-bottom: 1.5rem;
        }

        .about-image {
            text-align: center;
        }

        .about-image::before {
            content: '';
            display: inline-block;
            width: 300px;
            height: 300px;
            background: linear-gradient(45deg, #d4a574, #e8c5a0);
            border-radius: 50%;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        /* Products Section */
        .products {
            padding: 5rem 0;
            background-color: white;
        }

        .products h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #4a3728;
            margin-bottom: 3rem;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        .product-image {
            height: 200px;
            background: linear-gradient(45deg, #f0d5b7, #e8c5a0);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #4a3728;
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-info h3 {
            font-size: 1.3rem;
            color: #4a3728;
            margin-bottom: 0.5rem;
        }

        .product-info p {
            color: #666;
            margin-bottom: 1rem;
        }

        .product-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #d4a574;
        }

        /* Carousel Section */
        .carousel-section {
            padding: 5rem 0;
            background-color: #faf8f5;
        }

        .carousel-section h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #4a3728;
            margin-bottom: 3rem;
        }

        .carousel-container {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .carousel-track {
            display: flex;
            transition: transform 0.5s ease;
        }

        .carousel-slide {
            min-width: 100%;
            display: flex;
            align-items: center;
            background: white;
            padding: 2rem;
        }

        .slide-content {
            display: flex;
            align-items: center;
            gap: 3rem;
            width: 100%;
        }

        .slide-image {
            flex: 1;
            height: 300px;
            background: linear-gradient(45deg, #f0d5b7, #e8c5a0);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: #4a3728;
        }

        .slide-info {
            flex: 1;
            padding-left: 2rem;
        }

        .slide-info h3 {
            font-size: 2rem;
            color: #4a3728;
            margin-bottom: 1rem;
        }

        .slide-info p {
            font-size: 1.1rem;
            color: #666;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .slide-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #d4a574;
            margin-bottom: 2rem;
        }

        .slide-button {
            background: linear-gradient(45deg, #d4a574, #e8c5a0);
            color: #4a3728;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .slide-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(212, 165, 116, 0.3);
        }

        .carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.9);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.5rem;
            color: #4a3728;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .carousel-nav:hover {
            background: white;
            transform: translateY(-50%) scale(1.1);
        }

        .carousel-nav.prev {
            left: 20px;
        }

        .carousel-nav.next {
            right: 20px;
        }

        .carousel-dots {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ddd;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .dot.active {
            background: #d4a574;
        }

        /* Contact Section */
        .contact {
            padding: 5rem 0;
            background-color: #faf8f5;
        }

        .contact h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #4a3728;
            margin-bottom: 3rem;
        }

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        .contact-info {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .contact-info h3 {
            color: #4a3728;
            margin-bottom: 1rem;
        }

        .contact-info p {
            color: #666;
            margin-bottom: 1rem;
        }

        .contact-form {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #4a3728;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e8c5a0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #d4a574;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn {
            background: linear-gradient(45deg, #d4a574, #e8c5a0);
            color: #4a3728;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(212, 165, 116, 0.3);
        }

        /* GoFood Section Enhanced */
.gofood-section {
    padding: 6rem 0;
    background: linear-gradient(rgba(15, 76, 58, 0.8), rgba(147, 214, 163, 0.8)), url('{{ asset("images/gofood.jpeg") }}');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    position: relative;
    overflow: hidden;
}

.gofood-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800"><circle fill="rgba(255,255,255,0.05)" cx="200" cy="150" r="100"/><circle fill="rgba(255,255,255,0.03)" cx="800" cy="300" r="150"/><circle fill="rgba(255,255,255,0.04)" cx="1000" cy="600" r="120"/></svg>');
    background-size: cover;
    opacity: 0.6;
}

.gofood-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
    position: relative;
    z-index: 2;
}

.gofood-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
    min-height: 500px;
}

.gofood-text {
    color: white;
    animation: slideInLeft 1s ease-out;
}

.gofood-text h2 {
    font-size: 3rem;
    margin-bottom: 1.5rem;
    font-weight: 800;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    line-height: 1.2;
}

.gofood-text p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
    line-height: 1.6;
}

.gofood-features {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    color: rgba(255,255,255,0.9);
}

.feature-item::before {
    content: '✓';
    background: rgba(255,255,255,0.2);
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: bold;
    flex-shrink: 0;
}

.gofood-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.gofood-btn {
    background: linear-gradient(45deg, #d4a574, #e8c5a0);
    color: #4a3728;
    padding: 1rem 2rem;
    border: none;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 20px rgba(212, 165, 116, 0.3);
    position: relative;
    overflow: hidden;
}

.gofood-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.gofood-btn:hover::before {
    left: 100%;
}

.gofood-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 25px rgba(212, 165, 116, 0.4);
}

.gofood-btn-secondary {
    background: transparent;
    border: 2px solid rgba(255,255,255,0.3);
    color: white;
    backdrop-filter: blur(10px);
}

.gofood-btn-secondary:hover {
    background: rgba(255,255,255,0.1);
    border-color: rgba(255,255,255,0.5);
}

.gofood-visual {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: slideInRight 1s ease-out;
}

.gofood-phone {
    position: relative;
    width: 300px;
    height: 600px;
    background: linear-gradient(145deg, #1a1a1a, #2d2d2d);
    border-radius: 30px;
    padding: 20px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    animation: float 3s ease-in-out infinite;
}


.gofood-screen {
    width: 100%;
    height: 100%;
    border-radius: 20px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0; /* Hapus padding */
}

.gofood-screen img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 20px;
}

.floating-icons {
    position: absolute;
    width: 100%;
    height: 100%;
    pointer-events: none;
}

.floating-icon {
    position: absolute;
    font-size: 2rem;
    opacity: 0.3;
    animation: floatIcon 4s ease-in-out infinite;
}

.floating-icon:nth-child(1) {
    top: 10%;
    left: 20%;
    animation-delay: 0s;
}

.floating-icon:nth-child(2) {
    top: 30%;
    right: 15%;
    animation-delay: -1s;
}

.floating-icon:nth-child(3) {
    bottom: 20%;
    left: 10%;
    animation-delay: -2s;
}

.floating-icon:nth-child(4) {
    bottom: 40%;
    right: 20%;
    animation-delay: -3s;
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-20px);
    }
}

@keyframes floatIcon {
    0%, 100% {
        transform: translateY(0) rotate(0deg);
    }
    50% {
        transform: translateY(-30px) rotate(180deg);
    }
}

        /* Footer Base */
        footer {
            background-color: #a2826c; 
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


        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Scroll Animation Classes */
        .scroll-animate {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease;
        }

        .scroll-animate.animate {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-animate-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.8s ease;
        }

        .scroll-animate-left.animate {
            opacity: 1;
            transform: translateX(0);
        }

        .scroll-animate-right {
            opacity: 0;
            transform: translateX(50px);
            transition: all 0.8s ease;
        }

        .scroll-animate-right.animate {
            opacity: 1;
            transform: translateX(0);
        }

        .scroll-animate-fade {
            opacity: 0;
            transition: all 1s ease;
        }

        .scroll-animate-fade.animate {
            opacity: 1;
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
                background-color: #d4a574;
                flex-direction: column;
                padding: 2rem;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .nav-menu.active {
                transform: translateX(0);
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .about-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .contact-content {
                grid-template-columns: 1fr;
            }

            .product-grid {
                grid-template-columns: 1fr;
            }

            .slide-content {
                flex-direction: column;
                text-align: center;
            }

            .slide-info {
                padding-left: 0;
                margin-top: 2rem;
            }

            .carousel-nav {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }

            .carousel-nav.prev {
                left: 10px;
            }

            .carousel-nav.next {
                right: 10px;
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
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Dapur On Cake</h1>
            <p>Jajanan lezat buatan tangan dengan cinta dan dedikasi. Rasakan kelezatan yang tak terlupakan di setiap gigitan.</p>
            <a href="dashboard_menu" class="cta-button">Lihat Menu Kami</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="about scroll-animate">
        <div class="container">
            <div class="about-content">
                <div class="about-text scroll-animate-left">
                    <h2>About Us</h2>
                    <p>Dapur On Cake adalah toko jajanan manis yang berdedikasi untuk menyajikan jajanan berkualitas tinggi dengan rasa yang autentik. Kami menggunakan bahan-bahan premium dan resep tradisional yang telah diwariskan turun-temurun.</p>
                    <p>Setiap makanan yang kami buat adalah hasil dari perpaduan sempurna antara tradisi dan inovasi, menciptakan pengalaman kuliner yang tak terlupakan untuk setiap pelanggan.</p>
                    <a href="dashboard_contactus" class="cta-button">Hubungi Kami</a>
                </div>
                    <img src="{{ asset('images/donatlucu.PNG') }}" alt="Tentang Dapur On Cake" style="width: 100%; height: auto; border-radius: 12px;"><!-- Placeholder for image -->
                </div>
            </div>
        </div>
    </section>

    <!-- Carousel Section -->
    <section class="carousel-section scroll-animate" id="featured">
        <div class="container">
            <h2>Menu Spesial Kami</h2>
            <div class="carousel-container">
                <div class="carousel-track">

    <div class="carousel-slide">
        <div class="slide-content">
            <div class="slide-image">
                <img src="{{ asset('images/brownieskukus.jpeg') }}" alt="Cupcake Tower" style="width: 100%; height: auto; border-radius: 10px;">
            </div>
            <div class="slide-info">
                <h3>Brownies kukus keju dan mesis</h3>
                <p>Brownies kukus dengan topping keju dan mesis yang gurih dengan tekstur yang lembut.</p>
                <div class="slide-price">Rp 30.000,00</div>
                <button class="slide-button">Pesan Sekarang</button>
            </div>
        </div>
    </div>

<div class="carousel-slide">
    <div class="slide-content">
        <div class="slide-image">
            <img src="{{ asset('images/kuepandan.jpeg') }}" alt="Cupcake Tower" style="width: 100%; height: auto; border-radius: 10px;">
        </div>
        <div class="slide-info">
            <h3>Kue pandan</h3>
            <p>Kue bolu yang bertekstur ringan dan lembut dengan rasa pandan yang sangat khas dan wangi.</p>
            <div class="slide-price">Rp 55.000,00</div>
            <button class="slide-button">Pesan Sekarang</button>
        </div>
    </div>
</div>

<div class="carousel-slide">
    <div class="slide-content">
        <div class="slide-image">
            <img src="{{ asset('images/kuekaramel.jpeg') }}" alt="Cupcake Tower" style="width: 100%; height: auto; border-radius: 10px;">
        </div>
        <div class="slide-info">
            <h3>Kue karamel</h3>
            <p>Bolu karamel sejenis bolu panggang yang manis dengan tekstur unik.</p>
            <div class="slide-price">Rp 75.000,00</div>
            <button class="slide-button">Pesan Sekarang</button>
        </div>
    </div>
</div>

<div class="carousel-slide">
    <div class="slide-content">
        <div class="slide-image">
            <img src="{{ asset('images/ketanhitam.jpeg') }}" alt="Cupcake Tower" style="width: 100%; height: auto; border-radius: 10px;">
        </div>
        <div class="slide-info">
            <h3>Ketan hitam</h3>
            <p>Kue ketan hitam dengan rasa yang enak, lezat, dan lembut.</p>
            <div class="slide-price">Rp 50.000,00</div>
            <button class="slide-button">Pesan Sekarang</button>
        </div>
    </div>
</div>
                </div>
                <button class="carousel-nav prev" onclick="moveCarousel(-1)">❮</button>
                <button class="carousel-nav next" onclick="moveCarousel(1)">❯</button>
            </div>
            <div class="carousel-dots">
                <span class="dot active" onclick="currentSlide(1)"></span>
                <span class="dot" onclick="currentSlide(2)"></span>
                <span class="dot" onclick="currentSlide(3)"></span>
                <span class="dot" onclick="currentSlide(4)"></span>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products scroll-animate" id="menu">
        <div class="container">
            <h2>Menu Favorit Kami</h2>
            <div class="product-grid">
                <div class="product-card scroll-animate">
                    <div class="product-image">
                    <img src="{{ asset('images/donat1.jpeg') }}" alt="Kue Ulang Tahun">
                    </div>
                    <div class="product-info">
                        <h3>Donat Kentang Topping Crumble 12 pcs</h3>
                        <p>Bisa pilih topping crumble matcha, tiramisu, red velvet, dan oreo</p>
                        <div class="product-price">Rp 50.000,00</div>
                    </div>
                </div>
                <div class="product-card scroll-animate">
                    <div class="product-image">
                    <img src="{{ asset('images/donat2.jpeg') }}" alt="Kue Ulang Tahun">
                    </div>
                    <div class="product-info">
                        <h3>Donat mix crumble jadul 12 pcs</h3>
                        <p>Crumble (greentea, oreo, red velvet, dan tiramisu). Jadul (Coklat mesis, coklat kacang, keju, dan gula halus). Bisa pilih topping.</p>
                        <div class="product-price">Rp 51.000,00</div>
                    </div>
                </div>
                <div class="product-card scroll-animate">
                    <div class="product-image">
                    <img src="{{ asset('images/donat5.jpeg') }}" alt="Kue Ulang Tahun">
                    </div>
                    <div class="product-info">
                        <h3>Donat Kustom Ulang Tahun</h3>
                        <p>Kue ulang tahun custom dengan berbagai pilihan rasa dan dekorasi menarik</p>
                        <div class="product-price">Rp 50.000,00</div>
                    </div>
                </div>
                <div class="product-card scroll-animate">
                    <div class="product-image">
                    <img src="{{ asset('images/donat3.jpeg') }}" alt="Kue Ulang Tahun">
                    </div>
                    <div class="product-info">
                        <h3>Donat coklat 6 pcs</h3>
                        <p>Donat lembut dengan topping mesis melimpah</p>
                        <div class="product-price">Rp 26.000,00</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- GoFood Section Enhanced -->
<section class="gofood-section scroll-animate" id="gofood">
    <div class="floating-icons">
        <div class="floating-icon">🍰</div>
        <div class="floating-icon">🧁</div>
        <div class="floating-icon">🍪</div>
        <div class="floating-icon">🎂</div>
    </div>
    
    <div class="gofood-container">
        <div class="gofood-content">
            <div class="gofood-text">
                <h2>Pesan Mudah via GoFood!</h2>
                <p>Nikmati kelezatan kue dari Dapur On Cake langsung dari aplikasi GoFood. Delivery cepat, rasa tetap lezat!</p>
                
                <div class="gofood-features">
                    <div class="feature-item">Delivery Cepat</div>
                    <div class="feature-item">Kualitas Terjamin</div>
                    <div class="feature-item">Harga Terjangkau</div>
                    <div class="feature-item">Promo Menarik</div>
                </div>
                
                <div class="gofood-buttons">
                    <a href="https://gofood.link/a/zx46qNQ" target="_blank" class="gofood-btn">
                        🛵 Pesan Sekarang
                    </a>
                    <a href="dashboard_menu" class="gofood-btn gofood-btn-secondary">
                        📋 Lihat Menu
                    </a>
                </div>
            </div>
            
            <div class="gofood-visual">
                <div class="gofood-phone">
                    <div class="gofood-screen">
                        <img src="{{ asset('images/ssgojek.jpeg') }}" alt="GoFood Screenshot" style="width: 100%; height: 100%; object-fit: cover; border-radius: 20px;">
                    </div>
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
        // Carousel functionality
        let currentSlideIndex = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.dot');
        const totalSlides = slides.length;
        let carouselInterval;

        function showSlide(index) {
            const track = document.querySelector('.carousel-track');
            track.style.transform = `translateX(-${index * 100}%)`;
            
            // Update dots
            dots.forEach(dot => dot.classList.remove('active'));
            dots[index].classList.add('active');
            
            currentSlideIndex = index;
        }

        function moveCarousel(direction) {
            currentSlideIndex += direction;
            
            if (currentSlideIndex >= totalSlides) {
                currentSlideIndex = 0;
            } else if (currentSlideIndex < 0) {
                currentSlideIndex = totalSlides - 1;
            }
            
            showSlide(currentSlideIndex);
        }

        function currentSlide(index) {
            showSlide(index - 1);
        }

        // Auto-play carousel
        function startCarousel() {
            carouselInterval = setInterval(() => {
                moveCarousel(1);
            }, 5000); // Change slide every 5 seconds
        }

        function stopCarousel() {
            clearInterval(carouselInterval);
        }

        // Start auto-play when page loads
        document.addEventListener('DOMContentLoaded', () => {
            startCarousel();
        });

        // Pause on hover
        const carouselContainer = document.querySelector('.carousel-container');
        carouselContainer.addEventListener('mouseenter', stopCarousel);
        carouselContainer.addEventListener('mouseleave', startCarousel);

        // Scroll Animation
        function isElementPartiallyInViewport(element) {
            const rect = element.getBoundingClientRect();
            return (
                rect.top < (window.innerHeight || document.documentElement.clientHeight) &&
                rect.bottom > 0
            );
        }

        function animateOnScroll() {
            const animateElements = document.querySelectorAll('.scroll-animate, .scroll-animate-left, .scroll-animate-right, .scroll-animate-fade');
            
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

        // Form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Terima kasih! Pesanan Anda telah diterima. Kami akan segera menghubungi Anda.');
            this.reset();
        });

        // Add scroll effect to header
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.style.backgroundColor = 'rgba(212, 165, 116, 0.95)';
                header.style.backdropFilter = 'blur(10px)';
            } else {
                header.style.backgroundColor = '';
                header.style.backdropFilter = '';
            }
        });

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