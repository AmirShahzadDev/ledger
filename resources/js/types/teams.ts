export interface Team {
  id: number | string;
  name: string;
  email: string;
  position?: string;
  phone?: string;
  address?: string;
  status?: string | number;
  created_at?: string;
  updated_at?: string;
  [key: string]: unknown;
}

export interface PaginationData {
  current_page: number;
  per_page: number;
  total: number;
  last_page: number;
  from: number;
  to: number;
}

export interface FiltersData {
  search: string;
  sort_by: string;
  sort_direction: 'asc' | 'desc';
}

export interface TeamsTableProps {
  teams?: Team[];
  pagination?: PaginationData;
  filters?: Partial<FiltersData>;
}

export interface AddTeamDialogProps {
  roles: Array<{ id: string | number; name: string }>;
}

export interface EditTeamDialogProps {
  team: Team;
  roles: Array<{ id: string | number; name: string }>;
  isOpen: boolean;
  onClose: () => void;
}

export interface TeamFormData {
  name: string;
  position: string;
  phone: string;
  email: string;
  address: string;
}

export interface DeleteTeamDialogProps {
  teamId: number | string;
  teamName: string;
  isOpen: boolean;
  onClose: () => void;
  onConfirm: () => void;
}

export interface TeamMember {
  id: number;
  name: string;
  email: string;
  role: string;
  created_at: string;
  status: number;
}

export interface PaginationInfo {
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
  from: number;
  to: number;
}

export interface TeamMembersResponse {
  data: TeamMember[];
  pagination: PaginationInfo;
  links: string;
}

export interface TeamMembersTableProps {
  initialData?: TeamMembersResponse;
}

export interface SortConfig {
  field: string;
  direction: 'asc' | 'desc';
}

export interface FilterConfig {
  search?: string;
  perPage?: number;
  sort?: string;
  direction?: 'asc' | 'desc';
}