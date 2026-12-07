@props(['status'])

@php
    $currentStep = match ($status) {
        'Menunggu Konfirmasi' => 1,
        'Sedang Dimasak' => 2,
        'Dalam Pengiriman' => 3,
        'Selesai' => 4,
        default => 0,
    };
    $steps = ['Menunggu Konfirmasi', 'Sedang Dimasak', 'Dalam Pengiriman', 'Selesai'];
@endphp

@if ($status === 'Dibatalkan')
    <div class="order-cancelled mb-4" role="status">
        <i class="bi bi-x-circle-fill me-2"></i> Pesanan ini telah dibatalkan.
    </div>
@else
    <ol class="order-timeline mb-4" aria-label="Progres pesanan">
        @foreach ($steps as $index => $step)
            @php($stepNumber = $index + 1)
            <li class="order-timeline-step {{ $stepNumber < $currentStep ? 'is-complete' : '' }} {{ $stepNumber === $currentStep ? 'is-current' : '' }}"
                @if ($stepNumber === $currentStep) aria-current="step" @endif>
                <span class="order-timeline-marker">
                    @if ($stepNumber < $currentStep)
                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                    @else
                        {{ $stepNumber }}
                    @endif
                </span>
                <span class="order-timeline-label">{{ $step }}</span>
            </li>
        @endforeach
    </ol>
@endif
