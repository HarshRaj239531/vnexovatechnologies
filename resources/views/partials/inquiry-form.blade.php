@php
    $isLight = ($theme ?? 'dark') === 'light';
    $topics = $company['inquiry_topics'] ?? [];
    $selectedTopic = old('topic', request('topic', 'general'));
@endphp

<div class="form-panel {{ $isLight ? 'form-panel--light' : '' }}">
    @if (session('inquiry_success'))
        <div class="form-alert form-alert--success" role="status" data-scroll-alert>
            {{ session('inquiry_success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="form-alert form-alert--error" role="alert" data-scroll-alert>
            Please review the highlighted fields and try submitting again.
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" novalidate>
        @csrf
        <input type="hidden" name="source_page" value="{{ $sourcePage ?? 'contact' }}">

        <div class="hp-field" aria-hidden="true">
            <label for="website-{{ $sourcePage ?? 'contact' }}">Website</label>
            <input type="text" id="website-{{ $sourcePage ?? 'contact' }}" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="form-grid">
            <div class="form-field">
                <label for="inquiry-name-{{ $sourcePage ?? 'contact' }}">Full name *</label>
                <input
                    id="inquiry-name-{{ $sourcePage ?? 'contact' }}"
                    name="name"
                    type="text"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    placeholder="Your name"
                    autocomplete="name"
                    required
                >
                @error('name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-field">
                <label for="inquiry-email-{{ $sourcePage ?? 'contact' }}">Email address *</label>
                <input
                    id="inquiry-email-{{ $sourcePage ?? 'contact' }}"
                    name="email"
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="you@company.com"
                    autocomplete="email"
                    required
                >
                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-field">
                <label for="inquiry-org-{{ $sourcePage ?? 'contact' }}">Company / Organization</label>
                <input
                    id="inquiry-org-{{ $sourcePage ?? 'contact' }}"
                    name="organization"
                    type="text"
                    class="form-control @error('organization') is-invalid @enderror"
                    value="{{ old('organization') }}"
                    placeholder="Optional"
                    autocomplete="organization"
                >
                @error('organization')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-field">
                <label for="inquiry-topic-{{ $sourcePage ?? 'contact' }}">Topic *</label>
                <select
                    id="inquiry-topic-{{ $sourcePage ?? 'contact' }}"
                    name="topic"
                    class="form-control @error('topic') is-invalid @enderror"
                    required
                >
                    @foreach ($topics as $key => $label)
                        <option value="{{ $key }}" @selected($selectedTopic === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('topic')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-field form-field--full">
                <label for="inquiry-message-{{ $sourcePage ?? 'contact' }}">Message *</label>
                <textarea
                    id="inquiry-message-{{ $sourcePage ?? 'contact' }}"
                    name="message"
                    class="form-control @error('message') is-invalid @enderror"
                    placeholder="Tell us about your inquiry, project context, or question regarding Vnexova Technologies or eline.ind."
                    required
                >{{ old('message') }}</textarea>
                @error('message')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-footer">
            <p class="form-note">Expected reply: {{ $company['response_window'] ?? 'Within 1 business day' }}.</p>
            <button type="submit" class="btn {{ $isLight ? 'btn--primary' : 'btn--light' }}">
                Send Inquiry
                <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </form>
</div>
