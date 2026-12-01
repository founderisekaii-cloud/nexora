<?php

declare(strict_types=1);

namespace Nexora\Core;

use Nexora\Controllers\AcademyController;
use Nexora\Controllers\Admin\AcademyAdminController;
use Nexora\Controllers\Admin\AuthController;
use Nexora\Controllers\Admin\ContentAdminController;
use Nexora\Controllers\Admin\DashboardController;
use Nexora\Controllers\Admin\LeadController;
use Nexora\Controllers\Admin\MediaAdminController;
use Nexora\Controllers\Admin\SeoAdminController;
use Nexora\Controllers\Admin\SettingsAdminController;
use Nexora\Controllers\Admin\TalentAdminController;
use Nexora\Controllers\Admin\UserAdminController;
use Nexora\Controllers\ContentController;
use Nexora\Controllers\FormController;
use Nexora\Controllers\PublicController;
use Nexora\Controllers\SeoController;
use Nexora\Controllers\ServiceController;
use Nexora\Controllers\TalentController;
use Nexora\Middleware\AuthMiddleware;
use Nexora\Middleware\CsrfMiddleware;
use Nexora\Middleware\PermissionMiddleware;

/**
 * Application kernel configuring routes, middleware, and HTTP lifecycle.
 */
final class App
{
    private Router $router;

    public function __construct()
    {
        $this->router = new Router();
        $this->registerRoutes();
    }

    public function handle(Request $request): Response
    {
        Session::start();
        SecurityHeaders::send();
        return $this->router->dispatch($request);
    }

