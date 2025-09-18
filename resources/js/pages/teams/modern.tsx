import { Head, usePage } from '@inertiajs/react';
import { type BreadcrumbItem } from '@/types';
import AppLayout from '@/layouts/app-layout';
import { ModernTeamMembersTable } from '@/components/teams/modern-team-members-table';
import { useEffect } from 'react';
import { toast } from 'sonner';
import { TeamMembersResponse, FilterConfig } from '@/types/teams';

const breadcrumbs: BreadcrumbItem[] = [
  {
    title: 'Teams',
    href: '/teams',
  },
  {
    title: 'Modern View',
    href: '/teams/modern',
  },
];

export default function ModernTeamsPage() {
  const page = usePage();
  const { teamMembers = [], pagination, filters = {} } = page.props as unknown as {
    teamMembers: any[];
    pagination: any;
    filters: FilterConfig;
  };

  // Transform data to match expected format
  const initialData: TeamMembersResponse | undefined = teamMembers.length > 0 ? {
    data: teamMembers,
    pagination,
    links: '' // Not needed for Inertia.js
  } : undefined;

  // Handle flash messages from backend
  useEffect(() => {
    const flash = page.props.flash as { success?: string; error?: string };

    if (flash?.success) {
      toast.success(flash.success);
    }

    if (flash?.error) {
      toast.error(flash.error);
    }
  }, [page.props.flash]);

  return (
    <AppLayout breadcrumbs={breadcrumbs}>
      <Head title="Modern Teams - Constroot | Ledger" />

      <div className="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
        {/* Header Section */}
        <div className="flex items-center justify-between">
          <div className="space-y-1">
            <h1 className="text-3xl font-bold tracking-tight text-foreground">Team Members</h1>
            <p className="text-muted-foreground">
              Modern view with server-side pagination, searching, and sorting.
            </p>
          </div>
        </div>

        {/* Modern Table Section */}
        <div className="border-sidebar-border/70 dark:border-sidebar-border relative flex-1 overflow-hidden rounded-xl border bg-card">
          <div className="p-6">
            <ModernTeamMembersTable 
              initialData={initialData}
              initialFilters={filters}
            />
          </div>
        </div>
      </div>
    </AppLayout>
  );
} 