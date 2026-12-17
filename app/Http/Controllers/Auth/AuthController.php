<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\CountryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{ Log, Session };

class AuthController extends Controller
{
    protected CountryService $countryService;

    public function __construct(CountryService $countryService)
    {
        $this->countryService = $countryService;
    }

    /**
     * Register user - sends to main app via API
     */
    public function register(Request $request)
    {
        $accountType = $request->input('account_type', 'seeker');
        $isEmployer  = $accountType === 'employer';

        $rules = [
            'email'        => 'required|email',
            'phone'        => 'nullable|string|max:20',
            'account_type' => 'nullable|in:seeker,employer',
            'country_code' => 'nullable|string|size:2',
            'terms'        => 'accepted',
        ];

        if ($isEmployer) {
            $rules['company_name'] = 'required|string|max:255';
            $rules['contact_name'] = 'required|string|max:255';
            $rules['company_size'] = 'nullable|string|max:50';
        } else {
            $rules['first_name']    = 'required|string|max:255';
            $rules['last_name']     = 'required|string|max:255';
            $rules['desired_title'] = 'nullable|string|max:255';
        }

        $request->validate($rules);

        // Build phone with country code
        $phone = $request->input('phone');
        if ($phone) {
            $phone = ltrim($phone, '+');
            $prefix = config('app.country_phone_code', '256');
            if (!str_starts_with($phone, $prefix)) {
                $phone = $prefix . $phone;
            }
        }

        $role = $isEmployer ? 'employer' : 'job_seeker';

        $data = [
            'first_name'     => $request->input('first_name', ''),
            'last_name'      => $request->input('last_name', ''),
            'email'          => $request->input('email'),
            'phone'          => $phone,
            'role'           => $role,
            'desired_title'  => $request->input('desired_title'),
            'company_name'   => $request->input('company_name'),
            'contact_name'   => $request->input('contact_name'),
            'company_size'   => $request->input('company_size'),
            'country_code'   => $request->input('country_code', config('app.country_code', 'UG')),
            'terms'          => true,

            // ── ADD THIS ─────────────────────────────────────────────
            // When registration came from the OTP modal, the OTP email is the
            // one that matters — don't also send a magic link.
            'skip_magic_link' => $request->boolean('skip_magic_link'),
        ];

        $response = $this->countryService->api('auth/register', $data, 'POST', 0, false);

        if (isset($response['success']) && $response['success']) {
            return response()->json([
                'success' => true,
                'message' => $response['message'] ?? 'Account created! Check your email for the magic link.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['message'] ?? 'Registration failed. Please try again.',
            'errors'  => $response['errors'] ?? null,
        ], 400);
    }

    /**
     * Send magic link for login
     */
    public function sendMagicLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $response = $this->countryService->api('auth/send-login-link', [
            'email' => $request->email,
        ], 'POST', 0, false);

        if (isset($response['success']) && $response['success']) {
            return response()->json([
                'success' => true,
                'message' => $response['message'] ?? 'Magic link sent to your email!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['message'] ?? 'Failed to send magic link.'
        ], 400);
    }

    /**
     * Verify magic link and create session
     */
    public function verifyMagicLink($token)
    {
        // Log::info('Verifying magic link', ['token' => substr($token, 0, 20) . '...']);

        $response = $this->countryService->api('auth/verify-token', [
            'token' => $token,
        ], 'POST', 0, false);

        // Log::info('Verify token response', ['response' => $response]);

        if (isset($response['success']) && $response['success'] && isset($response['user'])) {
            // Store user data in session
            Session::put('user', $response['user']);
            Session::put('access_token', $response['api_token']);
            Session::put('account_type', $response['user']['role'] ?? 'job_seeker');

            // Log::info('User authenticated successfully', [
            //     'user_id' => $response['user']['id'],
            //     'email' => $response['user']['email'],
            //     'role' => $response['user']['role'] ?? 'job_seeker'
            // ]);

            // Both roles go to the same dashboard - role determines content
            return redirect()->route('dashboard');
        }

        Log::warning('Magic link verification failed', [
            'token' => substr($token, 0, 20) . '...',
            'response' => $response
        ]);

        return redirect()->route('login')
            ->with('error', $response['message'] ?? 'Invalid or expired magic link.');
    }


    /**
     * Logout
     */
    public function logout(Request $request)
    {
        $accessToken = Session::get('access_token');

        if ($accessToken) {
            $this->countryService->api('auth/logout', [], 'POST', 0, false);
        }

        Session::flush();
        return redirect()->route('login')->with('success', 'You have been logged out.');
    }

    /**
     * Get current user (for API)
     */
    public function getUser()
    {
        $accessToken = Session::get('access_token');

        if (!$accessToken) {
            return response()->json(['authenticated' => false], 401);
        }

        $response = $this->countryService->api('auth/user', [], 'GET', 0, false);

        if (isset($response['success']) && $response['success']) {
            return response()->json($response);
        }

        return response()->json(['authenticated' => false], 401);
    }

    public function requestOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|max:255']);

        $response = $this->countryService->api('auth/otp/request', [
            'email' => $request->email,
        ], 'POST', 0, false);

        return response()->json([
            'success' => $response['success'] ?? false,
            'is_new'  => $response['is_new'] ?? false,
            'message' => $response['message'] ?? 'Could not send code.',
        ], ($response['success'] ?? false) ? 200 : 400);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'code'  => 'required|string|size:6',
        ]);

        $response = $this->countryService->api('auth/otp/verify', [
            'email' => $request->email,
            'code'  => $request->code,
        ], 'POST', 0, false);

        if (($response['success'] ?? false) && isset($response['user'])) {
            Session::put('user', $response['user']);
            Session::put('access_token', $response['api_token']);
            Session::put('account_type', $response['user']['role'] ?? 'job_seeker');

            return response()->json([
                'success' => true,
                'message' => 'Signed in.',
                'user'    => $response['user'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['message'] ?? 'Invalid or expired code.',
        ], 400);
    }

    public function sendApplication(Request $request)
    {
        $request->validate([
            'to'           => 'required|string',
            'cc'           => 'nullable|string',
            'bcc'          => 'nullable|string',
            'subject'      => 'required|string|max:255',
            'body'         => 'required|string',
            'job_title'    => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'employer_name'=> 'nullable|string|max:255',
            'country_code' => 'nullable|string|size:2',
            'files'        => 'required|array|min:1|max:10',
            'files.*'      => 'file|max:10240',
        ]);

        // Reject early if the user isn't logged in on the proxy.
        if (!Session::has('access_token')) {
            return response()->json([
                'success' => false,
                'message' => 'Please sign in first.',
                'requires_login' => true,
            ], 401);
        }

        // Forward files as multipart — CountryService::api() handles attach() for us
        $files = [];
        foreach ($request->file('files', []) as $i => $file) {
            $files['files[' . $i . ']'] = $file;
        }

        $response = $this->countryService->api(
            'application/send',
            [
                'to'            => $request->input('to'),
                'cc'            => $request->input('cc'),
                'bcc'           => $request->input('bcc'),
                'subject'       => $request->input('subject'),
                'body'          => $request->input('body'),
                'job_title'     => $request->input('job_title'),
                'company_name'  => $request->input('company_name'),
                'employer_name' => $request->input('employer_name'),
                'country_code'  => $request->input('country_code', country_code()),
            ],
            'POST',
            0,
            false,
            $files
        );

        return response()->json([
            'success' => $response['success'] ?? false,
            'message' => $response['message'] ?? 'Could not send application.',
            'requires_login' => ($response['status'] ?? 200) === 401,
        ], ($response['success'] ?? false) ? 200 : 400);
    }

}