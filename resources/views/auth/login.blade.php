<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
   @vite('resources/css/app.css')
</head>
<body class="w-full h-screen bg-gray-200">
 <div class=" w-72 mx-auto mt-20 h-auto bg-white flex flex-col gap-4 rounded-md shadow-lg p-8">
   <h2>Login</h2>
  @if (session('success'))
      <div style="color: green;">
          {{ session('success') }}
      </div>
      
  @endif
  
  <form action="/login" method="POST" class="">
    @csrf
    <div class="mb-2">
    <label for="email">Email</label>
    <input type="email" name="email" class="p-2 mt-1 border rounded-md w-full" placeholder="Email" required><br>
    </div>
    <div class="mb-2">
    <label for="password">Password</label>
    <input type="password" name="password" class="p-2 mt-1 border rounded-md w-full" placeholder="Password" required><br>
    </div>
    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li class="text-red-600">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <p>Belum punya akun? <a href="/register" class="text-blue-600 hover:underline">Register</a></p>
    <div class="mt-4 flex justify-end">
     
    <button type="submit" class="bg-blue-500 text-white cursor-pointer hover:bg-blue-700 rounded-md p-2">Login</button>
    </div>
  </form>
 </div>
</body>
</html>
