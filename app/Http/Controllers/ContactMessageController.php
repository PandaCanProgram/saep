<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Mail\InquiryAcknowledged;
use App\Mail\InquiryReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactMessageController extends Controller
{
    public function create(): View
    {
        return view('contact');
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'email', 'subject', 'message']);
        $inquiry = ContactMessage::create($data);

        try {
            Mail::mailer('smtp')->to(config('society.email'))->send(new InquiryReceived($inquiry));
        } catch (Throwable $exception) {
            report($exception);

            return redirect(route('contact').'#contact-form')->withInput($data)->with('contact_delivery_failed', true);
        }

        try {
            Mail::mailer('smtp')->to($inquiry->email)->send(new InquiryAcknowledged);
        } catch (Throwable $exception) {
            report($exception);

            return redirect(route('contact').'#contact-form')->with('contact_received', true)->with('contact_confirmation_failed', true);
        }

        return redirect(route('contact').'#contact-form')->with('contact_received', true);
    }
}
