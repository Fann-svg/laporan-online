@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2 class="h4 mb-1">Dashboard Saya</h2>
        <p class="text-muted mb-0">Ringkasan laporan infrastruktur yang Anda buat</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('masyarakat.reports.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Buat Laporan
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Laporan Saya</h6>
                <h3 class="mb-0">{{ $stats['total'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 border-start border-info border-4">
            <div class="card-body">
                <h6 class="text-muted">Masih Diproses</h6>
                <h3 class="mb-0 text-info">{{ $stats['diproses'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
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
        <a href="{{ route('masyarakat.reports.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Laporan</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentReports as $report)
                <tr>
                    <td>
                        <a href="{{ route('masyarakat.reports.show', $report) }}" class="text-decoration-none">
                            {{ $report->report_number }}
                        </a>
                    </td>
                    <td>{{ $report->title }}</td>
                    <td>{{ $report->category->name }}</td>
                    <td>
                        <span class="badge bg-{{ $report->status_badge_class }}">
                            {{ $report->status_label }}
                        </span>
                    </td>
                    <td>{{ $report->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada laporan. Buat laporan pertama Anda!</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
