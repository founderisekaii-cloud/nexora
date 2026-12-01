<?php

declare(strict_types=1);

namespace Nexora\Services;

use Nexora\Core\Crypto;
use Nexora\Core\Database;
use Nexora\Core\Env;
use Nexora\Core\Mailer;
use Nexora\Core\RateLimiter;
use Nexora\Core\Request;
use Nexora\Core\Uploader;
use Nexora\Core\Validator;
use Nexora\Core\View;
use Nexora\Models\Lead;
use Nexora\Models\Setting;
use RuntimeException;

/**
 * Unified lead, application, and subscription processor handling validation,
 * rate limiting, spam defense, secure file uploads, MySQL persistence, and email routing.
 */
final class LeadService
{
    /** @return array{ok:bool, status:int, message:string, reference?:string, errors?:array<string, string>} */
    public static function handleSubmission(Request $request, string $formType): array
    {
        $maxAttempts = max(3, Env::int('RATE_LIMIT_MAX_FORM_ATTEMPTS', 8));
        $windowSec = max(60, Env::int('RATE_LIMIT_FORM_WINDOW_SEC', 600));
        if (!RateLimiter::attempt('form:' . $request->ip(), $maxAttempts, $windowSec)) {
            return [
                'ok' => false,
                'status' => 429,
                'message' => 'Too many submissions in a short time. Please wait a few minutes and try again.',
            ];
        }

        if (!TurnstileService::verifyRequest($request)) {
            return [
                'ok' => false,
                'status' => 400,
                'message' => 'Spam or bot verification failed. Please reload the page and submit normally.',
            ];
        }

        return match ($formType) {
            'project_enquiry' => self::processProjectOrContact($request, 'project_enquiry'),
            'contact_enquiry' => self::processProjectOrContact($request, 'contact_enquiry'),
            'quote_request' => self::processQuote($request),
            'consultation_booking' => self::processConsultation($request),
            'course_enquiry' => self::processCourseEnquiry($request),
            'employer_enquiry' => self::processEmployerEnquiry($request),
            'internship_application' => self::processInternship($request),
            'job_application', 'candidate_registration' => self::processJobOrCandidate($request, $formType),
            'newsletter' => self::processNewsletter($request),
            default => ['ok' => false, 'status' => 400, 'message' => 'Unsupported form type.'],
        };
    }

