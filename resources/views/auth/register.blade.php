<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akaun | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.theme')
</head>
<body class="app-body app-auth">

    <div class="glass-strong my-10 w-full max-w-md space-y-6 p-8">
        
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900">Cipta Akaun</h2>
            <!-- <p class="mt-2 text-sm text-gray-500">Sila isi maklumat anda</p> -->
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Penuh</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="glass-input block w-full px-4 py-3 mt-1 border @error('name') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                    placeholder="Muhammad Tyson">
                @error('name')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="ic_number" class="block text-sm font-medium text-gray-700">No. IC</label>
                <input id="ic_number" type="text" name="ic_number" value="{{ old('ic_number') }}" required inputmode="numeric" maxlength="12" pattern="\d{12}"
                    class="glass-input block w-full px-4 py-3 mt-1 border @error('ic_number') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
                @error('ic_number')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Kata Laluan</label>
                <div class="relative mt-1">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="glass-input block w-full rounded-lg border py-3 pl-4 pr-11 transition duration-150 focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-red-500 @else border-gray-300 @enderror"
                    >
                    <button
                        type="button"
                        id="togglePassword"
                        class="absolute inset-y-0 right-0 flex items-center justify-center rounded-r-lg px-2.5 text-indigo-600 hover:bg-gray-50 hover:text-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-0"
                        aria-label="Tunjuk kata laluan"
                    >
                        <span id="iconPasswordConcealed" class="inline-flex" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </span>
                        <span id="iconPasswordRevealed" class="hidden inline-flex" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Sahkan Kata Laluan</label>
                <div class="relative mt-1">
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="glass-input block w-full rounded-lg border border-gray-300 py-3 pl-4 pr-11 transition duration-150 focus:border-indigo-500 focus:ring-indigo-500"
                    >
                    <button
                        type="button"
                        id="togglePasswordConfirm"
                        class="absolute inset-y-0 right-0 flex items-center justify-center rounded-r-lg px-2.5 text-indigo-600 hover:bg-gray-50 hover:text-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-0"
                        aria-label="Tunjuk kata laluan"
                    >
                        <span id="iconConfirmConcealed" class="inline-flex" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </span>
                        <span id="iconConfirmRevealed" class="hidden inline-flex" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                    </button>
                </div>
            </div>

            <button type="submit" 
                class="w-full py-3 text-white bg-indigo-600 rounded-lg font-semibold hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all shadow-md active:scale-[0.98]">
                Cipta Akaun
            </button>
        </form>

        <p class="text-center text-sm text-gray-600">
            Sudah Ada Akaun? 
            <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">Log Masuk</a>
        </p>
    </div>

    <script>
        (function () {
            function wireToggle(inputId, btnId, concealedId, revealedId) {
                var input = document.getElementById(inputId);
                var btn = document.getElementById(btnId);
                var iconConcealed = document.getElementById(concealedId);
                var iconRevealed = document.getElementById(revealedId);
                if (!input || !btn || !iconConcealed || !iconRevealed) return;
                btn.addEventListener('click', function () {
                    if (input.type === 'password') {
                        input.type = 'text';
                        iconConcealed.classList.add('hidden');
                        iconRevealed.classList.remove('hidden');
                        btn.setAttribute('aria-label', 'Sembunyi kata laluan');
                    } else {
                        input.type = 'password';
                        iconConcealed.classList.remove('hidden');
                        iconRevealed.classList.add('hidden');
                        btn.setAttribute('aria-label', 'Tunjuk kata laluan');
                    }
                });
            }
            wireToggle('password', 'togglePassword', 'iconPasswordConcealed', 'iconPasswordRevealed');
            wireToggle('password_confirmation', 'togglePasswordConfirm', 'iconConfirmConcealed', 'iconConfirmRevealed');
        })();
    </script>
</body>
</html>