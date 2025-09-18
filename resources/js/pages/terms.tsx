import { Head, Link } from '@inertiajs/react';
import { Layout } from '@/layouts/layout';
import { Card } from '@/components/ui/card';

export default function Terms() {
    return (
        <Layout>
            <Head title="Terms of Service - Constroot | Ledger" />
            <div className="flex-1 py-12 sm:py-16">
                <div className="container max-w-4xl mx-auto px-4 sm:px-6">
                    <div className="relative">
                        <div className="absolute inset-0 bg-gradient-to-r from-primary/10 to-primary/5 rounded-3xl transform -skew-y-2"></div>
                    <div className="max-w-3xl mx-auto text-center mb-12 relative">
                        <h1 className="text-4xl font-bold mb-4">Terms of Service</h1>
                        <p className="text-muted-foreground text-lg">
                            Please read these terms carefully before using Constroot | Ledger.
                        </p>
                    </div>
                    <Card className="p-8 lg:p-12 space-y-8 bg-card dark:bg-background relative">
                        <section>
                            <h2 className="text-xl font-semibold mb-3 flex items-center gap-2">
                                <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">1</span>
                                Acceptance of Terms
                            </h2>
                            <p className="text-muted-foreground leading-relaxed">
                                By accessing and using Constroot | Ledger, you agree to be bound by these Terms of Service and all applicable laws and regulations.
                            </p>
                        </section>

                        <section>
                            <h2 className="text-xl font-semibold mb-3 flex items-center gap-2">
                                <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">2</span>
                                Description of Service
                            </h2>
                            <p className="text-muted-foreground leading-relaxed">
                                Constroot | Ledger provides a SaaS-based ledger and accounting management system that includes automated bookkeeping, financial reporting, compliance tools, and integrations with business platforms.
                            </p>
                        </section>

                        <section>
                            <h2 className="text-xl font-semibold mb-3 flex items-center gap-2">
                                <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">3</span>
                                User Accounts
                            </h2>
                            <p className="text-muted-foreground leading-relaxed">
                                You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account.
                            </p>
                        </section>

                        <section>
                            <h2 className="text-xl font-semibold mb-3 flex items-center gap-2">
                                <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">4</span>
                                Payment Terms
                            </h2>
                            <p className="text-muted-foreground leading-relaxed">
                                Subscription fees are billed in advance on a recurring basis. You agree to pay all fees associated with your chosen subscription plan.
                            </p>
                        </section>

                        <section>
                            <h2 className="text-xl font-semibold mb-3 flex items-center gap-2">
                                <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">5</span>
                                Data Privacy
                            </h2>
                            <p className="text-muted-foreground leading-relaxed">
                                We collect and process your data in accordance with our Privacy Policy. By using Constroot | Ledger, you consent to such processing.
                            </p>
                        </section>

                        <section>
                            <h2 className="text-xl font-semibold mb-3 flex items-center gap-2">
                                <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">6</span>
                                Termination
                            </h2>
                            <p className="text-muted-foreground leading-relaxed">
                                We reserve the right to terminate or suspend access to our services immediately, without prior notice or liability, for any reason.
                            </p>
                        </section>

                        <section>
                            <h2 className="text-xl font-semibold mb-3 flex items-center gap-2">
                                <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">7</span>
                                Changes to Terms
                            </h2>
                            <p className="text-muted-foreground leading-relaxed">
                                We reserve the right to modify these terms at any time. We will notify users of any material changes to these terms.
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
