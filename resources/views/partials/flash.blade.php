{{-- Pesan sukses / galat dari session. Dipakai di layout admin (dan boleh di layout tamu). --}}
@foreach (['success' => 'success', 'sukses' => 'success', 'error' => 'danger', 'galat' => 'danger'] as $kunci => $warna)
    @if (session($kunci))
        <div class="alert alert-{{ $warna }} alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi {{ $warna === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' }} me-2"></i>{{ session($kunci) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
@endforeach
