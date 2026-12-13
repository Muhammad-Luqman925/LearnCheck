{{-- filepath: resources/views/partials/guest/forgot-form.blade.php --}}
<section class="bg-[#E9F3F4] py-20">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-sm p-10 md:p-14">

        <h2 class="text-2xl font-bold text-center text-[#00333E] mb-4">
            Lupa Password
        </h2>
        <p class="text-sm text-gray-600 text-center mb-6">
            Masukkan NIM Anda dan kami akan mengirimkan link untuk mereset password.
        </p>

        {{-- Alert Messages --}}
        @if (session('status'))
            <div class="mb-5 bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded">
                {{ session('status') }}
            </div>
        @endif

        {{-- ERROR --}}
        @if ($errors->any())
            <div class="mb-5 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.email', [], false) }}" method="POST" class="space-y-5">
            @csrf

            {{-- NIM --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1" for="nim">
                    NIM
                </label>
                <input type="text" name="nim" id="nim"
                       value="{{ old('nim') }}"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                       placeholder="Masukkan NIM Anda" required>
            </div>

            <button type="submit"
                    class="w-full bg-[#2A8E9E] text-white font-semibold py-2 rounded-md hover:bg-[#257C8A] transition">
                Kirim Link Reset Password
            </button>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-sm text-[#2A8E9E] underline">
                    Kembali ke Login
                </a>
            </div>
        </form>
    </div>
</section>
