@extends('layouts.tikus')

@section('title', 'Login Monitoring Tikus')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-md mx-auto bg-white shadow-lg rounded-xl p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Welcome to Gapoktan Kasindir</h1>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded mb-4">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('tikus.login.post') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500" />
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2" for="password">Password</label>
                <input id="password" name="password" type="password" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500" />
            </div>
            <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-4 rounded-lg transition">Masuk</button>
        </form>

        <p class="mt-6 text-sm text-gray-500">Akses Monitor untuk Admin, Petani, dan BPP Pertanian.</p>
    </div>
</div>
@endsection