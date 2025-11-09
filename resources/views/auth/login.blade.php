@extends('layouts.auth')

@section('main')
<div
    class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#0a473a] via-[#0e7c64] to-[#00a67e] px-4 py-10">
    <div
        class="w-full max-w-lg bg-white/10 backdrop-blur-xl shadow-2xl rounded-3xl p-8 border border-white/20 text-white">
        <div class="flex flex-col items-center text-center mb-8">
            <img src="{{ asset('images/logocroppatitech.png') }}" class="h-24 mb-3 drop-shadow-lg" alt="Logo">
            <h1 class="text-3xl font-bold tracking-wide">PATITECH.ID</h1>
            <p class="text-sm opacity-80">Point of Sales Application</p>
        </div>

        <h2 class="text-xl font-semibold text-center mb-6">Masuk ke platform</h2>

        <form class="space-y-6" action="{{ route('post_login') }}" method="POST">
            @csrf
            <div>
                <label for="email" class="block mb-2 text-sm font-medium text-white">E-mail</label>
                <input type="email" name="email" id="email" required
                    class="w-full px-3 py-3 rounded-xl bg-white/20 border border-white/30 focus:border-white focus:ring-white placeholder-white/60 text-white">
            </div>

            <div>
                <label for="password" class="block mb-2 text-sm font-medium text-white">Kata Sandi</label>
                <input type="password" name="password" id="password" required
                    class="w-full px-3 py-3 rounded-xl bg-white/20 border border-white/30 focus:border-white focus:ring-white placeholder-white/60 text-white">
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox"
                        class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 rounded focus:ring-primary-500">
                    <label for="remember" class="ml-2 text-sm text-gray-700">Ingat Saya</label>
                </div>

                {{-- <a href="#" class="text-sm text-primary-700 hover:underline">Lupa Kata Sandi?</a> --}}
            </div>


            <button type="submit"
                class="w-full py-3 rounded-xl font-semibold text-gray-900 bg-white hover:bg-gray-200 transition shadow-lg">
                Masuk
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-white/70">
            Sistem POS Katering & Mini Market
        </div>
    </div>
</div>
@endsection