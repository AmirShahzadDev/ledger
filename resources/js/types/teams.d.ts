export interface Team {
  id: number;
  name: string;
  email: string;
  position?: string;
  phone?: string;
  address?: string;
  status?: number;
  under_authority?: number;
  user_type?: number;
  created_at?: string;
  updated_at?: string;
}

export interface TeamsTableProps {
  teams: Team[];
}

export interface AddTeamDialogProps {
  roles: Array<{ id: string | number; name: string }>;
} 