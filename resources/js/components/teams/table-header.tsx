import React from 'react';
import { TableHead } from '@/components/ui/table';
import { Button } from '@/components/ui/button';
import { ArrowUpDown, ArrowUp, ArrowDown } from 'lucide-react';
import { SortConfig } from '@/types/teams';

interface SortableTableHeaderProps {
  field: string;
  label: string;
  sortConfig: SortConfig;
  onSort: (field: string) => void;
  className?: string;
}

export function SortableTableHeader({ 
  field, 
  label, 
  sortConfig, 
  onSort, 
  className = "" 
}: SortableTableHeaderProps) {
  const renderSortIcon = () => {
    if (sortConfig.field !== field) {
      return <ArrowUpDown className="h-4 w-4" />;
    }
    return sortConfig.direction === 'asc' ? 
      <ArrowUp className="h-4 w-4" /> : 
      <ArrowDown className="h-4 w-4" />;
  };

  return (
    <TableHead className={className}>
      <Button
        variant="ghost"
        onClick={() => onSort(field)}
        className="h-auto p-0 font-medium"
      >
        {label} {renderSortIcon()}
      </Button>
    </TableHead>
  );
}

interface StaticTableHeaderProps {
  label: string;
  className?: string;
}

export function StaticTableHeader({ label, className = "" }: StaticTableHeaderProps) {
  return (
    <TableHead className={className}>
      {label}
    </TableHead>
  );
} 