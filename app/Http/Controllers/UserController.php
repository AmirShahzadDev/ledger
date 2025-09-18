<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Jobs\SendTeamMemberWelcomeEmail;

class UserController extends Controller
{
    protected User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function showTeams(Request $request): Response
    {
        $contractor = getContractor();
        $user_type = getUserType()[1];

        // Get all team members for the contractor (let TanStack Table handle sorting/filtering)
        $teams = User::where('under_authority', $contractor->id)
            ->where('user_type', $user_type)
            ->get();

        // Transform teams data for frontend
        $transformedTeams = $teams->map(function ($team) {
            return [
                'id' => $team->id,
                'name' => $team->name,
                'email' => $team->email,
                'position' => $team->position,
                'phone' => $team->phone,
                'address' => $team->address,
                'status' => $team->status,
                'created_at' => $team->created_at?->format('Y-m-d H:i:s'),
                'updated_at' => $team->updated_at?->format('Y-m-d H:i:s'),
            ];
        });

        // Get available roles for the form
        $roles = getAvailableRoles();

        return Inertia::render('teams/index', [
            'teams' => $transformedTeams,
            'roles' => $roles,
        ]);
    }

    public function storeTeam(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:255',
            'position' => 'required|string|max:255',
            'phone' => 'required|string|regex:/^\(\d{3}\) \d{3}-\d{4}$/',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
            ],
            'address' => 'required|string|min:5|max:500',
        ], [
            'name.required' => 'Name is required.',
            'name.min' => 'Name must be at least 2 characters.',
            'position.required' => 'Position is required.',
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Please enter a valid phone number in format (123) 456-7890.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'address.required' => 'Address is required.',
            'address.min' => 'Address must be at least 5 characters.',
        ]);

        try {
            DB::beginTransaction();

            $user = new User();
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->under_authority = getContractor()->id;
            $user->phone = $validated['phone'];
            $user->address = $validated['address'];
            $user->position = $validated['position'];
            $user->user_type = getUserType()[1];
            $user->password = Hash::make('12345678');
            $user->status = 1; // Set default status
            $user->save();

            DB::commit();

            // Send welcome email to the new team member
            SendTeamMemberWelcomeEmail::dispatch($user);

            return back()->with('success', 'Team member added successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Team member creation failed: ' . $e->getMessage(), [
                'user_data' => $validated,
                'contractor_id' => getContractor()->id ?? null,
                'stack_trace' => $e->getTraceAsString()
            ]);

            return back()
                ->with('error', 'Failed to add team member. Please try again.')
                ->withInput();
        }
    }

    public function deleteTeam($id)
    {
        try {
            $user = User::findOrFail($id);

            // Check if user is under the current contractor's authority
            $contractor = getContractor();
            if ($user->under_authority !== $contractor->id) {
                return back()->with('error', 'You are not authorized to delete this team member.');
            }

            // Optional: Check if user has any dependencies before deletion
            // You might want to add soft delete instead of hard delete
            $user->delete();

            return back()->with('success', 'Team member deleted successfully.');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return back()->with('error', 'Team member not found.');
        } catch (\Exception $e) {
            Log::error('Team member deletion failed: ' . $e->getMessage(), [
                'team_id' => $id,
                'contractor_id' => getContractor()->id ?? null,
            ]);
            return back()->with('error', 'Failed to delete team member. Please try again.');
        }
    }

    public function updateTeam(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            // Check if user is under the current contractor's authority
            $contractor = getContractor();
            if ($user->under_authority !== $contractor->id) {
                return back()->with('error', 'You are not authorized to update this team member.');
            }

            // Validate the request
            $validated = $request->validate([
                'name' => 'required|string|min:2|max:255',
                'position' => 'required|string|max:255',
                'phone' => 'required|string|regex:/^\(\d{3}\) \d{3}-\d{4}$/',
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($user->id)
                ],
                'address' => 'required|string|min:5|max:500',
            ]);

            DB::beginTransaction();

            $user->update($validated);

            DB::commit();

            return back()->with('success', 'Team member updated successfully.');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return back()->with('error', 'Team member not found.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Team member update failed: ' . $e->getMessage());
            return back()
                ->with('error', 'Failed to update team member. Please try again.')
                ->withInput();
        }
    }

    public function showModernTeams(Request $request): Response
    {
        $contractor = getContractor();
        $user_type = getUserType()[1];

        // Build the query
        $query = User::where('under_authority', $contractor->id)
            ->where('user_type', $user_type);

        // Handle search
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        // Handle sorting
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        
        // Validate sort field to prevent SQL injection
        $allowedSortFields = ['id', 'name', 'email', 'position', 'created_at'];
        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'created_at';
        }

        $query->orderBy($sortField, $sortDirection);

        // Handle pagination
        $perPage = $request->get('per_page', 10);
        $perPage = min(max($perPage, 5), 100); // Limit between 5 and 100

        $teamMembers = $query->paginate($perPage);

        // Transform the data
        $transformedMembers = $teamMembers->getCollection()->map(function ($member) {
            return [
                'id' => $member->id,
                'name' => $member->name,
                'email' => $member->email,
                'role' => $member->position,
                'created_at' => $member->created_at?->format('Y-m-d H:i:s'),
                'status' => $member->status,
            ];
        });

        return Inertia::render('teams/modern', [
            'teamMembers' => $transformedMembers,
            'pagination' => [
                'current_page' => $teamMembers->currentPage(),
                'last_page' => $teamMembers->lastPage(),
                'per_page' => $teamMembers->perPage(),
                'total' => $teamMembers->total(),
                'from' => $teamMembers->firstItem(),
                'to' => $teamMembers->lastItem(),
            ],
            'filters' => [
                'search' => $request->get('search', ''),
                'sort' => $sortField,
                'direction' => $sortDirection,
                'per_page' => $perPage,
            ],
        ]);
    }
}