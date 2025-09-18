import { Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

export function Hero() {
  return (
    <div className="relative isolate px-6 pt-14 lg:px-8 bg-background dark:bg-background">
      <div className="mx-auto max-w-6xl py-32 sm:py-48 lg:py-56">
        <div className="text-center">
          <h1 className="text-4xl font-bold tracking-tight sm:text-6xl text-primary dark:text-primary">
            Constroot | Ledger: Modern Financial Management
          </h1>
          <p className="mt-6 text-lg leading-8 text-muted-foreground dark:text-muted-foreground">
            The complete SaaS solution for professional accounting, bookkeeping, and financial reporting. Streamline your business finances, ensure compliance, and gain real-time insights with Constroot | Ledger.
          </p>
          <div className="mt-10 flex items-center justify-center gap-x-6">
            <Link href={route('register')}>
              <Button size="lg" className="rounded-md px-6">
                Start Free Trial
              </Button>
            </Link>
            <Link href={route('pricing')} className="text-sm font-semibold leading-6">
              <Button variant="ghost" size="lg">
                View Pricing <span aria-hidden="true">→</span>
              </Button>
            </Link>
          </div>
        </div>
      </div>
    </div>
  );
}
