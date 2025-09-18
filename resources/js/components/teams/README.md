# Modern Team Members Table

A clean, modern, and reusable table component for displaying team members with server-side pagination, searching, and sorting.

## Features

- **Server-side pagination** - Efficient data loading with Laravel pagination
- **Real-time search** - Debounced search across name, email, and role fields
- **Column sorting** - Click column headers to sort (asc/desc toggle)
- **Responsive design** - Built with Tailwind CSS and shadcn/ui
- **Loading states** - Skeleton loading for better UX
- **Modular architecture** - Reusable components for easy extension

## Components

### Core Components

- `ModernTeamMembersTable` - Main table component
- `useTeamMembers` - Custom hook for data management
- `SortableTableHeader` - Reusable sortable header component
- `StaticTableHeader` - Reusable static header component
- `SearchControls` - Search input and per-page selector
- `Pagination` - Navigation controls

### File Structure

```
components/teams/
├── modern-team-members-table.tsx  # Main table component
├── table-header.tsx               # Header components
├── search-controls.tsx            # Search and filter controls
├── pagination.tsx                 # Pagination component
└── README.md                      # This documentation
```

## Usage

```tsx
import { ModernTeamMembersTable } from '@/components/teams/modern-team-members-table';

function TeamsPage() {
  return (
    <div className="p-6">
      <ModernTeamMembersTable />
    </div>
  );
}
```

## API Endpoint

The table fetches data from `/api/teams/members` with the following query parameters:

- `search` - Search term for filtering
- `sort` - Column to sort by (id, name, email, position, created_at)
- `direction` - Sort direction (asc, desc)
- `per_page` - Items per page (5, 10, 25, 50)
- `page` - Current page number

## Response Format

```json
{
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "Developer",
      "created_at": "2024-01-15 10:30:00",
      "status": 1
    }
  ],
  "pagination": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 10,
    "total": 50,
    "from": 1,
    "to": 10
  }
}
```

## Customization

### Adding New Columns

1. Update the `TeamMember` interface in `types/teams.ts`
2. Add the column to the Laravel controller response
3. Add a new `SortableTableHeader` or `StaticTableHeader` to the table
4. Add the corresponding table cell

### Adding Filters

1. Extend the `FilterConfig` interface
2. Add filter controls to `SearchControls` component
3. Update the API endpoint to handle new filter parameters
4. Update the `useTeamMembers` hook

### Styling

The table uses Tailwind CSS classes and shadcn/ui components. Customize by:

- Modifying the component className props
- Updating the shadcn/ui theme
- Adding custom CSS classes

## Performance

- Debounced search (300ms delay)
- Server-side pagination and filtering
- Optimized re-renders with React hooks
- Skeleton loading states

## Browser Support

- Modern browsers with ES6+ support
- React 18+
- TypeScript 4.5+

## Dependencies

- React 18+
- Inertia.js
- Tailwind CSS
- shadcn/ui
- Lucide React (icons)
- TypeScript 