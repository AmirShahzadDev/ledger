import { useState } from 'react';
import { Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from '@/components/ui/card';
import { Switch } from '@/components/ui/switch';

type BillingPeriod = 'monthly' | 'quarterly' | 'annually';

const plans = {
  monthly: [
    {
      name: 'Starter',
      price: 49,
      description: 'Perfect for small dealerships',
      features: [
        'Basic inventory management',
        'Sales tracking',
        'Customer database',
        'Basic reporting',
        'Email support'
      ]
    },
    {
      name: 'Professional',
      price: 99,
      description: 'For growing dealerships',
      features: [
        'Advanced inventory management',
        'Full accounting features',
        'Sales analytics',
        'Customer CRM',
        'Priority support',
        'Multi-user access'
      ]
    },
    {
      name: 'Enterprise',
      price: 199,
      description: 'For large dealerships',
      features: [
        'Everything in Professional',
        'Multi-location support',
        'Custom reporting',
        'API access',
        'Dedicated account manager',
        'White-label options'
      ]
    }
  ],
  quarterly: [
    {
      name: 'Starter',
      price: 129,
      description: 'Perfect for small dealerships',
      features: [
        'Basic inventory management',
        'Sales tracking',
        'Customer database',
        'Basic reporting',
        'Email support'
      ]
    },
    {
      name: 'Professional',
      price: 269,
      description: 'For growing dealerships',
      features: [
        'Advanced inventory management',
        'Full accounting features',
        'Sales analytics',
        'Customer CRM',
        'Priority support',
        'Multi-user access'
      ]
    },
    {
      name: 'Enterprise',
      price: 529,
      description: 'For large dealerships',
      features: [
        'Everything in Professional',
        'Multi-location support',
        'Custom reporting',
        'API access',
        'Dedicated account manager',
        'White-label options'
      ]
    }
  ],
  annually: [
    {
      name: 'Starter',
      price: 469,
      description: 'Perfect for small dealerships',
      features: [
        'Basic inventory management',
        'Sales tracking',
        'Customer database',
        'Basic reporting',
        'Email support'
      ]
    },
    {
      name: 'Professional',
      price: 969,
      description: 'For growing dealerships',
      features: [
        'Advanced inventory management',
        'Full accounting features',
        'Sales analytics',
        'Customer CRM',
        'Priority support',
        'Multi-user access'
      ]
    },
    {
      name: 'Enterprise',
      price: 1899,
      description: 'For large dealerships',
      features: [
        'Everything in Professional',
        'Multi-location support',
        'Custom reporting',
        'API access',
        'Dedicated account manager',
        'White-label options'
      ]
    }
  ]
};

export function Pricing() {
  const [billingPeriod, setBillingPeriod] = useState<BillingPeriod>('monthly');

  return (
    <section id="pricing" className="py-24 bg-card dark:bg-background">
      <div className="mx-auto max-w-7xl px-6 lg:px-8">
        <div className="mx-auto max-w-4xl text-center">
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl text-primary dark:text-primary">
            Simple, transparent pricing
          </h2>
          <p className="mt-6 text-lg leading-8 text-muted-foreground dark:text-muted-foreground">
            Choose the perfect plan for your dealership. Save more with our quarterly and annual billing options.
          </p>
        </div>

        <div className="mt-8 flex justify-center gap-x-4">
          <Button
            variant={billingPeriod === 'monthly' ? 'default' : 'outline'}
            onClick={() => setBillingPeriod('monthly')}
          >
            Monthly
          </Button>
          <Button
            variant={billingPeriod === 'quarterly' ? 'default' : 'outline'}
            onClick={() => setBillingPeriod('quarterly')}
          >
            Quarterly
          </Button>
          <Button
            variant={billingPeriod === 'annually' ? 'default' : 'outline'}
            onClick={() => setBillingPeriod('annually')}
          >
            Annually
          </Button>
        </div>

        <div className="mx-auto mt-16 grid max-w-lg grid-cols-1 gap-8 lg:max-w-none lg:grid-cols-3">
          {plans[billingPeriod].map((plan) => (
            <Card key={plan.name} className="flex flex-col">
              <CardHeader>
                <CardTitle>{plan.name}</CardTitle>
                <CardDescription>{plan.description}</CardDescription>
              </CardHeader>
              <CardContent className="flex-1">
                <div className="mt-2 flex items-baseline gap-x-2">
                  <span className="text-3xl font-bold tracking-tight">${plan.price}</span>
                  <span className="text-sm font-semibold leading-6 text-muted-foreground">
                    /{billingPeriod.slice(0, -2)}
                  </span>
                </div>
                <ul role="list" className="mt-8 space-y-3">
                  {plan.features.map((feature) => (
                    <li key={feature} className="flex gap-3">
                      <svg
                        className="h-6 w-6 flex-none text-primary"
                        aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        strokeWidth="1.5"
                        stroke="currentColor"
                      >
                        <path
                          strokeLinecap="round"
                          strokeLinejoin="round"
                          d="M4.5 12.75l6 6 9-13.5"
                        />
                      </svg>
                      <span className="text-sm leading-6">{feature}</span>
                    </li>
                  ))}
                </ul>
              </CardContent>
              <CardFooter>
                <Link href={route('register')} className="w-full">
                  <Button className="w-full">Get Started</Button>
                </Link>
              </CardFooter>
            </Card>
          ))}
        </div>
      </div>
    </section>
  );
}
