@php
    $toggleClass = $class ?? '';
    $withLabel = !empty($withLabel);
@endphp
<button
    class="theme-toggle {{ $toggleClass }}"
    type="button"
    data-theme-toggle
    aria-label="Aktifkan tema gelap"
    aria-pressed="false"
    title="Aktifkan tema gelap"
>
    <span class="theme-toggle__icon theme-toggle__icon--moon" aria-hidden="true">
        <x-icon name="moon" />
    </span>
    <span class="theme-toggle__icon theme-toggle__icon--sun" aria-hidden="true">
        <x-icon name="sun" />
    </span>
    @if($withLabel)
        <span class="theme-toggle__label">Tema gelap</span>
    @endif
</button>
