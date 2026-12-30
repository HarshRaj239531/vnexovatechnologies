import { BrandMark } from './Navbar';

export function Footer({ company, routes }) {
    const year = new Date().getFullYear();

    return (
        <footer className="border-t border-white/10 bg-[#07080a] pt-16 pb-8 text-[#f4f3ef]">
            <div className="mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                <div className="grid gap-10 border-b border-white/10 pb-12 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1fr]">
                    <div>
                        <a href={routes.home} className="group inline-block" aria-label={`${company.name} Home`}>
                            <BrandMark shortName={company.short_name} />
                        </a>
                        <p className="mt-4 max-w-[38ch] text-sm leading-relaxed text-[#9398a4]">
                            The main informative corporate website for {company.name}—presenting our capabilities, standards, flagship project Elite, and companion venture eline.ind.
                        </p>
                    </div>

                    <div>
                        <h2 className="mb-4 font-mono text-[0.68rem] tracking-[0.14em] text-[#9398a4] uppercase">Company</h2>
                        <ul className="space-y-2.5 text-sm text-[#c9cbd1]">
                            <li><a href={routes.home} className="transition-colors hover:text-white">Home</a></li>
                            <li><a href={routes.about} className="transition-colors hover:text-white">About Us</a></li>
                            <li><a href={routes.services} className="transition-colors hover:text-white">Services</a></li>
                            <li><a href={routes.contact} className="transition-colors hover:text-white">Contact</a></li>
                        </ul>
                    </div>

                    <div>
                        <h2 className="mb-4 font-mono text-[0.68rem] tracking-[0.14em] text-[#9398a4] uppercase">Projects</h2>
                        <ul className="space-y-2.5 text-sm text-[#c9cbd1]">
                            <li><a href={routes.ventures} className="transition-colors hover:text-white">Projects &amp; Ecosystem</a></li>
                            <li><a href={`${routes.ventures}#elite`} className="transition-colors hover:text-white">Project Elite</a></li>
                            <li><a href={`${routes.ventures}#eline-ind`} className="transition-colors hover:text-white">eline.ind</a></li>
                            <li><a href={`${routes.home}#faq`} className="transition-colors hover:text-white">FAQ</a></li>
                        </ul>
                    </div>

                    <div>
                        <h2 className="mb-4 font-mono text-[0.68rem] tracking-[0.14em] text-[#9398a4] uppercase">Connect</h2>
                        <ul className="space-y-2.5 text-sm text-[#c9cbd1]">
                            {company.email && (
                                <li>
                                    <a href={`mailto:${company.email}`} className="transition-colors hover:text-white">
                                        {company.email}
                                    </a>
                                </li>
                            )}
                            {company.phone && (
                                <li>
                                    <a href={`tel:${company.phone.replace(/\s+/g, '')}`} className="transition-colors hover:text-white">
                                        {company.phone}
                                    </a>
                                </li>
                            )}
                            <li className="text-[#9398a4]">{company.location}</li>
                            <li className="text-xs text-[#9398a4]">{company.hours}</li>
                        </ul>
                    </div>
                </div>

                <div className="flex flex-wrap items-center justify-between gap-4 pt-6 text-xs text-[#9398a4]">
                    <span>&copy; {year} {company.name}. All rights reserved.</span>
                    <div className="flex items-center gap-6">
                        <a href={routes.privacy} className="transition-colors hover:text-white">Privacy Policy</a>
                        <a href={routes.terms} className="transition-colors hover:text-white">Terms of Use</a>
                    </div>
                </div>

                <div
                    aria-hidden="true"
                    className="pointer-events-none mt-8 select-none text-center text-[clamp(3.25rem,11vw,9.25rem)] font-extrabold leading-[0.86] tracking-[-0.05em] text-white/[0.04]"
                >
                    {company.short_name}
                </div>
            </div>
        </footer>
    );
}
