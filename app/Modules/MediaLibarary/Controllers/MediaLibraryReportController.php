<?php

namespace App\Modules\MediaLibarary\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\MediaLibarary\Models\MediaLibraryCategory;
use App\Modules\MediaLibarary\Repositories\Implementations\MediaLibraryReportRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MediaLibraryReportController extends Controller
{
    protected string $viewPrefix = "medialibarary::report.";
    protected $repository;

    public function __construct(MediaLibraryReportRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(Request $request)
    {
        $data['header_title'] = 'Media Analytics';
        $data['categories'] = MediaLibraryCategory::all();

        $query = DB::table('media_library');
        if ($request->filled('category_id')) {
            $query->where('media_library_category_id', $request->category_id);
        }

        // 1. All Files (No Limit)
        $data['all_files'] = (clone $query)
            ->select('filename', 'original_filename', 'file_size', 'file_type', 'mime_type', 'created_at')
            ->orderBy('file_size', 'desc')
            ->get()
            ->map(function ($file) {
                $file->size_mb = round($file->file_size / 1048576, 2);
                $file->display_name = $file->original_filename ?: $file->filename;
                return $file;
            });

        // 2. Mime Type Summary for Sidebar/Chart
        $reports = (clone $query)->select(
            'mime_type',
            DB::raw('count(*) as total_files'),
            DB::raw('SUM(file_size) as total_size_bytes')
        )->groupBy('mime_type')->get();

        $data['reports'] = $reports;
        $data['total_size_gb'] = round($reports->sum('total_size_bytes') / 1073741824, 2);

        // 3. Chart Data
        $data['chart_labels'] = $reports->pluck('mime_type')->values();
        $data['chart_data'] = $reports->map(fn($item) => round($item->total_size_bytes / 1048576, 2));

        return view($this->viewPrefix . 'index', ['data' => $data]);
    }
}
