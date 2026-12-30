@switch($name ?? 'layers')
    @case('layers')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 3L3 8L12 13L21 8L12 3Z" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round"/>
            <path d="M3 12.5L12 17.5L21 12.5" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M3 17L12 22L21 17" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break
    @case('grid')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="3.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.65"/>
            <rect x="13.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.65"/>
            <rect x="3.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.65"/>
            <rect x="13.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.65"/>
        </svg>
        @break
    @case('compass')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.65"/>
            <path d="M15.8 8.2L13.7 13.7L8.2 15.8L10.3 10.3L15.8 8.2Z" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round"/>
        </svg>
        @break
    @case('cube')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 2.8L20 7.4V16.6L12 21.2L4 16.6V7.4L12 2.8Z" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round"/>
            <path d="M4 7.4L12 12L20 7.4M12 12V21.2" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round"/>
        </svg>
        @break
    @case('shield')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 3L19.5 6V12.2C19.5 16.7 16.3 20.1 12 21.5C7.7 20.1 4.5 16.7 4.5 12.2V6L12 3Z" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round"/>
            <path d="M8.8 12.2L11 14.4L15.5 9.8" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break
    @case('rocket')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M4.5 16.5C3 18 3 20.5 3 20.5C3 20.5 5.5 20.5 7 19C7.8 18.2 7.8 17 7 16.2C6.2 15.4 5.3 15.7 4.5 16.5Z" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round"/>
            <path d="M12 15L9 12C10.5 7.8 14.5 4.2 20.5 3.5C19.8 9.5 16.2 13.5 12 15Z" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round"/>
            <path d="M9 12H5.5L3.5 14L6.5 15.5M12 15V18.5L14 20.5L15.5 17.5" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break
    @case('check-circle')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.65"/>
            <path d="M8.5 12.2L11 14.7L15.8 9.8" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break
    @case('lock')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="4.5" y="11" width="15" height="9.5" rx="2" stroke="currentColor" stroke-width="1.65"/>
            <path d="M8 11V7.5C8 5.29 9.79 3.5 12 3.5C14.21 3.5 16 5.29 16 7.5V11" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"/>
        </svg>
        @break
    @case('gauge')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 14L16 10" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"/>
            <path d="M4.6 17.5C3.6 15.9 3 14 3 12C3 7.03 7.03 3 12 3C16.97 3 21 7.03 21 12C21 14 20.4 15.9 19.4 17.5" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"/>
        </svg>
        @break
    @case('handshake')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M11 17L6.5 12.5C5.67 11.67 5.67 10.33 6.5 9.5L9.5 6.5C10.33 5.67 11.67 5.67 12.5 6.5L17.5 11.5C18.33 12.33 18.33 13.67 17.5 14.5L14.5 17.5" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M3 12L6 9M18 9L21 12" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"/>
        </svg>
        @break
    @case('mail')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.65"/>
            <path d="M4 7L12 13L20 7" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break
    @case('map-pin')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 21C16 17 19 13.6 19 10C19 6.13 15.87 3 12 3C8.13 3 5 6.13 5 10C5 13.6 8 17 12 21Z" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round"/>
            <circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.65"/>
        </svg>
        @break
    @case('clock')
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.65"/>
            <path d="M12 7V12L15.5 14" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break
    @default
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="3.5" y="4.5" width="17" height="15" rx="2.5" stroke="currentColor" stroke-width="1.65"/>
            <path d="M7.5 9.5L10.5 12L7.5 14.5M12.5 14.5H16.5" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
@endswitch
