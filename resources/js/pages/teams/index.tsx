import { Head, usePage } from '@inertiajs/react';
import { type BreadcrumbItem } from '@/types';
import AppLayout from '@/layouts/app-layout';
import { TeamsTable } from '@/components/teams/teams-table';
import { AddTeamDialog } from '@/components/teams/add-team-dialog';
import { useEffect } from 'react';
import { toast } from 'sonner';
import { Team } from '@/types/teams';

const breadcrumbs: BreadcrumbItem[] = [
  {
    title: 'Teams',
    href: '/teams',
  },
];

export default function TeamsPage() {
  const page = usePage();
  const { teams = [], roles = [] } = page.props as unknown as {
    teams: Team[];
    roles: Array<{ id: string | number; name: string }>;
  };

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
      <Head title="Teams - Constroot | Ledger" />

      <div className="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
        {/* Header Section */}
        <div className="flex items-center justify-between">
          <div className="space-y-1">
            <h1 className="text-3xl font-bold tracking-tight text-foreground">Teams</h1>
            <p className="text-muted-foreground">Manage your team members and their roles.</p>
          </div>
          <AddTeamDialog roles={roles} />
        </div>

        {/* Table Section */}
        <div className="border-sidebar-border/70 dark:border-sidebar-border relative flex-1 overflow-hidden rounded-xl border bg-card">
          <div className="p-6">
            <TeamsTable
              teams={teams}
              roles={roles}
            />
          </div>
        </div>
      </div>
    </AppLayout>
  );
}
