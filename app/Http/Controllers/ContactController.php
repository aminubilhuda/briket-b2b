<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Store a new inquiry from the contact form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Create a new inquiry
        Inquiry::create([
            'name' => $request->name,
            'email' => $request->email,
            'company' => $request->company,
            'country' => $request->country,
            'message' => $request->message,
            'status' => 'new',
        ]);

        // Redirect back with success message
        return redirect()->back()->with('success', 'Terima kasih atas pesan Anda. Kami akan segera menghubungi Anda.');
    }
}