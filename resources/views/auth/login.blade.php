@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12">
    <div class="max-w-md w-full space-y-8">
        <!-- Header -->
        <div class="text-center">
            <div class="mx-auto w-24 h-24 bg-gradient-to-br from-flowries-pink to-flowries-purple rounded-3xl flex items-center justify-center shadow-lg">
                <i class="fas fa-flower text-white text-3xl"></i>
            </div>
            <h2 class="mt-6 text-3xl font-bold text-gray-900">Welcome Back</h2>
            <p class="mt-2 text-sm text-gray-600">Sign in to your Flowries account</p>
        </div>

        <!-- Login Form -->
        <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
            <form class="space-y-6" action="{{ route('login') }}" method="POST">
                @csrf
                
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input id="email" name="email" type="email" autocomplete="email" required 
                               class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition duration-300"
                               placeholder="Enter your email">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                               class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition duration-300"
                               placeholder="Enter your password">
                    </div>
                    <p class="mt-2 text-sm text-gray-500">
                        Default password: <code class="bg-gray-100 px-2 py-1 rounded">password</code>
                    </p>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" 
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent rounded-xl text-white bg-gradient-to-r from-flowries-pink to-flowries-purple hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-flowries-pink transition duration-300 font-medium text-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Sign In
                    </button>
                </div>

                <!-- Demo Accounts -->
                <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-4">
                    <h4 class="text-sm font-medium text-blue-800 mb-2">Demo Accounts:</h4>
                    <div class="space-y-1 text-sm text-blue-700">
                        <p><strong>Admin:</strong> admin@flowries.com</p>
                        <p><strong>Customer:</strong> budi@email.com</p>
                        <p><strong>Password:</strong> password</p>
                    </div>
                </div>
            </form>
        </div>

        <!-- Additional Info -->
        <div class="text-center">
            <p class="text-sm text-gray-600">
                Don't have an account? 
                <span class="font-medium text-flowries-pink">Just enter any email to auto-register!</span>
            </p>
        </div>
    </div>
</div>
@endsection