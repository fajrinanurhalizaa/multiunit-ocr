@php
    $santri = $santri ?? Auth::user()?->calonSantri;

    if (isset($activeStepOverride)) {
        $currentStep = (int) $activeStepOverride;
    } else {
        $currentStep = 2;
        if ($santri) {
            if (in_array($santri->status_pendaftaran, ['submitted', 'menunggu_verifikasi', 'diterima', 'ditolak'], true)) {
                $currentStep = 4;
            } else {
                $currentStep = 3;
            }
        }
    }

    $steps = [
        1 => ['icon' => 'bi-person-plus', 'label' => 'Buat Akun'],
        2 => ['icon' => 'bi-building', 'label' => 'Pilih Unit Pendidikan'],
        3 => ['icon' => 'bi-clipboard', 'label' => 'Biodata & Berkas'],
        4 => ['icon' => 'bi-megaphone', 'label' => 'Status & Bukti'],
    ];

    $progressPercent = ($currentStep - 1) / (count($steps) - 1) * 100;
@endphp

<div class="container my-5 pt-5 pb-5">
    <div class="position-relative mx-auto" style="max-width: 100%;">
        <div class="position-absolute start-0 w-100 bg-secondary opacity-25"
            style="height: 3px; top: 20px; z-index: 0;"></div>

        <div class="position-absolute start-0 bg-primary transition-all"
            style="height: 3px; top: 20px; width: {{ $progressPercent }}%; z-index: 0; transition: width 0.5s ease;"></div>

        <ul class="list-unstyled d-flex justify-content-between align-items-start m-0 p-0 position-relative pe-none">
            @foreach ($steps as $key => $val)
                @php
                    $isCompleted = $key < $currentStep;
                    $isActiveStep = $key == $currentStep;

                    if ($isActiveStep) {
                        $btnClass = 'bg-white border border-primary text-primary';
                    } elseif ($isCompleted) {
                        $btnClass = 'btn-primary text-white';
                    } else {
                        $btnClass = 'bg-white border border-secondary text-secondary';
                    }

                    $isTopPosition = ($key % 2 != 0);
                    $textPosStyle = $isTopPosition ? 'bottom: 50px;' : 'top: 50px;';
                @endphp

                <li class="d-flex flex-column align-items-center position-relative" style="z-index: 1;">
                    <button type="button"
                        class="btn {{ $btnClass }} rounded-circle shadow-sm d-flex align-items-center justify-content-center p-0 transition-all"
                        style="width: 40px; height: 40px;"
                        aria-label="{{ $val['label'] }}">
                        <i class="bi {{ $val['icon'] }} fs-6" aria-hidden="true"></i>
                    </button>

                    <div class="position-absolute start-50 translate-middle-x text-center"
                        style="width: 96px; {{ $textPosStyle }}">
                        <small class="fw-bold {{ ($isActiveStep || $isCompleted) ? 'text-primary' : 'text-secondary' }}"
                            style="font-size: 11px; line-height: 1.2; display: block;">
                            {{ $val['label'] }}
                        </small>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>
