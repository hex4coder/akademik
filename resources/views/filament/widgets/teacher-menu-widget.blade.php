<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            Menu Cepat Guru
        </x-slot>

        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            <x-filament::button
                href="{{ route('filament.admin.pages.input-kehadiran-rombel') }}"
                tag="a"
                icon="heroicon-o-clipboard-document-check"
                color="primary"
            >
                Input Kehadiran
            </x-filament::button>

            <x-filament::button
                href="{{ route('filament.admin.pages.input-nilai-rombel') }}"
                tag="a"
                icon="heroicon-o-academic-cap"
                color="success"
            >
                Input Nilai
            </x-filament::button>

            <x-filament::button
                href="{{ route('filament.admin.pages.rekap-nilai-rombel') }}"
                tag="a"
                icon="heroicon-o-document-chart-bar"
                color="warning"
            >
                Rekap Nilai
            </x-filament::button>

            <x-filament::button
                href="{{ route('filament.admin.pages.riwayat-nilai-tugas-siswa') }}"
                tag="a"
                icon="heroicon-o-document-text"
                color="info"
            >
                Riwayat Tugas
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>