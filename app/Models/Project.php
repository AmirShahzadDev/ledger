<?php

namespace App\Models;

use CH;
use DB;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Auth;
use App\Models\Agency;
use App\Models\SystemFile;
use App\Models\ProjectLlwNo;
use App\Models\ProjectNumber;
use App\Models\ProjectDesignNo;
use App\Models\InviteSubcontractor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $generic_table;

    protected $system_file;

    protected $invite_subcontractor;

    public function __construct()
    {
        $this->setGenericTable(CH::filesGenericTables()[12]);

        $this->system_file = new SystemFile;

        $this->invite_subcontractor = new InviteSubcontractor;
    }

    public function setGenericTable($generic_table)
    {

        $this->generic_table = $generic_table;
    }
    public function getGenericTable()
    {

        return $this->generic_table;
    }

    public function getProjects()
    {
        // return Project::where('company_id', CH::getCompanyId())->where('contract_type', '!=', 'Claim')->get();
        return Project::where('company_id', CH::getContractor()->company_id)->get();
    }

    // public function getProjectsForYajra()
    // {
    //     return Project::where('company_id', CH::getContractor()->company_id)->get();
    // }

    public function getProjectsForYajra()
    {
        return Project::with('agency') // Eager load the agency relationship
            ->where('company_id', CH::getContractor()->company_id);
    }

    public function getProjectsWithSpecificColumns()
    {
        return Project::where('company_id', CH::getContractor()->company_id)
            ->select('id', 'name')  // Select only 'id' and 'name'
            ->orderBy('id', 'desc')  // Order by 'id' in descending order
            ->get();
    }


    public function getProjectById($projectId)
    {
        return Project::with(['projectLlwNos', 'projectDesignNos'])->where('id', $projectId)->first();
    }

    public function getProjectByIdForDashboard($projectId)
    {
        $companyId = CH::getCompanyId();

        // Fetch the project with counts for related models
        return Project::withCount(['rfis', 'submittals', 'progressPhotos', 'dailyReports'])
            ->where('id', $projectId)
            ->where('company_id', $companyId)
            ->first(); // Use first() instead of get() to return a single project
    }

    public function getProjectsForDashboard()
    {
        $companyId = CH::getCompanyId();

        return Project::withCount(['rfis', 'submittals', 'progressPhotos', 'dailyReports'])
            ->where('company_id', $companyId)
            ->get();
    }

    public function getProjectsByCompanyIdAndUserId($company_id, $user_id)
    {
        // ->where('created_by', $user_id)
        return Project::where('company_id', $company_id)->get();
    }

    public function getProjectsByCompanyId($company_id)
    {
        return Project::where('company_id', $company_id)->get();
    }

    public function updateProjectWageSchedules($object)
    {

        return DB::transaction(function () use ($object) {

            $project = $this->getById($object['project_id']);

            if (isset($project->id)) {

                $project->wage_schedule_id = $object['wage_schedule_id'];

                $project->update();
            }
            return with($project);
        });
    }
    public function getById($project_id)
    {
        return Project::where('id', $project_id)->first();
    }


    public function getByProjectIdAndCompanyId($project_id, $company_id)
    {
        return Project::where('id', $project_id)->where('company_id', $company_id)->first();
    }

    public function addProject($object)
    {
        return DB::transaction(function () use ($object) {


            $project = new Project;
            $project->company_id = $object['company_id'];
            $project->created_by = Auth::check() ? Auth::user()->id : null;
            $project->name = $object['name'];
            $project->address = $object['address'];
            $project->project_date = $object['created_at'];
            $project->description = $object['description'];
            $project->contract_no = $object['contract_no'];

            $project->contract_type = $object['contract_type'] ?? null;

            $project->project_status = $object['project_status'];

            $project->project_representative_email = $object['email'];
            $project->project_representative_phone = $object['phone'];

            if (isset($object['pm_id'])) {
                $project->pm_id = $object['pm_id'];
            }
            if (isset($object['supervisor_id'])) {
                $project->supervisor_id = $object['supervisor_id'];
            }
            if (isset($object['wage_schedule_id'])) {
                $project->wage_schedule_id = $object['wage_schedule_id'];
            }

            if (isset($object['agency_id'])) {
                $project->agency_id = $object['agency_id'];
            }
            if (isset($object['agency_focal_person_id'])) {
                $project->agency_contact_person_id = $object['agency_focal_person_id'];
            }


            if (isset($object['sub_agency_id'])) {
                $project->sub_agency_id = $object['sub_agency_id'];
            }
            if (isset($object['sub_agency_focal_person_id'])) {
                $project->sub_agency_contact_person_id = $object['sub_agency_focal_person_id'];
            }
            if (isset($object['sub_project_representative_email'])) {
                $project->sub_agency_email = $object['sub_project_representative_email'];
            }
            if (isset($object['sub_project_representative_phone'])) {
                $project->sub_agency_phone = $object['sub_project_representative_phone'];
            }


            // A/EOR Start
            if (isset($object['aeor_id'])) {
                $project->aeor_id = $object['aeor_id'];
            }
            if (isset($object['aeor_focal_person_id'])) {
                $project->aeor_contact_person_id = $object['aeor_focal_person_id'];
            }
            if (isset($object['aeor_contact_email'])) {
                $project->aeor_contact_email = $object['aeor_contact_email'];
            }
            if (isset($object['aeor_contact_phone'])) {
                $project->aeor_contact_phone = $object['aeor_contact_phone'];
            }
            // A/EOR End

            $project->save();

            // Link project to users start
            if (isset($object['supervisor_id']) || isset($object['pm_id'])) {
                // Link project to users
                $project_user = new ProjectUser;

                // Dynamically build the users array
                $users = [];
                if (isset($object['pm_id'])) {
                    $users[] = ['id' => $object['pm_id']];
                }
                if (isset($object['supervisor_id'])) {
                    $users[] = ['id' => $object['supervisor_id']];
                }

                // Call the method with the prepared users array
                $project_user->linkUserToProjectUser($project->id, $users);
            }
            // Link project to users end

            if ($project->id) {
                $project_Llw_no = new ProjectLlwNo;
                $project_design_no = new ProjectDesignNo;
                $project_number = new ProjectNumber;

                $project_id = $project->id;

                $project_Llw_no->addProjectLlwNos($object, $project_id);
                $project_design_no->addProjectDesignNos($object, $project_id);
                $project_number->addProjectNumbers($object, $project_id);

                if (isset($object['rendom_id'])) {
                    $inputs['generic_table'] = $this->getGenericTable();
                    $inputs['generic_table_id'] = $project->id;
                    $inputs['rendom_id'] = $object['rendom_id'];

                    $system_file = new SystemFile;

                    $system_file->linkSystemFileswithGenericTable($inputs);
                }
                // if(isset($object['drawing_files']))
                // {

                //     $inputs['files'] = $object['drawing_files'];

                //     $inputs['generic_table'] = CH::filesGenericTables()[12];

                //     $inputs['generic_table_id'] = $project->id;

                //     $inputs['project_id'] = $project->id;

                //     $inputs['user_id'] = $object['user_id'];

                //     $inputs['company_id'] = null;

                //     $system_file = new SystemFile;

                //     $system_file->uploadSystemFiles($inputs);
                // }

                // if(isset($object['specification_files']))
                // {

                //     $inputs['files'] = $object['specification_files'];

                //     $inputs['generic_table'] = CH::filesGenericTables()[12];

                //     $inputs['generic_table_id'] = $project->id;

                //     $inputs['project_id'] = $project->id;

                //     $inputs['user_id'] = $object['user_id'];

                //     $inputs['company_id'] = null;

                //     $system_file = new SystemFile;

                //     $system_file->uploadSystemFiles($inputs);
                // }


            }


            return with($project);
        });
    }

    public function updateProject($object)
    {

        return DB::transaction(function () use ($object) {

            $project = $this->getProjectById($object['project_id']);

            if (!empty($project)) {

                $project->company_id = $object['company_id'];

                $project->name = $object['name'];

                // $project->address = $object['address'];

                $project->project_date = $object['created_at'];

                $project->description = $object['description'];

                $project->contract_no = $object['contract_no'];

                if (isset($object['pm_id'])) {
                    $project->pm_id = $object['pm_id'];
                }

                if (isset($object['supervisor_id'])) {
                    $project->supervisor_id = $object['supervisor_id'];
                }
                if (isset($object['wage_schedule_id'])) {
                    $project->wage_schedule_id = $object['wage_schedule_id'];
                }

                $project->contract_type = $object['contract_type'] ?? null;

                $project->project_status = $object['project_status'];

                if (isset($object['agency_id'])) {
                    $project->agency_id = $object['agency_id'];
                }
                if (isset($object['agency_focal_person_id'])) {
                    $project->agency_contact_person_id = $object['agency_focal_person_id'];
                }

                $project->project_representative_email = $object['email'];

                $project->project_representative_phone = $object['phone'];

                $project->sub_agency_id = isset($object['sub_agency_id']) ? $object['sub_agency_id'] : null;
                $project->sub_agency_contact_person_id = isset($object['sub_agency_focal_person_id']) ? $object['sub_agency_focal_person_id'] : null;
                $project->sub_agency_email = isset($object['sub_project_representative_email']) ? $object['sub_project_representative_email'] : null;
                $project->sub_agency_phone = isset($object['sub_project_representative_phone']) ? $object['sub_project_representative_phone'] : null;

                if (isset($object['aeor_id'])) {
                    $project->aeor_id = $object['aeor_id'];
                }
                if (isset($object['aeor_focal_person_id'])) {
                    $project->aeor_contact_person_id = $object['aeor_focal_person_id'];
                }
                if (isset($object['aeor_contact_email'])) {
                    $project->aeor_contact_email = $object['aeor_contact_email'];
                }
                if (isset($object['aeor_contact_phone'])) {
                    $project->aeor_contact_phone = $object['aeor_contact_phone'];
                }

                $project->update();

                // Link project to users start
                if (isset($object['supervisor_id']) || isset($object['pm_id'])) {
                    // Link project to users
                    $project_user = new ProjectUser;

                    // Initialize an empty users array
                    $users = [];

                    // Add pm_id and supervisor_id to the users array if they exist
                    if (isset($object['pm_id'])) {
                        $users[] = ['id' => $object['pm_id']];
                    }
                    if (isset($object['supervisor_id'])) {
                        $users[] = ['id' => $object['supervisor_id']];
                    }

                    $project_user->linkUserToProjectUserUpdate($project->id, $users);
                }
                // Link project to users end


                // update projectLlwNos 
                $project_Llw_no = new ProjectLlwNo;
                $project_id = $project->id;
                $project_design_no = new ProjectDesignNo;
                $project_number = new ProjectNumber;

                $project_Llw_no->updateProjectLlwNos($object);

                $project_design_no->updateProjectDesignNos($object);

                $project_number->updateProjectNumbers($object);

                //for add new llw no 
                $project_Llw_no->addProjectLlwNos($object, $project_id);

                //for add new project design no
                $project_design_no->addProjectDesignNos($object, $project_id);

                // $project_number->addProjectNumbers($object, $project_id);

            }
            return with($project);
        });
    }


    public function updateProjectApi($object)
    {

        return DB::transaction(function () use ($object) {

            $project = $this->getProjectById($object['project_id']);

            if (!empty($project)) {

                $project->company_id = $object['company_id'];

                $project->name = $object['name'];

                // $project->address = $object['address'];

                $project->project_date = $object['created_at'];

                $project->description = $object['description'];

                $project->contract_no = $object['contract_no'];

                if (isset($object['pm_id'])) {
                    $project->pm_id = $object['pm_id'];
                }

                if (isset($object['supervisor_id'])) {
                    $project->supervisor_id = $object['supervisor_id'];
                }
                if (isset($object['wage_schedule_id'])) {
                    $project->wage_schedule_id = $object['wage_schedule_id'];
                }

                $project->contract_type = $object['contract_type'] ?? null;

                $project->project_status = $object['project_status'];

                if (isset($object['agency_id'])) {
                    $project->agency_id = $object['agency_id'];
                }
                if (isset($object['agency_focal_person_id'])) {
                    $project->agency_contact_person_id = $object['agency_focal_person_id'];
                }

                $project->project_representative_email = $object['email'];

                $project->project_representative_phone = $object['phone'];

                $project->sub_agency_id = isset($object['sub_agency_id']) ? $object['sub_agency_id'] : null;
                $project->sub_agency_contact_person_id = isset($object['sub_agency_focal_person_id']) ? $object['sub_agency_focal_person_id'] : null;
                $project->sub_agency_email = isset($object['sub_project_representative_email']) ? $object['sub_project_representative_email'] : null;
                $project->sub_agency_phone = isset($object['sub_project_representative_phone']) ? $object['sub_project_representative_phone'] : null;

                if (isset($object['aeor_id'])) {
                    $project->aeor_id = $object['aeor_id'];
                }
                if (isset($object['aeor_focal_person_id'])) {
                    $project->aeor_contact_person_id = $object['aeor_focal_person_id'];
                }
                if (isset($object['aeor_contact_email'])) {
                    $project->aeor_contact_email = $object['aeor_contact_email'];
                }
                if (isset($object['aeor_contact_phone'])) {
                    $project->aeor_contact_phone = $object['aeor_contact_phone'];
                }

                $project->update();

                // Link project to users start
                if (isset($object['supervisor_id']) || isset($object['pm_id'])) {
                    // Link project to users
                    $project_user = new ProjectUser;

                    // Initialize an empty users array
                    $users = [];

                    // Add pm_id and supervisor_id to the users array if they exist
                    if (isset($object['pm_id'])) {
                        $users[] = ['id' => $object['pm_id']];
                    }
                    if (isset($object['supervisor_id'])) {
                        $users[] = ['id' => $object['supervisor_id']];
                    }

                    $project_user->linkUserToProjectUserUpdate($project->id, $users);
                }
                // Link project to users end


                // update projectLlwNos 
                $project_Llw_no = new ProjectLlwNo;
                $project_design_no = new ProjectDesignNo;
                $project_number = new ProjectNumber();
                $project_id = $project->id;

                // $project_Llw_no->updateProjectLlwNos($object);

                // $project_design_no->updateProjectDesignNos($object);

                $project_number->updateProjectNumbersApi($object, $project_id);


                //for add new llw no 
                // $project_Llw_no->addProjectLlwNos($object, $project_id);

                //for add new project design no
                // $project_design_no->addProjectDesignNos($object, $project_id);

                // $project_number->addProjectNumbers($object, $project_id);

            }
            return with($project);
        });
    }

    // public function deleteProject($project_id)
    // {

    //     return DB::transaction(function () use ($project_id) {

    //         $project = $this->getById($project_id);

    //         if (isset($project->id)) {

    //             $is_delete = $project->delete();
    //         }
    //         return with($is_delete);
    //     });
    // }

    public function deleteProject($project_id)
    {
        return DB::transaction(function () use ($project_id) {

            $project = $this->getById($project_id);

            if ($project) {

                // Delete related records first
                // $project->projectLlwNos()->delete();
                // $project->projectDesignNos()->delete();
                $project->projectNumbers()->delete();

                foreach ($project->systemFiles as $file) {
                    $this->system_file->deleteSystemFileById($file->id);
                }
                
                foreach ($project->progressPhotos as $photo) {
                    $photo->deleteProgresPhoto(['progress_photo_id' => $photo->id]);
                }
                
                foreach ($project->dailyReports as $report) {
                    $report->dailyReportVistors()->delete();
                    $report->dailyReportWorkers()->delete();
                
                    $report->deleteDailyReport(['daily_report_id' => $report->id]);
                }

                $this->invite_subcontractor->deleteSubContractorsByProjectId($project->id);

                // Now delete the project itself
                $is_delete = $project->delete();
            }

            return $is_delete ?? false;
        });
    }


    public function updateProjectFavorite($object)
    {
        return DB::transaction(function () use ($object) {

            $project = $this->getById($object['project_id']);
            if (isset($project->id)) {
                $project->is_favorit = $object['is_favorit'];
                $project->save();
            }
            return with($project);
        });
    }

    public function addApiProject($object)
    {
        return DB::transaction(function () use ($object) {

            $project = new Project;

            $project->company_id = $object['company_id'];
            $project->created_by = Auth::check() ? Auth::user()->id : null;
            $project->name = $object['name'];
            $project->address = $object['address'];
            $project->project_date = $object['created_at'];
            $project->description = $object['description'];
            $project->contract_no = $object['contract_no'];

            $project->contract_type = $object['contract_type'];
            $project->project_status = $object['project_status'];

            $project->project_representative_email = $object['email'];
            $project->project_representative_phone = $object['phone'];

            if (isset($object['pm_id'])) {
                $project->pm_id = $object['pm_id'];
            }
            if (isset($object['supervisor_id'])) {
                $project->supervisor_id = $object['supervisor_id'];
            }
            if (isset($object['wage_schedule_id'])) {
                $project->wage_schedule_id = $object['wage_schedule_id'];
            }

            if (isset($object['agency_id'])) {
                $project->agency_id = $object['agency_id'];
            }
            if (isset($object['agency_focal_person_id'])) {
                $project->agency_contact_person_id = $object['agency_focal_person_id'];
            }


            if (isset($object['sub_agency_id'])) {
                $project->sub_agency_id = $object['sub_agency_id'];
            }
            if (isset($object['sub_agency_focal_person_id'])) {
                $project->sub_agency_contact_person_id = $object['sub_agency_focal_person_id'];
            }
            if (isset($object['sub_project_representative_email'])) {
                $project->sub_agency_email = $object['sub_project_representative_email'];
            }
            if (isset($object['sub_project_representative_phone'])) {
                $project->sub_agency_phone = $object['sub_project_representative_phone'];
            }

            // A/EOR Start
            if (isset($object['aeor_id'])) {
                $project->aeor_id = $object['aeor_id'];
            }
            if (isset($object['aeor_focal_person_id'])) {
                $project->aeor_contact_person_id = $object['aeor_focal_person_id'];
            }
            if (isset($object['aeor_contact_email'])) {
                $project->aeor_contact_email = $object['aeor_contact_email'];
            }
            if (isset($object['aeor_contact_phone'])) {
                $project->aeor_contact_phone = $object['aeor_contact_phone'];
            }
            // A/EOR End

            $project->save();

            if ($project->id) {

                $project_Llw_no = new ProjectLlwNo;
                $project_design_no = new ProjectDesignNo;
                $project_number = new ProjectNumber;

                $project_id = $project->id;


                // $project_Llw_no->addProjectLlwNos($object, $project_id);
                // $project_design_no->addProjectDesignNos($object, $project_id);
                $project_number->addProjectNumbers($object, $project_id);


                if (isset($object['drawing_files_rendom_id'])) {

                    $inputs['generic_table'] = $this->getGenericTable();
                    $inputs['generic_table_id'] = $project->id;
                    $inputs['rendom_id'] = $object['drawing_files_rendom_id'];

                    $system_file = new SystemFile;

                    $system_file->linkSystemFileswithGenericTable($inputs);
                }

                if (isset($object['specification_files_rendom_id'])) {

                    $inputs['generic_table'] = $this->getGenericTable();
                    $inputs['generic_table_id'] = $project->id;
                    $inputs['rendom_id'] = $object['specification_files_rendom_id'];

                    $system_file = new SystemFile;

                    $system_file->linkSystemFileswithGenericTable($inputs);
                }
            }

            return with($project);
        });
    }

    public function projectLlwNos()
    {
        return $this->hasMany(ProjectLlwNo::class, 'project_id');
    }
    public function projectDesignNos()
    {
        return $this->hasMany(ProjectDesignNo::class, 'project_id');
    }

    /**
     * Get the project numbers associated with the project.
     */
    public function projectNumbers()
    {
        return $this->hasMany(ProjectNumber::class, 'project_id');
    }

    public function contractor()
    {
        return $this->belongsTo('App\Models\User', 'under_authority')->withDefault();;
    }

    public function rfis()
    {
        return $this->hasMany('App\Models\Rfi', 'project_id');
    }
    public function submittals()
    {
        return $this->hasMany('App\Models\Submittal', 'project_id');
    }
    public function dailyReports()
    {
        return $this->hasMany('App\Models\DailyReport', 'project_id');
    }

    public function progressPhotos()
    {
        return $this->hasMany('App\Models\ProgressPhoto', 'project_id');
    }

    public function projectDocumentSections()
    {
        return $this->hasMany('App\Models\ProjectDocumentSection');
    }
    public function submittalDivisions()
    {
        return $this->hasMany('App\Models\SubmittalDivison');
    }

    public function agency()
    {
        return $this->hasOne('App\Models\Agency', 'id', 'agency_id')->withDefault();
    }

    public function subAgency()
    {
        return $this->belongsTo('App\Models\SubAgency', 'sub_agency_id')->withDefault();
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company', 'company_id')->withDefault();;
    }

    public function subAgencyFocalPerson()
    {
        return $this->belongsTo(User::class, 'sub_agency_contact_person_id');
    }

    public function agencyFocalPerson()
    {
        return $this->belongsTo(User::class, 'agency_contact_person_id');
    }

    public function aeorFocalPerson()
    {
        return $this->belongsTo(User::class, 'aeor_contact_person_id');
    }

    public function aeor()
    {
        return $this->belongsTo(Aeor::class, 'aeor_id');
    }

    public function cloudBucketTrees()
    {
        return $this->hasMany(CloudBucketTree::class);
    }

    public function projectUsers()
    {
        return $this->hasMany('App\Models\ProjectUser', 'project_id');
    }

    public function systemFiles()
    {
        return $this->hasMany(SystemFile::class, 'generic_table_id')->where('generic_table', CH::filesGenericTables()[12]);
    }


    //For Dashboard Start
    public function getProjectsCount()
    {
        return Project::where('company_id', CH::getContractor()->company_id)
            ->count();
    }

    public function getLastMonthProjectsCount()
    {
        return Project::where('company_id', CH::getContractor()->company_id)
            ->whereBetween('created_at', [
                now()->subMonth()->startOfMonth(),
                now()->subMonth()->endOfMonth()
            ])
            ->count();
    }
    //For Dashboard End
}
