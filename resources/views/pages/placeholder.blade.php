<x-app-layout :title="$module ?? 'Coming Soon'">
    <x-page-header
        :title="$module ?? 'Coming Soon'"
        subtitle="Modul ini akan tersedia pada fase implementasi berikutnya."
    />

    <div class="card card--padded">
        <div class="empty-state" style="padding:56px 24px;">
            <svg class="empty-state__icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:64px;height:64px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h2 class="empty-state__title" style="font-size:1.125rem;">
                {{ $module ?? 'Modul' }} — Segera Hadir
            </h2>
            <p class="empty-state__desc">
                Modul ini sedang dalam pengembangan dan akan tersedia sesuai roadmap.
                Silakan kembali ke Dashboard.
            </p>
            <a href="{{ route('dashboard') }}" class="btn btn--primary">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</x-app-layout>
