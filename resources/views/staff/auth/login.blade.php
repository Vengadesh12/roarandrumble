<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-950 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-2xl">
        <div class="mb-8 text-center">
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Staff Access</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-950">Staff Login</h1>
            <p class="mt-2 text-sm text-slate-500">Use your username/email and password.</p>
        </div>

        <form method="POST" action="{{ route('staff.login.attempt') }}" class="space-y-5">
            @csrf
            <div>
                <label for="login" class="mb-1 block text-sm font-medium text-slate-700">Username or Email</label>
                <input id="login" name="login" value="{{ old('login') }}" class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" required autofocus>
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Password</label>
                <input id="password" name="password" type="password" class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" required>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                Remember me
            </label>
            <button class="w-full rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-700">Login</button>
        </form>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3200, timerProgressBar: true });
        @if(session('error'))
            Toast.fire({ icon: 'error', title: @json(session('error')) });
        @elseif($errors->any())
            Toast.fire({ icon: 'error', title: @json($errors->first()) });
        @endif
    });
    </script>
</body>
</html>
