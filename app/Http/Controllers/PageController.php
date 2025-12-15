<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;

class PageController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function storeContact(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'company' => 'nullable|string|max:255',
                'budget' => 'nullable|string',
                'message' => 'required|string',
            ]);

            // Send email notification
            Mail::to('info@ikasoft.com.tr')->send(new ContactFormMail($validated));

            // If AJAX request, return JSON response
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Teklif talebiniz başarıyla alındı! En kısa sürede size dönüş yapacağız.'
                ]);
            }

            return back()->with('success', 'Teklif talebiniz başarıyla alındı! En kısa sürede size dönüş yapacağız.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // If AJAX request, return validation errors as JSON
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lütfen formu eksiksiz doldurun.',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }
    }
}
