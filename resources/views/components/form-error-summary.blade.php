@if ($errors->any())
    <div class="alert alert--error mb-6" role="alert" style="border-left: 4px solid #111111;">
        <div class="flex items-start gap-3 w-full">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5 text-neutral-900" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <div class="flex-1">
                <h4 class="text-xs font-bold uppercase tracking-wider text-neutral-900 mb-1.5">
                    Terdapat kesalahan pengisian data ({{ $errors->count() }}):
                </h4>
                <ul class="text-xs text-neutral-700 space-y-1 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

