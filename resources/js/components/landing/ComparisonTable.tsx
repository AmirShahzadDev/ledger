import { motion } from 'framer-motion';
import { Card } from '@/components/ui/card';

const features = [
    { name: 'Automated Bookkeeping', description: 'Automate your bookkeeping and reconciliation.', constroot: true, competitor1: true, competitor2: false },
    { name: 'Real-time Financial Reports', description: 'Instant balance sheets, P&L, and cash flow.', constroot: true, competitor1: false, competitor2: false },
    { name: 'Multi-Account Support', description: 'Manage multiple bank accounts and ledgers.', constroot: true, competitor1: true, competitor2: true },
    { name: 'Compliance Tools', description: 'Stay compliant with accounting standards.', constroot: true, competitor1: false, competitor2: false },
    { name: 'Integrations', description: 'Connect with banks, payment processors, and more.', constroot: true, competitor1: false, competitor2: true },
    { name: 'Collaboration', description: 'Invite your team or accountant securely.', constroot: true, competitor1: true, competitor2: false },
];

export function ComparisonTable() {
    return (
        <section className="py-24 bg-muted/20 dark:bg-background">
            <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                <motion.div
                    initial={{ opacity: 0, y: 20 }}
                    whileInView={{ opacity: 1, y: 0 }}
                    viewport={{ once: true }}
                    className="max-w-3xl mx-auto text-center mb-16"
                >
                    <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
                        Why Choose Constroot | Ledger?
                    </h2>
                    <p className="text-lg text-muted-foreground">
                        See how Constroot | Ledger compares to other accounting solutions
                    </p>
                </motion.div>

                <motion.div
                    initial={{ opacity: 0 }}
                    whileInView={{ opacity: 1 }}
                    viewport={{ once: true }}
                    transition={{ duration: 0.5, delay: 0.2 }}
                >
                    <div className="overflow-x-auto">
                        <table className="min-w-full bg-card dark:bg-background rounded-xl shadow-md border border-muted-foreground/20">
                            <thead className="bg-primary/10 dark:bg-primary/20">
                                <tr>
                                    <th className="px-6 py-3 text-left text-sm font-semibold text-primary">Feature</th>
                                    <th className="px-6 py-3 text-center text-sm font-semibold text-primary">Constroot | Ledger</th>
                                    <th className="px-6 py-3 text-center text-sm font-semibold text-muted-foreground">Competitor A</th>
                                    <th className="px-6 py-3 text-center text-sm font-semibold text-muted-foreground">Competitor B</th>
                                </tr>
                            </thead>
                            <tbody>
                                {features.map((feature) => (
                                    <tr key={feature.name} className="border-t hover:bg-muted/10 transition-colors">
                                        <td className="px-6 py-4 text-sm font-medium text-muted-foreground">
                                            <div className="font-semibold text-foreground">{feature.name}</div>
                                            <div className="text-xs text-muted-foreground">{feature.description}</div>
                                        </td>
                                        <td className="px-6 py-4 text-center">
                                            {feature.constroot ? (
                                                <span className="inline-flex items-center justify-center w-6 h-6 rounded-full bg-primary/10 text-primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </span>
                                            ) : ''}
                                        </td>
                                        <td className="px-6 py-4 text-center">
                                            {feature.competitor1 ? (
                                                <span className="inline-flex items-center justify-center w-6 h-6 rounded-full bg-muted/30 text-muted-foreground">
                                                    <svg xmlns="http://www.w3.org/2000/svg" className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </span>
                                            ) : ''}
                                        </td>
                                        <td className="px-6 py-4 text-center">
                                            {feature.competitor2 ? (
                                                <span className="inline-flex items-center justify-center w-6 h-6 rounded-full bg-muted/30 text-muted-foreground">
                                                    <svg xmlns="http://www.w3.org/2000/svg" className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </span>
                                            ) : ''}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </motion.div>
            </div>
        </section>
    );
}
