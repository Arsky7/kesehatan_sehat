<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - NaturaMedika</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-emerald-50">

  <div class="bg-white shadow-lg rounded-2xl w-full max-w-sm p-8">

    <div class="flex flex-col items-center mb-6">
      <img src="https://cdn-icons-png.flaticon.com/512/2966/2966486.png" 
           alt="Logo" class="w-12 h-12 mb-2">
      <h1 class="text-xl font-bold text-emerald-700">NaturaMedika</h1>
    </div>

    <h2 class="text-lg font-semibold text-center mb-4 text-gray-700">Register</h2>

    @if ($errors->any())
      <div class="mb-4 text-red-600 text-sm">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
      @csrf
      <div>
        <label for="username" class="block text-sm text-gray-600">Username</label>
        <input type="text" id="username" name="username" value="{{ old('username') }}"
               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
      </div>

      <div>
        <label for="email" class="block text-sm text-gray-600">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}"
               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
      </div>

      <div>
        <label for="password" class="block text-sm text-gray-600">Password</label>
        <input type="password" id="password" name="password"
               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
      </div>

      <div>
        <label for="password_confirmation" class="block text-sm text-gray-600">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation"
               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
      </div>

      <button type="submit" 
              class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 rounded-lg transition">
        Register
      </button>

      <p class="text-sm text-center mt-4 text-gray-600">
        Sudah punya akun? 
        <a href="{{ route('login') }}" class="text-emerald-600 font-medium hover:underline">Login</a>
      </p>
    </form>
  </div>
</body>
</html>
