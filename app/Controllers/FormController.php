<?php

declare(strict_types=1);

namespace Nexora\Controllers;

use Nexora\Core\Controller;
use Nexora\Core\Database;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Core\Session;
use Nexora\Services\LeadService;

/**
 * Handles public lead forms, applications, newsletter subscriptions, and health checks.
 */
final class FormController extends Controller
{
    public function submit(Request $request): Response
    {
        $formType = $request->param('type') ?: (string) $request->post('form_type', '');
        $result = LeadService::handleSubmission($request, $formType);

        if ($request->isAjax()) {
            return Response::json($result, $result['status']);
        }

        if ($result['ok']) {
            Session::flash('form_success', $result['message']);
        } else {
            Session::flash('form_error', $result['message']);
        }

        $referer = $request->header('referer', '/contact-us');
        $target = (str_starts_with($referer, '/') ? $referer : '/contact-us');
        return Response::redirect($target);
    }

    public function newsletter(Request $request): Response
    {
        $result = LeadService::handleSubmission($request, 'newsletter');
        if ($request->isAjax()) {
            return Response::json($result, $result['status']);
        }

        Session::flash($result['ok'] ? 'form_success' : 'form_error', $result['message']);
        return Response::redirect('/');
    }

    public function unsubscribe(Request $request): Response
    {
        $token = trim((string) $request->query('token', ''));
        $updated = 0;
        if ($token !== '' && strlen($token) >= 32) {
            $updated = Database::execute(
                "UPDATE newsletter_subscribers SET status = 'unsubscribed', unsubscribed_at = :now WHERE unsubscribe_token = :tok",
                [':now' => date('Y-m-d H:i:s'), ':tok' => $token]
            );
        }

        $msg = $updated > 0
            ? 'You have been unsubscribed from Nexora Technologies email updates.'
            : 'Subscription token not found or already unsubscribed.';

        return Response::html(
            '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Newsletter Preferences</title></head><body style="font-family:sans-serif;padding:3rem;text-align:center;"><h1>Newsletter Preferences</h1><p>' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</p><p><a href="/">Return to Homepage</a></p></body></html>'
        );
    }

    public function health(Request $request): Response
    {
        return Response::json([
            'ok' => true,
            'service' => 'nexora-web',
            'timestamp' => date('c'),
        ]);
    }
}
