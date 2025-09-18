import { useState, useEffect, useCallback } from 'react';
import { router } from '@inertiajs/react';
import { TeamMembersResponse, SortConfig, FilterConfig } from '@/types/teams';

interface UseTeamMembersOptions {
  initialData?: TeamMembersResponse;
  initialFilters?: FilterConfig;
}

interface UseTeamMembersReturn {
  data: TeamMembersResponse | null;
  loading: boolean;
  search: string;
  sortConfig: SortConfig;
  filterConfig: FilterConfig;
  handleSearch: (value: string) => void;
  handleSort: (field: string) => void;
  handlePerPageChange: (value: string) => void;
  handlePageChange: (page: number) => void;
  refreshData: () => void;
}

export function useTeamMembers({ 
  initialData, 
  initialFilters 
}: UseTeamMembersOptions = {}): UseTeamMembersReturn {
  const [data, setData] = useState<TeamMembersResponse | null>(initialData || null);
  const [loading, setLoading] = useState(false);
  const [search, setSearch] = useState(initialFilters?.search || '');
  const [sortConfig, setSortConfig] = useState<SortConfig>({
    field: initialFilters?.sort || 'created_at',
    direction: (initialFilters?.direction as 'asc' | 'desc') || 'desc'
  });
  const [filterConfig, setFilterConfig] = useState<FilterConfig>({
    search: initialFilters?.search || '',
    perPage: initialFilters?.perPage || 10
  });

  // Navigate with Inertia.js
  const navigateWithFilters = useCallback((params: {
    search?: string;
    sort?: string;
    direction?: string;
    per_page?: number;
    page?: number;
  } = {}) => {
    setLoading(true);
    
    const queryParams = new URLSearchParams();
    
    if (params.search !== undefined) queryParams.append('search', params.search);
    if (params.sort !== undefined) queryParams.append('sort', params.sort);
    if (params.direction !== undefined) queryParams.append('direction', params.direction);
    if (params.per_page !== undefined) queryParams.append('per_page', params.per_page.toString());
    if (params.page !== undefined) queryParams.append('page', params.page.toString());

    router.get(`/teams/modern?${queryParams.toString()}`, {}, {
      preserveState: true,
      preserveScroll: true,
      only: ['teamMembers', 'pagination', 'filters'],
      onFinish: () => setLoading(false),
    });
  }, []);

  // Handle search with debouncing
  const handleSearch = useCallback((value: string) => {
    setSearch(value);
    setFilterConfig(prev => ({ ...prev, search: value }));
    
    // Debounce search
    const timeoutId = setTimeout(() => {
      navigateWithFilters({
        search: value,
        sort: sortConfig.field,
        direction: sortConfig.direction,
        per_page: filterConfig.perPage,
        page: 1
      });
    }, 300);

    return () => clearTimeout(timeoutId);
  }, [navigateWithFilters, sortConfig, filterConfig.perPage]);

  // Handle sort
  const handleSort = useCallback((field: string) => {
    const newDirection: 'asc' | 'desc' = sortConfig.field === field && sortConfig.direction === 'asc' ? 'desc' : 'asc';
    const newSortConfig: SortConfig = { field, direction: newDirection };
    
    setSortConfig(newSortConfig);
    navigateWithFilters({
      search: filterConfig.search,
      sort: field,
      direction: newDirection,
      per_page: filterConfig.perPage,
      page: 1
    });
  }, [navigateWithFilters, filterConfig]);

  // Handle per page change
  const handlePerPageChange = useCallback((value: string) => {
    const perPage = parseInt(value);
    setFilterConfig(prev => ({ ...prev, perPage }));
    navigateWithFilters({
      search: filterConfig.search,
      sort: sortConfig.field,
      direction: sortConfig.direction,
      per_page: perPage,
      page: 1
    });
  }, [navigateWithFilters, filterConfig.search, sortConfig]);

  // Handle pagination
  const handlePageChange = useCallback((page: number) => {
    navigateWithFilters({
      search: filterConfig.search,
      sort: sortConfig.field,
      direction: sortConfig.direction,
      per_page: filterConfig.perPage,
      page
    });
  }, [navigateWithFilters, filterConfig, sortConfig]);

  // Refresh data with current filters
  const refreshData = useCallback(() => {
    navigateWithFilters({
      search: filterConfig.search,
      sort: sortConfig.field,
      direction: sortConfig.direction,
      per_page: filterConfig.perPage,
      page: 1
    });
  }, [navigateWithFilters, filterConfig, sortConfig]);

  return {
    data,
    loading,
    search,
    sortConfig,
    filterConfig,
    handleSearch,
    handleSort,
    handlePerPageChange,
    handlePageChange,
    refreshData,
  };
} 