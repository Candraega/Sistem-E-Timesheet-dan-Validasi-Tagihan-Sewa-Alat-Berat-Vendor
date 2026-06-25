<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PT Krakatau Pipe Industries</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-image: url('https://krakataupipe.com/images/slider/slider-1.jpg'); /* Background Pabrik Keren */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="flex items-center justify-center h-screen bg-gray-900/50">

    <div class="w-full max-w-md p-8 glass-effect rounded-2xl shadow-2xl transform transition hover:scale-105 duration-300">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-900 text-white mb-4 shadow-lg">
                <i class="fa fa-industry text-2xl"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">E-Timesheet</h2>
            <p class="text-sm text-gray-500 mt-1">PT Krakatau Pipe Industries</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded text-sm" role="alert">
                <p class="font-bold">Gagal Masuk:</p>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            
            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">Email Perusahaan</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa fa-envelope text-gray-400"></i>
                    </div>
                    <input type="email" name="email" required 
                        class="w-full pl-10 pr-3 py-3 rounded-lg border-2 border-gray-200 outline-none focus:border-blue-600 transition text-gray-700 font-medium"
                        placeholder="contoh: foreman@kpi.co.id">
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-bold mb-2 ml-1">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa fa-lock text-gray-400"></i>
                    </div>
                    <input type="password" name="password" required 
                        class="w-full pl-10 pr-3 py-3 rounded-lg border-2 border-gray-200 outline-none focus:border-blue-600 transition text-gray-700 font-medium"
                        placeholder="••••••••">
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-gradient-to-r from-blue-800 to-blue-600 text-white font-bold py-3 px-4 rounded-lg shadow-lg hover:shadow-xl hover:from-blue-900 hover:to-blue-700 transition transform hover:-translate-y-1">
                MASUK SISTEM <i class="fa fa-arrow-right ml-2"></i>
            </button>
        </form>

        <div class="mt-8 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} Divisi Alat Berat & Transportasi
        </div>
    </div>

</body>
</html>