<?php

namespace App\Http\Controllers;

use App\Services\CountryService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(protected CountryService $countryService) {}

    public function customPlan(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:120',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:30',
            'company' => 'nullable|string|max:200',
            'message' => 'required|string|min:10|max:3000',
            'source'  => 'nullable|string|max:60',
        ]);

        $response = $this->countryService->api(
            'contact/custom-plan',
            [
                'name'         => $request->input('name'),
                'email'        => $request->input('email'),
                'phone'        => $request->input('phone'),
                'company'      => $request->input('company'),
                'message'      => $request->input('message'),
                'source'       => $request->input('source', 'pricing_custom_plan'),
                'country_code' => country_code(),
            ],
            'POST',
            0,
            false
        );

        return response()->json([
            'success' => $response['success'] ?? false,
            'message' => $response['message'] ?? 'Could not send your message.',
        ], ($response['success'] ?? false) ? 200 : 400);
    }
}