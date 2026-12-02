@props(['empty' => null])

<div {{ $attributes->merge(['class' => 'card']) }}>
    <div class="table-wrapper">
        <table class="table">
            @isset($header)
                <thead>{{ $header }}</thead>
            @endisset
            <tbody>
                @if ($empty !== null && $empty === true)
                    <tr><td colspan="99" class="text-center py-8 text-app-muted">{{ $slot }}</td></tr>
                @else
                    {{ $slot }}
                @endif
            </tbody>
        </table>
    </div>
    @isset($footer)
        <div class="pagination">{{ $footer }}</div>
    @endisset
</div>
