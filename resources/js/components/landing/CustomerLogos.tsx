import { motion } from 'framer-motion';

// Sample customer logos (in real app, these would be actual customer logos)
const customers = [
    { name: 'FinEdge Solutions', logo: (<svg xmlns="http://www.w3.org/2000/svg" className="h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>) },
    { name: 'LedgerPro Inc.', logo: (<svg xmlns="http://www.w3.org/2000/svg" className="h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M16 3v18"/></svg>) },
    { name: 'BluePeak Consulting', logo: (<svg xmlns="http://www.w3.org/2000/svg" className="h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><polygon points="12 2 2 22 22 22 12 2"/></svg>) },
    { name: 'Acme Corp', logo: (<svg xmlns="http://www.w3.org/2000/svg" className="h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 3v4"/><path d="M8 3v4"/></svg>) },
    { name: 'Johnson & Associates', logo: (<svg xmlns="http://www.w3.org/2000/svg" className="h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>) },
    { name: 'PrimeBooks', logo: (<svg xmlns="http://www.w3.org/2000/svg" className="h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/></svg>) },
];

export function CustomerLogos() {
    return (
        <section className="py-16 bg-muted dark:bg-background">
            <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                <motion.div
                    initial={{ opacity: 0, y: 20 }}
                    whileInView={{ opacity: 1, y: 0 }}
                    viewport={{ once: true }}
                    className="text-center mb-12"
                >
                    <h2 className="text-lg font-semibold text-muted-foreground">
                        Trusted by Businesses and Accountants
                    </h2>
                </motion.div>

                <motion.div
                    initial={{ opacity: 0 }}
                    whileInView={{ opacity: 1 }}
                    viewport={{ once: true }}
                    transition={{ duration: 0.5, delay: 0.2 }}
                    className="grid grid-cols-2 gap-8 md:grid-cols-3 lg:grid-cols-6"
                >
                    {customers.map((customer, index) => (
                        <motion.div
                            key={customer.name}
                            initial={{ opacity: 0, y: 20 }}
                            whileInView={{ opacity: 1, y: 0 }}
                            viewport={{ once: true }}
                            transition={{ delay: index * 0.1 }}
                            className="flex items-center justify-center"
                        >
                            <div className="text-muted-foreground/60 hover:text-primary transition-colors duration-200">
                                {customer.logo}
                                <div className="mt-2 text-xs font-medium">{customer.name}</div>
                            </div>
                        </motion.div>
                    ))}
                </motion.div>

                <motion.div
                    initial={{ opacity: 0, y: 20 }}
                    whileInView={{ opacity: 1, y: 0 }}
                    viewport={{ once: true }}
                    transition={{ delay: 0.8 }}
                    className="text-center mt-12"
                >
                    <p className="text-sm text-muted-foreground">
                        Join hundreds of businesses and professionals already using Constroot | Ledger
                    </p>
                </motion.div>
            </div>
        </section>
    );
}
