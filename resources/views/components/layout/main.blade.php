@props([
    'class' => 'page-content',
])

<main class="{{ $class }}">
    {{ $slot }}
</main>
