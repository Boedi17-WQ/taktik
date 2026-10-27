@props([
    'title'    => '',
    'subtitle' => '',
])

<div class="page-header">
    <div class="page-header__row">
        <div>
            @if($title)
                <h1 class="page-header__title">{{ $title }}</h1>
            @endif
            @if($subtitle)
                <p class="page-header__subtitle">{{ $subtitle }}</p>
            @endif
        </div>

        @if(isset($actions))
            <div class="page-header__actions">
                {{ $actions }}
            </div>
        @endif
    </div>
</div>
