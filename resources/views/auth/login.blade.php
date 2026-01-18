<x-guest-layout>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if (session('success'))
        <div class="auth-success-message auth-card-container">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="auth-error-list auth-card-container">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('メールアドレス')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" 
                :value="old('email')" required autofocus autocomplete="username" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('パスワード')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" 
                required autocomplete="current-password" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="auth-checkbox">
                <span class="ml-2 text-sm text-gray-600">{{ __('ログイン情報を保存') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" 
                    class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md mr-4">
                    {{ __('パスワードをお忘れですか？') }}
                </a>
            @endif

            <a href="{{ route('register') }}" class="btn-base btn-orange mr-2">新規登録</a>

            <button type="submit" class="btn-base btn-gray">ログイン</button>
        </div>
    </form>
</x-guest-layout>
