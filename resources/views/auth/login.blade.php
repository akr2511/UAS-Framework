<x-guest-layout>
    <div class="grid grid-cols-1 md:grid-cols-2 h-full">
        
        <div class="flex items-center justify-center p-8 bg-[#E8FBF6] md:border-r border-emerald-100">
            <img src="{{ asset('images/logo.png') }}" alt="Logo ABC" class="w-full max-w-[250px] md:max-w-full h-auto mix-blend-multiply drop-shadow-sm transition hover:scale-105 duration-500">
        </div>

        <div class="p-8 md:p-10 bg-white/50 md:bg-[#E8FBF6]">
            
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="text-left mb-6">
                <h3 class="text-2xl font-bold text-emerald-800">Selamat Datang</h3>
                <p class="text-gray-600 text-sm mt-1 font-medium">Masuk dashboard manajemen.</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <label class="block font-bold text-xs text-gray-500 uppercase tracking-wider pl-1" for="email">Email</label>
                    <input id="email" class="block mt-1 w-full border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 rounded-lg shadow-sm py-2.5 px-3 text-gray-700 leading-tight bg-white" 
                           type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label class="block font-bold text-xs text-gray-500 uppercase tracking-wider pl-1" for="password">Password</label>
                    <input id="password" class="block mt-1 w-full border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 rounded-lg shadow-sm py-2.5 px-3 text-gray-700 leading-tight bg-white"
                           type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between mt-5">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500 h-4 w-4 bg-white" name="remember">
                        <span class="ms-2 text-xs text-gray-600 font-bold">{{ __('Ingat Saya') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="underline text-xs text-emerald-600 hover:text-emerald-800 font-bold rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500" href="{{ route('password.request') }}">
                            {{ __('Lupa password?') }}
                        </a>
                    @endif
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full justify-center inline-flex items-center px-4 py-3 bg-emerald-600 border border-transparent rounded-lg font-bold text-sm text-white uppercase tracking-widest hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        {{ __('Masuk') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>