<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use DB;
use CH;
use PhpParser\Node\Stmt\Return_;

class ProjectUser extends Model
{
    use HasFactory;

    protected $fillable = ['project_id', 'user_id', 'user_type', 'edit_power'];
    private $project;
    private $user;
    public function __construct()
    {
        $this->project = new Project();
        $this->user = new User();
    }


    public function linkUserToProjectUser(int $projectId, array $users): array
    {
        $linkedUsers = [];
        $skippedUsers = [];

        foreach ($users as $user) {
            // Fetch user details from the users table
            $userDetails = User::find($user['id']); // Find user by ID

            if ($userDetails) {
                // Check if the user already exists in the project
                $checkUser = self::where('project_id', $projectId)
                    ->where('user_id', $user['id'])
                    ->first();

                if (!$checkUser) {
                    // Create a new project-user relationship
                    self::create([
                        'project_id' => $projectId,
                        'user_id' => $user['id'],
                        'user_type' => $userDetails->position, // Use position from the User model
                    ]);

                    $linkedUsers[] = $user['id']; // Track successfully linked users
                } else {
                    $skippedUsers[] = $user['id']; // Track skipped users
                }
            } else {
                // If the user doesn't exist in the users table, skip them
                $skippedUsers[] = $user['id'];
            }
        }

        return [
            'linked' => $linkedUsers,
            'skipped' => $skippedUsers,
        ];
    }


    public function linkUserToProjectUserUpdate(int $projectId, array $userIds): array
    {
        $linkedUsers = [];
        $skippedUsers = [];
    
        try {
            // Begin transaction
            \DB::beginTransaction();
    
            // Directly delete all existing project-user relationships instead of soft deleting
            self::where('project_id', $projectId)->delete();
    
            // Then process new relationships
            foreach ($userIds as $user) {
                // Fetch user details from the users table
                $userDetails = User::find($user['id']);
    
                if ($userDetails) {
                    // Create new project-user relationship
                    self::create([
                        'project_id' => $projectId,
                        'user_id' => $user['id'],
                        'user_type' => $userDetails->position,
                    ]);

                    $project = Project::find($projectId);

                    if ($userDetails->position == 'Supervisor') {
                        $project->update(['supervisor_id' => $user['id']]);
                    }
                    else if ($project->user_type == 'Project Manager') {
                        $project->update(['pm_id' => $user['id']]);
                    }
    
    
                    $linkedUsers[] = $user['id'];
                } else {
                    $skippedUsers[] = $user['id'];
                }
            }
    
            // If everything is successful, commit the transaction
            \DB::commit();
    
        } catch (\Exception $e) {
            // If there's an error, rollback the transaction
            \DB::rollback();
            
            throw new \Exception("Failed to update project users: " . $e->getMessage());
        }
    
        return [
            'linked' => $linkedUsers,
            'skipped' => $skippedUsers,
        ];
    }


    public function getAssignedProjectUserByProjectId($project_id)
    {
        return ProjectUser::where('project_id', $project_id)->orderBy('id', 'Desc')->get();
    }


    public function deleteAssignedProjectToUser($object)
    {
        return DB::transaction(function () use ($object) {

            $project_user = $this->getProjectUserById($object['project_user_id']);

            if (isset($project_user->id)) {

                $project = $this->project->getProjectById($project_user->project_id);

                if ($project_user->user_type == 'Supervisor') {
                    $project->update(['supervisor_id' => null]);
                }
                else if ($project_user->user_type == 'Project Manager') {
                    $project->update(['pm_id' => null]);
                }

                $project_user->delete();
            }

            return with($project_user);
        });
    }
    public function getProjectUserById($id)
    {

        return ProjectUser::where('id', $id)->first();
    }

    public function assignedEditPower($object)
    {
        return DB::transaction(function () use ($object) {


            $project_user = $this->getProjectUserById($object['project_user_id']);

            if (isset($project_user->id)) {

                $project_user->edit_power = $object['edit_power'];

                $project_user->save();
            }
            return with($project_user);
        });
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }
}
