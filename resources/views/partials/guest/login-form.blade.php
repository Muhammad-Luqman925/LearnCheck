<section class="bg-[#E9F3F4] py-20">
    <div class="max-w-5xl mx-auto bg-white rounded-lg shadow-sm p-10 md:p-14 flex flex-col md:flex-row items-center justify-between gap-10">

        {{-- 🔹 Gambar / Logo --}}
        <div class="w-full md:w-1/2 flex justify-center">
            <img src="{{ asset('images/logo.svg') }}" 
                 alt="LearnCheck Logo"
                 class="w-72 md:w-96 drop-shadow-lg">
        </div>

        {{-- 🔹 Form login mahasiswa --}}
        <div class="w-full md:w-1/2">
            <h2 class="text-xl font-bold text-center text-[#00333E] mb-2">
                Selamat Datang Kembali<br>di LearnCheck!
            </h2>
            <p class="text-sm text-gray-600 text-center mb-6">
                Silakan masukkan detail Anda di bawah ini
            </p>

            {{-- 🔔 ALERT MESSAGE --}}
            @if (session('error'))
                <div class="mb-5 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-semibold">Gagal Login!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @elseif (session('success'))
                <div class="mb-5 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-semibold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            {{-- 🔹 FORM --}}
            <form action="{{ route('guest.login') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Nama --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                    <input type="text" name="name" id="name"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                           placeholder="Masukkan nama Anda" required
                           value="{{ old('name') }}">
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NIM --}}
                <div>
                    <label for="nim" class="block text-sm font-semibold text-gray-700 mb-1">NIM</label>
                    <input type="text" name="nim" id="nim"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                           placeholder="Masukkan NIM Anda" required
                           value="{{ old('nim') }}">
                    @error('nim')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jurusan --}}
                <div>
                    <label for="major_id" class="block text-sm font-semibold text-gray-700 mb-1">Jurusan</label>
                    <select name="major_id" id="major_id"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]" 
                            required>
                        <option value="" disabled selected>Pilih Jurusan Anda</option>
                        @foreach($majors as $major)
                            <option value="{{ $major->id }}" {{ old('major_id') == $major->id ? 'selected' : '' }}>
                                {{ $major->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('major_id')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kelas --}}
                <div>
                    <label for="class_id" class="block text-sm font-semibold text-gray-700 mb-1">Kelas</label>
                    <select name="class_id" id="class_id"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                            required>
                        <option value="" disabled selected>Pilih Kelas Anda</option>
                    </select>
                    @error('class_id')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="pt-2">
                    <button type="submit"
                            class="w-full bg-[#2A8E9E] text-white font-semibold py-2 rounded-md hover:bg-[#257C8A] transition">
                        Mulai Kuis
                    </button>
                </div>
            </form>
            
            {{-- 🔹 Script AJAX --}}
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const majorSelect = document.getElementById('major_id');
                    const classSelect = document.getElementById('class_id');

                    majorSelect.addEventListener('change', function () {
                        const majorId = this.value;
                        classSelect.innerHTML = '<option value="">Memuat kelas...</option>';

                        fetch(`/get-classes/${majorId}`)
                            .then(response => response.json())
                            .then(data => {
                                classSelect.innerHTML = '<option value="" disabled selected>Pilih Kelas Anda</option>';
                                data.forEach(item => {
                                    const option = document.createElement('option');
                                    option.value = item.id;
                                    option.textContent = item.name;
                                    classSelect.appendChild(option);
                                });
                            })
                            .catch(error => {
                                classSelect.innerHTML = '<option value="">Gagal memuat kelas</option>';
                                console.error(error);
                            });
                    });
                });
                    document.addEventListener('DOMContentLoaded', () => {
                        const alertBox = document.getElementById('alertMessage');
                        if (alertBox) {
                            setTimeout(() => {
                                alertBox.style.opacity = '0';
                                setTimeout(() => alertBox.remove(), 500); // hapus dari DOM setelah transisi
                            }, 3000); // 3 detik
                        }
                    });
                
            </script>
        </div>
    </div>
</section>
