<?php

namespace App\Models;

use App\Jobs\UploadFinalRfiJob;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
// use Illuminate\Database\Eloquent\SoftDeletes;
use DB;
use CH;

class RFI extends Model
{
    use HasFactory;

    protected $table = 'rfis';

    protected $guarded = [];

    protected $generic_table;

    protected $system_file_type_request;

    protected $system_file_type_response;


    public function __construct()
    {
        $this->setGenericTable(CH::filesGenericTables()[10]); //rfis

        $this->setSystemRequestFiles(CH::systemFileTypes()[0]);

        $this->setSystemResponseFiles(CH::systemFileTypes()[1]);
    }

    public function setGenericTable($generic_table)
    {

        $this->generic_table = ['generic_table' => $generic_table];
    }
    //setter request file type
    public function setSystemRequestFiles($system_file_type_request)
    {
        $this->system_file_type_request =  $system_file_type_request;
    }
    //setter response file type
    public function setSystemResponseFiles($system_file_type_response)
    {
        $this->system_file_type_response =  $system_file_type_response;
    }

    public function getGenericTable()
    {
        return $this->generic_table;
    }
    //getter request file type
    public function getSystemRequestFiles()
    {

        return $this->system_file_type_request;
    }

    //getter response file type
    public function getSystemResponseFiles()
    {

        return $this->system_file_type_response;
    }

    public function getRfisByProjectId($object)
    {
        return RFI::where('project_id', $object['project_id'])->get();
    }

    public function getRfIByProjectId($project_id)
    {
        return RFI::where('project_id', $project_id)->get();
    }


    public function addRfi($object)
    {


        return DB::transaction(function () use ($object) {

            $rfi                    = new RFI();

            $rfi->project_id        = $object['project_id'];

            $rfi->submitted_by_id   = $object['submitted_by'];

            $rfi->title             = $object['title'];

            $rfi->rfi_date          = $object['rfi_date'];

            $rfi->rfi_question      = $object['rfi_question'];

            $rfi->rfi_drawing       = $object['rfi_drawing'];


            if (isset($object['time_impact'])) {

                $rfi->time_impact = $object['time_impact'];
            }

            $rfi->save();

            if (isset($rfi->id)) {

                $object['rfi_id']  =    $rfi->id;

                $rfi_cost_impact   =   new RfiCostImpact();

                $rfi_cost_impact->addRfiCostImpact($object);    //add rfi cost impact
            }


            if (isset($object['rendom_id'])) {

                $inputs['generic_table']    = $this->generic_table['generic_table'];

                $inputs['generic_table_id'] = $rfi->id;

                $inputs['rendom_id']        = $object['rendom_id'];

                $inputs['type']             = $this->getSystemRequestFiles();

                $system_file                = new SystemFile();

                $system_file->linkSystemFileswithGenericTable($inputs);

                // UploadFinalRfiJob::dispatch($rfi,CH::getCompany());


            }


            return with($rfi);
        });
    }

    public function updateRfi($object)
    {
        return DB::transaction(function () use ($object) {


            $rfi = $this->getById($object['rfi_id']);

            if (!empty($rfi)) {

                $rfi->title                       = $object['title'];

                $rfi->rfi_date                    = $object['rfi_date'];

                $rfi->rfi_question                = $object['rfi_question'];

                $rfi->rfi_drawing                 = $object['rfi_drawing'];

                $rfi->response_text               = $object['response_text'];



                if (isset($object['time_impact'])) {


                    $rfi->time_impact = $object['time_impact'];
                }


                $rfi->update();

                $rfi_cost_impact   =   new RfiCostImpact();

                $rfi_cost_impact->updateRfiCostImpact($object);    //update rfi cost impact

            }



            return with($rfi);
        });
    }

    public function apiupdateRfi($object)
    {
        return DB::transaction(function () use ($object) {


            $rfi = $this->getById($object['rfi_id']);

            if (!empty($rfi)) {

                $rfi->title                       = $object['title'];

                $rfi->rfi_date                    = $object['rfi_date'];

                $rfi->rfi_question                = $object['rfi_question'];

                $rfi->rfi_drawing                 = $object['rfi_drawing'];

                // $rfi->response_text               = $object['response_text'];



                if (isset($object['time_impact'])) {


                    $rfi->time_impact = $object['time_impact'];
                }


                $rfi->update();

                if (isset($object['rfi_cost_impact_id'])) {

                    $rfi_cost_impact   =   new RfiCostImpact();

                    $rfi_cost_impact->updateRfiCostImpact($object);    //update rfi cost impact
                }


                if (isset($object['rendom_id'])) {

                    $inputs['generic_table']    = $this->generic_table['generic_table'];

                    $inputs['generic_table_id'] = $rfi->id;

                    $inputs['rendom_id']        = $object['rendom_id'];

                    $inputs['type']             = $this->getSystemRequestFiles();

                    $system_file                = new SystemFile();

                    $system_file->linkSystemFileswithGenericTable($inputs);
                }
            }



            return with($rfi);
        });
    }

    public function getById($rfi_id)
    {
        return RFI::where('id', $rfi_id)->first();
    }

    public function deleteRfi($rfi)
    {

        return DB::transaction(function () use ($rfi) {

            // Create an instance of the SystemFile model
            // $system_file = new SystemFile();

            // Get all associated system files related to the RFI
            // $system_files = $system_file->getSystemFilesByGenericTableIdAndGenericTable($rfi->id, $this->getGenericTable());

            // Delete all system files associated with the RFI
            // foreach ($system_files as $file) {
            //     $file->delete(); 
            // }

            $rfi->rfiCostImpact->delete();

            return $rfi->delete();
        });
    }

