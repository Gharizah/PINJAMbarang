@props(['title' => null])

<x-layout :title="$title">
    <x-sidebar />
    <div class="main-content">
        <x-navbar :title="$title ?? 'Dashboard'" />
        <main class="page-body">
            <x-flash />
            {{ $slot }}
        </main>
    </div>
</x-layout>
