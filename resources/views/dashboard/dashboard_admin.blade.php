<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Dapur On Cake</title>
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
    background-color: #faf8f5;
    min-height: 100vh;
    padding: 20px;
}

.admin-container {
    max-width: 1400px;
    margin: 0 auto;
}

.admin-header {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(212, 165, 116, 0.2);
}

.admin-title {
    color: #4a3728;
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-align: center;
}

.admin-title i {
    color: #d4a574 !important;
}

.admin-subtitle {
    color: #666;
    text-align: center;
    font-size: 1.1rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border: 2px solid rgba(212, 165, 116, 0.2);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(212, 165, 116, 0.2);
    border-color: rgba(212, 165, 116, 0.4);
}

.stat-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    color: #d4a574 !important;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: #4a3728 !important;
}

.stat-label {
    color: #666;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.orders-section {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: 2px solid rgba(212, 165, 116, 0.2);
}

.section-title {
    color: #4a3728;
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.section-title i {
    color: #d4a574;
}

.table-wrapper {
    overflow-x: auto;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 1rem;
    text-align: left;
    border-bottom: 1px solid rgba(212, 165, 116, 0.1);
}

th {
    background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
    color: #4a3728;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.9rem;
    letter-spacing: 0.5px;
}

tr:hover {
    background: rgba(212, 165, 116, 0.05);
}

.status-badge {
    display: inline-block;
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-pending {
    background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
    color: #4a3728;
}

.status-processing {
    background: linear-gradient(135deg, #87CEEB 0%, #4682B4 100%);
    color: white;
}

.status-completed {
    background: linear-gradient(135deg, #90EE90 0%, #32CD32 100%);
    color: #2e7d32;
}

.status-cancelled {
    background: linear-gradient(135deg, #FFB6C1 0%, #DC143C 100%);
    color: white;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.btn {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    font-family: 'Georgia', serif;
}

.btn-primary {
    background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
    color: #4a3728;
    border: 1px solid rgba(212, 165, 116, 0.3);
}

.btn-success {
    background: linear-gradient(135deg, #90EE90 0%, #32CD32 100%);
    color: #2e7d32;
}

.btn-danger {
    background: linear-gradient(135deg, #FFB6C1 0%, #DC143C 100%);
    color: white;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(212, 165, 116, 0.3);
}

.logout-btn {
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #4a3728 0%, #6b5b4f 100%);
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    z-index: 1000;
    font-family: 'Georgia', serif;
    box-shadow: 0 4px 15px rgba(74, 55, 40, 0.3);
}

.logout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(74, 55, 40, 0.4);
}

.empty-state {
    text-align: center;
    padding: 3rem;
    color: #666;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    color: #d4a574;
    opacity: 0.5;
}

.empty-state h3 {
    color: #4a3728;
    margin-bottom: 0.5rem;
}

.success-message, .error-message {
    padding: 1rem 1.5rem;
    border-radius: 15px;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.success-message {
    background: rgba(144, 238, 144, 0.1);
    border: 2px solid rgba(50, 205, 50, 0.3);
    color: #2e7d32;
}

.error-message {
    background: rgba(255, 182, 193, 0.1);
    border: 2px solid rgba(220, 20, 60, 0.3);
    color: #c62828;
}

.items-cell {
    max-width: 300px;
    font-size: 0.9rem;
    line-height: 1.4;
}

.item-line {
    margin-bottom: 0.3rem;
    padding: 0.2rem 0;
    border-bottom: 1px solid rgba(212, 165, 116, 0.1);
}

.item-line:last-child {
    border-bottom: none;
}

.item-line strong {
    color: #4a3728;
}

.item-line small {
    color: #666;
}

select.btn {
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 0.5rem center;
    background-size: 1rem;
    padding-right: 2rem;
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

.stat-card {
    animation: fadeInUp 0.6s ease-out;
}

.stat-card:nth-child(1) { animation-delay: 0.1s; }
.stat-card:nth-child(2) { animation-delay: 0.2s; }
.stat-card:nth-child(3) { animation-delay: 0.3s; }
.stat-card:nth-child(4) { animation-delay: 0.4s; }

@media (max-width: 768px) {
    .admin-title {
        font-size: 2rem;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    table {
        font-size: 0.8rem;
    }

    th, td {
        padding: 0.5rem;
    }

    .logout-btn {
        position: static;
        margin-bottom: 1rem;
        align-self: flex-start;
    }

    .action-buttons {
        flex-direction: column;
    }
}
</style>
</head>
<body>
    <a href="{{route('actionlogout')}}" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i>
        Logout
    </a>

    <div class="admin-container">
        <div class="admin-header">
            <h1 class="admin-title">
                <i class="fas fa-tachometer-alt" style="color: #3498db;"></i>
                Dashboard Admin
            </h1>
            <p class="admin-subtitle">Dapur On Cake - Data Pesanan & Statistik</p>

            <div style="text-align:center; margin-bottom: 2rem;">
            <a href="{{ route('auth.daftaradmin') }}" class="btn btn-primary" style="padding:1rem 2rem; font-size:1rem;">
                <i class="fas fa-user-plus"></i> Tambah Admin
            </a>
      
          
        </div>

        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="color: #3498db;">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-number" style="color: #3498db;">
                    {{ $totalOrders ?? $pesanans->count() }}
                </div>
                <div class="stat-label">Total Pesanan</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="color: #f39c12;">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number" style="color: #f39c12;">
                    {{ $pendingOrders ?? $pesanans->where('status', 'pending')->count() }}
                </div>
                <div class="stat-label">Pending</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="color: #27ae60;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number" style="color: #27ae60;">
                    {{ $completedOrders ?? $pesanans->where('status', 'completed')->count() }}
                </div>
                <div class="stat-label">Selesai</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="color: #e74c3c;">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stat-number" style="color: #e74c3c;">
                    Rp {{ number_format($totalRevenue ?? $pesanans->where('status', 'completed')->sum('total_price'), 0, ',', '.') }}
                </div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>

        <!-- Orders Section -->
        <div class="orders-section">
            <h2 class="section-title">
                <i class="fas fa-list"></i>
                Daftar Pesanan
            </h2>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($pesanans && $pesanans->count() > 0)
                <div class="table-wrapper">
                    <table>
                        
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Customer</th>
                                <th>Items Pesanan</th>
                                <th>Total Items</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pesanans as $index => $pesanan)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $pesanan->customer_name }}</strong>
                                    </td>
                                    <td class="items-cell">
                                        @if($pesanan->items)
                                            @php
                                                $items = json_decode($pesanan->items, true) ?? [];
                                            @endphp
                                            @if(is_array($items) && count($items) > 0)
                                                @foreach($items as $item)
                                                    <div class="item-line">
                                                        <strong>{{ $item['name'] ?? 'Item' }}</strong><br>
                                                        <small>{{ $item['quantity'] ?? 1 }}x - Rp {{ number_format(($item['price'] ?? 0), 0, ',', '.') }}</small>
                                                    </div>
                                                @endforeach
                                            @else
                                                <em>Data tidak tersedia</em>
                                            @endif
                                        @else
                                            <em>Data tidak tersedia</em>
                                        @endif
                                    </td>
                                    <td>{{ $pesanan->total_items ?? 0 }} item</td>
                                    <td><strong>Rp {{ number_format($pesanan->total_price ?? 0, 0, ',', '.') }}</strong></td>
                                    <td>
                                        <span class="status-badge status-{{ $pesanan->status ?? 'pending' }}">
                                            {{ ucfirst($pesanan->status ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td>{{ $pesanan->created_at ? $pesanan->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                                    <td>
                                        <div class="action-buttons">
                                            <!-- Update Status Form -->
                                            <form action="{{ route('pesanan.updateStatus', $pesanan->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="btn btn-primary" onchange="this.form.submit()">
                                                    <option value="pending" {{ ($pesanan->status ?? 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="processing" {{ ($pesanan->status ?? '') == 'processing' ? 'selected' : '' }}>Processing</option>
                                                    <option value="completed" {{ ($pesanan->status ?? '') == 'completed' ? 'selected' : '' }}>Completed</option>
                                                    <option value="cancelled" {{ ($pesanan->status ?? '') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                </select>
                                            </form>
                                            
                                            <!-- Delete Form -->
                                            <form action="{{ route('pesanan.destroy', $pesanan->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <h3>Belum ada pesanan</h3>
                                        <p>Pesanan akan muncul di sini setelah customer melakukan checkout.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>Belum ada pesanan</h3>
                    <p>Pesanan akan muncul di sini setelah customer melakukan checkout.</p>
                </div>
            @endif
        </div>

        <br>
        <!-- <div class="orders-section">
    <h2 class="section-title">
        <i class="fas fa-list"></i>
        Daftar Menu Produk
    </h2>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="success-message">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

        <div class="table-wrapper">
            <table>
            <a href="{{ route('menu.menu') }}" class="btn btn-primary" style="padding:1rem 2rem; font-size:1rem;">
                <i class="fa fa-birthday-cake"></i> Tambah Menu
            </a>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Gambar Produk</th>
                        <th>Deskripsi Produk</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($data as $menu)

                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $menu->namaproduk }}</strong></td>
                            <td>
                                @if($menu->gambarproduk)
                                    <img src="{{ asset('storage/'.$menu->gambarproduk) }}" alt="Gambar Produk" width="80">
                                @else
                                    <em>Tidak ada gambar</em>
                                @endif
                            </td>
                            <td>{{ $menu->deskripsiproduk ?? '-' }}</td>
                            <td>{{ $menu->stok }}</td>
                            <td>
                                <span class="status-badge status-{{ $menu->status }}">
                                    {{ ucfirst($menu->status) }}
                                </span>
                            </td>
                            <td>{{ $menu->created_at ? $menu->created_at->format('d/m/Y H:i') : '-' }}</td>
                            <td>
                                <div class="action-buttons">
                                    <!-- Edit -->
                                    <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                </tbody>
            </table>
        </div>
    
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>Belum ada menu</h3>
            <p>Silakan tambahkan produk baru terlebih dahulu.</p>
        </div>
        </div> -->

    </div>
</body>
</html>