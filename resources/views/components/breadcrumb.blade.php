@props(['items' => []])

<nav aria-label="breadcrumb me-0">
    <ol class="breadcrumb bg-white p-2 rounded">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">Dashboard</a>
        </li>
        @foreach ($items as $index => $item)
            @php
                $isLast = $loop->last;
            @endphp

            <li class="breadcrumb-item {{ $isLast ? 'active' : '' }}">
                @if(!$isLast && isset($item['url']))
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                @else
                    {{ $item['label'] }}
                @endif
            </li>
        @endforeach
    </ol>
</nav>
