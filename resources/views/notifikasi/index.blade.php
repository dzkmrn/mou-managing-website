@extends('layouts.main')

@section('content')
<div class="container py-4">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0"><i class="fas fa-bell me-2"></i>Semua Notifikasi</h3>
        </div>
        
        <div class="card-body">
            <!-- Notifikasi MoU Pending -->
            @if(isset($pendingMouCount) && $pendingMouCount > 0)
                <div class="alert alert-warning mb-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="mb-1">
                                <span class="text-primary fw-bold">📋 Pengajuan MoU Pending</span>
                                <small class="text-muted ms-2">Baru saja</small>
                            </div>
                            <p class="mb-0">Ada {{ $pendingMouCount }} pengajuan MoU dari mitra yang sedang menunggu review</p>
                        </div>
                        <span class="badge bg-danger ms-2">!</span>
                    </div>
                    <div class="mt-2">
                        <a href="{{ route('legalitas_moupks.main') }}" class="btn btn-sm btn-outline-primary">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @endif
            
            <div class="list-group">
                @forelse($notifikasis as $notif)
                <a href="{{ $notif->link }}" 
                   class="list-group-item list-group-item-action {{ $notif->dibaca ? '' : 'fw-bold' }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="mb-1">
                                <span class="text-primary">{{ $notif->judul }}</span>
                                <small class="text-muted ms-2">{{ $notif->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-0">{{ $notif->pesan }}</p>
                        </div>
                        @if(!$notif->dibaca)
                        <span class="badge bg-danger ms-2">!</span>
                        @endif
                    </div>
                </a>
                @empty
                @endforelse
            </div>
            
            <div class="mt-4">
                {{ $notifikasis->links() }}
            </div>
        </div>
    </div>
</div>
@endsection