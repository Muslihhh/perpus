<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  @vite('resources/css/app.css')
</head>
<body class="w-full h-screen bg-gray-200">
 <div class=" w-72 mx-auto mt-20 h-auto bg-white flex flex-col gap-4 rounded-md shadow-lg p-8">
  <h2>Register</h2>
  <form action="/register" method="POST">
    @csrf
    <div class="mb-2">
      <label for="name">Nama</label>
    <input type="text" name="name" class="p-2 mt-1 border rounded-md w-full" placeholder="Nama" required><br>
    </div>
    <div class="mb-2">
      <label for="email">Email</label>
    <input type="email" name="email" class="p-2 mt-1 border rounded-md w-full" placeholder="Email" required><br>
    </div>
    <div class="mb-2">
      <label for="password">Password</label>
    <input type="password" name="password" class="p-2 mt-1 border rounded-md w-full" placeholder="Password" required><br>
    </div>
    <div class="mb-2">
    <label for="password_confirmation">Konfirmasi Password</label>
    <input type="password" name="password_confirmation" class="p-2 mt-1 border rounded-md w-full" placeholder="Konfirmasi Password" required><br>
    </div>
    <p>Sudah punya akun? <a href="/login" class="text-blue-600 hover:underline">Login</a></p>
    <div class="flex justify-end mt-2">
    <button type="submit" class="bg-blue-500 text-white cursor-pointer hover:bg-blue-700 rounded-md p-2">Register</button>
    </div>
  </form>
</div>
</body>
</html>
