import { Head } from '@inertiajs/react';
import { Layout } from '@/layouts/layout';
import { Pricing } from '@/components/landing/Pricing';

export default function PricingPage() {
    return (
        <Layout>
            <Head title="Pricing - Constroot | Ledger" />
            <Pricing />
        </Layout>
    );
} 