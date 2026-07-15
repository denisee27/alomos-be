<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;

class InquiryController extends Controller
{

    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:64',
            'company_name' => 'required|string|max:64',
            'email' => 'required|string|max:32',
            'phone' => 'required|string|max:16',
            'message' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => Response::HTTP_UNPROCESSABLE_ENTITY,
                'wrong' => $validator->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
        $validatedData = $validator->validated();

        $data = [
            'name' => $validatedData['name'],
            'company_name' => $validatedData['company_name'],
            'phone' => $validatedData['phone'],
            'email' => $validatedData['email'],
            'message' => $validatedData['message']
        ];
        $googleAppsScriptUrl = 'https://script.google.com/macros/s/AKfycbwGYwFBcgiSM5wbJKbzyTQ9mOg_1TlL6-79CMhVIa6IuzLI1ydjtJL1vSHe-qn7sKsJ/exec';
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])->post($googleAppsScriptUrl, $data);
            
            if (!$response->successful()) {
                Log::error('Google Apps Script request failed: ' . $response->body());
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to save data to Google Apps Script.'
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
            
            Log::info('Data successfully sent to Google Apps Script');

        } catch (\Exception $e) {
            Log::error('Error sending data to Google Apps Script: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'A server error occurred.'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $r = ['status' => Response::HTTP_OK, 'result' => 'ok'];
        return response()->json($r, Response::HTTP_OK);
    }
}