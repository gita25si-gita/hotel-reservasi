{{-- Badge status reservasi. Pemakaian: @include('partials.status-badge', ['booking' => $booking, 'besar' => true]) --}}
<span class="badge {{ $booking->badgeClass() }} {{ !empty($besar) ? 'fs-6 px-3 py-2' : '' }}">{{ $booking->status }}</span>
