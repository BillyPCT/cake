<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Dapur On Cake</title>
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
        background-color: #faf8f5;
        padding: 2rem 0;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        padding: 3rem;
        border: 1px solid rgba(212, 165, 116, 0.2);
    }

    .header {
        text-align: center;
        margin-bottom: 3rem;
        color: #4a3728;
    }

    .header h1 {
        font-size: 2.5rem;
        color:  #d4a574;
        margin-bottom: 1rem;
    }

    .header p {
        font-size: 1.1rem;
        color: #666;
        margin-bottom: 0.5rem;
    }

    .pesanan-item {
        background: #faf8f5;
        border: 2px solid rgba(212, 165, 116, 0.2);
        border-radius: 15px;
        padding: 2rem;
        margin: 2rem 0;
        transition: all 0.3s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .pesanan-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(212, 165, 116, 0.2);
        border-color: rgba(212, 165, 116, 0.4);
    }

    .pesanan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(212, 165, 116, 0.2);
    }

    .pesanan-id {
        font-size: 1.3rem;
        font-weight: bold;
        color: #4a3728;
    }

    .status {
        padding: 0.5rem 1.5rem;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status.pending {
        background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
        color: white;
        box-shadow: 0 2px 10px rgba(212, 165, 116, 0.3);
    }

    .pesanan-item p {
        font-size: 1rem;
        color: #666;
        margin-bottom: 0.8rem;
    }

    .pesanan-item p strong {
        color: #4a3728;
    }

    .total {
        font-size: 1.2rem;
        font-weight: bold;
        color: #d4a574;
        background: rgba(212, 165, 116, 0.1);
        padding: 0.5rem 1rem;
        border-radius: 8px;
        display: inline-block;
    }

    .back-link {
        display: inline-block;
        margin: 1rem 0.5rem 0 0;
        padding: 1rem 2rem;
        background: linear-gradient(45deg, #d4a574, #e8c5a0);
        color: #4a3728;
        text-decoration: none;
        border-radius: 25px;
        font-weight: bold;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(212, 165, 116, 0.3);
    }

    .back-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 165, 116, 0.4);
    }

    .back-link.home-btn {
        background: linear-gradient(45deg, #4a3728, #6b5b4f);
        color: white;
    }

    .back-link.home-btn:hover {
        background: linear-gradient(45deg, #3a2918, #5b4b3f);
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #666;
        font-size: 1.1rem;
    }

    .empty-state::before {
        content: '🛒';
        display: block;
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    /* Animation */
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

    .pesanan-item {
        animation: fadeInUp 0.6s ease-out;
    }

    .pesanan-item:nth-child(2) { animation-delay: 0.1s; }
    .pesanan-item:nth-child(3) { animation-delay: 0.2s; }
    .pesanan-item:nth-child(4) { animation-delay: 0.3s; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🍰 Pesanan Saya</h1>
            <p>Halo, <strong>{{ auth()->user()->username }}</strong>!</p>
            <p>Total Pesanan: <strong>{{ $pesanans->count() }}</strong></p>
        </div>
        
        @if($pesanans->count() > 0)
            @foreach($pesanans as $pesanan)
                <div class="pesanan-item">
                    <div class="pesanan-header">
                        <span class="pesanan-id">Pesanan #{{ $pesanan->id }}</span>
                        <span class="status {{ $pesanan->status }}">{{ $pesanan->status }}</span>
                    </div>
                    <p><strong>Total Items:</strong> {{ $pesanan->total_items }} item</p>
                    <p class="total">Total: Rp {{ number_format($pesanan->total_price, 0, ',', '.') }}</p>
                    <p><strong>Tanggal:</strong> {{ $pesanan->created_at->format('d M Y, H:i') }}</p>
                </div>
            @endforeach
        @else
            <div class="empty-state">
                <p>Belum ada pesanan yang dibuat.</p>
                <p>Yuk mulai berbelanja di menu kami!</p>
            </div>
        @endif
        
        <a href="/dashboard_cart" class="back-link">← Kembali ke Cart</a>
        <a href="/dashboard_home" class="back-link home-btn">🏠 Home</a>
    </div>
</body>
</html>