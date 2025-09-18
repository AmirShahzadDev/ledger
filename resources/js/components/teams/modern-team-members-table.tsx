import React from 'react';
import { 
  Table, 
  TableBody, 
  TableCell, 
  TableHead, 
  TableHeader, 
  TableRow 
} from '@/components/ui/table';
import { Badge } from '@/components/ui/badge';
import { Skeleton } from '@/components/ui/skeleton';
import { TeamMember, TeamMembersResponse, FilterConfig } from '@/types/teams';
import { useTeamMembers } from '@/hooks/use-team-members';
import { SortableTableHeader, StaticTableHeader } from './table-header';
import { SearchControls } from './search-controls';
import { Pagination } from './pagination';

interface ModernTeamMembersTableProps {
  initialData?: TeamMembersResponse;
  initialFilters?: FilterConfig;
}

export function ModernTeamMembersTable({ initialData, initialFilters }: ModernTeamMembersTableProps) {
  const {
    data,
    loading,
    search,
    sortConfig,
    filterConfig,
    handleSearch,
    handleSort,
    handlePerPageChange,
    handlePageChange,
  } = useTeamMembers({ initialData, initialFilters });

  // Format date
  const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'short',
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });
  };

  // Render status badge
  const renderStatusBadge = (status: number) => {
    return status === 1 ? (
      <Badge variant="default" className="bg-green-100 text-green-800 hover:bg-green-100">
        Active
      </Badge>
    ) : (
      <Badge variant="secondary" className="bg-gray-100 text-gray-800 hover:bg-gray-100">
        Inactive
      </Badge>
    );
  };

  if (!data && loading) {
    return (
      <div className="space-y-4">
        <div className="flex items-center space-x-2">
          <Skeleton className="h-10 w-[300px]" />
          <Skeleton className="h-10 w-[100px]" />
        </div>
        <div className="rounded-md border">
          <Table>
            <TableHeader>
              <TableRow>
                {Array.from({ length: 5 }).map((_, i) => (
                  <TableHead key={i}>
                    <Skeleton className="h-4 w-[100px]" />
                  </TableHead>
                ))}
              </TableRow>
            </TableHeader>
            <TableBody>
              {Array.from({ length: 5 }).map((_, i) => (
                <TableRow key={i}>
                  {Array.from({ length: 5 }).map((_, j) => (
                    <TableCell key={j}>
                      <Skeleton className="h-4 w-[80px]" />
                    </TableCell>
                  ))}
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </div>
      </div>
    );
  }

  return (
    <div className="space-y-4">
      {/* Search and Controls */}
              <SearchControls
          search={search}
          onSearchChange={handleSearch}
          perPage={filterConfig.perPage || 10}
          onPerPageChange={handlePerPageChange}
          pagination={data?.pagination}
        />

      {/* Table */}
      <div className="rounded-md border">
        <Table>
          <TableHeader>
            <TableRow>
              <SortableTableHeader
                field="id"
                label="ID"
                sortConfig={sortConfig}
                onSort={handleSort}
              />
              <SortableTableHeader
                field="name"
                label="Name"
                sortConfig={sortConfig}
                onSort={handleSort}
              />
              <SortableTableHeader
                field="email"
                label="Email"
                sortConfig={sortConfig}
                onSort={handleSort}
              />
              <SortableTableHeader
                field="position"
                label="Role"
                sortConfig={sortConfig}
                onSort={handleSort}
              />
              <SortableTableHeader
                field="created_at"
                label="Created At"
                sortConfig={sortConfig}
                onSort={handleSort}
              />
              <StaticTableHeader label="Status" className="text-right" />
            </TableRow>
          </TableHeader>
          <TableBody>
            {loading ? (
              Array.from({ length: filterConfig.perPage || 10 }).map((_, i) => (
                <TableRow key={i}>
                  {Array.from({ length: 6 }).map((_, j) => (
                    <TableCell key={j}>
                      <Skeleton className="h-4 w-[60px]" />
                    </TableCell>
                  ))}
                </TableRow>
              ))
            ) : data?.data.length === 0 ? (
              <TableRow>
                <TableCell colSpan={6} className="text-center py-8 text-muted-foreground">
                  No team members found
                </TableCell>
              </TableRow>
            ) : (
              data?.data.map((member) => (
                <TableRow key={member.id}>
                  <TableCell className="font-medium">{member.id}</TableCell>
                  <TableCell>{member.name}</TableCell>
                  <TableCell>{member.email}</TableCell>
                  <TableCell>{member.role}</TableCell>
                  <TableCell>{formatDate(member.created_at)}</TableCell>
                  <TableCell className="text-right">
                    {renderStatusBadge(member.status)}
                  </TableCell>
                </TableRow>
              ))
            )}
          </TableBody>
        </Table>
      </div>

      {/* Pagination */}
      {data && <Pagination pagination={data.pagination} onPageChange={handlePageChange} />}
    </div>
  );
} 