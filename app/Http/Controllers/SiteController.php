<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Inquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SiteController extends Controller
{
    /**
     * Render the main company landing page.
     */
    public function home(): View
    {
        return view('pages.home', [
            'company' => $this->company(),
        ]);
    }

    /**
     * Render the about page.
     */
    public function about(): View
    {
        return view('pages.about', [
            'company' => $this->company(),
        ]);
    }

    /**
     * Render the capabilities and services page.
     */
    public function services(): View
    {
        return view('pages.services', [
            'company' => $this->company(),
        ]);
    }

    /**
     * Render the ecosystem and ventures page highlighting eline.ind.
     */
    public function ventures(): View
    {
        return view('pages.ventures', [
            'company' => $this->company(),
        ]);
    }

    /**
     * Render the contact page.
     */
    public function contact(): View
    {
        return view('pages.contact', [
            'company' => $this->company(),
        ]);
    }

    /**
     * Persist a validated company inquiry submission.
     */
    public function storeInquiry(StoreInquiryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Inquiry::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'organization' => isset($validated['organization']) ? trim($validated['organization']) : null,
            'topic' => $validated['topic'],
            'message' => trim($validated['message']),
            'source_page' => $validated['source_page'] ?? 'contact',
            'status' => 'new',
        ]);

        $redirectTarget = ($validated['source_page'] ?? 'contact') === 'home'
            ? route('home').'#contact'
            : route('contact');

        return redirect()
            ->to($redirectTarget)
            ->with('inquiry_success', 'Thank you for reaching out. Your inquiry has been recorded and our team will respond within 1 business day.');
    }

    /**
     * Render the privacy policy page.
     */
    public function privacy(): View
    {
        return view('pages.privacy', [
            'company' => $this->company(),
        ]);
    }

    /**
     * Render the terms of use page.
     */
    public function terms(): View
    {
        return view('pages.terms', [
            'company' => $this->company(),
        ]);
    }

    /**
     * Retrieve the centralized company configuration array.
     *
     * @return array<string, mixed>
     */
    private function company(): array
    {
        /** @var array<string, mixed> $company */
        $company = config('company', []);

        return $company;
    }
}
