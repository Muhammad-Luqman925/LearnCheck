<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-800">Keamanan Akun</h3>

        <button
            onclick="openModal('modal-security')"
            class="text-sm text-orange-500 flex items-center gap-1"
        >
            ✏️ Edit
        </button>

    </div>

    <div class="text-sm text-gray-600">
        <p>Password terakhir diperbarui: <span class="text-gray-800">-</span></p>
        <p class="mt-1">
            Gunakan fitur ini untuk mengubah kata sandi akun Anda.
        </p>
    </div>
</div>
<div
    id="modal-security"
    class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50"
>
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6">

        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Ubah Password</h3>
            <button onclick="closeModal('modal-security')" class="text-gray-400">
                ✕
            </button>
        </div>

        <form class="space-y-4">
            <div>
                <label class="text-sm text-gray-600">Password Lama</label>
                <input
                    type="password"
                    disabled
                    class="w-full border rounded px-3 py-2 bg-gray-100"
                >
            </div>

            <div>
                <label class="text-sm text-gray-600">Password Baru</label>
                <input
                    type="password"
                    disabled
                    class="w-full border rounded px-3 py-2 bg-gray-100"
                >
            </div>

            <div>
                <label class="text-sm text-gray-600">Konfirmasi Password</label>
                <input
                    type="password"
                    disabled
                    class="w-full border rounded px-3 py-2 bg-gray-100"
                >
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <button
                    type="button"
                    onclick="closeModal('modal-security')"
                    class="px-4 py-2 bg-gray-200 rounded"
                >
                    Tutup
                </button>

                <button
                    type="button"
                    disabled
                    class="px-4 py-2 bg-gray-300 text-gray-500 rounded cursor-not-allowed"
                >
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }   
</script>