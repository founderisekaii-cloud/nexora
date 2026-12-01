<?php

declare(strict_types=1);

namespace Nexora\Controllers\Admin;

use Nexora\Core\Auth;
use Nexora\Core\Controller;
use Nexora\Core\Env;
use Nexora\Core\Mailer;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Core\Session;
use Nexora\Core\Validator;
use Nexora\Core\View;

/**
 * Admin authentication, logout, and secure password reset workflow.
 */
final class AuthController extends Controller
{
    public function loginForm(Request $request): Response
    {
        if (Auth::check()) {
            return Response::redirect('/admin');
        }
        return $this->view($request, 'admin/login', [
            'error' => Session::flash('auth_error'),
            'success' => Session::flash('auth_success'),
            'seoOverride' => ['seo_title' => 'Admin Login | Nexora Technologies', 'robots_directive' => 'noindex, nofollow'],
        ], 'layouts/admin');
    }

    public function login(Request $request): Response
    {
        $v = new Validator();
        if (!$v->validate($request->all(), ['email' => 'required|email', 'password' => 'required|min:6'])) {
            Session::flash('auth_error', $v->firstError());
            return Response::redirect('/admin/login');
        }

        $d = $v->validated();
        $res = Auth::attempt((string) $d['email'], (string) $d['password'], $request->ip(), $request->userAgent());
        if (!$res['ok']) {
            Session::flash('auth_error', $res['message']);
            return Response::redirect('/admin/login');
        }

        return Response::redirect('/admin');
    }

    public function logout(Request $request): Response
    {
        Auth::logout($request->ip(), $request->userAgent());
        Session::flash('auth_success', 'You have been signed out securely.');
        return Response::redirect('/admin/login');
    }

    public function forgotForm(Request $request): Response
    {
        return $this->view($request, 'admin/forgot-password', [
            'error' => Session::flash('auth_error'),
            'success' => Session::flash('auth_success'),
            'seoOverride' => ['seo_title' => 'Reset Password | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ], 'layouts/admin');
    }

    public function sendResetLink(Request $request): Response
    {
        $v = new Validator();
        if (!$v->validate($request->all(), ['email' => 'required|email'])) {
            Session::flash('auth_error', $v->firstError());
            return Response::redirect('/admin/forgot-password');
        }

        $email = (string) $v->validated()['email'];
        $rawToken = Auth::createPasswordResetToken($email);
        if ($rawToken !== null) {
            $baseUrl = rtrim(Env::get('APP_URL', 'https://www.nexoratechnologies.example'), '/');
            $link = $baseUrl . '/admin/reset-password?token=' . urlencode($rawToken);
            $body = '<p>A password reset was requested for your Nexora Admin account.</p>'
                . '<p><a href="' . View::e($link) . '">Click here to reset your password</a> (valid for 1 hour).</p>'
                . '<p>If you did not request this, you can safely ignore this email.</p>';
            Mailer::send($email, 'Nexora Admin Password Reset', $body, '', 'password_reset');
        }

        // Always return generic success message to prevent email enumeration
        Session::flash('auth_success', 'If an active admin account matches that email, a password reset link has been sent.');
        return Response::redirect('/admin/forgot-password');
    }

    public function resetForm(Request $request): Response
    {
        $token = (string) $request->query('token', '');
        return $this->view($request, 'admin/reset-password', [
            'token' => $token,
            'error' => Session::flash('auth_error'),
            'seoOverride' => ['seo_title' => 'Set New Password | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ], 'layouts/admin');
    }

    public function resetPassword(Request $request): Response
    {
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'token' => 'required|min:32',
            'password' => 'required|min:10|max:128',
            'password_confirm' => 'required|min:10|max:128',
        ]);
        if (!$ok) {
            Session::flash('auth_error', $v->firstError());
            return Response::redirect('/admin/reset-password?token=' . urlencode((string) $request->post('token', '')));
        }

        $d = $v->validated();
        if ($d['password'] !== $d['password_confirm']) {
            Session::flash('auth_error', 'Password confirmation does not match.');
            return Response::redirect('/admin/reset-password?token=' . urlencode((string) $d['token']));
        }

        if (!Auth::consumePasswordResetToken((string) $d['token'], (string) $d['password'])) {
            Session::flash('auth_error', 'Password reset token is invalid or expired.');
            return Response::redirect('/admin/forgot-password');
        }

        Session::flash('auth_success', 'Password updated. Please sign in with your new password.');
        return Response::redirect('/admin/login');
    }
}
