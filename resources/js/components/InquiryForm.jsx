import { ArrowRight } from './Icons';

export function InquiryForm({ company, formState, routes, sourcePage = 'contact', theme = 'dark' }) {
    const isLight = theme === 'light';
    const topics = company.inquiry_topics || {};
    const old = formState.old || {};
    const errors = formState.errors || {};
    const hasErrors = Object.keys(errors).length > 0;
    const selectedTopic = old.topic || formState.selectedTopic || 'general';

    const labelClass = isLight ? 'text-xs font-medium text-[#3c4049]' : 'text-xs font-medium text-[#c9cbd1]';
    const inputBase = isLight
        ? 'w-full rounded-xl border border-black/15 bg-[#f9f8f6] px-3.5 py-2.5 text-sm text-[#111216] placeholder-[#767b86] transition focus:border-[#1a4bff] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1a4bff]/20'
        : 'w-full rounded-xl border border-white/14 bg-white/[0.04] px-3.5 py-2.5 text-sm text-[#f4f3ef] placeholder-[#767b86] transition focus:border-[#5a81ff] focus:bg-white/[0.07] focus:outline-none focus:ring-2 focus:ring-[#1a4bff]/30';

    return (
        <div
            className={`rounded-3xl border p-6 sm:p-8 lg:p-10 ${
                isLight
                    ? 'border-black/10 bg-white shadow-[0_20px_50px_-30px_rgba(11,12,14,0.18)]'
                    : 'border-white/10 bg-[#121418] shadow-[0_28px_64px_-32px_rgba(0,0,0,0.72)]'
            }`}
        >
            {formState.success && (
                <div
                    role="status"
                    className={`mb-5 rounded-xl border px-4 py-3 text-sm ${
                        isLight
                            ? 'border-emerald-600/30 bg-emerald-50 text-emerald-900'
                            : 'border-emerald-400/30 bg-emerald-500/10 text-emerald-200'
                    }`}
                >
                    {formState.success}
                </div>
            )}

            {hasErrors && (
                <div
                    role="alert"
                    className={`mb-5 rounded-xl border px-4 py-3 text-sm ${
                        isLight
                            ? 'border-red-600/30 bg-red-50 text-red-900'
                            : 'border-red-400/30 bg-red-500/10 text-red-200'
                    }`}
                >
                    Please review the highlighted fields and try submitting again.
                </div>
            )}

            <form action={routes.contactStore} method="POST" noValidate>
                <input type="hidden" name="_token" value={formState.csrfToken} />
                <input type="hidden" name="source_page" value={sourcePage} />

                <div className="sr-only" aria-hidden="true">
                    <label htmlFor={`website-${sourcePage}`}>Website</label>
                    <input type="text" id={`website-${sourcePage}`} name="website" tabIndex={-1} autoComplete="off" />
                </div>

                <div className="grid gap-4 sm:grid-cols-2">
                    <div className="flex flex-col gap-1.5">
                        <label htmlFor={`name-${sourcePage}`} className={labelClass}>
                            Full name *
                        </label>
                        <input
                            id={`name-${sourcePage}`}
                            name="name"
                            type="text"
                            defaultValue={old.name || ''}
                            placeholder="Jordan Taylor"
                            autoComplete="name"
                            required
                            className={`${inputBase} ${errors.name ? '!border-red-500' : ''}`}
                        />
                        {errors.name && <span className="text-xs text-red-400">{errors.name[0]}</span>}
                    </div>

                    <div className="flex flex-col gap-1.5">
                        <label htmlFor={`email-${sourcePage}`} className={labelClass}>
                            Work email *
                        </label>
                        <input
                            id={`email-${sourcePage}`}
                            name="email"
                            type="email"
                            defaultValue={old.email || ''}
                            placeholder="jordan@company.com"
                            autoComplete="email"
                            required
                            className={`${inputBase} ${errors.email ? '!border-red-500' : ''}`}
                        />
                        {errors.email && <span className="text-xs text-red-400">{errors.email[0]}</span>}
                    </div>

                    <div className="flex flex-col gap-1.5">
                        <label htmlFor={`org-${sourcePage}`} className={labelClass}>
                            Company / Organization
                        </label>
                        <input
                            id={`org-${sourcePage}`}
                            name="organization"
                            type="text"
                            defaultValue={old.organization || ''}
                            placeholder="Optional"
                            autoComplete="organization"
                            className={`${inputBase} ${errors.organization ? '!border-red-500' : ''}`}
                        />
                        {errors.organization && <span className="text-xs text-red-400">{errors.organization[0]}</span>}
                    </div>

                    <div className="flex flex-col gap-1.5">
                        <label htmlFor={`topic-${sourcePage}`} className={labelClass}>
                            Topic *
                        </label>
                        <select
                            id={`topic-${sourcePage}`}
                            name="topic"
                            defaultValue={selectedTopic}
                            required
                            className={`${inputBase} ${errors.topic ? '!border-red-500' : ''}`}
                        >
                            {Object.entries(topics).map(([key, label]) => (
                                <option
                                    key={key}
                                    value={key}
                                    className={isLight ? 'bg-white text-[#111216]' : 'bg-[#121418] text-[#f4f3ef]'}
                                >
                                    {label}
                                </option>
                            ))}
                        </select>
                        {errors.topic && <span className="text-xs text-red-400">{errors.topic[0]}</span>}
                    </div>

                    <div className="flex flex-col gap-1.5 sm:col-span-2">
                        <label htmlFor={`message-${sourcePage}`} className={labelClass}>
                            Message *
                        </label>
                        <textarea
                            id={`message-${sourcePage}`}
                            name="message"
                            rows={4}
                            defaultValue={old.message || ''}
                            placeholder="Share a brief note about your inquiry, service need, Project Elite, or eline.ind."
                            required
                            className={`${inputBase} min-h-[126px] resize-y ${errors.message ? '!border-red-500' : ''}`}
                        />
                        {errors.message && <span className="text-xs text-red-400">{errors.message[0]}</span>}
                    </div>
                </div>

                <div className="mt-6 flex flex-wrap items-center justify-between gap-4">
                    <p className={`text-xs ${isLight ? 'text-[#555963]' : 'text-[#9398a4]'}`}>
                        Expected reply: {company.response_window || 'Within 1 business day'}.
                    </p>
                    <button
                        type="submit"
                        className={`group inline-flex cursor-pointer items-center gap-2 rounded-full px-6 py-3 text-sm font-semibold transition-all hover:-translate-y-0.5 ${
                            isLight
                                ? 'bg-[#1a4bff] text-white shadow-[0_10px_28px_-12px_rgba(26,75,255,0.75)] hover:bg-[#123ee0]'
                                : 'bg-[#f4f3ef] text-[#0b0c0e] hover:bg-white'
                        }`}
                    >
                        <span>Send Inquiry</span>
                        <ArrowRight className="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
                    </button>
                </div>
            </form>
        </div>
    );
}