    /** @return array{ok:bool, status:int, message:string, reference?:string, errors?:array<string, string>} */
    private static function processProjectOrContact(Request $request, string $type): array
    {
        $v = new Validator();
        $rules = [
            'full_name' => 'required|min:2|max:140',
            'email' => 'required|email',
            'phone' => 'phone',
            'company' => 'max:170',
            'country_region' => 'max:90',
            'service_interest' => 'max:170',
            'budget_range' => 'max:90',
            'timeline' => 'max:90',
            'subject' => 'max:200',
            'preferred_channel' => 'in:email,phone,whatsapp',
            'message' => 'required|min:10|max:4000',
            'consent_given' => 'accepted',
        ];
        if (!$v->validate($request->all(), $rules, ['consent_given' => 'the privacy consent'])) {
            return ['ok' => false, 'status' => 422, 'message' => $v->firstError(), 'errors' => $v->errors()];
        }
        $d = $v->validated();
        $ref = Lead::generateRef($type === 'project_enquiry' ? 'PRJ' : 'CNT');
        $division = self::inferDivision((string) ($d['service_interest'] ?? ''));

        $leadId = Database::transaction(static function () use ($d, $type, $division, $ref, $request): int {
            $id = Database::insert('leads', [
                'reference_code' => $ref,
                'lead_type' => $type,
                'division' => $division,
                'full_name' => $d['full_name'],
                'email' => $d['email'],
                'phone' => $d['phone'],
                'company' => $d['company'],
                'country_region' => $d['country_region'],
                'service_interest' => $d['service_interest'],
                'budget_range' => $d['budget_range'],
                'timeline' => $d['timeline'],
                'subject' => $d['subject'] ?: ($type === 'project_enquiry' ? 'Project Discussion' : 'General Enquiry'),
                'message' => $d['message'],
                'source_page' => substr((string) $request->post('source_page', $request->path()), 0, 250),
                'consent_given' => 1,
                'status' => 'new',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            if ($type === 'contact_enquiry') {
                Database::insert('contact_enquiries', [
                    'lead_id' => $id,
                    'enquiry_topic' => $d['service_interest'] ?: ($d['subject'] ?: 'General'),
                    'preferred_channel' => $d['preferred_channel'] ?: 'email',
                ]);
            }
            return $id;
        });

        $recipientKey = ($type === 'project_enquiry' || $division === 'it_solutions' || $division === 'consulting')
            ? 'sales_email'
            : (str_contains(strtolower((string) ($d['service_interest'] ?? '')), 'support') || str_contains(strtolower((string) ($d['service_interest'] ?? '')), 'amc') ? 'support_email' : 'info_email');

        self::notifyDepartment($recipientKey, $ref, $type, $d, $leadId);
        return ['ok' => true, 'status' => 201, 'message' => "Thank you! Your enquiry has been received (Reference: {$ref}).", 'reference' => $ref];
    }

    /** @return array{ok:bool, status:int, message:string, reference?:string, errors?:array<string, string>} */
    private static function processQuote(Request $request): array
    {
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'full_name' => 'required|min:2|max:140',
            'email' => 'required|email',
            'phone' => 'required|phone',
            'company' => 'max:170',
            'country_region' => 'max:90',
            'project_category' => 'required|min:2|max:140',
            'estimated_budget' => 'max:90',
            'target_launch' => 'max:90',
            'message' => 'required|min:15|max:5000',
            'consent_given' => 'accepted',
        ], ['consent_given' => 'the privacy consent']);

        if (!$ok) {
            return ['ok' => false, 'status' => 422, 'message' => $v->firstError(), 'errors' => $v->errors()];
        }

        $d = $v->validated();
        $ref = Lead::generateRef('QTE');

        $leadId = Database::transaction(static function () use ($d, $ref, $request): int {
            $id = Database::insert('leads', [
                'reference_code' => $ref,
                'lead_type' => 'quote_request',
                'division' => self::inferDivision((string) $d['project_category']),
                'full_name' => $d['full_name'],
                'email' => $d['email'],
                'phone' => $d['phone'],
                'company' => $d['company'],
                'country_region' => $d['country_region'],
                'service_interest' => $d['project_category'],
                'budget_range' => $d['estimated_budget'],
                'timeline' => $d['target_launch'],
                'subject' => 'Quotation Request: ' . $d['project_category'],
                'message' => $d['message'],
                'source_page' => substr((string) $request->post('source_page', '/contact-us'), 0, 250),
                'consent_given' => 1,
                'status' => 'new',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            Database::insert('quote_requests', [
                'lead_id' => $id,
                'project_category' => $d['project_category'],
                'scope_summary' => $d['message'],
                'estimated_budget' => $d['estimated_budget'],
                'target_launch' => $d['target_launch'],
                'quote_status' => 'pending',
            ]);
            return $id;
        });

        self::notifyDepartment('sales_email', $ref, 'quote_request', $d, $leadId);
        return ['ok' => true, 'status' => 201, 'message' => "Quotation request logged (Reference: {$ref}). Our team will respond shortly.", 'reference' => $ref];
    }

    /** @return array{ok:bool, status:int, message:string, reference?:string, errors?:array<string, string>} */
    private static function processConsultation(Request $request): array
    {
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'full_name' => 'required|min:2|max:140',
            'email' => 'required|email',
            'phone' => 'required|phone',
            'company' => 'max:170',
            'consultation_topic' => 'required|min:3|max:170',
            'preferred_date' => 'date',
            'preferred_time_slot' => 'max:70',
            'meeting_mode' => 'in:video,phone,in_person',
            'message' => 'required|min:10|max:3000',
            'consent_given' => 'accepted',
        ], ['consent_given' => 'the privacy consent']);

        if (!$ok) {
            return ['ok' => false, 'status' => 422, 'message' => $v->firstError(), 'errors' => $v->errors()];
        }

        $d = $v->validated();
        $ref = Lead::generateRef('CNS');

        $leadId = Database::transaction(static function () use ($d, $ref, $request): int {
            $id = Database::insert('leads', [
                'reference_code' => $ref,
                'lead_type' => 'consultation_booking',
                'division' => 'consulting',
                'full_name' => $d['full_name'],
                'email' => $d['email'],
                'phone' => $d['phone'],
                'company' => $d['company'],
                'service_interest' => $d['consultation_topic'],
                'preferred_date' => $d['preferred_date'],
                'subject' => 'Consultation: ' . $d['consultation_topic'],
                'message' => $d['message'],
                'source_page' => substr((string) $request->post('source_page', '/services/it-consulting'), 0, 250),
                'consent_given' => 1,
                'status' => 'new',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            Database::insert('consultation_bookings', [
                'lead_id' => $id,
                'consultation_topic' => $d['consultation_topic'],
                'preferred_date' => $d['preferred_date'],
                'preferred_time_slot' => $d['preferred_time_slot'],
                'meeting_mode' => $d['meeting_mode'] ?: 'video',
                'booking_status' => 'requested',
            ]);
            return $id;
        });

        self::notifyDepartment('sales_email', $ref, 'consultation_booking', $d, $leadId);
        return ['ok' => true, 'status' => 201, 'message' => "Consultation request submitted (Reference: {$ref}). We will confirm your slot via email.", 'reference' => $ref];
    }

    /** @return array{ok:bool, status:int, message:string, reference?:string, errors?:array<string, string>} */
    private static function processCourseEnquiry(Request $request): array
    {
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'full_name' => 'required|min:2|max:140',
            'email' => 'required|email',
            'phone' => 'required|phone',
            'course_id' => 'integer',
            'enquiry_kind' => 'in:individual,corporate,institutional',
            'qualification' => 'max:140',
            'learning_mode' => 'max:70',
            'organization_name' => 'max:170',
            'participant_count' => 'integer',
            'message' => 'required|min:5|max:3000',
            'consent_given' => 'accepted',
        ], ['consent_given' => 'the privacy consent']);

        if (!$ok) {
            return ['ok' => false, 'status' => 422, 'message' => $v->firstError(), 'errors' => $v->errors()];
        }

        $d = $v->validated();
        $ref = Lead::generateRef('TRN');

        $leadId = Database::transaction(static function () use ($d, $ref, $request): int {
            $id = Database::insert('leads', [
                'reference_code' => $ref,
                'lead_type' => 'course_enquiry',
                'division' => 'academy',
                'full_name' => $d['full_name'],
                'email' => $d['email'],
                'phone' => $d['phone'],
                'company' => $d['organization_name'],
                'service_interest' => $request->post('course_title', 'Nexora Academy Training'),
                'subject' => 'Training Enquiry (' . ($d['enquiry_kind'] ?: 'individual') . ')',
                'message' => $d['message'],
                'source_page' => substr((string) $request->post('source_page', '/academy'), 0, 250),
                'consent_given' => 1,
                'status' => 'new',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $courseId = !empty($d['course_id']) ? (int) $d['course_id'] : null;
            if ($courseId !== null) {
                $exists = Database::fetchColumn('SELECT id FROM courses WHERE id = :id', [':id' => $courseId]);
                if (!$exists) {
                    $courseId = null;
                }
            }

            Database::insert('course_enquiries', [
                'lead_id' => $id,
                'course_id' => $courseId,
                'enquiry_kind' => $d['enquiry_kind'] ?: 'individual',
                'qualification' => $d['qualification'],
                'learning_mode' => $d['learning_mode'],
                'organization_name' => $d['organization_name'],
                'participant_count' => $d['participant_count'],
                'status' => 'new',
            ]);
            return $id;
        });

        self::notifyDepartment('training_email', $ref, 'course_enquiry', $d, $leadId);
        return ['ok' => true, 'status' => 201, 'message' => "Training enquiry received (Reference: {$ref}). Our Nexora Academy counselor will reach out shortly.", 'reference' => $ref];
    }

    /** @return array{ok:bool, status:int, message:string, reference?:string, errors?:array<string, string>} */
    private static function processEmployerEnquiry(Request $request): array
    {
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'company_name' => 'required|min:2|max:170',
            'contact_person' => 'required|min:2|max:140',
            'designation' => 'max:110',
            'email' => 'required|email',
            'phone' => 'required|phone',
            'industry' => 'max:110',
            'location' => 'max:140',
            'hiring_type' => 'required|in:Permanent Hiring,Contract Staffing,Fresher Recruitment,Executive Search,RPO / Recruitment Consulting',
            'roles_needed' => 'required|min:2|max:240',
            'headcount' => 'max:50',
            'urgency' => 'max:70',
            'message' => 'required|min:10|max:3500',
            'consent_given' => 'accepted',
        ], ['consent_given' => 'the privacy consent']);

        if (!$ok) {
            return ['ok' => false, 'status' => 422, 'message' => $v->firstError(), 'errors' => $v->errors()];
        }

        $d = $v->validated();
        $ref = Lead::generateRef('EMP');

        $leadId = Database::transaction(static function () use ($d, $ref, $request): int {
            $id = Database::insert('leads', [
                'reference_code' => $ref,
                'lead_type' => 'employer_enquiry',
                'division' => 'talent_solutions',
                'full_name' => $d['contact_person'],
                'email' => $d['email'],
                'phone' => $d['phone'],
                'company' => $d['company_name'],
                'country_region' => $d['location'],
                'service_interest' => $d['hiring_type'] . ': ' . $d['roles_needed'],
                'subject' => 'Employer Recruitment Enquiry - ' . $d['company_name'],
                'message' => $d['message'],
                'source_page' => substr((string) $request->post('source_page', '/talent-solutions/employer-registration'), 0, 250),
                'consent_given' => 1,
                'status' => 'new',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            Database::insert('employer_enquiries', [
                'lead_id' => $id,
                'company_name' => $d['company_name'],
                'contact_person' => $d['contact_person'],
                'designation' => $d['designation'],
                'industry' => $d['industry'],
                'location' => $d['location'],
                'hiring_type' => $d['hiring_type'],
                'roles_needed' => $d['roles_needed'],
                'headcount' => $d['headcount'],
                'urgency' => $d['urgency'],
                'status' => 'new',
            ]);
            return $id;
        });

        self::notifyDepartment('hr_email', $ref, 'employer_enquiry', $d, $leadId);
        return ['ok' => true, 'status' => 201, 'message' => "Employer enquiry registered (Reference: {$ref}). Our Talent Solutions team will contact you.", 'reference' => $ref];
    }

    /** @return array{ok:bool, status:int, message:string, reference?:string, errors?:array<string, string>} */
    private static function processInternship(Request $request): array
    {
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'full_name' => 'required|min:2|max:140',
            'email' => 'required|email',
            'phone' => 'required|phone',
            'college_university' => 'required|min:2|max:190',
            'degree_branch' => 'required|min:2|max:140',
            'graduation_year' => 'integer',
            'track' => 'required|min:2|max:140',
            'duration_preferred' => 'max:70',
            'portfolio_url' => 'url',
            'cover_note' => 'max:3000',
            'consent_given' => 'accepted',
        ], ['consent_given' => 'the privacy consent']);

        if (!$ok) {
            return ['ok' => false, 'status' => 422, 'message' => $v->firstError(), 'errors' => $v->errors()];
        }

        $resumeId = null;
        $resumeFile = $request->file('resume');
        if ($resumeFile !== null && (int) ($resumeFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Uploader::storeResume($resumeFile);
                $resumeId = (int) $uploaded['id'];
            } catch (RuntimeException $e) {
                return ['ok' => false, 'status' => 422, 'message' => $e->getMessage(), 'errors' => ['resume' => $e->getMessage()]];
            }
        }

        $d = $v->validated();
        $ref = Lead::generateRef('INT');
        $appId = Database::insert('internship_applications', [
            'reference_code' => $ref,
            'full_name' => $d['full_name'],
            'email' => $d['email'],
            'phone' => $d['phone'],
            'college_university' => $d['college_university'],
            'degree_branch' => $d['degree_branch'],
            'graduation_year' => $d['graduation_year'],
            'track' => $d['track'],
            'duration_preferred' => $d['duration_preferred'],
            'portfolio_url' => $d['portfolio_url'],
            'resume_media_id' => $resumeId,
            'cover_note' => $d['cover_note'],
            'status' => 'received',
            'consent_given' => 1,
            'ip_address' => $request->ip(),
        ]);

        self::notifyDepartment('careers_email', $ref, 'internship_application', $d, $appId);
        return ['ok' => true, 'status' => 201, 'message' => "Internship application submitted (Reference: {$ref}).", 'reference' => $ref];
    }

