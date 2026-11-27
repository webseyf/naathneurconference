<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventSpamSubmission
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('post')) {
            // Check honeypot field
            if ($request->filled('assembly_hp_field')) {
                // Silently drop spam submission or return error
                return back()->with('error', 'Spam detection triggered. Please try again.');
            }

            // Check minimum form fill duration (e.g. at least 2 seconds between rendering and submission)
            $formTimestamp = $request->input('_form_time');
            if ($formTimestamp && is_numeric($formTimestamp)) {
                $elapsed = time() - (int)$formTimestamp;
                if ($elapsed < 2) {
                    return back()->with('error', 'Submission was too fast. Please take a moment to review your details and submit again.');
                }
            }
        }

        return $next($request);
    }
}
