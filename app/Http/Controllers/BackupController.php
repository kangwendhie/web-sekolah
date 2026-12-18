<?php

/*
 * Web Sekolah — CMS website sekolah.
 *
 * Hak Cipta © 2026 kangwendhie. Seluruh hak dilindungi.
 * Dilarang menyalin, mengubah, atau mendistribusikan tanpa izin tertulis.
 *
 * @author kangwendhie
 */

namespace App\Http\Controllers;

use App\Support\SiteBackup;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function download(string $name): BinaryFileResponse
    {
        abort_unless(auth()->user()?->isAdmin() ?? false, 403);

        $path = SiteBackup::absolutePath($name);

        abort_if($path === null, 404);

        return response()->download($path, basename($path), ['Content-Type' => 'application/zip']);
    }
}
