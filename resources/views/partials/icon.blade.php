@switch($name ?? 'layers')
    @case('layers')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 3L3 8L12 13L21 8L12 3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
            <path d="M3 12.5L12 17.5L21 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M3 17L12 22L21 17" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('grid')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="3.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/>
            <rect x="13.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/>
            <rect x="3.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/>
            <rect x="13.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/>
        </svg>
        @break

    @case('compass')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.6"/>
            <path d="M15.8 8.2L13.7 13.7L8.2 15.8L10.3 10.3L15.8 8.2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
        </svg>
        @break

    @case('cube')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 2.8L20 7.4V16.6L12 21.2L4 16.6V7.4L12 2.8Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
            <path d="M4 7.4L12 12L20 7.4M12 12V21.2" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
        </svg>
        @break

    @case('shield')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 3L19.5 6V12.2C19.5 16.7 16.3 20.1 12 21.5C7.7 20.1 4.5 16.7 4.5 12.2V6L12 3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
            <path d="M8.8 12.2L11 14.4L15.5 9.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @default
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="3.5" y="4.5" width="17" height="15" rx="2.5" stroke="currentColor" stroke-width="1.6"/>
            <path d="M7.5 9.5L10.5 12L7.5 14.5M12.5 14.5H16.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
@endswitch
