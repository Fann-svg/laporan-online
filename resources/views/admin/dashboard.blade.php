@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2 class="h4 mb-1">Dashboard Admin</h2>
        <p class="text-muted mb-0">Ringkasan laporan infrastruktur publik</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Laporan</h6>
                <h3 class="mb-0">{{ $stats['total'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100 border-start border-warning border-4">
            <div class="card-body">
                <h6 class="text-muted">Menunggu</h6>
                <h3 class="mb-0 text-warning">{{ $stats['menunggu'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100 border-start border-info border-4">
            <div class="card-body">
                <h6 class="text-muted">Diproses</h6>
                <h3 class="mb-0 text-info">{{ $stats['diproses'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100 border-start border-success border-4">
            <div class="card-body">
                <h6 class="text-muted">Selesai</h6>
                <h3 class="mb-0 text-success">{{ $stats['selesai'] }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Laporan Terbaru</strong>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Laporan</th>
                    <th>Judul</th>
                    <th>Pelapor</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentReports as $report)
                <tr>
                    <td>
                        <a href="{{ route('admin.reports.show', $report) }}" class="text-decoration-none">
                            {{ $report->report_number }}
                        </a>
                    </td>
                    <td>{{ $report->title }}</td>
                    <td>{{ $report->user->name }}</td>
                    <td>
                        <span class="badge bg-{{ $report->status_badge_class }}">
                            {{ $report->status_label }}
                        </span>
                    </td>
                    <td>{{ $report->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada laporan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
