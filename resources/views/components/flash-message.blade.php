@foreach(['success', 'error', 'warning',] as $type)
    @php
        $bgColor = match ($type) {
            'success' => 'bg-green-100 text-green-800',
            'error' => 'bg-red-100 text-red-800',
            'warning' => 'bg-yellow-100 text-yellow-800',
        };
    @endphp

    @if (@session()->has($type))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 3000)"
            X-transition
            class="fixed top-4 right-4 z-50 rounded-lg p-4 {{ $bgColor }}"
        >
            {{ session($type) }}
        </div>
    @endif
@endforeach
