<?php

declare(strict_types=1);

namespace Nexora\Controllers\Admin;

use Nexora\Core\Auth;
use Nexora\Core\Controller;
use Nexora\Core\Database;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Core\Session;
use Nexora\Core\Uploader;
use Nexora\Models\AuditLog;

/**
 * Admin Media Library manager.
 */
final class MediaAdminController extends Controller
{
    public function index(Request $request): Response
    {
        $files = Database::fetchAll(
            'SELECT m.*, u.full_name AS uploader_name FROM media_files m LEFT JOIN users u ON u.id = m.uploaded_by ORDER BY m.id DESC LIMIT 100'
        );

        return $this->adminView($request, 'admin/media/index', [
            'files' => $files,
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Media Library | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function upload(Request $request): Response
    {
        $file = $request->file('media_file');
        if ($file === null) {
            Session::flash('admin_error', 'Please choose an image file (JPG, PNG, WebP, or AVIF).');
            return Response::redirect('/admin/media');
        }

        try {
            $meta = Uploader::storePublicImage($file, Auth::id());
            $alt = trim((string) $request->post('alt_text', ''));
            if ($alt !== '') {
                Database::execute('UPDATE media_files SET alt_text = :alt WHERE id = :id', [':alt' => substr($alt, 0, 240), ':id' => $meta['id']]);
            }
            AuditLog::record(Auth::id(), 'media.uploaded', 'media_file', (string) $meta['id']);
            Session::flash('admin_success', 'Image uploaded securely: ' . $meta['disk_path']);
        } catch (\Throwable $e) {
            Session::flash('admin_error', $e->getMessage());
        }

        return Response::redirect('/admin/media');
    }

    public function delete(Request $request): Response
    {
        $id = (int) $request->param('id');
        $row = Database::fetchOne("SELECT * FROM media_files WHERE id = :id AND category = 'media' LIMIT 1", [':id' => $id]);
        if ($row !== null) {
            $disk = (defined('PUBLIC_ROOT') ? PUBLIC_ROOT : APP_ROOT . '/public_html') . (string) $row['disk_path'];
            if (is_file($disk)) {
                @unlink($disk);
            }
            Database::execute('DELETE FROM media_files WHERE id = :id', [':id' => $id]);
            AuditLog::record(Auth::id(), 'media.deleted', 'media_file', (string) $id);
            Session::flash('admin_success', 'Media asset deleted.');
        }

        return Response::redirect('/admin/media');
    }
}
