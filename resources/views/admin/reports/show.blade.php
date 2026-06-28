@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.reports.index') }}" class="text-decoration-none">&larr; Kembali ke daftar</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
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

                <dl class="row">
                    <dt class="col-sm-4">Pelapor</dt>
                    <dd class="col-sm-8">{{ $report->user->name }} ({{ $report->user->email }})</dd>

                    <dt class="col-sm-4">Kategori</dt>
                    <dd class="col-sm-8">{{ $report->category->name }}</dd>

                    <dt class="col-sm-4">Alamat</dt>
                    <dd class="col-sm-8">{{ $report->address }}</dd>

                    <dt class="col-sm-4">Deskripsi</dt>
                    <dd class="col-sm-8">{{ $report->description }}</dd>

                    <dt class="col-sm-4">Tanggal</dt>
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

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <strong>Update Status & Catatan</strong>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.reports.update', $report) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="menunggu" @selected(old('status', $report->status) === 'menunggu')>Menunggu</option>
                            <option value="diproses" @selected(old('status', $report->status) === 'diproses')>Diproses</option>
                            <option value="selesai" @selected(old('status', $report->status) === 'selesai')>Selesai</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan Admin</label>
                        <textarea name="admin_notes" rows="4"
                                  class="form-control @error('admin_notes') is-invalid @enderror"
                                  placeholder="Berikan catatan untuk pelapor...">{{ old('admin_notes', $report->admin_notes) }}</textarea>
                        @error('admin_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
