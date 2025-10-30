<x-filament-widgets::widget>
    <x-filament::section>
        <div class="rounded-xl p-6 flex flex-col md:flex-row justify-between items-start md:items-center shadow-sm
                    bg-white text-gray-800 dark:bg-gray-900 dark:text-gray-100 border border-gray-200 dark:border-gray-800">
            
            <div>
                <h2 class="text-xl font-semibold text-[#2A8E9E] flex items-center gap-2">
                    👋 Halo, {{ auth()->user()->name ?? 'Dosen' }}
                </h2>
                <p class="text-sm mt-2 max-w-md text-gray-600 dark:text-gray-300">
                    Selamat datang kembali di 
                    <span class="font-medium text-[#2A8E9E]/90 dark:text-[#2A8E9E]">
                        sistem analisis kuis adaptif
                    </span>
                </p>
            </div>

            <div class="text-left md:text-right mt-4 md:mt-0">
                <p class="text-sm font-medium text-gray-700 dark:text-gray-200">
                    Peran: <span class="font-semibold text-[#2A8E9E]">{{ auth()->user()->role ?? 'Dosen' }}</span>
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
