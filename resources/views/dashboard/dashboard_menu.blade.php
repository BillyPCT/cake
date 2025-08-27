<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Dapur On Cake</title>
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

.order-button {
    z-index: 10;
    position: relative;
    pointer-events: auto;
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

        /* Page Header */
        .page-header {
            background: url('{{ asset("images/herosection.jpeg") }}');
            padding: 4rem 0;
            text-align: center;
        }

        .page-header h1 {
            font-size: 3rem;
            color: #e2a677ff;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .page-header p {
            font-size: 1.2rem;
            color: #91694aff;
            max-width: 600px;
            margin: 0 auto;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* Menu Categories */
        .menu-category {
            padding: 3rem 0;
            border-bottom: 1px solid #eee;
        }

        .menu-category:last-child {
            border-bottom: none;
        }

        .category-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .category-header h2 {
            font-size: 2.5rem;
            color: #4a3728;
            margin-bottom: 1rem;
        }

        .category-header p {
            font-size: 1.1rem;
            color: #666;
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        /* Product Card */
        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .product-image {
            height: 200px;
            background: linear-gradient(45deg, #f0d5b7, #e8c5a0);
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(212, 165, 116, 0.1), rgba(232, 197, 160, 0.1));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .product-card:hover .product-image::before {
            opacity: 1;
        }

        .product-info {
            padding: 2rem;
        }

        .product-name {
            font-size: 1.4rem;
            font-weight: bold;
            color: #4a3728;
            margin-bottom: 0.5rem;
        }

        .product-price {
            font-size: 1.3rem;
            font-weight: bold;
            color: #d4a574;
            margin-bottom: 1rem;
        }

        .product-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .detail-item {
            background: #faf8f5;
            padding: 0.75rem;
            border-radius: 10px;
            text-align: center;
        }

        .detail-label {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 0.25rem;
        }

        .detail-value {
            font-weight: bold;
            color: #4a3728;
        }

        .status-ready {
            color: #28a745;
        }

        .status-po {
            color: #ffc107;
        }

        .status-out {
            color: #dc3545;
        }

        .product-description {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }

        .order-button {
            width: 100%;
            background: linear-gradient(45deg, #d4a574, #e8c5a0);
            color: #4a3728;
            padding: 1rem;
            border: none;
            border-radius: 15px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .order-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 165, 116, 0.4);
        }

        .order-button:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }

        /* Stock Badge */
        .stock-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.9);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            backdrop-filter: blur(10px);
        }

        .stock-low {
            color: #dc3545;
        }

        .stock-medium {
            color: #ffc107;
        }

        .stock-high {
            color: #28a745;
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

        /* Responsive Design */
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

            .page-header h1 {
                font-size: 2rem;
            }

            .category-header h2 {
                font-size: 2rem;
            }

            .product-grid {
                grid-template-columns: 1fr;
            }

            .product-details {
                grid-template-columns: 1fr;
            }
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

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        .fade-in-up-delay {
            animation: fadeInUp 0.6s ease-out 0.2s both;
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
    <!-- Tambahkan ini sebelum </head> -->
<script src="https://cdn.tailwindcss.com"></script>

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

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="fade-in-up">Menu Dapur On Cake</h1>
            <p class="fade-in-up-delay">Temukan berbagai pilihan kue lezat yang dibuat dengan cinta dan bahan-bahan premium</p>
        </div>
    </section>

    <!-- Menu Categories -->
    <main>
        <!-- Donat Section -->
        <section class="menu-category" id="donat">
    <div class="container">
        <div class="category-header">
            <h2>🍩 Aneka Donat</h2>
            <p>Donat segar dan lembut dengan berbagai topping menarik</p>
        </div>

        <div class="product-grid">
            @foreach ($data as $item)
                <div class="product-card">
                    <div class="product-image">
                        <img src="{{ asset('storage/' . $item->gambarproduk) }}" 
                             alt="{{ $item->namaproduk }}">
                    </div>

                    {{-- Badge stok --}}
                    <div class="stock-badge 
                        {{ $item->stok > 5 ? 'stock-high' : ($item->stok > 0 ? 'stock-medium' : 'stock-low') }}">
                        Stok: {{ $item->stok }} packs
                    </div>

                    <div class="product-info">
                        <h3 class="product-name">{{ $item->namaproduk }}</h3>
                        <div class="product-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>

                        <div class="product-details">
                            <div class="detail-item">
                                <div class="detail-label">Status</div>
                                <div class="detail-value 
                                    {{ strtolower($item->status) == 'ready' ? 'status-ready' : 'status-sold' }}">
                                    {{ $item->status }}
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Stok</div>
                                <div class="detail-value">{{ $item->stok }} packs</div>
                            </div>
                        </div>

                        <p class="product-description">
                            {{ $item->deskripsi_produk }}
                        </p>

                        <!-- FORM UNTUK PESAN -->
                        <form action="{{ route('add.to.cart') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{ $item->id }}">
                            <input type="hidden" name="name" value="{{ $item->namaproduk }}">
                            <input type="hidden" name="price" value="{{ $item->harga }}">
                            <input type="hidden" name="quantity" value="1">
                            <input type="hidden" name="image" value="{{ asset('storage/' . $item->gambarproduk) }}">

                            <button type="submit" class="order-button">Pesan Sekarang</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>


        <!-- Kue Section -->
        <section class="menu-category" id="roti">
            <div class="container">
                <div class="category-header">
                    <h2>🍞 Aneka Kue</h2>
                    <p>Kue manis dan lembut dengan berbagai varian rasa</p>
                </div>
                <div class="product-grid">
                    <div class="product-card">
                        <div class="product-image">
                        <img src="{{ asset('images/kuekaramel.jpeg') }}" alt="Donat kustom ulang tahun">
                    </div>
                        <div class="stock-badge stock-low">Stok:  0</div>
                        <div class="product-info">
                            <h3 class="product-name">Kue Karamel</h3>
                            <div class="product-price">Rp 75.000,00</div>
                            <div class="product-details">
                                <div class="detail-item">
                                    <div class="detail-label">Status</div>
                                    <div class="detail-value status-po">PO 1 Hari</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Stok</div>
                                    <div class="detail-value">0</div>
                                </div>
                            </div>
                            <p class="product-description">Bolu karamel sejenis bolu panggang yang manis dengan tekstur unik.</p>
                            <!-- FORM UNTUK PESAN -->
                <form action="{{ route('add.to.cart') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="kue1">
                    <input type="hidden" name="name" value="Kue Karamel">
                    <input type="hidden" name="price" value="75000">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="image" value="{{ asset('images/kuekaramel.jpeg') }}">

                    <button type="submit" class="order-button">Pre-Order</button>
                </form> 
        </div>
    </div>

                    <div class="product-card">
                        <div class="product-image">
                        <img src="{{ asset('images/kuepandan.jpeg') }}" alt="Donat kustom ulang tahun">
                    </div>
                        <div class="stock-badge stock-low">Stok:  0</div>
                        <div class="product-info">
                            <h3 class="product-name">Kue Pandan</h3>
                            <div class="product-price">Rp 55.000,00</div>
                            <div class="product-details">
                                <div class="detail-item">
                                    <div class="detail-label">Status</div>
                                    <div class="detail-value status-po">PO 1 Hari</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Stok</div>
                                    <div class="detail-value">0</div>
                                </div>
                            </div>
                            <p class="product-description">Kue bolu yang bertekstur ringan dan lembut dengan rasa pandan yang sangat khas dan wangi.</p>
                            <!-- FORM UNTUK PESAN -->
                <form action="{{ route('add.to.cart') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="kue2">
                    <input type="hidden" name="name" value="Kue Pandan">
                    <input type="hidden" name="price" value="55000">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="image" value="{{ asset('images/kuepandan.jpeg') }}">

                    <button type="submit" class="order-button">Pre-Order</button>
                </form> 
        </div>
    </div>

                    <div class="product-card">
                        <div class="product-image">
                        <img src="{{ asset('images/ketanhitam.jpeg') }}" alt="Donat kustom ulang tahun">
                    </div>
                        <div class="stock-badge stock-low">Stok:  0</div>
                        <div class="product-info">
                            <h3 class="product-name">Ketan hitam</h3>
                            <div class="product-price">Rp 50.000,00</div>
                            <div class="product-details">
                                <div class="detail-item">
                                    <div class="detail-label">Status</div>
                                    <div class="detail-value status-po">PO 1 Hari</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Stok</div>
                                    <div class="detail-value">0</div>
                                </div>
                            </div>
                            <p class="product-description">Kue ketan hitam dengan rasa yang enak, lezat, dan lembut.</p>
                            <!-- FORM UNTUK PESAN -->
                <form action="{{ route('add.to.cart') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="kue3">
                    <input type="hidden" name="name" value="Ketan hitam">
                    <input type="hidden" name="price" value="50000">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="image" value="{{ asset('images/ketanhitam.jpeg') }}">

                    <button type="submit" class="order-button">Pre-Order</button>
                </form> 
        </div>
    </div>

                    <div class="product-card">
                        <div class="product-image">
                        <img src="{{ asset('images/kuemarmer.jpeg') }}" alt="Donat kustom ulang tahun">
                    </div>
                        <div class="stock-badge stock-low">Stok:  0</div>
                        <div class="product-info">
                            <h3 class="product-name">Kue marmer</h3>
                            <div class="product-price">Rp 95.000,00</div>
                            <div class="product-details">
                                <div class="detail-item">
                                    <div class="detail-label">Status</div>
                                    <div class="detail-value status-po">PO 1 Hari</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Stok</div>
                                    <div class="detail-value">0</div>
                                </div>
                            </div>
                            <p class="product-description">Kue berupa campuran kue vanila dan cokelat, sebagian besar adalah vanila, dengan corak garis-garis dari cokelat.</p>
                            <!-- FORM UNTUK PESAN -->
                <form action="{{ route('add.to.cart') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="kue4">
                    <input type="hidden" name="name" value="Kue marmer">
                    <input type="hidden" name="price" value="95000">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="image" value="{{ asset('images/kuemarmer.jpeg') }}">

                    <button type="submit" class="order-button">Pre-Order</button>
                </form> 
        </div>
    </div>

                    <div class="product-card">
                        <div class="product-image">
                        <img src="{{ asset('images/bolukojo.jpeg') }}" alt="Donat kustom ulang tahun">
                    </div>
                        <div class="stock-badge stock-low">Stok:  0</div>
                        <div class="product-info">
                            <h3 class="product-name">Bolu Kojo</h3>
                            <div class="product-price">Rp 95.000,00</div>
                            <div class="product-details">
                                <div class="detail-item">
                                    <div class="detail-label">Status</div>
                                    <div class="detail-value status-po">PO 1 Hari</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Stok</div>
                                    <div class="detail-value">0</div>
                                </div>
                            </div>
                            <p class="product-description">Kue Kojo dengan tekstur ringan dan lembut, berpadu rasa pandan yang khas dan aroma harum yang menggugah selera.</p>
                            <!-- FORM UNTUK PESAN -->
                <form action="{{ route('add.to.cart') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="kue5">
                    <input type="hidden" name="name" value="Bolu kojo">
                    <input type="hidden" name="price" value="95000">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="image" value="{{ asset('images/bolukojo.jpeg') }}">

                    <button type="submit" class="order-button">Pre-Order</button>
                </form> 
        </div>
    </div>

                    <div class="product-card">
                        <div class="product-image">
                        <img src="{{ asset('images/kuetape.jpeg') }}" alt="Donat kustom ulang tahun">
                    </div>
                        <div class="stock-badge stock-low">Stok:  0</div>
                        <div class="product-info">
                            <h3 class="product-name">Kue tape</h3>
                            <div class="product-price">Rp 65.000,00</div>
                            <div class="product-details">
                                <div class="detail-item">
                                    <div class="detail-label">Status</div>
                                    <div class="detail-value status-po">PO 1 Hari</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Stok</div>
                                    <div class="detail-value">0</div>
                                </div>
                            </div>
                            <p class="product-description">Kue Tape dengan cita rasa manis dan sedikit asam khas tape singkong, memberikan sensasi legit yang unik dan nikmat di setiap gigitan.</p>
                            <!-- FORM UNTUK PESAN -->
                <form action="{{ route('add.to.cart') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="kue6">
                    <input type="hidden" name="name" value="Kue tape">
                    <input type="hidden" name="price" value="65000">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="image" value="{{ asset('images/kuetape.jpeg') }}">

                    <button type="submit" class="order-button">Pre-Order</button>
                </form> 
        </div>
    </div>

                    <div class="product-card">
                        <div class="product-image">
                        <img src="{{ asset('images/kueulangtahun1.jpeg') }}" alt="Donat kustom ulang tahun">
                    </div>
                        <div class="stock-badge stock-low">Stok:  0</div>
                        <div class="product-info">
                            <h3 class="product-name">Kue ulang tahun (size 18)</h3>
                            <div class="product-price">Rp 150.000,00</div>
                            <div class="product-details">
                                <div class="detail-item">
                                    <div class="detail-label">Status</div>
                                    <div class="detail-value status-po">PO 1 Hari</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Stok</div>
                                    <div class="detail-value">0</div>
                                </div>
                            </div>
                            <p class="product-description">Kue ulang tahun bisa custom dengan tampilan yang cantik untuk orang spesial!</p>
                            <!-- FORM UNTUK PESAN -->
                <form action="{{ route('add.to.cart') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="kue7">
                    <input type="hidden" name="name" value="Kue ulang tahun (size 18)">
                    <input type="hidden" name="price" value="150000">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="image" value="{{ asset('images/kueulangtahun1.jpeg') }}">

                    <button type="submit" class="order-button">Pre-Order</button>
                </form> 
        </div>
    </div>
    
                <div class="product-card">
                        <div class="product-image">
                        <img src="{{ asset('images/kuesus.jpeg') }}" alt="Donat kustom ulang tahun">
                    </div>
                        <div class="stock-badge stock-low">Stok:  0</div>
                        <div class="product-info">
                            <h3 class="product-name">Sus vla susu 6 pcs</h3>
                            <div class="product-price">Rp 11.000,00</div>
                            <div class="product-details">
                                <div class="detail-item">
                                    <div class="detail-label">Status</div>
                                    <div class="detail-value status-po">PO 1 Hari</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Stok</div>
                                    <div class="detail-value">0</div>
                                </div>
                            </div>
                            <p class="product-description">Kulit sus yang gurih dan lembut berpadu dengan vla susu yang creamy dan manis</p>
                            <!-- FORM UNTUK PESAN -->
                <form action="{{ route('add.to.cart') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="kue8">
                    <input type="hidden" name="name" value="Sus vla susu 6 pcs">
                    <input type="hidden" name="price" value="11000">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="image" value="{{ asset('images/kuesus.jpeg') }}">

                    <button type="submit" class="order-button">Pre-Order</button>
                </form> 
        </div>
    </div>

                <div class="product-card">
                        <div class="product-image">
                        <img src="{{ asset('images/brownieskukus.jpeg') }}" alt="Donat kustom ulang tahun">
                    </div>
                        <div class="stock-badge stock-low">Stok:  0</div>
                        <div class="product-info">
                            <h3 class="product-name">Brownies kukus keju dan mesis</h3>
                            <div class="product-price">Rp 30.000,00</div>
                            <div class="product-details">
                                <div class="detail-item">
                                    <div class="detail-label">Status</div>
                                    <div class="detail-value status-po">PO 1 Hari</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Stok</div>
                                    <div class="detail-value">0</div>
                                </div>
                            </div>
                            <p class="product-description">Brownies kukus dengan topping keju dan mesis yang gurih dengan tekstur yang lembut.</p>
                            <!-- FORM UNTUK PESAN -->
                <form action="{{ route('add.to.cart') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="kue9">
                    <input type="hidden" name="name" value="Brownies kukus keju dan mesis">
                    <input type="hidden" name="price" value="30000">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="image" value="{{ asset('images/brownieskukus.jpeg') }}">

                    <button type="submit" class="order-button">Pre-Order</button>
                </form> 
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