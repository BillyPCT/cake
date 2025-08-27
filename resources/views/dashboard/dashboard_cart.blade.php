<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Dapur On Cake</title>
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
            background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
            border: 2px solid rgba(212, 165, 116, 0.6);
            border-radius: 50%;
            color: white !important;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            position: relative;
            box-shadow: 0 5px 15px rgba(212, 165, 116, 0.4);
        }

        .cart-btn:hover {
            background: linear-gradient(135deg, #b8956a 0%, #d4a574 100%);
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(212, 165, 116, 0.6);
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: rgb(219, 168, 100);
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
            color: #e8c5a0;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            animation: slideInDown 1s ease-out;
        }

        .hero p {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.9);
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

        /* Cart Section */
        .cart-section {
            padding: 6rem 0;
            background: linear-gradient(135deg, #faf8f5 0%, #f5f2ed 100%);
            min-height: 60vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .cart-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 3rem;
            margin-top: 2rem;
        }

        .cart-items {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(212, 165, 116, 0.2);
        }

        .cart-summary {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(212, 165, 116, 0.2);
            height: fit-content;
            position: sticky;
            top: 120px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding: 1.5rem;
            background: rgba(248, 249, 250, 0.5);
            border-radius: 15px;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(212, 165, 116, 0.1);
        }

        .cart-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border-color: rgba(212, 165, 116, 0.3);
        }

        .cart-item-image {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid rgba(212, 165, 116, 0.2);
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #4a3728;
            margin-bottom: 0.5rem;
        }

        .cart-item-price {
            font-size: 1rem;
            color: #d4a574;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .cart-item-total {
            font-size: 1.1rem;
            color: #4a3728;
            font-weight: 700;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .quantity-btn {
            width: 35px;
            height: 35px;
            border: 2px solid #d4a574;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: bold;
            color: #d4a574;
        }

        .quantity-btn:hover {
            background: #d4a574;
            color: white;
            transform: scale(1.1);
        }

        .quantity-display {
            font-size: 1.1rem;
            font-weight: 700;
            color: #4a3728;
            min-width: 30px;
            text-align: center;
        }

        .remove-btn {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-left: 1rem;
        }

        .remove-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
        }

        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            color: #666;
        }

        .empty-cart i {
            font-size: 4rem;
            color: #d4a574;
            margin-bottom: 1rem;
        }

        .empty-cart h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #4a3728;
        }

        .empty-cart p {
            font-size: 1rem;
            margin-bottom: 2rem;
        }

        .continue-shopping {
            display: inline-block;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .continue-shopping:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 165, 116, 0.4);
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(212, 165, 116, 0.2);
        }

        .summary-item:last-child {
            border-bottom: none;
            font-weight: 700;
            font-size: 1.2rem;
            color: #4a3728;
        }

        .summary-label {
            color: #666;
            font-weight: 500;
        }

        .summary-value {
            color: #4a3728;
            font-weight: 600;
        }

        /* Order Status Box */
        .order-status-box {
            margin: 1.5rem 0;
            padding: 1rem;
            background: rgba(52, 152, 219, 0.1);
            border-radius: 10px;
            border-left: 4px solid #3498db;
        }

        .order-status-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .order-status-header i {
            color: #3498db;
        }

        .order-status-header strong {
            color: #2c3e50;
        }

        .order-status-text {
            color: #34495e;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .view-orders-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 1.2rem;
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .view-orders-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
            color: white;
        }

        .checkout-btn {
            width: 100%;
            padding: 1.2rem;
            background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
        }

        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(212, 165, 116, 0.4);
        }

        .checkout-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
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

            .cart-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .cart-summary {
                position: static;
                order: -1;
            }

            .cart-item {
                flex-direction: column;
                text-align: center;
            }

            .cart-item-image {
                width: 100px;
                height: 100px;
            }

            .quantity-controls {
                justify-content: center;
            }

            .user-btn {
                min-width: 150px;
                padding: 0.6rem 1rem !important;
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
                                <span class="username">{{ auth()->user()->username }}</span>
                                <span class="user-role">{{ auth()->user()->role }}</span>
                            </span>
                            <i class="dropdown-arrow">▼</i>
                        </a>
                        <div class="user-dropdown-menu">
                            <a href="/pesanan" class="dropdown-item">
                                <i class="dropdown-icon">📋</i>
                                Pesanan Saya
                            </a>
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
                            <span class="cart-count" id="cartCount">
                                {{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}
                            </span>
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
            <h1>Keranjang Belanja</h1>
            <p>Review pesanan Anda sebelum melakukan checkout</p>
        </div>
    </section>

    <!-- Cart Section -->
    <section class="cart-section">
        <div class="container">
            <div class="cart-container">
                <div class="cart-items">
                    <h2 style="color: #4a3728; margin-bottom: 2rem; font-size: 1.8rem;">
                        <i class="fas fa-shopping-cart" style="color: #d4a574; margin-right: 1rem;"></i>
                        Item Pesanan
                    </h2>
                    
                    @if(session('cart') && count(session('cart')) > 0)
                        @foreach(session('cart') as $id => $item)
                        <div class="cart-item">
                            <img src="{{ $item['image'] }}" class="cart-item-image" alt="{{ $item['name'] }}">
                            <div class="cart-item-info">
                                <div class="cart-item-name">{{ $item['name'] }}</div>
                                <div class="cart-item-price">Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                                <div class="quantity-controls">
                                    <form action="{{ route('cart.update') }}" method="POST" style="display: flex; align-items: center; gap: 0.5rem;">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">

                                        <button type="submit" name="action" value="decrease" class="quantity-btn">−</button>
                                        <span class="quantity-display">{{ $item['quantity'] }}</span>
                                        <button type="submit" name="action" value="increase" class="quantity-btn">+</button>

                                        <a href="{{ route('cart.remove', $id) }}" class="remove-btn">Hapus</a>
                                    </form>
                                </div>
                            </div>
                            <div class="cart-item-total">
                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="empty-cart">
                            <i class="fas fa-shopping-cart"></i>
                            <h3>Keranjang Kosong</h3>
                            <p>Belum ada item yang ditambahkan ke keranjang belanja Anda.</p>
                            <a href="{{ route('dashboard_menu') }}" class="continue-shopping">Lanjutkan Belanja</a>
                        </div>
                    @endif
                </div>

                <div class="cart-summary">
                    <h3 style="color: #4a3728; margin-bottom: 1.5rem; font-size: 1.5rem;">
                        <i class="fas fa-receipt" style="color: #d4a574; margin-right: 0.5rem;"></i>
                        Ringkasan Pesanan
                    </h3>
                    
                    @php
                        $subtotal = 0;
                        if (session('cart')) {
                            foreach (session('cart') as $item) {
                                $subtotal += $item['price'] * $item['quantity'];
                            }
                        }
                        $shipping = $subtotal > 0 ? 0 : 0;
                        $total = $subtotal + $shipping;
                    @endphp

                    <div class="summary-item">
                        <span class="summary-label">Pesanan ini:</span>
                        <span class="summary-value">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="summary-item">
                        <span class="summary-label">Ongkir:</span>
                        <span class="summary-value">Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="summary-item">
                        <span class="summary-label">Total:</span>
                        <span class="summary-value">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <!-- Quick Order Status -->
                    <div class="order-status-box">
                        <div class="order-status-header">
                            <i class="fas fa-info-circle"></i>
                            <strong>Status Pesanan</strong>
                        </div>
                        <p class="order-status-text">
                            Lihat status pesanan dan riwayat pembelian Anda
                        </p>
                        <a href="/pesanan" class="view-orders-btn">
                            <i class="fas fa-clipboard-list"></i>
                            Lihat Pesanan Saya
                        </a>
                    </div>

                    <form method="POST" action="{{ route('checkout') }}">
                        @csrf
                        <button type="submit" class="checkout-btn" {{ empty(session('cart')) ? 'disabled' : '' }}>
                            <i class="fas fa-credit-card" style="margin-right: 0.5rem;"></i>
                            Checkout Sekarang
                        </button>
                    </form>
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
        function toggleUserDropdown(event) {
            event.preventDefault();
            const dropdown = event.currentTarget.closest('.user-dropdown');
            dropdown.classList.toggle('active');
        }

        document.addEventListener('click', function (e) {
            const isDropdown = e.target.closest('.user-dropdown');
            document.querySelectorAll('.user-dropdown').forEach(drop => {
                if (drop !== isDropdown) drop.classList.remove('active');
            });
        });
    </script>
</body>
</html>