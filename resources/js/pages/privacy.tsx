import { Head } from '@inertiajs/react';
import { Layout } from '@/layouts/layout';
import { Card } from '@/components/ui/card';

export default function Privacy() {
    return (
        <Layout>
            <Head title="Privacy Policy - Constroot | Ledger" />
            <div className="flex-1 py-12 sm:py-16">
                <div className="container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="relative">
                        <div className="absolute inset-0 bg-gradient-to-r from-primary/10 to-primary/5 rounded-3xl transform -skew-y-2"></div>
                        <div className="max-w-3xl mx-auto text-center mb-12 relative">
                            <h1 className="text-4xl font-bold mb-4">Privacy Policy</h1>
                            <p className="text-muted-foreground text-lg">
                                Learn how Constroot | Ledger collects, uses, and protects your information.
                            </p>
                        </div>
                        <Card className="p-8 lg:p-12 space-y-8 bg-card dark:bg-background relative">
                            <section>
                                <h2 className="text-xl font-semibold mb-3 flex items-center gap-2">
                                    <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">1</span>
                                    Information We Collect
                                </h2>
                                <p className="text-muted-foreground leading-relaxed">
                                    We collect information you provide when you create an account, use our services, or contact support. This may include your name, email, business information, and payment details.
                                </p>
                            </section>
                            <section>
                                <h2 className="text-xl font-semibold mb-3 flex items-center gap-2">
                                    <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">2</span>
                                    How We Use Your Information
                                </h2>
                                <p className="text-muted-foreground leading-relaxed">
                                    We use your information to provide, maintain, and improve Constroot | Ledger, process payments, communicate with you, and comply with legal obligations.
                                </p>
                            </section>
                            <section>
                                <h2 className="text-xl font-semibold mb-3 flex items-center gap-2">
                                    <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">3</span>
                                    Data Security
                                </h2>
                                <p className="text-muted-foreground leading-relaxed">
                                    We implement industry-standard security measures to protect your data, including encryption, access controls, and regular security audits.
                                </p>
                            </section>
                            <section>
                                <h2 className="text-xl font-semibold mb-3 flex items-center gap-2">
                                    <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">4</span>
                                    Sharing Your Information
                                </h2>
                                <p className="text-muted-foreground leading-relaxed">
                                    We do not sell your personal information. We may share data with trusted service providers as necessary to operate Constroot | Ledger, or as required by law.
                                </p>
                            </section>
                            <section>
                                <h2 className="text-xl font-semibold mb-3 flex items-center gap-2">
                                    <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">5</span>
                                    Your Rights
                                </h2>
                                <p className="text-muted-foreground leading-relaxed">
                                    You have the right to access, update, or delete your personal information. Contact us at any time for assistance with your data.
                                </p>
                            </section>
                            <section>
                                <h2 className="text-xl font-semibold mb-3 flex items-center gap-2">
                                    <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">6</span>
                                    Changes to This Policy
                                </h2>
                                <p className="text-muted-foreground leading-relaxed">
                                    We may update this privacy policy from time to time. We will notify you of any material changes to this policy.
                                </p>
                            </section>
                            <div className="text-sm text-muted-foreground mt-8">
                                Last updated: {new Date().toLocaleDateString()}
                            </div>
                        </Card>
                    </div>
                </div>
            </div>
        </Layout>
    );
}
