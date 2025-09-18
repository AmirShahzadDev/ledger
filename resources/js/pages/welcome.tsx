import { Head, Link } from '@inertiajs/react';
import { Layout } from '@/layouts/layout';
import { Hero } from '@/components/landing/Hero';
import { Features } from '@/components/landing/Features';
import { Pricing } from '@/components/landing/Pricing';
import { Testimonials } from '@/components/landing/Testimonials';
import { FAQ } from '@/components/landing/FAQ';
import { HowItWorks } from '@/components/landing/HowItWorks';
import { Integrations } from '@/components/landing/Integrations';
import { CustomerLogos } from '@/components/landing/CustomerLogos';
import { ComparisonTable } from '@/components/landing/ComparisonTable';

export default function Welcome() {
    return (
        <Layout>
            <Head title="Welcome to Constroot | Ledger">
                <link rel="preconnect" href="https://fonts.bunny.net" />
                <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
            </Head>
            <div className="relative isolate">
                {/* All sections will be updated in their respective components to match ledger/accounting SaaS */}
                <Hero />
                <CustomerLogos />
                <HowItWorks />
                <Features />
                <ComparisonTable />
                <Integrations />
                <Pricing />
                <Testimonials />
                <FAQ />
                <section className="relative py-24 overflow-hidden bg-background">
                    {/* Removed the absolute overlay div for better dark mode */}
                    <div className="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80" aria-hidden="true">
                        <div className="relative left-[calc(50%-20rem)] aspect-[1155/678] w-[27.125rem] -translate-x-1 rotate-[30deg] bg-gradient-to-tr from-primary-foreground to-primary opacity-30 sm:left-[calc(50%-30rem)] sm:w-[72.1875rem] dark:from-primary dark:to-primary-foreground" style={{clipPath:'polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)'}} />
                    </div>
                    <div className="relative">
                        <div className="mx-auto max-w-7xl px-6 lg:px-8">
                            <div className="mx-auto max-w-2xl text-center">
                                <h2 className="text-3xl font-bold tracking-tight text-foreground sm:text-4xl">
                                    Ready to Transform Your Financial Management?
                                </h2>
                                <p className="mx-auto mt-6 max-w-xl text-lg leading-8 text-foreground/80">
                                    Join professionals using Constroot | Ledger for accurate, efficient, and secure accounting. Start your free trial today and experience the difference.
                                </p>
                                <div className="mt-10 flex items-center justify-center gap-x-6">
                                    <Link href={route('register')} className="inline-flex items-center justify-center rounded-md bg-primary px-8 py-3 text-sm font-semibold text-primary-foreground shadow-sm hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-all duration-200">
                                        Start Free Trial
                                    </Link>
                                    <Link href={route('contact')} className="inline-flex items-center justify-center rounded-md border border-border bg-background px-8 py-3 text-sm font-semibold text-foreground shadow-sm hover:bg-muted/50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-all duration-200">
                                        Contact Sales
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </Layout>
    );
}
