{{-- filepath: resources/views/partials/guest/register-form.blade.php --}}
<section class="bg-[#E9F3F4] py-20">
    <div class="max-w-5xl mx-auto bg-white rounded-lg shadow-sm p-10 md:p-14 flex flex-col md:flex-row items-center justify-between gap-10">

        {{-- Logo --}}
        <div class="w-full md:w-1/2 flex justify-center">
            <img src="{{ asset('images/logo.svg') }}" alt="LearnCheck Logo" class="w-72 md:w-96 drop-shadow-lg">
        </div>

        {{-- Register Form --}}
        <div class="w-full md:w-1/2">
            <h2 class="text-xl font-bold text-center text-[#00333E] mb-2">
                Daftar Akun Mahasiswa
            </h2>
            <p class="text-sm text-gray-600 text-center mb-6">
                Isi data Anda untuk membuat akun (satu kali, berguna untuk mengamankan NIM).
            </p>

            @if (session('error'))
                <div class="mb-5 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" role="alert">
                    <strong class="font-semibold">Gagal!</strong>
                    <span class="block">{{ session('error') }}</span>
                </div>
            @elseif (session('success'))
                <div class="mb-5 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" role="alert">
                    <strong class="font-semibold">Berhasil!</strong>
                    <span class="block">{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('register', [], false) }}" method="POST" class="space-y-4">
                @csrf

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                           placeholder="Nama lengkap" required>
                    @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- NIM --}}
                <div>
                    <label for="nim" class="block text-sm font-semibold text-gray-700 mb-1">NIM/NISN</label>
                    <input type="text" name="nim" id="nim" value="{{ old('nim') }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                           placeholder="NIM" required>
                    @error('nim') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                           placeholder="Email aktif (untuk reset password)" required>
                    @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Password (with eye toggle) --}}
                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            autocomplete="new-password"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 pr-12 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                            placeholder="Minimal 8 karakter" required
                        >
                        <button type="button"
                                id="togglePassword"
                                aria-label="Tampilkan password"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
                            <!-- eye icon -->
                            <svg id="iconEye" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Password confirmation --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password</label>
                    <div class="relative">
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            autocomplete="new-password"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 pr-12 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                            placeholder="Ulangi password" required
                        >
                        <button type="button"
                                id="togglePasswordConfirm"
                                aria-label="Tampilkan konfirmasi password"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
                            <svg id="iconEyeConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('password_confirmation') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                    {{-- Konteks Pendidikan --}}
                    <div>
                        <label for="education_context" class="block text-sm font-semibold text-gray-700 mb-1">
                            Tingkat Pendidikan
                        </label>
                        <select name="education_context" id="education_context"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white
                                    focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]">
                            <option value="mahasiswa" selected>Mahasiswa</option>
                            <option value="sma">Siswa/Siswi</option>
                        </select>
                    </div>

                <div id="eduMahasiswa" class="space-y-4">

                {{-- University --}}
                <div>
                    <label for="university" class="block text-sm font-semibold text-gray-700 mb-1">Universitas</label>
                    <input type="text" name="university" id="university" value="{{ old('university') }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                           placeholder="Nama universitas">
                    @error('university') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Major --}}
                <div>
                    <label for="major_id" class="block text-sm font-semibold text-gray-700 mb-1">Program Studi</label>
                    <select name="major_id" id="major_id"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]">
                        <option value="" disabled selected>Pilih Program Studi Anda</option>
                        @foreach($majors ?? [] as $major)
                            <option value="{{ $major->id }}" {{ old('major_id') == $major->id ? 'selected' : '' }}>
                                {{ $major->name }}
                            </option>
                        @endforeach
                        <option value="other">Lainnya</option>
                    </select>
                    <input type="text" name="major_name" id="major_name"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 mt-2 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E] hidden"
                           placeholder="Masukkan nama program studi Anda">
                    @error('major_name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Class --}}
                <div>
                    <label for="class_id" class="block text-sm font-semibold text-gray-700 mb-1">Kelas</label>
                    <select name="class_id" id="class_id"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]">
                        <option value="" disabled selected>Pilih Kelas Anda</option>
                        @foreach($classes ?? [] as $c)
                            <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                        <option value="other">Lainnya</option>
                    </select>
                    <input type="text" name="class_name" id="class_name"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 mt-2 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E] hidden"
                           placeholder="Masukkan nama kelas Anda">
                    @error('class_name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                </div>
                <div id="eduSMA" class="space-y-4 hidden">

                    {{-- Asal Sekolah --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Asal Sekolah
                        </label>
                        <input type="text" name="university"
                            class="w-full border border-gray-300 rounded-md px-3 py-2
                                    focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                            placeholder="Nama sekolah">
                    </div>

                    {{-- Jurusan (PAKAI MAJOR) --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Jurusan
                        </label>
                        <select name="major_id" id="sma_major_id"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white
                                    focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]">
                            <option value="" disabled selected>Pilih Jurusan</option>
                            @foreach($majors ?? [] as $major)
                                <option value="{{ $major->id }}">{{ $major->name }}</option>
                            @endforeach
                            <option value="other">Lainnya</option>
                        </select>

                        <input type="text" name="major_name" id="sma_major_name"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 mt-2
                                    focus:outline-none focus:ring-2 focus:ring-[#2A8E9E] hidden"
                            placeholder="Masukkan nama jurusan">
                    </div>

                    {{-- Kelas (PAKAI CLASSMODEL) --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Kelas
                        </label>
                        <select name="class_id" id="sma_class_id"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white
                                    focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]">
                            <option value="" disabled selected>Pilih Kelas</option>
                            <option value="other">Lainnya</option>
                        </select>

                        <input type="text" name="class_name" id="sma_class_name"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 mt-2
                                    focus:outline-none focus:ring-2 focus:ring-[#2A8E9E] hidden"
                            placeholder="Masukkan nama kelas">
                    </div>

                </div>


                {{-- Submit --}}
                <div class="pt-2">
                    <button type="submit"
                            class="w-full bg-[#2A8E9E] text-white font-semibold py-2 rounded-md hover:bg-[#257C8A] transition">
                        Daftar Akun
                    </button>
                </div>

                <div class="text-center mt-3 text-sm">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-[#2A8E9E] underline">Masuk</a>
                </div>
            </form>

            {{-- JS: handle major/class dynamic --}}
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const majorSelect = document.getElementById('major_id');
                    const majorInput = document.getElementById('major_name');
                    const classSelect = document.getElementById('class_id');
                    const classInput = document.getElementById('class_name');
                    const eduSelect = document.getElementById('education_context');
                    const eduMahasiswa = document.getElementById('eduMahasiswa');
                    const eduSMA = document.getElementById('eduSMA');
                    const smaMajorSelect = document.getElementById('sma_major_id');
                    const smaMajorInput  = document.getElementById('sma_major_name');
                    const smaClassSelect = document.getElementById('sma_class_id');
                    const smaClassInput  = document.getElementById('sma_class_name');
                    // fungsi untuk load kelas berdasarkan major id

                    function handleEduContext() {
                if (eduSelect.value === 'mahasiswa') {
                    eduMahasiswa.classList.remove('hidden');
                    eduSMA.classList.add('hidden');
                } else {
                    eduMahasiswa.classList.add('hidden');
                    eduSMA.classList.remove('hidden');
                }
            }

            // initial state
            handleEduContext();
            document.getElementById('major_id')?.toggleAttribute('disabled', eduSelect.value === 'sma');
            document.getElementById('class_id')?.toggleAttribute('disabled', eduSelect.value === 'sma');

            eduSelect.addEventListener('change', handleEduContext);

                    async function loadClasses(majorId) {
                        if(!majorId) return;
                        classSelect.innerHTML = '<option value="">Memuat kelas...</option>';
                        try {
                            const res = await fetch(`/get-classes/${majorId}`);
                            const data = await res.json();
                            classSelect.innerHTML = '<option value="" disabled selected>Pilih Kelas Anda</option>';
                            data.forEach(item => {
                                const option = document.createElement('option');
                                option.value = item.id;
                                option.textContent = item.name;
                                classSelect.appendChild(option);
                            });
                            classSelect.innerHTML += '<option value="other">Lainnya</option>';
                        } catch (err) {
                            classSelect.innerHTML = '<option value="">Gagal memuat kelas</option>';
                            console.error(err);
                        }
                    }

                    // major change
                    majorSelect?.addEventListener('change', function () {
                    if (this.value === 'other') {
                        // Prodi manual
                        majorInput.classList.remove('hidden');
                        majorInput.required = true;

                        // Kelas manual (INI YANG KURANG DI KODE LAMA)
                        classSelect.classList.add('hidden');
                        classSelect.required = false;

                        classInput.classList.remove('hidden');
                        classInput.required = true;
                        classInput.value = '';
                    } else {
                        // Prodi dropdown
                        majorInput.classList.add('hidden');
                        majorInput.required = false;

                        // Kelas dropdown
                        classSelect.classList.remove('hidden');
                        classSelect.required = true;

                        classInput.classList.add('hidden');
                        classInput.required = false;

                        loadClasses(this.value);
                    }
                });

                    // class change
                    classSelect?.addEventListener('change', function () {
                        if (this.value === 'other') {
                            classInput.classList.remove('hidden');
                            classInput.required = true;
                        } else {
                            classInput.classList.add('hidden');
                            classInput.required = false;
                        }
                    });

                    // jika ada old() value yang sudah ter-set, load classes
                    const oldMajor = '{{ old('major_id') }}';
                    if (oldMajor && oldMajor !== '' && oldMajor !== 'other') {
                        loadClasses(oldMajor);
                    }
                    
                    async function loadSmaClasses(majorId) {
                        if (!majorId) return;
                        smaClassSelect.innerHTML = '<option>Memuat kelas...</option>';
                        try {
                            const res = await fetch(`/get-classes/${majorId}`);
                            const data = await res.json();
                            smaClassSelect.innerHTML = '<option disabled selected>Pilih Kelas</option>';
                            data.forEach(item => {
                                const opt = document.createElement('option');
                                opt.value = item.id;
                                opt.textContent = item.name;
                                smaClassSelect.appendChild(opt);
                            });
                            smaClassSelect.innerHTML += '<option value="other">Lainnya</option>';
                        } catch (e) {
                            smaClassSelect.innerHTML = '<option>Gagal memuat kelas</option>';
                        }
                    }

                    smaMajorSelect.addEventListener('change', function () {
                        if (this.value === 'other') {

                            // Jurusan manual
                            smaMajorInput.classList.remove('hidden');
                            smaMajorInput.required = true;

                            // 🔥 KELAS HARUS MANUAL
                            smaClassSelect.classList.add('hidden');
                            smaClassSelect.required = false;

                            smaClassInput.classList.remove('hidden');
                            smaClassInput.required = true;
                            smaClassInput.value = '';

                        } else {

                            smaMajorInput.classList.add('hidden');
                            smaMajorInput.required = false;

                            smaClassSelect.classList.remove('hidden');
                            smaClassSelect.required = true;

                            smaClassInput.classList.add('hidden');
                            smaClassInput.required = false;

                            loadSmaClasses(this.value);
                        }
                    });


                    smaClassSelect?.addEventListener('change', function () {
                        if (this.value === 'other') {
                            smaClassInput.classList.remove('hidden');
                            smaClassInput.required = true;
                        } else {
                            smaClassInput.classList.add('hidden');
                            smaClassInput.required = false;
                        }
                    });

                    // ===== Password toggle logic =====
                    const togglePw = document.getElementById('togglePassword');
                    const pwField = document.getElementById('password');
                    const iconEye = document.getElementById('iconEye');

                    const togglePwConf = document.getElementById('togglePasswordConfirm');
                    const pwConfField = document.getElementById('password_confirmation');
                    const iconEyeConf = document.getElementById('iconEyeConfirm');

                    function setIconToVisible(svgElement) {
                        svgElement.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-1.345 0-2.622-.26-3.79-.725"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        `;
                    }

                    function setIconToHidden(svgElement) {
                        svgElement.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        `;
                    }

                    // toggle for password
                    togglePw?.addEventListener('click', function () {
                        if (pwField.type === 'password') {
                            pwField.type = 'text';
                            setIconToVisible(iconEye);
                            this.setAttribute('aria-label','Sembunyikan password');
                        } else {
                            pwField.type = 'password';
                            setIconToHidden(iconEye);
                            this.setAttribute('aria-label','Tampilkan password');
                        }
                    });

                    // toggle for password confirmation
                    togglePwConf?.addEventListener('click', function () {
                        if (pwConfField.type === 'password') {
                            pwConfField.type = 'text';
                            setIconToVisible(iconEyeConf);
                            this.setAttribute('aria-label','Sembunyikan konfirmasi password');
                        } else {
                            pwConfField.type = 'password';
                            setIconToHidden(iconEyeConf);
                            this.setAttribute('aria-label','Tampilkan konfirmasi password');
                        }
                    });
                });

            </script>


        </div>
    </div>
</section>
