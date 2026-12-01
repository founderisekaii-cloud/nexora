<?php

declare(strict_types=1);

namespace Nexora\Controllers\Admin;

use Nexora\Core\Controller;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Models\AuditLog;
use Nexora\Models\Lead;

/**
 * Admin Dashboard overview controller.
 */
final class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $counts = Lead::dashboardCounts();
        $recentLeads = Lead::paginate(1, 8)['items'];
        $recentLogs = AuditLog::paginate(1, 8)['items'];

        return $this->adminView($request, 'admin/dashboard', [
            'counts' => $counts,
            'recentLeads' => $recentLeads,
            'recentLogs' => $recentLogs,
            'seoOverride' => ['seo_title' => 'Dashboard | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }
}
