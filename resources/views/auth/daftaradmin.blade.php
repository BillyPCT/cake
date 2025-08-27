<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style> 
        .h1 {
            font-family: 'Georgia', serif;
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg,rgb(0, 0, 0) 0%,rgb(163, 119, 65) 70%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
            position: relative;
        }
    </style>
</head>
<body class="font-sans text-gray-900 antialiased">
    <body class="font-sans text-gray-900 antialiased flex flex-col min-h-screen">
    <!-- MAIN CONTENT -->
    <main class="flex-grow">
    <!-- Background & Form -->
    <div class="relative z-10 flex items-center py-20"
         style="background-image: url({{ asset('images/backgroundregister.png') }}); background-attachment: fixed; background-size: cover; background-position: center; background-repeat: no-repeat;">
        
        <div class="container mx-auto px-6 lg:px-12 flex items-center">
            
            <!-- Left side (kosong / ilustrasi) -->
            <div class="flex-1 flex justify-center items-center">
                <!-- Bisa isi gambar/ilustrasi -->
            </div>

            <!-- Right side - Registration form -->
            <div class="flex-1 flex justify-center items-center pl-8">
                <div class="w-full max-w-md">
                    <div class="text-center mb-8">
                        <h1 class="h1">Dapur On Cake</h1>
                    </div>
@if (session('pesan'))
<div class="alert alert-success">
    {{ session('pesan') }}

</div>

@endif
                    <div class="bg-white bg-opacity-95 backdrop-blur-md shadow-2xl rounded-2xl p-8 border border-white border-opacity-70">
                        <form method="POST" action="{{ route('daftaradminproses') }}">
                            @csrf

                            <!-- Name -->
                            <div class="mb-5">
                                <label for="username" class="block font-medium text-sm text-gray-700 mb-2">username</label>
                                <input 
                                type="text"
                                    id="username" 
                                    name="username" 
                                    type="text" 
                                    value="{{ old('username') }}"
                                    required
                                    placeholder="Enter your name"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm block w-full px-4 py-3 border text-sm"
                                >
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-5">
                                <label for="email" class="block font-medium text-sm text-gray-700 mb-2">Email</label>
                                <input 
                                    id="email" 
                                    name="email" 
                                    type="email" 
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="Enter your email"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm block w-full px-4 py-3 border text-sm"
                                >
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
 <div class="mb-5">
                                
                        <!-- <div class="mb-5">
                            <label for="role" class="block font-medium text-sm text-gray-700 mb-2">Role</label>
                            <select 
                                id="role" 
                                name="role" 
                                required
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm block w-full px-4 py-3 border text-sm"
                            >
                                <option value="">-- Pilih Role --</option>
                                <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customer</option> -->
                                <!--<option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>-->
                            <!-- </select>
                            @error('role')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div> -->

                            <!-- Password -->
                            <div class="mb-5">
                                <label for="password" class="block font-medium text-sm text-gray-700 mb-2">Password</label>
                                <input 
                                    id="password" 
                                    name="password" 
                                    type="password" 
                                    required
                                    placeholder="Enter your password"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm block w-full px-4 py-3 border text-sm"
                                >
                                @error('password')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-6">
                                <label for="password_confirmation" class="block font-medium text-sm text-gray-700 mb-2">Confirm Password</label>
                                <input 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    type="password" 
                                    required
                                    placeholder="Confirm your password"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm block w-full px-4 py-3 border text-sm"
                                >
                            </div>

                            <!-- alamat -->
                            <div class="mb-5">
                                <label for="alamat" class="block font-medium text-sm text-gray-700 mb-2"><alamat> Isikan Alamat Anda</alamat></label>
                                <input 
                                type="text"
                                    id="alamat" 
                                    name="alamat" 
                                    type="text" 
                                    value="{{ old('alamat') }}"
                                    required
                                    placeholder="Enter your alamat"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm block w-full px-4 py-3 border text-sm"
                                >
                                @error('alamat')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Submit -->
                            <div class="flex items-center justify-between">
                                <a class="text-sm text-gray-600 hover:text-gray-800 hover:underline" href="{{ route('dashboard.admin') }}">
                                   Kembali ke halaman beranda
                                </a>
                                <button type="submit" class="inline-flex items-center px-6 py-3 bg-gray-800 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-wide hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                   Daftar Admin
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    </main>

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
</body>
</html>
