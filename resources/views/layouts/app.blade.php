@php($title = trim($__env->yieldContent('title')))

<x-app-layout :title="$title !== '' ? $title : null">
    @yield('content')
</x-app-layout>
