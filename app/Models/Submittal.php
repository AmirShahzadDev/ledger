<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SystemFile;
use DB;
use CH;
use Auth;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Submittal extends Model
{
    use HasFactory;

    protected $table = 'submittals';

    protected $generic_table;

    protected $system_file_type_request;

    protected $system_file_type_response;

    public function __construct()
    {
        $this->setGenericTable(CH::filesGenericTables()[18]); //submittals

        $this->setSystemRequestFiles(CH::systemFileTypes()[0]);

        $this->setSystemResponseFiles(CH::systemFileTypes()[1]);
    }

    //setter request file type
    public function setSystemRequestFiles($system_file_type_request)
    {
        $this->system_file_type_request =  $system_file_type_request;
    }

    public function setSystemResponseFiles($system_file_type_response)
    {
        $this->system_file_type_response =  $system_file_type_response;
    }

    //getter request file type
    public function getSystemRequestFiles()
    {

        return $this->system_file_type_request;
    }

    public function getSystemResponseFiles()
    {

        return $this->system_file_type_response;
    }

    public function setGenericTable($generic_table)
    {

        $this->generic_table = $generic_table;
    }
    public function getGenericTable()
    {

        return $this->generic_table;
    }

    public function getSubmittalById($id)
    {
        return Submittal::where('id', $id)->first();
    }

    public function getSubmittalByProjectId($project_id)
    {
        return Submittal::where('project_id', $project_id)->get();
    }

    // public function getTotalOpenSubmittalsCount()
    // {
    //     return Submittal::whereNull('answered_by')->count();

    // }

    // In Submittal model
    public function getOpenSubmittalsCount()
    {
        $project = new Project();

        // Get the list of projects for the given contractor_id
        $project_list = $project->getProjects();

        $total_open_submittals = 0;

        if (count($project_list) > 0) {
            foreach ($project_list as $project) {
                // Get the list of submittals for each project
                $submittals = $this->getSubmittalByProjectId($project->id);

                // Use the collection's filter method to count open submittals for the current project
                $open_submittals = $submittals->filter(function ($submittal) {
                    return !isset($this->isSubmittalResponseExist($submittal->id)->id);
                })->count();

                // Add the count of open submittals for this project to the total
                $total_open_submittals += $open_submittals;
            }
        }

        return $total_open_submittals;
    }

    public function getSubmittalsCount()
    {
        $project = new Project();

        // Get the list of projects for the given contractor_id
        $project_list = $project->getProjects();

        $total_open_submittals = 0;

        if (count($project_list) > 0) {
            foreach ($project_list as $project) {
                // Get the list of submittals for each project
                $submittals = $this->getSubmittalByProjectId($project->id);

                // Count all submittals for the current project
                $total_open_submittals += $submittals->count();
            }
        }

        return $total_open_submittals;
    }



    public function getTotalSubmittalsCount()
    {
        return Submittal::count();
    }

    public function getLastMonthSubmittalsCount()
    {
        $startOfLastMonth = now()->subMonth()->startOfMonth();
        $endOfLastMonth = now()->subMonth()->endOfMonth();

        return Submittal::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
    }

    public function addSubmittal($object)
    {

        return DB::transaction(function () use ($object) {


            $submittal                                    = new Submittal();

            $submittal->company_id                        = $object['company_id'];

            $submittal->submitted_by                      = $object['submitted_by'];

            $submittal->project_id                        = $object['project_id'];

            $submittal->submittal_section_id              = $object['submittal_section_id'];

            $submittal->directory_id                        = $object['directory_id'];

            $submittal->submittal_name                    = $object['submittal_name'];

            $submittal->version                          = $object['version'];

            $submittal->specification                     = $object['specification'];

            $submittal->due_date                          = $object['due_date'];

            $submittal->reference                         = $object['reference'];


            $submittal->trade_name                        = $object['trade_name'];

            $submittal->descrption                        = $object['description'];

            $submittal->is_reminder_send                  = 0;

            if (isset($object['create_task'])) {

                $submittal->is_reminder_need = true;
            } else {

                $submittal->is_reminder_need = false;
            }

            $submittal->save();


            if (isset($object['rendom_id'])) {

                $inputs['generic_table']          = $this->getGenericTable();

                $inputs['generic_table_id']       = $submittal->id;

                $inputs['rendom_id']              = $object['rendom_id'];

                $inputs['type']                   = $this->getSystemRequestFiles();

                $system_file = new SystemFile;

                $system_file->linkSystemFileswithGenericTable($inputs);
            }

            if (isset($submittal->id) && isset($object['submittal_type'])) {

                $submittal_type                             = new SubmittalType();

                $object['submittal_id']                    = $submittal->id;

                $submittal_type->addSubmittalType($object);
            }

            return with($submittal);
        });
    }


    public function updateSubmittal($object)
    {
        $submittal = $this->getSubmittalById($object['submittal_id']);

        if (isset($submittal->id)) {

            $submittal->submittal_name                    = $object['submittal_name'];

            $submittal->version                          = $object['version'];

            $submittal->specification                     = $object['specification'];

            $submittal->due_date                          = $object['due_date'];

            $submittal->reference                         = $object['reference'];

            $submittal->trade_name                        = $object['trade_name'];

            $submittal->descrption                        = $object['description'];

            $submittal->directory_id                        = $object['directory_id'];

            $submittal->update();

            if (isset($object['submittal_type'])) {

                $submittal_type                             = new SubmittalType();

                $object['submittal_type_id']                = $object['submittal_type_id'];

                $submittal_type->updateSubmittalType($object);
            }
        }

        return with($submittal);
    }


    public function apiupdateSubmittal($object)
    {
        $submittal = $this->getSubmittalById($object['submittal_id']);

        if (isset($submittal->id)) {

            $submittal->submittal_name                    = $object['submittal_name'];

            $submittal->version                          = $object['version'];

            $submittal->specification                     = $object['specification'];

            $submittal->due_date                          = $object['due_date'];

            $submittal->reference                         = $object['reference'];

            $submittal->trade_name                        = $object['trade_name'];

            $submittal->descrption                        = $object['description'];

            $submittal->directory_id                        = $object['directory_id'];

            $submittal->update();

            if (isset($object['rendom_id'])) {

                $inputs['generic_table']          = $this->getGenericTable();

                $inputs['generic_table_id']       = $submittal->id;

                $inputs['rendom_id']              = $object['rendom_id'];

                $inputs['type']                   = $this->getSystemRequestFiles();

                $system_file = new SystemFile;

                $system_file->linkSystemFileswithGenericTable($inputs);
            }

            if (isset($object['submittal_type'])) {

                $submittal_type                             = new SubmittalType();

                $object['submittal_type_id']                = $object['submittal_type_id'];

                $submittal_type->updateSubmittalType($object);
            }
        }

        return with($submittal);
    }

    public function deleteSubmittal($object)
    {
        return DB::transaction(function () use ($object) {

            $submittal = $this->getSubmittalById($object['submittal_id']);

            if (isset($submittal->id)) {

                // Delete related submittal_types
                $submittal->submittalType()->delete();

                $submittal->delete();
            }

            return with($submittal);
        });
    }

    public function uploadSubmittalResponse($object)
    {
        return DB::transaction(function () use ($object) {

            $submittal = $this->getSubmittalById($object['submittal_id']);

            if (isset($submittal->id)) {

                $submittal->response = $object['response'];

                $submittal->update();

                if (isset($object['rendom_id'])) {

                    $inputs['generic_table']          = $this->getGenericTable();

                    $inputs['generic_table_id']       = $submittal->id;

                    $inputs['rendom_id']              = $object['rendom_id'];

                    $inputs['type']                = $this->getSystemResponseFiles();

                    $system_file = new SystemFile;

                    $system_file->linkSystemFileswithGenericTable($inputs);

                    // After successful insert, Delete all response files except the latest one
                    $system_file->deleteRemainingResponseFiles($submittal->id);
                }
            }
            return with($submittal);
        });
    }

    public function getSubmittalStatusCounts($project_id)
    {

        // Initialize counts to 0
        $pendingCount = 0;
        $rejectedCount = 0;
        $approvedCount = 0;

        // If a project_id is provided, filter by project
        if ($project_id) {

            $pendingCount = Submittal::where('status', 'Pending')->where('project_id', $project_id)->where('company_id', CH::getCompanyId())->count();
            $rejectedCount = Submittal::where('status', 'Rejected')->where('project_id', $project_id)->where('company_id', CH::getCompanyId())->count();
            $approvedCount = Submittal::where('status', 'Approved')->where('project_id', $project_id)->where('company_id', CH::getCompanyId())->count();
        } else {

            // dd(Submittal::where('status', 'Pending')->where('company_id', CH::getCompanyId())->get());

            // If no project_id, fetch counts for all projects
            $pendingCount = Submittal::where('status', 'Pending')->where('company_id', CH::getCompanyId())->count();
            $rejectedCount = Submittal::where('status', 'Rejected')->where('company_id', CH::getCompanyId())->count();
            $approvedCount = Submittal::where('status', 'Approved')->where('company_id', CH::getCompanyId())->count();
        }


        // Return the counts as an associative array
        return [
            'Pending' => $pendingCount,
            'Rejected' => $rejectedCount,
            'Approved' => $approvedCount
        ];
    }


    public function getStatusCountsByProject(?int $projectId = null)
    {
        // Initialize the query builder for Submittal
        $query = self::query();
    
        // Apply filters if project ID is provided
        $query->where('company_id', CH::getCompanyId());
        
        if ($projectId) {
            $query->where('project_id', $projectId);
        }
    
        // Select status counts using CASE statements
        return $query->selectRaw('
            COUNT(CASE WHEN LOWER(status) = \'pending\' THEN 1 END) as "pending",
            COUNT(CASE WHEN LOWER(status) = \'approved\' THEN 1 END) as "approved",
            COUNT(CASE WHEN LOWER(status) = \'rejected\' THEN 1 END) as "rejected"
        ')->first();
    }
    
    public function getStatusCountsByAllProjects()
    {
        // Initialize the query builder for Submittal
        $query = self::query();
        $query->where('company_id', CH::getCompanyId());
    
        // Select status counts using CASE statements
        return $query->selectRaw('
            COUNT(CASE WHEN LOWER(status) = \'pending\' THEN 1 END) as "pending",
            COUNT(CASE WHEN LOWER(status) = \'approved\' THEN 1 END) as "approved",
            COUNT(CASE WHEN LOWER(status) = \'rejected\' THEN 1 END) as "rejected"
        ')->first();
    }
    

    public function getLatestFiveSubmittalsByProjectIds(array $projectIds)
    {
        return Submittal::whereIn('project_id', $projectIds) // Filter Submittal by project IDs
            ->latest()                                // Order by most recent Submittal
            ->take(5)                                 // Limit to the latest 5 Submittal
            ->with(['project:id,name'])                         // Eager load the project relationship
            ->get(['id', 'project_id', 'submittal_name', 'created_at']);                                  // Retrieve the data
    }

    public function getLatestFiveSubmittalsByProjectId($projectId)
    {
        $submittalsQuery = Submittal::query()
            ->latest()
            ->take(5)
            ->with(['project:id,name']);

        if ($projectId) {
            $submittalsQuery->where('project_id', $projectId);
        }

        $submittals = $submittalsQuery->get(['id', 'project_id', 'submittal_name', 'created_at']);

        return $submittals;
    }

    public function updateSubmittalStatus($object)
    {
        $submittal = Submittal::where('id', $object['id'])->first();

        if (isset($submittal->id)) {
            Submittal::where('id', $object['id'])->update(['status' => $object['status']]);
        }

        return $submittal;
    }


    public function getDueSubmittals()
    {
        return Submittal::whereDate('date', '>=', now())->where(['is_reminder_send' => 0, 'is_reminder_need' => 1])->get();
    }

    public function submitBy()
    {
        return $this->belongsTo('App\Models\User', 'submitted_by');
    }
    public function answeredBy()
    {
        return $this->belongsTo('App\Models\User', 'answered_by')->withDefault();
    }

    public function project()
    {
        return $this->belongsTo('App\Models\Project', 'project_id');
    }

    public function submittalSection()
    {
        return $this->belongsTo(SubmittalSection::class, 'submittal_sections_id');
    }
    public function directory()
    {
        return $this->belongsTo('App\Models\Directory', 'directory_id')->withDefault();
    }

    //copy from old constroot
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id')->withDefault();
    }

    public function submittalType()
    {
        return $this->hasOne('App\Models\SubmittalType', 'submittal_id');
    }

    public function isSubmittalResponseExist($submittal_id)
    {
        return SystemFile::where(['generic_table_id' => $submittal_id, 'type' => 'Response', 'generic_table' => $this->getGenericTable()])->first();
    }

    public function submittalFiles()
    {
        return $this->hasMany(SystemFile::class, 'generic_table_id')->where('generic_table', CH::filesGenericTables()[1]);
    }
    public function requestSystemFiles()
    {
        return $this->hasMany(SystemFile::class, 'generic_table_id')->where(['generic_table' => CH::filesGenericTables()[1], 'type' => 'Request']);
    }

    public function responseSystemFiles()
    {
        return $this->hasMany(SystemFile::class, 'generic_table_id')->where(['generic_table' => CH::filesGenericTables()[1], 'type' => 'Response']);
    }

    public function getLatestResponseFile()
    {
        return $this->responseSystemFiles()
            ->orderBy('created_at', 'desc')
            ->first(); // Get the latest response file
    }

    public function getSubmittalCountByProject($project_id)
    {
        return $this->where('project_id', $project_id)
            ->count();  // Count the number of Submittals for the project
    }
}
