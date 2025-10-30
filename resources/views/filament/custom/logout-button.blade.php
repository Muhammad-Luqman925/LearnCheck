<div class="px-4 pb-4 mt-4 border-t border-gray-800">
    <form method="POST" action="{{ route('filament.admin.auth.logout') }}">
        @csrf
        <button 
            type="submit" 
            class="w-full flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-md 
                   bg-[#2A8E9E]/10 hover:bg-[#2A8E9E]/20 text-[#2A8E9E] transition">
            <x-heroicon-o-arrow-left-on-rectangle class="w-4 h-4" />
            Keluar
        </button>
    </form>
</div>
