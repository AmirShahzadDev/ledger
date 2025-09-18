export function Integrations() {
  const integrations = [
    {
      name: 'QuickBooks',
      logo: (
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 35 35" className="h-8 w-auto">
          <circle cx="17.5" cy="17.5" r="17.5" fill="currentColor" />
          <text x="50%" y="55%" textAnchor="middle" fill="#fff" fontSize="14" fontFamily="sans-serif" dy=".3em">QB</text>
        </svg>
      ),
    },
    {
      name: 'Stripe',
      logo: (
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 35 35" className="h-8 w-auto">
          <circle cx="17.5" cy="17.5" r="17.5" fill="currentColor" />
          <text x="50%" y="55%" textAnchor="middle" fill="#fff" fontSize="14" fontFamily="sans-serif" dy=".3em">S</text>
        </svg>
      ),
    },
    {
      name: 'Salesforce',
      logo: (
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 35 35" className="h-8 w-auto">
          <circle cx="17.5" cy="17.5" r="17.5" fill="currentColor" />
          <text x="50%" y="55%" textAnchor="middle" fill="#fff" fontSize="14" fontFamily="sans-serif" dy=".3em">SF</text>
        </svg>
      ),
    },
    {
      name: 'Xero',
      logo: (
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 35 35" className="h-8 w-auto">
          <circle cx="17.5" cy="17.5" r="17.5" fill="currentColor" />
          <text x="50%" y="55%" textAnchor="middle" fill="#fff" fontSize="14" fontFamily="sans-serif" dy=".3em">X</text>
        </svg>
      ),
    },
    {
      name: 'Plaid',
      logo: (
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 35 35" className="h-8 w-auto">
          <circle cx="17.5" cy="17.5" r="17.5" fill="currentColor" />
          <text x="50%" y="55%" textAnchor="middle" fill="#fff" fontSize="14" fontFamily="sans-serif" dy=".3em">P</text>
        </svg>
      ),
    },
    {
      name: 'Bank Feeds',
      logo: (
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 35 35" className="h-8 w-auto">
          <circle cx="17.5" cy="17.5" r="17.5" fill="currentColor" />
          <text x="50%" y="55%" textAnchor="middle" fill="#fff" fontSize="14" fontFamily="sans-serif" dy=".3em">BF</text>
        </svg>
      ),
    },
  ];

  return (
    <section className="py-24 bg-muted/30 dark:bg-background">
      <div className="mx-auto max-w-7xl px-6 lg:px-8">
        <div className="mx-auto max-w-2xl text-center">
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl text-primary dark:text-primary">
            Seamless Integrations
          </h2>
          <p className="mt-6 text-lg leading-8 text-muted-foreground dark:text-muted-foreground">
            Constroot | Ledger connects with your favorite banks, payment processors, and business tools to streamline your financial workflow.
          </p>
        </div>

        <div className="mx-auto mt-16 grid grid-cols-2 gap-8 sm:grid-cols-3 lg:grid-cols-6">
          {integrations.map((integration) => (
            <div
              key={integration.name}
              className="flex flex-col items-center justify-center p-8 hover:bg-muted/50 rounded-lg transition-colors duration-300"
            >
              <div className="text-muted-foreground hover:text-primary transition-colors duration-300">
                {integration.logo}
              </div>
              <div className="mt-3 text-sm font-medium">{integration.name}</div>
            </div>
          ))}
        </div>

        <div className="mt-16 flex justify-center">
          <p className="text-center text-muted-foreground">
            And many more integrations available to help you automate and grow your business.
          </p>
        </div>
      </div>
    </section>
  );
}
