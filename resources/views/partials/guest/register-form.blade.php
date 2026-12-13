<section class="py-10 sm:py-14 px-4 sm:px-6">
    <div class="max-w-5xl mx-auto bento-card overflow-hidden grid lg:grid-cols-12">
        {{-- Left Showcase --}}
        <div class="lg:col-span-5 bento-contrast !rounded-none p-8 flex flex-col justify-between">
            <div class="space-y-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/10 text-xs font-semibold text-flame-300 border border-white/10">
                    Registrasi Peserta
                </span>
                <h2 class="text-2xl font-extrabold text-white leading-snug">
                    Buat Akun LearnCheck dalam Satu Langkah
                </h2>
                <p class="text-xs text-stone-300 leading-relaxed">
                    Mendukung profil <strong>Mahasiswa</strong> (Universitas & Prodi) maupun <strong>Siswa/Siswi SMA</strong>. Akun Anda melindungi NIM/NISN dan menyimpan seluruh riwayat diagnostik.
                </p>
            </div>

            <div class="py-8 flex justify-center">
                <div class="w-28 h-28 rounded-3xl bg-white/5 border border-white/10 flex items-center justify-center p-5">
                    <img src="{{ asset('images/logo.svg') }}" alt="LearnCheck Logo" class="w-full h-full object-contain">
                </div>
            </div>

            <div class="space-y-2 text-xs text-stone-300 border-t border-white/10 pt-4">
                <p class="font-semibold text-white">Sudah memiliki akun?</p>
                <a href="{{ route('login') }}" class="inline-flex items-center text-flame-400 font-semibold hover:underline">
                    Masuk ke akun Anda →
                </a>
            </div>
        </div>

        {{-- Right Registration Form --}}
        <div class="lg:col-span-7 p-8 sm:p-10">
            <div class="mb-6">
                <h1 class="text-2xl font-extrabold lc-text-primary">Daftar Akun Peserta</h1>
                <p class="text-sm lc-text-secondary mt-1">
                    Lengkapi identitas akademik Anda di bawah ini.
                </p>
            </div>

            @if (session('error'))
                <div class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-500" role="alert">
                    <strong class="font-semibold">Gagal:</strong> {{ session('error') }}
                </div>
            @elseif (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-500" role="alert">
                    <strong class="font-semibold">Berhasil:</strong> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('register', [], false) }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                               class="lc-input" placeholder="Nama lengkap" required>
                        @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="nim" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">NIM / NISN</label>
                        <input type="text" name="nim" id="nim" value="{{ old('nim') }}"
                               class="lc-input" placeholder="Nomor Induk" required>
                        @error('nim') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Email Aktif</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           class="lc-input" placeholder="Digunakan untuk pemulihan password" required>
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Password</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" autocomplete="new-password"
                                   class="lc-input !pr-11" placeholder="Min. 8 karakter" required>
                            <button type="button" id="togglePassword" aria-label="Tampilkan password"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 lc-text-muted hover:lc-text-primary cursor-pointer">
                                <svg id="iconEye" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Konfirmasi Password</label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password"
                                   class="lc-input !pr-11" placeholder="Ulangi password" required>
                            <button type="button" id="togglePasswordConfirm" aria-label="Tampilkan konfirmasi password"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 lc-text-muted hover:lc-text-primary cursor-pointer">
                                <svg id="iconEyeConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        @error('password_confirmation') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Tingkat Pendidikan --}}
                <div>
                    <label for="education_context" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">
                        Tingkat Pendidikan
                    </label>
                    <select name="education_context" id="education_context" class="lc-input">
                        <option value="mahasiswa" {{ old('education_context', 'mahasiswa') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa (Perguruan Tinggi)</option>
                        <option value="sma" {{ old('education_context') === 'sma' ? 'selected' : '' }}>Siswa / Siswi (SMA / Sederajat)</option>
                    </select>
                </div>

                {{-- Mahasiswa Fields --}}
                <div id="eduMahasiswa" class="space-y-4">
                    <div>
                        <label for="university" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Universitas</label>
                        <input type="text" name="university" id="university" value="{{ old('university') }}"
                               class="lc-input" placeholder="Contoh: Universitas Mulawarman">
                        @error('university') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="major_id" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Program Studi</label>
                            <select name="major_id" id="major_id" class="lc-input">
                                <option value="" disabled selected>Pilih Program Studi</option>
                                @foreach($majors ?? [] as $major)
                                    <option value="{{ $major->id }}" {{ old('major_id') == $major->id ? 'selected' : '' }}>
                                        {{ $major->name }}
                                    </option>
                                @endforeach
                                <option value="other">Lainnya</option>
                            </select>
                            <input type="text" name="major_name" id="major_name"
                                   class="lc-input mt-2 hidden"
                                   placeholder="Masukkan nama program studi">
                            @error('major_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="class_id" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Kelas</label>
                            <select name="class_id" id="class_id" class="lc-input">
                                <option value="" disabled selected>Pilih Kelas</option>
                                @foreach($classes ?? [] as $c)
                                    <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }}
                                    </option>
                                @endforeach
                                <option value="other">Lainnya</option>
                            </select>
                            <input type="text" name="class_name" id="class_name"
                                   class="lc-input mt-2 hidden"
                                   placeholder="Masukkan nama kelas">
                            @error('class_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- SMA Fields --}}
                <div id="eduSMA" class="space-y-4 hidden">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Asal Sekolah</label>
                        <input type="text" name="university" id="sma_university" value="{{ old('university') }}"
                               class="lc-input" placeholder="Contoh: SMAN 1 Samarinda">
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Jurusan</label>
                            <select name="major_id" id="sma_major_id" class="lc-input">
                                <option value="" disabled selected>Pilih Jurusan</option>
                                @foreach($majors ?? [] as $major)
                                    <option value="{{ $major->id }}">{{ $major->name }}</option>
                                @endforeach
                                <option value="other">Lainnya</option>
                            </select>
                            <input type="text" name="major_name" id="sma_major_name"
                                   class="lc-input mt-2 hidden"
                                   placeholder="Masukkan nama jurusan">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Kelas</label>
                            <select name="class_id" id="sma_class_id" class="lc-input">
                                <option value="" disabled selected>Pilih Kelas</option>
                                <option value="other">Lainnya</option>
                            </select>
                            <input type="text" name="class_name" id="sma_class_name"
                                   class="lc-input mt-2 hidden"
                                   placeholder="Masukkan nama kelas">
                        </div>
                    </div>
                </div>

                <div class="pt-3">
                    <button type="submit" class="lc-btn-primary w-full !py-2.5">
                        <span>Daftar Akun</span>
                    </button>
                </div>

                <p class="text-center text-xs lc-text-secondary pt-1">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-flame-500 font-semibold hover:underline">Masuk di sini</a>
                </p>
            </form>
        </div>
    </div>
</section>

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
    const smaMajorInput = document.getElementById('sma_major_name');
    const smaClassSelect = document.getElementById('sma_class_id');
    const smaClassInput = document.getElementById('sma_class_name');

    function setSectionEnabled(container, enabled) {
        if (!container) return;
        container.querySelectorAll('input, select').forEach(el => {
            el.disabled = !enabled;
        });
    }

    function handleEduContext() {
        const isMahasiswa = eduSelect.value === 'mahasiswa';
        eduMahasiswa.classList.toggle('hidden', !isMahasiswa);
        eduSMA.classList.toggle('hidden', isMahasiswa);
        setSectionEnabled(eduMahasiswa, isMahasiswa);
        setSectionEnabled(eduSMA, !isMahasiswa);
    }

    handleEduContext();
    eduSelect?.addEventListener('change', handleEduContext);

    async function loadClasses(majorId, targetSelect) {
        if (!majorId || !targetSelect) return;
        targetSelect.innerHTML = '<option value="">Memuat kelas...</option>';
        try {
            const res = await fetch(`/get-classes/${majorId}`);
            const data = await res.json();
            targetSelect.innerHTML = '<option value="" disabled selected>Pilih Kelas</option>';
            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.name;
                targetSelect.appendChild(option);
            });
            targetSelect.innerHTML += '<option value="other">Lainnya</option>';
        } catch (err) {
            targetSelect.innerHTML = '<option value="">Gagal memuat kelas</option>';
        }
    }

    majorSelect?.addEventListener('change', function () {
        if (this.value === 'other') {
            majorInput.classList.remove('hidden');
            majorInput.required = true;
            classSelect.classList.add('hidden');
            classSelect.required = false;
            classInput.classList.remove('hidden');
            classInput.required = true;
            classInput.value = '';
        } else {
            majorInput.classList.add('hidden');
            majorInput.required = false;
            classSelect.classList.remove('hidden');
            classSelect.required = true;
            classInput.classList.add('hidden');
            classInput.required = false;
            loadClasses(this.value, classSelect);
        }
    });

    classSelect?.addEventListener('change', function () {
        if (this.value === 'other') {
            classInput.classList.remove('hidden');
            classInput.required = true;
        } else {
            classInput.classList.add('hidden');
            classInput.required = false;
        }
    });

    const oldMajor = '{{ old('major_id') }}';
    if (oldMajor && oldMajor !== '' && oldMajor !== 'other') {
        loadClasses(oldMajor, classSelect);
    }

    smaMajorSelect?.addEventListener('change', function () {
        if (this.value === 'other') {
            smaMajorInput.classList.remove('hidden');
            smaMajorInput.required = true;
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
            loadClasses(this.value, smaClassSelect);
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

    function bindEyeToggle(btnId, fieldId, iconId) {
        const btn = document.getElementById(btnId);
        const field = document.getElementById(fieldId);
        const icon = document.getElementById(iconId);
        btn?.addEventListener('click', function () {
            if (field.type === 'password') {
                field.type = 'text';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-1.345 0-2.622-.26-3.79-.725"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                `;
            } else {
                field.type = 'password';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            }
        });
    }

    bindEyeToggle('togglePassword', 'password', 'iconEye');
    bindEyeToggle('togglePasswordConfirm', 'password_confirmation', 'iconEyeConfirm');
});
</script>
