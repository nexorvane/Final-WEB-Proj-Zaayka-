<?php

namespace App\Http\Controllers;

use App\Models\CateringInquiry;
use App\Models\ContactMessage;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function reservation(): View
    {
        return view('pages.reservation');
    }

    public function storeReservation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'guests' => ['required', 'integer', 'between:1,50'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
            'special_requests' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Please enter your name.',
            'email.email' => 'Please enter a valid email address.',
            'phone.regex' => 'Please enter a valid phone number.',
            'guests.between' => 'Number of guests must be between 1 and 50.',
            'reservation_date.after_or_equal' => 'The reservation date cannot be in the past.',
            'reservation_time.regex' => 'Please choose a valid time.',
        ]);

        Reservation::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
            'guests' => (int) $validated['guests'],
            'reservation_date' => $validated['reservation_date'],
            'reservation_time' => $validated['reservation_time'],
            'special_requests' => trim((string) ($validated['special_requests'] ?? '')),
        ]);

        return redirect()->route('reservation')->with(
            'success',
            'Thank you, ' . trim($validated['name']) . '! Your table request for ' . (int) $validated['guests']
            . ' guest(s) on ' . $validated['reservation_date'] . ' at ' . $validated['reservation_time']
            . ' has been received. We will confirm it shortly.'
        );
    }

    public function catering(): View
    {
        $eventTypes = ['Wedding', 'Corporate Event', 'Birthday Party', 'Family Gathering', 'Private Party', 'Other'];

        return view('pages.catering', compact('eventTypes'));
    }

    public function storeCatering(Request $request): RedirectResponse
    {
        $eventTypes = ['Wedding', 'Corporate Event', 'Birthday Party', 'Family Gathering', 'Private Party', 'Other'];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'email' => ['required', 'email', 'max:150'],
            'event_type' => ['required', 'in:' . implode(',', $eventTypes)],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'guests' => ['required', 'integer', 'between:10,5000'],
            'event_location' => ['required', 'string', 'max:255'],
            'requirements' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Please enter your name.',
            'phone.regex' => 'Please enter a valid phone number.',
            'email.email' => 'Please enter a valid email address.',
            'event_type.in' => 'Please choose an event type.',
            'event_date.after_or_equal' => 'The event date cannot be in the past.',
            'guests.between' => 'Catering is available for 10 to 5000 guests.',
            'event_location.required' => 'Please enter the event location.',
        ]);

        CateringInquiry::create([
            'name' => trim($validated['name']),
            'phone' => trim($validated['phone']),
            'email' => trim($validated['email']),
            'event_type' => $validated['event_type'],
            'event_date' => $validated['event_date'],
            'guests' => (int) $validated['guests'],
            'event_location' => trim($validated['event_location']),
            'requirements' => trim((string) ($validated['requirements'] ?? '')),
        ]);

        return redirect()->route('catering')
            ->with('success', 'Thank you! Your catering enquiry has been sent. Our team will contact you soon.');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required' => 'Please enter your name.',
            'email.email' => 'Please enter a valid email address.',
            'phone.regex' => 'Please enter a valid phone number.',
            'subject.required' => 'Please enter a subject.',
            'message.min' => 'Your message should be at least 10 characters long.',
        ]);

        ContactMessage::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
            'subject' => trim($validated['subject']),
            'message' => trim($validated['message']),
        ]);

        return redirect()->route('contact')
            ->with('success', 'Thank you for contacting us! We will reply as soon as possible.');
    }
}