    private function registerRoutes(): void
    {
        $r = $this->router;
        $csrf = [CsrfMiddleware::handle()];
        $auth = [AuthMiddleware::handle()];
        $authCsrf = [AuthMiddleware::handle(), CsrfMiddleware::handle()];

        // Public Corporate Pages
        $r->get('/', [PublicController::class, 'home']);
        $r->get('/about-us', [PublicController::class, 'about']);
        $r->get('/our-team', [PublicController::class, 'team']);
        $r->get('/contact-us', [PublicController::class, 'contact']);
        $r->get('/privacy-policy', [PublicController::class, 'privacy']);
        $r->get('/terms-and-conditions', [PublicController::class, 'terms']);
        $r->get('/cookie-policy', [PublicController::class, 'cookies']);
        $r->get('/refund-policy', [PublicController::class, 'refund']);
        $r->get('/disclaimer', [PublicController::class, 'disclaimer']);

        // Services & Consulting Landing Pages
        $r->get('/it-services', [ServiceController::class, 'index']);
        $r->get('/services/{slug}', [ServiceController::class, 'show']);

        // Nexora Academy
        $r->get('/academy', [AcademyController::class, 'index']);
        $r->get('/academy/courses', [AcademyController::class, 'courses']);
        $r->get('/academy/courses/{slug}', [AcademyController::class, 'courseDetail']);
        $r->get('/academy/corporate-training', [AcademyController::class, 'corporateTraining']);
        $r->get('/academy/internships', [AcademyController::class, 'internships']);

        // Nexora Talent Solutions & Careers
        $r->get('/careers', [TalentController::class, 'careers']);
        $r->get('/talent-solutions', [TalentController::class, 'recruitment']);
        $r->get('/talent-solutions/employer-registration', [TalentController::class, 'employerRegistration']);
        $r->get('/talent-solutions/candidate-registration', [TalentController::class, 'candidateRegistration']);

        // Portfolio, Case Studies & Blog
        $r->get('/portfolio', [ContentController::class, 'portfolio']);
        $r->get('/case-studies', [ContentController::class, 'caseStudies']);
        $r->get('/case-studies/{slug}', [ContentController::class, 'caseStudyDetail']);
        $r->get('/blog', [ContentController::class, 'blog']);
        $r->get('/blog/{slug}', [ContentController::class, 'blogPost']);

        // SEO Endpoints
        $r->get('/sitemap.xml', [SeoController::class, 'sitemap']);
        $r->get('/robots.txt', [SeoController::class, 'robots']);

        // Public Lead & Form Endpoints
        $r->post('/api/forms/{type}', [FormController::class, 'submit'], $csrf);
        $r->post('/api/newsletter', [FormController::class, 'newsletter'], $csrf);
        $r->get('/newsletter/unsubscribe', [FormController::class, 'unsubscribe']);
        $r->get('/api/health', [FormController::class, 'health']);

        // Admin Authentication
        $r->get('/admin/login', [AuthController::class, 'loginForm']);
        $r->post('/admin/login', [AuthController::class, 'login'], $csrf);
        $r->post('/admin/logout', [AuthController::class, 'logout'], $authCsrf);
        $r->get('/admin/forgot-password', [AuthController::class, 'forgotForm']);
        $r->post('/admin/forgot-password', [AuthController::class, 'sendResetLink'], $csrf);
        $r->get('/admin/reset-password', [AuthController::class, 'resetForm']);
        $r->post('/admin/reset-password', [AuthController::class, 'resetPassword'], $csrf);

        // Admin Dashboard & Modules (Strict server-side RBAC)
        $r->get('/admin', [DashboardController::class, 'index'], [...$auth, PermissionMiddleware::require('dashboard.view')]);

        $r->get('/admin/leads', [LeadController::class, 'index'], [...$auth, PermissionMiddleware::require('leads.view')]);
        $r->get('/admin/leads/export', [LeadController::class, 'exportCsv'], [...$auth, PermissionMiddleware::require('leads.export')]);
        $r->get('/admin/leads/{id}', [LeadController::class, 'show'], [...$auth, PermissionMiddleware::require('leads.view')]);
        $r->post('/admin/leads/{id}', [LeadController::class, 'update'], [...$authCsrf, PermissionMiddleware::require('leads.manage')]);

        $r->get('/admin/academy/courses', [AcademyAdminController::class, 'courses'], [...$auth, PermissionMiddleware::require('courses.view')]);
        $r->get('/admin/academy/courses/new', [AcademyAdminController::class, 'form'], [...$auth, PermissionMiddleware::require('courses.manage')]);
        $r->get('/admin/academy/courses/{id}/edit', [AcademyAdminController::class, 'form'], [...$auth, PermissionMiddleware::require('courses.manage')]);
        $r->post('/admin/academy/courses/save', [AcademyAdminController::class, 'save'], [...$authCsrf, PermissionMiddleware::require('courses.manage')]);

        $r->get('/admin/talent/jobs', [TalentAdminController::class, 'jobs'], [...$auth, PermissionMiddleware::require('talent.view')]);
        $r->post('/admin/talent/jobs/save', [TalentAdminController::class, 'saveJob'], [...$authCsrf, PermissionMiddleware::require('talent.manage')]);
        $r->get('/admin/talent/applications', [TalentAdminController::class, 'applications'], [...$auth, PermissionMiddleware::require('talent.view')]);
        $r->post('/admin/talent/applications/status', [TalentAdminController::class, 'updateApplicationStatus'], [...$authCsrf, PermissionMiddleware::require('talent.manage')]);
        $r->get('/admin/talent/resume/{uuid}', [TalentAdminController::class, 'downloadResume'], [...$auth, PermissionMiddleware::require('talent.view')]);

        $r->get('/admin/content/blog', [ContentAdminController::class, 'blog'], [...$auth, PermissionMiddleware::require('content.view')]);
        $r->get('/admin/content/blog/new', [ContentAdminController::class, 'blogForm'], [...$auth, PermissionMiddleware::require('content.manage')]);
        $r->get('/admin/content/blog/{id}/edit', [ContentAdminController::class, 'blogForm'], [...$auth, PermissionMiddleware::require('content.manage')]);
        $r->post('/admin/content/blog/save', [ContentAdminController::class, 'saveBlog'], [...$authCsrf, PermissionMiddleware::require('content.manage')]);

        $r->get('/admin/content/portfolio', [ContentAdminController::class, 'portfolio'], [...$auth, PermissionMiddleware::require('content.view')]);
        $r->get('/admin/content/portfolio/new', [ContentAdminController::class, 'portfolioForm'], [...$auth, PermissionMiddleware::require('content.manage')]);
        $r->get('/admin/content/portfolio/{id}/edit', [ContentAdminController::class, 'portfolioForm'], [...$auth, PermissionMiddleware::require('content.manage')]);
        $r->post('/admin/content/portfolio/save', [ContentAdminController::class, 'savePortfolio'], [...$authCsrf, PermissionMiddleware::require('content.manage')]);

        $r->get('/admin/content/services', [ContentAdminController::class, 'services'], [...$auth, PermissionMiddleware::require('content.view')]);
        $r->get('/admin/content/services/{id}/edit', [ContentAdminController::class, 'serviceForm'], [...$auth, PermissionMiddleware::require('content.manage')]);
        $r->post('/admin/content/services/save', [ContentAdminController::class, 'saveService'], [...$authCsrf, PermissionMiddleware::require('content.manage')]);

        $r->get('/admin/seo', [SeoAdminController::class, 'index'], [...$auth, PermissionMiddleware::require('seo.manage')]);
        $r->post('/admin/seo/save', [SeoAdminController::class, 'save'], [...$authCsrf, PermissionMiddleware::require('seo.manage')]);
        $r->get('/admin/seo/redirects', [SeoAdminController::class, 'redirects'], [...$auth, PermissionMiddleware::require('seo.manage')]);
        $r->post('/admin/seo/redirects/save', [SeoAdminController::class, 'saveRedirect'], [...$authCsrf, PermissionMiddleware::require('seo.manage')]);
        $r->post('/admin/seo/redirects/{id}/delete', [SeoAdminController::class, 'deleteRedirect'], [...$authCsrf, PermissionMiddleware::require('seo.manage')]);

        $r->get('/admin/media', [MediaAdminController::class, 'index'], [...$auth, PermissionMiddleware::require('media.manage')]);
        $r->post('/admin/media/upload', [MediaAdminController::class, 'upload'], [...$authCsrf, PermissionMiddleware::require('media.manage')]);
        $r->post('/admin/media/{id}/delete', [MediaAdminController::class, 'delete'], [...$authCsrf, PermissionMiddleware::require('media.manage')]);

        $r->get('/admin/users', [UserAdminController::class, 'index'], [...$auth, PermissionMiddleware::require('users.view')]);
        $r->post('/admin/users/create', [UserAdminController::class, 'create'], [...$authCsrf, PermissionMiddleware::require('users.manage')]);
        $r->post('/admin/users/{id}/update', [UserAdminController::class, 'updateUser'], [...$authCsrf, PermissionMiddleware::require('users.manage')]);
        $r->get('/admin/roles', [UserAdminController::class, 'roles'], [...$auth, PermissionMiddleware::require('roles.manage')]);
        $r->post('/admin/roles/permissions', [UserAdminController::class, 'saveRolePermissions'], [...$authCsrf, PermissionMiddleware::require('roles.manage')]);

        $r->get('/admin/settings', [SettingsAdminController::class, 'index'], [...$auth, PermissionMiddleware::require('settings.manage')]);
        $r->post('/admin/settings/save', [SettingsAdminController::class, 'save'], [...$authCsrf, PermissionMiddleware::require('settings.manage')]);
        $r->get('/admin/email-settings', [SettingsAdminController::class, 'email'], [...$auth, PermissionMiddleware::require('email.manage')]);
        $r->post('/admin/email-settings/save', [SettingsAdminController::class, 'saveEmail'], [...$authCsrf, PermissionMiddleware::require('email.manage')]);
        $r->get('/admin/logs/audit', [SettingsAdminController::class, 'auditLogs'], [...$auth, PermissionMiddleware::require('logs.view')]);
        $r->get('/admin/logs/emails', [SettingsAdminController::class, 'emailLogs'], [...$auth, PermissionMiddleware::require('logs.view')]);
        $r->get('/admin/backups', [SettingsAdminController::class, 'backups'], [...$auth, PermissionMiddleware::require('backups.manage')]);
        $r->post('/admin/backups/create', [SettingsAdminController::class, 'createBackup'], [...$authCsrf, PermissionMiddleware::require('backups.manage')]);
    }
}
