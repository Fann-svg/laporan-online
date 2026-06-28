@extends('layouts.app')

@section('title', 'Laporan Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 mb-1">Laporan Saya</h2>
        <p class="text-muted mb-0">Daftar laporan yang telah Anda buat</p>
    </div>
    <a href="{{ route('masyarakat.reports.create') }}" class="btn btn-primary">Buat Laporan</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Laporan</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                <tr>
                    <td>{{ $report->report_number }}</td>
                    <td>{{ $report->title }}</td>
                    <td>{{ $report->category->name }}</td>
                    <td>
                        <span class="badge bg-{{ $report->status_badge_class }}">
                            {{ $report->status_label }}
                        </span>
                    </td>
                    <td>{{ $report->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('masyarakat.reports.show', $report) }}" class="btn btn-sm btn-outline-primary">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada laporan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reports->hasPages())
        <div class="card-footer bg-white">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection
