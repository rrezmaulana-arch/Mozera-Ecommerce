{{--
    Pill status seragam untuk seluruh admin.
    Pemakaian:
      <x-admin.status-pill type="order" :status="$order->status" />
      <x-admin.status-pill tone="success" label="Aktif" />
--}}
@props(['status' => null, 'type' => 'order', 'label' => null, 'tone' => null, 'pulse' => false, 'size' => 'sm'])

@php
    $toneMap = [
        'order' => [
            'pending_payment' => 'warning', 'paid' => 'info', 'picking' => 'violet', 'packed' => 'brand',
            'shipped' => 'sky', 'delivered' => 'success', 'completed' => 'success',
            'cancelled' => 'danger', 'refunded' => 'neutral', 'returned' => 'neutral',
        ],
        'return' => [
            'submitted' => 'warning', 'approved' => 'info', 'received' => 'violet', 'received_quarantine' => 'violet',
            'inspected_passed' => 'success', 'inspected_rejected' => 'danger', 'completed' => 'neutral',
        ],
        'dsr' => ['submitted' => 'warning', 'processing' => 'info', 'completed' => 'success', 'rejected' => 'danger'],
        'flow' => [
            'pending_approval' => 'warning', 'scheduled' => 'info', 'approved' => 'info', 'sent' => 'success',
            'rejected' => 'danger', 'failed' => 'danger', 'skipped' => 'neutral', 'cancelled' => 'neutral',
        ],
    ];
    $labelMap = [
        'order' => \App\Modules\Core\Models\Order::STATUS_LABELS,
        'return' => \App\Modules\Store\Models\ReturnRequest::STATUS_LABELS,
        'dsr' => ['submitted' => 'Diajukan', 'processing' => 'Diproses', 'completed' => 'Selesai', 'rejected' => 'Ditolak'],
        'flow' => [
            'pending_approval' => 'Menunggu persetujuan', 'scheduled' => 'Terjadwal', 'approved' => 'Disetujui',
            'sent' => 'Terkirim', 'rejected' => 'Ditolak', 'failed' => 'Gagal', 'skipped' => 'Dilewati', 'cancelled' => 'Dibatalkan',
        ],
    ];

    $tone = $tone ?? ($toneMap[$type][$status] ?? 'neutral');
    $label = $label ?? ($labelMap[$type][$status] ?? \Illuminate\Support\Str::of((string) $status)->replace('_', ' ')->ucfirst());

    $styles = [
        'neutral' => ['bg-neutral-800/80 text-neutral-300 ring-neutral-600/50', 'bg-neutral-400'],
        'info'    => ['bg-blue-500/10 text-blue-300 ring-blue-500/30', 'bg-blue-400'],
        'sky'     => ['bg-sky-500/10 text-sky-300 ring-sky-500/30', 'bg-sky-400'],
        'violet'  => ['bg-violet-500/10 text-violet-300 ring-violet-500/30', 'bg-violet-400'],
        'warning' => ['bg-amber-500/10 text-amber-300 ring-amber-500/30', 'bg-amber-400'],
        'success' => ['bg-emerald-500/10 text-emerald-300 ring-emerald-500/30', 'bg-emerald-400'],
        'danger'  => ['bg-rose-500/10 text-rose-300 ring-rose-500/30', 'bg-rose-400'],
        'brand'   => ['bg-[#BA805E]/15 text-[#E6C7AE] ring-[#BA805E]/40', 'bg-[#D59B78]'],
    ];
    [$toneClass, $dotClass] = $styles[$tone] ?? $styles['neutral'];
    $sizeClass = $size === 'md' ? 'px-3 py-1.5 text-xs gap-2' : 'px-2.5 py-1 text-[11px] gap-1.5';
@endphp

<span {{ $attributes->class(['inline-flex items-center whitespace-nowrap rounded-full font-semibold leading-none ring-1 ring-inset', $sizeClass, $toneClass]) }}>
    <span @class(['size-1.5 shrink-0 rounded-full', $dotClass, 'animate-pulse' => $pulse]) aria-hidden="true"></span>
    {{ $label }}
</span>
