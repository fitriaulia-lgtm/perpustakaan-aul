@props(['active'])

@php
// Class untuk link yang aktif (latar belakang & teks menonjol)
$activeClasses = 'bg-indigo-100 text-indigo-700';

// Class untuk link yang tidak aktif
// Saat di-hover, latar belakang DAN teks berubah
$inactiveClasses = 'text-gray-600 hover:bg-gray-200 hover:text-indigo-600';

$classes = ($active ?? false) ? $activeClasses : $inactiveClasses;
@endphp

{{-- Menggunakan gaya "tombol" dengan padding dan sudut membulat --}}
<a {{ $attributes->merge(['class' => 'inline-flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors ease-in-out ' . $classes]) }}>
    {{ $slot }}
</a>