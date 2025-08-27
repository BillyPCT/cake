<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun Admin - Dapur On Cake</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Georgia', serif;
            background-color: #faf8f5;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
        }
        h2 {
            text-align: center;
            color: #4a3728;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #4a3728;
        }
        input {
            width: 100%;
            padding: 0.8rem;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-family: 'Georgia', serif;
        }
        button {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #d4a574 0%, #e8c5a0 100%);
            color: #4a3728;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 1rem;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(212,165,116,0.3);
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 1rem;
            color: #666;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2><i class="fas fa-user-plus"></i> Buat Akun Admin</h2>
        <form action="{{ route('admin.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nama Admin</label>
                <input type="text" id="name" name="name" required placeholder="Masukkan nama admin">
            </div>
            <div class="form-group">
                <label for="email">Email Admin</label>
                <input type="email" id="email" name="email" required placeholder="Masukkan email admin">
            </div>
            <div class="form-group">
                <label for="password">Password Admin</label>
                <input type="password" id="password" name="password" required placeholder="Masukkan password">
            </div>
            <button type="submit"><i class="fas fa-save"></i> Simpan</button>
        </form>
        <a href="{{ route('dashboard.admin') }}" class="back-link">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
