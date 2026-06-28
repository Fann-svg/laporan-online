<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $reports = $request->user()
            ->reports()
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('masyarakat.reports.index', compact('reports'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('masyarakat.reports.create', compact('categories'));
    }

    public function store(StoreReportRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['status'] = Report::STATUS_MENUNGGU;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('reports', 'public');
        }

        Report::create($data);

        return redirect()
            ->route('masyarakat.reports.index')
            ->with('success', 'Laporan berhasil dikirim.');
    }

    public function show(Request $request, Report $report): View
    {
        abort_unless($report->user_id === $request->user()->id, 403);

        $report->load(['category', 'user']);

        return view('masyarakat.reports.show', compact('report'));
    }
}
