import { Link } from '@inertiajs/react';
import { PropsWithChildren, useEffect, useState } from 'react';

function DarkModeToggle() {
    const [dark, setDark] = useState(() => {
        if (typeof window !== 'undefined') {
            return localStorage.getItem('theme') === 'dark' ||
                (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches);
        }
        return false;
    });
    useEffect(() => {
        if (dark) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    }, [dark]);
    return (
        <button
            aria-label={dark ? 'Switch to light mode' : 'Switch to dark mode'}
            className="ml-4 p-2 rounded-full bg-muted hover:bg-primary/10 transition-colors"
            onClick={() => setDark((d) => !d)}
            type="button"
        >
            {dark ? (
                <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 3v1m0 16v1m8.66-8.66l-.71.71M4.05 19.95l-.71.71M21 12h-1M4 12H3m16.95 4.95l-.71-.71M4.05 4.05l-.71-.71M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
            ) : (
                <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 12.79A9 9 0 1111.21 3a7 7 0 109.79 9.79z" /></svg>
            )}
        </button>
    );
}

export function Layout({ children }: PropsWithChildren) {
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
    return (
        <div className="min-h-screen flex flex-col bg-background/50">
            <header className="border-b bg-white/50 backdrop-blur-sm supports-[backdrop-filter]:bg-white/50 sticky top-0 z-50">
                <div className="container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                    <Link href={route('home')} className="flex items-center gap-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            strokeWidth="2"
                            strokeLinecap="round"
                            strokeLinejoin="round"
                            className="h-6 w-6 text-primary"
                        >
                            <circle cx="12" cy="12" r="10" />
                            <path d="M8 14s1.5 2 4 2 4-2 4-2" />
                            <line x1="9" y1="9" x2="9.01" y2="9" />
                            <line x1="15" y1="9" x2="15.01" y2="9" />
                        </svg>
                        <span className="text-xl font-bold text-primary">Constroot | Ledger</span>
                    </Link>
                    <nav className="hidden md:flex items-center gap-6">
                        <Link href={route('home')} className="text-sm font-medium hover:text-primary">Home</Link>
                        <Link href={route('about')} className="text-sm font-medium hover:text-primary">About</Link>
                        <Link href={route('features')} className="text-sm font-medium hover:text-primary">Features</Link>
                        <Link href={route('pricing')} className="text-sm font-medium hover:text-primary">Pricing</Link>
                        <Link href={route('contact')} className="text-sm font-medium hover:text-primary">Contact</Link>
                    </nav>
                    <div className="md:hidden flex items-center gap-2">
                        <button
                            aria-label="Open mobile menu"
                            className="p-2 rounded-md bg-muted hover:bg-primary/10"
                            onClick={() => setMobileMenuOpen(true)}
                            type="button"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" className="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h16" /></svg>
                        </button>
                    </div>
                    <div className="hidden md:flex items-center gap-4">
                        <DarkModeToggle />
                        <Link href={route('login')} className="text-sm font-medium hover:text-primary">Login</Link>
                        <Link href={route('register')} className="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">Register</Link>
                    </div>
                </div>
                {mobileMenuOpen && (
                    <div className="fixed inset-0 z-50 bg-black/40 flex justify-end">
                        <div className="w-64 bg-white dark:bg-background h-full shadow-lg flex flex-col p-6">
                            <button
                                aria-label="Close mobile menu"
                                className="self-end mb-6 p-2 rounded-md bg-muted hover:bg-primary/10"
                                onClick={() => setMobileMenuOpen(false)}
                                type="button"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" className="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                            <nav className="flex flex-col gap-4 mb-6">
                                <Link href={route('home')} className="text-sm font-medium hover:text-primary">Home</Link>
                                <Link href={route('about')} className="text-sm font-medium hover:text-primary">About</Link>
                                <Link href={route('features')} className="text-sm font-medium hover:text-primary">Features</Link>
                                <Link href={route('pricing')} className="text-sm font-medium hover:text-primary">Pricing</Link>
                                <Link href={route('contact')} className="text-sm font-medium hover:text-primary">Contact</Link>
                            </nav>
                            <DarkModeToggle />
                            <Link href={route('login')} className="text-sm font-medium hover:text-primary">Login</Link>
                            <Link href={route('register')} className="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">Register</Link>
                        </div>
                    </div>
                )}
            </header>
            <main className="flex-1 flex flex-col">
                {children}
            </main>
            <footer className="border-t py-12 bg-white/50 backdrop-blur-sm supports-[backdrop-filter]:bg-white/50 mt-auto dark:bg-background dark:border-t dark:border-border">
                <div className="container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="grid grid-cols-2 sm:grid-cols-4 gap-8">
                        <div>
                            <h3 className="text-sm font-semibold uppercase tracking-wider mb-3 text-foreground dark:text-foreground">Product</h3>
                            <ul className="space-y-2">
                                <li>
                                    <Link href={route('features')} className="text-sm text-muted-foreground hover:text-primary dark:text-muted-foreground dark:hover:text-primary">Features</Link>
                                </li>
                                <li>
                                    <Link href={route('pricing')} className="text-sm text-muted-foreground hover:text-primary dark:text-muted-foreground dark:hover:text-primary">Pricing</Link>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h3 className="text-sm font-semibold uppercase tracking-wider mb-3 text-foreground dark:text-foreground">Company</h3>
                            <ul className="space-y-2">
                                <li>
                                    <Link href={route('about')} className="text-sm text-muted-foreground hover:text-primary dark:text-muted-foreground dark:hover:text-primary">About</Link>
                                </li>
                                <li>
                                    <Link href={route('contact')} className="text-sm text-muted-foreground hover:text-primary dark:text-muted-foreground dark:hover:text-primary">Contact</Link>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h3 className="text-sm font-semibold uppercase tracking-wider mb-3 text-foreground dark:text-foreground">Legal</h3>
                            <ul className="space-y-2">
                                <li>
                                    <Link href={route('terms')} className="text-sm text-muted-foreground hover:text-primary dark:text-muted-foreground dark:hover:text-primary">Terms of Service</Link>
                                </li>
                                <li>
                                    <Link href={route('privacy')} className="text-sm text-muted-foreground hover:text-primary dark:text-muted-foreground dark:hover:text-primary">Privacy Policy</Link>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div className="mt-12 pt-8 border-t text-center text-sm text-muted-foreground dark:text-muted-foreground dark:border-border">
                        <div className="flex items-center justify-center space-x-6 mb-4">
                            <a href="#" className="text-muted-foreground hover:text-primary dark:text-muted-foreground dark:hover:text-primary">
                                <span className="sr-only">Twitter</span>
                                <svg className="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg>
                            </a>
                            <a href="#" className="text-muted-foreground hover:text-primary dark:text-muted-foreground dark:hover:text-primary">
                                <span className="sr-only">GitHub</span>
                                <svg className="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path fillRule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clipRule="evenodd"/></svg>
                            </a>
                            <a href="#" className="text-muted-foreground hover:text-primary dark:text-muted-foreground dark:hover:text-primary">
                                <span className="sr-only">LinkedIn</span>
                                <svg className="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path fillRule="evenodd" d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" clipRule="evenodd"/></svg>
                            </a>
                        </div>
                        © {new Date().getFullYear()} Constroot | Ledger. All rights reserved.
                    </div>
                </div>
            </footer>
        </div>
    );
}
