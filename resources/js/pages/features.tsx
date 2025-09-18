import { Head } from '@inertiajs/react';
import { Layout } from '@/layouts/layout';
import { Features } from '@/components/landing/Features';

export default function FeaturesPage() {
    return (
        <Layout>
            <Head title="Features - Constroot | Ledger" />
            <Features />
        </Layout>
    );
} 