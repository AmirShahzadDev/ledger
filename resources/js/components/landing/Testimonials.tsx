import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { useState, useEffect } from "react";
import { motion, AnimatePresence } from "framer-motion";

// Fallback image in case profile image fails to load
const fallbackImage = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='8' r='5'/%3E%3Cpath d='M20 21a8 8 0 0 0-16 0'/%3E%3C/svg%3E";

const testimonials = [
    {
        quote: "Constroot | Ledger has streamlined our accounting processes and saved us countless hours each month. The automation and real-time reporting are game changers.",
        author: "Sarah Johnson",
        role: "CPA",
        company: "Johnson & Associates Accounting",
        image: "/testimonials/sarah.jpg",
        rating: 5
    },
    {
        quote: "The integration with our bank accounts and the ability to collaborate with my team securely makes Constroot | Ledger the best choice for our growing business.",
        author: "Michael Chen",
        role: "Finance Manager",
        company: "BluePeak Consulting",
        image: "/testimonials/michael.jpg",
        rating: 5
    },
    {
        quote: "Excellent support and a clean, intuitive interface. We switched from a legacy system and couldn't be happier with the results.",
        author: "David Smith",
        role: "Controller",
        company: "Acme Corp",
        image: "/testimonials/david.jpg",
        rating: 5
    },
];

export function Testimonials() {
    const [selectedTestimonial, setSelectedTestimonial] = useState<number | null>(null);
    const [isLoading, setIsLoading] = useState(true);

    // Simulate loading state
    useEffect(() => {
        const timer = setTimeout(() => setIsLoading(false), 1000);
        return () => clearTimeout(timer);
    }, []);

    const handleImageError = (e: React.SyntheticEvent<HTMLImageElement, Event>) => {
        e.currentTarget.src = fallbackImage;
    };
    return (
        <section className="py-24 bg-gradient-to-b from-muted/50 to-background dark:from-background dark:to-background relative overflow-hidden">
            {/* Background decoration */}
            <div className="absolute inset-0 bg-grid-primary/5 [mask-image:radial-gradient(white,transparent_70%)] pointer-events-none" />
            
            <div className="mx-auto max-w-7xl px-6 lg:px-8 relative">
                <div className="mx-auto max-w-4xl text-center mb-16">
                    <motion.div
                        initial={{ opacity: 0, y: 20 }}
                        whileInView={{ opacity: 1, y: 0 }}
                        viewport={{ once: true }}
                        transition={{ duration: 0.5 }}
                    >
                        <h2 className="text-3xl font-bold tracking-tight sm:text-4xl bg-gradient-to-r from-primary to-primary-foreground bg-clip-text text-transparent">
                            Trusted by Accountants and Businesses
                        </h2>
                        <p className="mt-6 text-lg leading-8 text-muted-foreground">
                            See how Constroot | Ledger is transforming accounting and finance teams worldwide. Join hundreds of satisfied customers who have elevated their business with our platform.
                        </p>
                    </motion.div>
                </div>

                <div className="mx-auto grid max-w-lg grid-cols-1 gap-8 lg:max-w-none lg:grid-cols-3">
                    <AnimatePresence>
                        {testimonials.map((testimonial, index) => (
                            <motion.div
                                key={index}
                                initial={{ opacity: 0, y: 20 }}
                                whileInView={{ opacity: 1, y: 0 }}
                                viewport={{ once: true }}
                                transition={{ duration: 0.5, delay: index * 0.1 }}
                            >
                                <Card
                                    className={`group relative flex flex-col justify-between overflow-hidden transition-all duration-300 hover:shadow-lg hover:-translate-y-1 ${selectedTestimonial === index ? 'ring-2 ring-primary' : ''}`}
                                    onClick={() => setSelectedTestimonial(selectedTestimonial === index ? null : index)}
                                    role="button"
                                    tabIndex={0}
                                >
                                    <div className="flex flex-col items-center gap-4 p-6">
                                        <img
                                            src={testimonial.image}
                                            alt={testimonial.author}
                                            className="h-16 w-16 rounded-full object-cover border border-muted-foreground"
                                            onError={handleImageError}
                                        />
                                        <blockquote className="mt-4 text-base text-muted-foreground">“{testimonial.quote}”</blockquote>
                                        <div className="mt-4 text-sm font-semibold text-primary">{testimonial.author}</div>
                                        <div className="text-xs text-muted-foreground">{testimonial.role}, {testimonial.company}</div>
                                    </div>
                                </Card>
                            </motion.div>
                        ))}
                    </AnimatePresence>
                </div>
            </div>
        </section>
    );
}
