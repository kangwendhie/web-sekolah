<x-filament-panels::page>
    @php($backups = $this->getBackups())

    <x-filament::section>
        <x-slot name="heading">Daftar Backup</x-slot>
        <x-slot name="description">Setiap backup berisi basis data (seluruh konten) dan berkas media unggahan. Kode sumber tidak disertakan karena diambil dari Git.</x-slot>

        @if (empty($backups))
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Belum ada backup. Klik <span class="font-medium text-gray-700 dark:text-gray-300">Buat Backup Sekarang</span> di kanan atas.
            </p>
        @else
            <div class="divide-y divide-gray-100 dark:divide-white/10">
                @foreach ($backups as $backup)
                    <div class="flex flex-col gap-3 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-gray-950 dark:text-white">{{ $backup['name'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $backup['created_at']->translatedFormat('d M Y, H:i') }}
                                &middot;
                                {{ $backup['size'] >= 1048576 ? number_format($backup['size'] / 1048576, 2).' MB' : number_format($backup['size'] / 1024, 0).' KB' }}
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <x-filament::button
                                tag="a"
                                href="{{ route('backup.download', $backup['name']) }}"
                                icon="heroicon-o-arrow-down-tray"
                                color="gray"
                                size="sm"
                            >
                                Unduh
                            </x-filament::button>
                            <x-filament::button
                                wire:click="deleteBackup('{{ $backup['name'] }}')"
                                wire:confirm="Hapus backup {{ $backup['name'] }}? Tindakan ini tidak bisa dibatalkan."
                                icon="heroicon-o-trash"
                                color="danger"
                                size="sm"
                            >
                                Hapus
                            </x-filament::button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-filament::section>

    <x-filament::section collapsible collapsed>
        <x-slot name="heading">Tips & catatan</x-slot>
        <ul class="list-disc space-y-1.5 pl-5 text-sm text-gray-500 dark:text-gray-400">
            <li>Unduh backup secara berkala, lalu simpan di komputer atau penyimpanan awan sebagai cadangan luar server.</li>
            <li>Backup tidak menyertakan kode sumber (ada di Git) maupun berkas <code>.env</code> yang berisi kata sandi.</li>
            <li>Untuk backup otomatis harian, gunakan fitur <span class="font-medium">Backup</span> bawaan aaPanel, atau jadwalkan perintah di server.</li>
            <li>Isi dan cara memulihkan dijelaskan pada berkas <code>BACA-SAYA.txt</code> di dalam setiap zip.</li>
        </ul>
    </x-filament::section>
</x-filament-panels::page>
