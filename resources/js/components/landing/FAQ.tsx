import {
    Accordion,
    AccordionContent,
    AccordionItem,
    AccordionTrigger,
} from "@/components/ui/accordion";
import { Button } from "@/components/ui/button";
import { Link } from "@inertiajs/react";

const faqs = [
    {
        question: "What is Constroot | Ledger?",
        answer: "Constroot | Ledger is a modern SaaS platform for professional accounting, bookkeeping, and financial management. It helps businesses automate bookkeeping, generate real-time reports, and stay compliant with ease."
    },
    {
        question: "Is my financial data secure?",
        answer: "Absolutely. We use bank-level encryption, regular security audits, and follow industry best practices to keep your data safe."
    },
    {
        question: "Can I import my existing data?",
        answer: "Yes, Constroot | Ledger supports importing data from most major accounting systems. Our team can help you migrate your data seamlessly."
    },
    {
        question: "Do you offer a free trial?",
        answer: "Yes! We offer a 14-day free trial with full access to all features. No credit card required to start your trial."
    },
    {
        question: "What integrations are available?",
        answer: "Constroot | Ledger integrates with popular banks, payment processors, and business tools. We also offer custom integrations for enterprise customers."
    },
    {
        question: "What kind of support do you offer?",
        answer: "We provide email support for all plans, with priority support and dedicated account managers for higher-tier plans. Our support team is available during business hours."
    },
    {
        question: "Can I invite my accountant or team?",
        answer: "Yes, you can securely invite your accountant or team members to collaborate with granular permissions."
    },
    {
        question: "How do I get started?",
        answer: "Simply sign up for a free trial and follow the onboarding steps. Our support team is here to help if you need assistance."
    }
];

export function FAQ() {
    return (
        <section className="py-24 bg-muted/30 dark:bg-background">
            <div className="mx-auto max-w-7xl px-6 lg:px-8">
                <div className="mx-auto max-w-4xl text-center">
                    <h2 className="text-3xl font-bold tracking-tight sm:text-4xl text-primary dark:text-primary">
                        Frequently Asked Questions
                    </h2>
                    <p className="mt-6 text-lg leading-8 text-muted-foreground dark:text-muted-foreground">
                        Have questions? We're here to help. If you can't find the answer you're
                        looking for, feel free to contact our support team.
                    </p>
                </div>

                <div className="mx-auto mt-16 max-w-3xl">
                    <Accordion type="single" collapsible className="w-full">
                        {faqs.map((faq, index) => (
                            <AccordionItem key={index} value={`item-${index}`}>
                                <AccordionTrigger className="text-left">
                                    {faq.question}
                                </AccordionTrigger>
                                <AccordionContent className="text-muted-foreground">
                                    {faq.answer}
                                </AccordionContent>
                            </AccordionItem>
                        ))}
                    </Accordion>
                </div>

                <div className="mt-16 text-center">
                    <h3 className="text-lg font-semibold mb-4">
                        Still have questions?
                    </h3>
                    <Link href={route('contact')}>
                        <Button size="lg" variant="outline">
                            Contact Support
                        </Button>
                    </Link>
                </div>
            </div>
        </section>
    );
}
