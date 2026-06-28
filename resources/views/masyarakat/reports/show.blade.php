@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
<div class="mb-3">
    <a href="{{ route('masyarakat.reports.index') }}" class="text-decoration-none">&larr; Kembali ke daftar</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h4 class="mb-1">{{ $report->title }}</h4>
                        <small class="text-muted">{{ $report->report_number }}</small>
                    </div>
                    <span class="badge bg-{{ $report->status_badge_class }} fs-6">
                        {{ $report->status_label }}
                    </span>
                </div>

                <dl class="row mb-0">
                    <dt class="col-sm-4">Kategori</dt>
                    <dd class="col-sm-8">{{ $report->category->name }}</dd>

                    <dt class="col-sm-4">Alamat</dt>
                    <dd class="col-sm-8">{{ $report->address }}</dd>

                    <dt class="col-sm-4">Deskripsi</dt>
                    <dd class="col-sm-8">{{ $report->description }}</dd>

                    <dt class="col-sm-4">Tanggal Dibuat</dt>
                    <dd class="col-sm-8">{{ $report->created_at->format('d M Y H:i') }}</dd>
                </dl>

                @if($report->photo)
                    <hr>
                    <h6>Foto Kerusakan</h6>
                    <img src="{{ $report->photo_url }}" class="img-fluid rounded border" alt="Foto kerusakan">
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <strong>Catatan Admin</strong>
            </div>
            <div class="card-body">
                @if($report->admin_notes)
                    <p class="mb-0">{{ $report->admin_notes }}</p>
                @else
                    <p class="text-muted mb-0">Belum ada catatan dari admin.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
