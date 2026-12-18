<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Login FASHION99</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bh-white p-6 rounded-2xl shadow-md w-80">
        <h2 class="text-2xl font-bold mb-4 text-center"> Login FASHION99</h2>
        
        <form action="{{ route('login.process') }}" method="post">
                @csrf
                <label for="email" class="tex-sm">Email</label>
                <input type="email" name="email" class="w-full border p-2 mb-3 rounded-2xl" required>

                <label for="password" class="tex-sm">Password</label>
                <input type="password" name="email" class="w-full border p-2 mb-3 rounded-2xl" required>

                <button type="submit" class="bg-green-500 text-white w-full p-2 rounded-2xl">Login</button>
            </form>
            @error('login_error')
            <p class="text-red-500 text-sm mb-3">{{$message}}</p>
        @enderror
    </div>
</body>
</html>