    public function updateRfiForResponse($object)
    {
        return DB::transaction(function () use ($object) {

            $rfi = $this->getById($object['rfi_id']);

            if (!empty($rfi)) {

                $rfi->answered_by_id = $object['answered_by_id'];

                $rfi->response_text = $object['response_text'];

                $rfi->update();

                if (isset($object['rendom_id'])) {
                    $inputs['generic_table']          = $this->generic_table['generic_table'];

                    $inputs['generic_table_id']       = $rfi->id;

                    $inputs['rendom_id']              = $object['rendom_id'];

                    $inputs['type']                  = $this->getSystemResponseFiles();


                    $system_file = new SystemFile;

                    $system_file->linkSystemFileswithGenericTable($inputs);

                    // UploadFinalRfiJob::dispatch($rfi,CH::getCompany());

                }
            }
            return with($rfi);
        });
    }
    public function submitBy()
    {
        return $this->belongsTo('App\Models\User', 'submitted_by_id')->withDefault();
    }

    public function answeredBy()
    {
        return $this->belongsTo('App\Models\User', 'answered_by_id')->withDefault();
    }
    public function project()
    {
        return $this->belongsTo('App\Models\Project', 'project_id')->withDefault();
    }

    public function rfiFile()
    {
        return $this->hasOne(SystemFile::class, 'generic_table_id')->where('generic_table', CH::filesGenericTables()[10])->orderBy('created_at', 'DESC')->withDefault();
    }
    public function rfiFiles()
    {
        return $this->hasMany(SystemFile::class, 'generic_table_id')->where('generic_table', CH::filesGenericTables()[10]);
    }

    public function rfiQuestionFile()
    {
        return $this->hasOne(SystemFile::class, 'generic_table_id')->where($this->getGenericTable() + ['type' => CH::systemFileTypes()[0]])->orderBy('created_at', 'DESC')->withDefault();
    }

    public function uploadRfiResponseFile()
    {
        return $this->hasOne(SystemFile::class, 'generic_table_id')->where($this->getGenericTable() + ['type' => CH::systemFileTypes()[1]]);
    }
    public function rfiResponseFile()
    {
        return $this->hasOne(SystemFile::class, 'generic_table_id')->where($this->getGenericTable() + ['type' => CH::systemFileTypes()[1]])->orderBy('created_at', 'DESC')->withDefault();
    }
    public function finalRfiFile()
    {
        return $this->hasOne(SystemFile::class, 'generic_table_id')->where($this->getGenericTable() + ['type' => CH::systemFileTypes()[4]])->orderBy('created_at', 'desc') // Order by created_at in descending order
            ->withDefault();
    }

    public function  rfiCostImpact()
    {
        return $this->hasOne('App\Models\RfiCostImpact', 'rfi_id');
    }



    // public function getTotalOpenRfiCount()
    // {
    //     return RFI::whereNull('answered_by_id')
    //       ->count();
    // }

    public function getOpenRfisCount()
    {
        $project = new Project();

        // Get the list of projects for the given contractor_id
        $project_list = $project->getProjects();

        $total_open_rfis = 0;

        if (count($project_list) > 0) {
            foreach ($project_list as $project) {
                // Get the list of RFIs for each project
                $rfis = $this->getRfIByProjectId($project->id);

                // Count open RFIs where 'answered_by_id' is null (no response)
                $open_rfis = $rfis->filter(function ($rfi) {
                    return is_null($rfi->answered_by_id); // No response if 'answered_by_id' is null
                })->count();

                // Add the count of open RFIs for this project to the total
                $total_open_rfis += $open_rfis;
            }
        }

        return $total_open_rfis;
    }

    public function getLatestFiveRFIsByProjectIds(array $projectIds)
    {
        return RFI::whereIn('project_id', $projectIds) // Filter RFIs by project IDs
            ->latest()                                // Order by most recent RFIs
            ->take(5)                                 // Limit to the latest 5 RFIs
            ->with(['project:id,name'])               // Eager load project with specific columns
            ->get(['id', 'project_id', 'title', 'created_at']); // Retrieve specific columns from RFI
    }


    public function getLatestFiveRFIsByProjectId($projectId)
    {
        // Fetch RFIs
        $rfisQuery = RFI::query()
            ->latest()               // Order by latest
            ->take(5)                // Limit to 5
            ->with(['project:id,name']);       // Eager load project relationship

        if (!empty($projectId)) {
            $rfisQuery->where('project_id', $projectId);
        }

        $rfis = $rfisQuery->get(['id', 'project_id', 'title', 'created_at']);

        return $rfis;
    }

    public function getTotalRfiCount()
    {
        return RFI::count(); // Counts all RFIs
    }

    public function getRfisCount()
    {
        $project = new Project();

        // Get the list of projects for the given company_id
        $project_list = $project->getProjects();

        $total_rfis_count = 0;

        if (count($project_list) > 0) {
            foreach ($project_list as $project) {
                // Get the list of RFIs for each project
                $rfis = $this->getRfIByProjectId($project->id);

                // Count all RFIs for the current project
                $total_rfis_count += $rfis->count();
            }
        }

        return $total_rfis_count;
    }


    public function getLastMonthRfiCount()
    {
        $startOfLastMonth = now()->subMonth()->startOfMonth();
        $endOfLastMonth = now()->subMonth()->endOfMonth();

        return RFI::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
    }

    public function getRfiCountByProject($project_id)
    {
        return $this->where('project_id', $project_id)
            ->count(); // Count the number of RFIs
    }
}
