@props(['items' => []])

<nav aria-label="Menu dashboard">
    <ul class="nav nav-pills flex-column gap-1">
        @foreach ($items as $item)
            @php
                $path = trim($item['path'], '/');
                $active = ($item['exact'] ?? false) ? request()->is($path) : request()->is($path, $path . '/*');
            @endphp
            <li class="nav-item">
                <a class="nav-link {{ $active ? 'active' : '' }}" href="{{ url($item['path']) }}"
                   @if ($active) aria-current="page" @endif>{{ $item['label'] }}</a>
            </li>
        @endforeach
    </ul>
</nav>
