<?php

declare(strict_types=1);

namespace Nexora\Controllers;

use Nexora\Core\Controller;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Models\JobListing;

/**
 * Nexora Talent Solutions & Careers controller.
 */
final class TalentController extends Controller
{
    public function careers(Request $request): Response
    {
        $jobs = JobListing::active();
        return $this->view($request, 'pages/talent/careers', [
            'jobs' => $jobs,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Careers', 'url' => '/careers'],
            ],
            'seoOverride' => [
                'seo_title' => 'Careers at Nexora Technologies | Open Positions',
                'meta_description' => 'Explore engineering, AI, consulting, training, and operations career opportunities at Nexora Technologies Private Limited.',
            ],
        ]);
    }

    public function recruitment(Request $request): Response
    {
        return $this->view($request, 'pages/talent/recruitment', [
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Recruitment Services', 'url' => '/talent-solutions'],
            ],
        ]);
    }

    public function employerRegistration(Request $request): Response
    {
        return $this->view($request, 'pages/talent/employer-registration', [
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Talent Solutions', 'url' => '/talent-solutions'],
                ['label' => 'Employer Registration', 'url' => '/talent-solutions/employer-registration'],
            ],
            'seoOverride' => [
                'seo_title' => 'Employer Registration & IT Staffing Enquiry | Nexora Talent Solutions',
                'meta_description' => 'Partner with Nexora Talent Solutions for permanent IT hiring, contract staffing, fresher recruitment, and technical screening.',
            ],
        ]);
    }

    public function candidateRegistration(Request $request): Response
    {
        $jobs = JobListing::active();
        return $this->view($request, 'pages/talent/candidate-registration', [
            'jobs' => $jobs,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Talent Solutions', 'url' => '/talent-solutions'],
                ['label' => 'Candidate Registration', 'url' => '/talent-solutions/candidate-registration'],
            ],
            'seoOverride' => [
                'seo_title' => 'Candidate Registration & Resume Submission | Nexora Talent Solutions',
                'meta_description' => 'Register your technology profile with Nexora Talent Solutions for permanent, contract, and fresher IT opportunities.',
            ],
        ]);
    }
}
