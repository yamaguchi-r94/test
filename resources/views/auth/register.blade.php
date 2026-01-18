<x-guest-layout>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    @if ($errors->any())
        <div class="auth-error-list auth-card-container">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('名前')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" 
                :value="old('name')" required autofocus autocomplete="name" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('メールアドレス')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" 
                :value="old('email')" required autocomplete="username" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('パスワード')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" 
                name="password" required autocomplete="new-password" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('確認用パスワード')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" 
                name="password_confirmation" required autocomplete="new-password" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a href="{{ route('login') }}" class="btn-base btn-gray mr-2">戻る</a>

            <button type="submit" class="btn-base btn-orange">登録する</button>
        </div>
    </form>
</x-guest-layout>
