{{-- filepath: resources/views/partials/guest/reset-form.blade.php --}}
<section class="bg-[#E9F3F4] py-20">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-sm p-10 md:p-14">

        <h2 class="text-2xl font-bold text-center text-[#00333E] mb-4">
            Reset Password
        </h2>
        <p class="text-sm text-gray-600 text-center mb-6">
            Masukkan password baru Anda. Link reset berlaku 10 menit.
        </p>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="mb-5 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-5 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Reset form --}}
        <form action="{{ route('password.update', [], false) }}" method="POST" class="space-y-5">
            @csrf

            {{-- hidden token & nim --}}
            <input type="hidden" name="token" value="{{ old('token', request()->query('token')) }}">
            <input type="hidden" name="nim" value="{{ old('nim', request()->query('nim')) }}">

            {{-- show nim (readonly) --}}
            <div>
                <label for="nim_display" class="block text-sm font-semibold text-gray-700 mb-1">NIM</label>
                <input type="text" id="nim_display"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-100 cursor-not-allowed"
                       value="{{ old('nim', request()->query('nim')) }}" readonly>
            </div>

            {{-- password --}}
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password Baru</label>
                <input type="password" name="password" id="password"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                       placeholder="Minimal 8 karakter" required>
                @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- confirm --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                       placeholder="Ulangi password" required>
            </div>

            {{-- optional show password --}}
            <div class="flex items-center gap-2">
                <input type="checkbox" id="show_pw" class="h-4 w-4">
                <label for="show_pw" class="text-sm text-gray-700">Tampilkan password</label>
            </div>

            {{-- submit --}}
            <div>
                <button type="submit"
                        class="w-full bg-[#2A8E9E] text-white font-semibold py-2 rounded-md hover:bg-[#257C8A] transition">
                    Simpan Password Baru
                </button>
            </div>

            <div class="text-center mt-3 text-sm">
                <a href="{{ route('login') }}" class="text-[#2A8E9E] underline">Kembali ke Login</a>
            </div>
        </form>
    </div>

    {{-- small JS for show password --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const show = document.getElementById('show_pw');
            const p1 = document.getElementById('password');
            const p2 = document.getElementById('password_confirmation');

            show?.addEventListener('change', function () {
                const type = this.checked ? 'text' : 'password';
                if (p1) p1.type = type;
                if (p2) p2.type = type;
            });
        });
    </script>
</section>
