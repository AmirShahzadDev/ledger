import { type ReactElement } from 'react';
import { Head } from '@inertiajs/react';
import { Layout } from '@/layouts/layout';
import { motion } from 'framer-motion';

interface TeamMember {
    name: string;
    role: string;
    image: string;
    bio: string;
}

const team: TeamMember[] = [
    {
        name: 'Sarah Johnson',
        role: 'Founder & CEO',
        image: '/testimonials/sarah.jpg',
        bio: 'Sarah is a CPA with 15+ years of experience in accounting technology and SaaS startups.'
    },
    {
        name: 'Michael Chen',
        role: 'CTO',
        image: '/testimonials/michael.jpg',
        bio: 'Michael leads our engineering team, building secure and scalable financial software.'
    },
    {
        name: 'David Smith',
        role: 'Head of Product',
        image: '/testimonials/david.jpg',
        bio: 'David ensures Constroot | Ledger delivers the best experience for accountants and businesses.'
    },
];

const companyValues = [
    {
        title: 'Security',
        description: 'We use bank-level encryption and best practices to keep your data safe.'
    },
    {
        title: 'Accuracy',
        description: 'Our platform is built for precision and compliance with accounting standards.'
    },
    {
        title: 'Support',
        description: 'Our team is here to help you succeed, every step of the way.'
    },
    {
        title: 'Innovation',
        description: 'We continuously improve Constroot | Ledger to meet the needs of modern businesses.'
    },
];

export default function About(): ReactElement {
    return (
        <Layout>
            <Head title="About Us - Constroot | Ledger" />
            <main className="flex-1">
                {/* Hero Section */}
                <section className="relative py-20 overflow-hidden">
                    <div className="absolute inset-0 bg-grid-primary/5 [mask-image:radial-gradient(white,transparent_70%)]" />
                    <div className="mx-auto max-w-4xl text-center relative">
                        <h1 className="text-4xl font-bold mb-4">About Constroot | Ledger</h1>
                        <p className="text-muted-foreground text-lg">
                            Constroot | Ledger is a modern SaaS platform for accounting, bookkeeping, and financial management. Our mission is to empower businesses and accountants with secure, automated, and insightful financial tools.
                        </p>
                    </div>
                </section>

                {/* Team Section */}
                <section className="py-16 bg-muted/20 dark:bg-background">
                    <div className="mx-auto max-w-5xl px-4">
                        <h2 className="text-2xl font-bold mb-8 text-center text-primary">Meet Our Team</h2>
                        <div className="grid gap-8 sm:grid-cols-2 md:grid-cols-3">
                            {team.map((member) => (
                                <div key={member.name} className="flex flex-col items-center bg-card dark:bg-background rounded-xl shadow p-6">
                                    <img src={member.image} alt={member.name} className="h-20 w-20 rounded-full object-cover border border-muted-foreground mb-4" />
                                    <div className="font-semibold text-primary mb-1">{member.name}</div>
                                    <div className="text-xs text-muted-foreground mb-2">{member.role}</div>
                                    <div className="text-sm text-muted-foreground text-center">{member.bio}</div>
                                </div>
                            ))}
                        </div>
                    </div>
                </section>

                {/* Values Section */}
                <section className="py-16">
                    <div className="mx-auto max-w-4xl px-4">
                        <h2 className="text-2xl font-bold mb-8 text-center text-primary">Our Values</h2>
                        <div className="grid gap-8 sm:grid-cols-2 md:grid-cols-4">
                            {companyValues.map((value) => (
                                <div key={value.title} className="bg-card dark:bg-background rounded-xl shadow p-6 text-center">
                                    <div className="font-semibold text-primary mb-2">{value.title}</div>
                                    <div className="text-sm text-muted-foreground">{value.description}</div>
                                </div>
                            ))}
                        </div>
                    </div>
                </section>
            </main>
        </Layout>
    );
}
