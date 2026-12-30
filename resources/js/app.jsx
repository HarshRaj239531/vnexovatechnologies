import { MotionConfig } from 'framer-motion';
import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { Footer } from './components/Footer';
import { HomePage } from './components/HomePage';
import { Navbar } from './components/Navbar';
import {
    AboutPage,
    ContactPage,
    PrivacyPage,
    ServicesPage,
    TermsPage,
    VenturesPage,
} from './components/SubPages';

const PAGES = {
    home: HomePage,
    about: AboutPage,
    services: ServicesPage,
    ventures: VenturesPage,
    contact: ContactPage,
    privacy: PrivacyPage,
    terms: TermsPage,
};

function App({ bootstrap }) {
    const { page, company, formState, routes } = bootstrap;
    const PageComponent = PAGES[page] || HomePage;

    return (
        <MotionConfig reducedMotion="user">
            <a
                href="#main-content"
                className="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-4 focus:z-[200] focus:rounded-md focus:bg-[#1a4bff] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white"
            >
                Skip to main content
            </a>

            <Navbar company={company} currentPage={page} routes={routes} />

            <main id="main-content">
                <PageComponent company={company} formState={formState} routes={routes} />
            </main>

            <Footer company={company} routes={routes} />
        </MotionConfig>
    );
}

const rootElement = document.getElementById('app');
const payloadElement = document.getElementById('app-bootstrap');

if (rootElement && payloadElement) {
    const bootstrap = JSON.parse(payloadElement.textContent || '{}');
    createRoot(rootElement).render(
        <StrictMode>
            <App bootstrap={bootstrap} />
        </StrictMode>
    );
}