    /** @return array{ok:bool, status:int, message:string, reference?:string, errors?:array<string, string>} */
    private static function processJobOrCandidate(Request $request, string $formType): array
    {
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'job_id' => 'integer',
            'full_name' => 'required|min:2|max:140',
            'email' => 'required|email',
            'phone' => 'required|phone',
            'current_location' => 'max:140',
            'experience_years' => 'max:50',
            'current_role' => 'max:140',
            'skills_tags' => 'max:240',
            'notice_period' => 'max:70',
            'expected_ctc' => 'max:70',
            'linkedin_url' => 'url',
            'portfolio_url' => 'url',
            'cover_letter' => 'max:4000',
            'consent_given' => 'accepted',
        ], ['consent_given' => 'the privacy consent']);

        if (!$ok) {
            return ['ok' => false, 'status' => 422, 'message' => $v->firstError(), 'errors' => $v->errors()];
        }

        $resumeId = null;
        $resumeFile = $request->file('resume');
        if ($resumeFile !== null && (int) ($resumeFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Uploader::storeResume($resumeFile);
                $resumeId = (int) $uploaded['id'];
            } catch (RuntimeException $e) {
                return ['ok' => false, 'status' => 422, 'message' => $e->getMessage(), 'errors' => ['resume' => $e->getMessage()]];
            }
        }

        $d = $v->validated();
        $jobId = !empty($d['job_id']) ? (int) $d['job_id'] : null;
        if ($jobId !== null) {
            $exists = Database::fetchColumn('SELECT id FROM job_listings WHERE id = :id', [':id' => $jobId]);
            if (!$exists) {
                $jobId = null;
            }
        }

        $isCandidatePool = $formType === 'candidate_registration' || $jobId === null;
        $ref = Lead::generateRef($isCandidatePool ? 'CND' : 'JOB');

        $appId = Database::insert('job_applications', [
            'reference_code' => $ref,
            'job_id' => $jobId,
            'application_type' => $isCandidatePool ? 'candidate_pool' : 'vacancy',
            'full_name' => $d['full_name'],
            'email' => $d['email'],
            'phone' => $d['phone'],
            'current_location' => $d['current_location'],
            'experience_years' => $d['experience_years'],
            'current_role' => $d['current_role'],
            'skills_tags' => $d['skills_tags'],
            'notice_period' => $d['notice_period'],
            'expected_ctc' => $d['expected_ctc'],
            'linkedin_url' => $d['linkedin_url'],
            'portfolio_url' => $d['portfolio_url'],
            'resume_media_id' => $resumeId,
            'cover_letter' => $d['cover_letter'],
            'status' => 'received',
            'consent_given' => 1,
            'ip_address' => $request->ip(),
        ]);

        self::notifyDepartment('careers_email', $ref, $formType, $d, $appId);
        return ['ok' => true, 'status' => 201, 'message' => "Application submitted successfully (Reference: {$ref}).", 'reference' => $ref];
    }

    /** @return array{ok:bool, status:int, message:string, errors?:array<string, string>} */
    private static function processNewsletter(Request $request): array
    {
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'email' => 'required|email',
            'full_name' => 'max:140',
            'consent_given' => 'accepted',
        ], ['consent_given' => 'subscription consent']);

        if (!$ok) {
            return ['ok' => false, 'status' => 422, 'message' => $v->firstError(), 'errors' => $v->errors()];
        }

        $d = $v->validated();
        $existing = Database::fetchOne('SELECT id, status FROM newsletter_subscribers WHERE email = :e LIMIT 1', [':e' => $d['email']]);
        if ($existing !== null) {
            if ($existing['status'] === 'unsubscribed') {
                Database::execute(
                    "UPDATE newsletter_subscribers SET status = 'subscribed', consent_given = 1, unsubscribed_at = NULL WHERE id = :id",
                    [':id' => $existing['id']]
                );
            }
            return ['ok' => true, 'status' => 200, 'message' => 'You are subscribed to Nexora Technologies updates.'];
        }

        Database::insert('newsletter_subscribers', [
            'email' => $d['email'],
            'full_name' => $d['full_name'],
            'source_page' => substr((string) $request->post('source_page', '/'), 0, 250),
            'status' => 'subscribed',
            'unsubscribe_token' => Crypto::randomToken(32),
            'consent_given' => 1,
            'ip_address' => $request->ip(),
        ]);

        return ['ok' => true, 'status' => 201, 'message' => 'Thank you for subscribing to Nexora Technologies insights!'];
    }

    private static function inferDivision(string $interest): string
    {
        $low = strtolower($interest);
        if (str_contains($low, 'consult') || str_contains($low, 'transform') || str_contains($low, 'strategy')) {
            return 'consulting';
        }
        if (str_contains($low, 'train') || str_contains($low, 'academy') || str_contains($low, 'course') || str_contains($low, 'intern')) {
            return 'academy';
        }
        if (str_contains($low, 'recruit') || str_contains($low, 'staff') || str_contains($low, 'hiring') || str_contains($low, 'talent')) {
            return 'talent_solutions';
        }
        if ($low !== '') {
            return 'it_solutions';
        }
        return 'general';
    }

    /** @param array<string, mixed> $data */
    private static function notifyDepartment(string $settingKey, string $ref, string $type, array $data, int $recordId): void
    {
        $to = Setting::get('email', $settingKey, Setting::get('email', 'info_email', 'info@nexoratechnologies.example'));
        $name = View::e($data['full_name'] ?? ($data['contact_person'] ?? 'Visitor'));
        $email = View::e($data['email'] ?? '');
        $phone = View::e($data['phone'] ?? 'Not provided');
        $summary = nl2br(View::e($data['message'] ?? ($data['cover_letter'] ?? ($data['cover_note'] ?? ''))));

        $html = "<h2>New Website Submission [{$ref}]</h2>"
            . "<p><strong>Type:</strong> " . View::e($type) . "</p>"
            . "<p><strong>Name:</strong> {$name}</p>"
            . "<p><strong>Email:</strong> {$email}</p>"
            . "<p><strong>Phone:</strong> {$phone}</p>"
            . "<p><strong>Details:</strong><br>{$summary}</p>";

        Mailer::send(
            $to,
            "[Nexora {$ref}] New " . ucwords(str_replace('_', ' ', $type)),
            $html,
            '',
            'department_alert',
            $type,
            $recordId,
            is_string($data['email'] ?? null) ? $data['email'] : null
        );
    }
}
