<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('kategori');

        return view('downloads.index', [
            'downloads' => Download::query()->published()
                ->when($category, fn ($q) => $q->where('category', $category))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'categories' => Download::query()->published()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
            'category' => $category,
        ]);
    }

    public function download(Download $download): StreamedResponse
    {
        abort_unless($download->is_published && Storage::disk('public')->exists($download->file), 404);

        $download->incrementQuietly('download_count');

        return Storage::disk('public')->download($download->file, $download->file_name ?: basename($download->file));
    }
}
