<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\DailyReportVisitor;
use App\Models\DailyReportWorker;
use CH;

class DailyReport extends Model
{
    use HasFactory;

    protected $generic_table;

    public function __construct()
    {
        $this->setGenericTable(CH::filesGenericTables()[17]); //daily_reports
    }

    public function setGenericTable($generic_table)
    {

        $this->generic_table = $generic_table;
    }
    public function getGenericTable()
    {

        return $this->generic_table;
    }


    public function getDailyReportsProjectId($project_id)
    {

        return DailyReport::where('project_id', $project_id)->orderBy('id', 'Desc')->get();
    }

    public function getDailyReportsProjectIdAndCompanyId($project_id, $company_id)
    {

        return DailyReport::where('project_id', $project_id)->where('company_id', $company_id)->orderBy('id', 'Desc')->get();
    }

    public function getDailyReportById($daily_report_id)
    {
        return DailyReport::where('id', $daily_report_id)->first();
    }


    public function addDailyReports($object)
    {

        return DB::transaction(function () use ($object) {

            $daily_report                       = new DailyReport();

            $daily_report->company_id           = $object['company_id'];

            $daily_report->user_id              = $object['user_id'];

            $daily_report->project_id           = $object['project_id'];

            $daily_report->title                = $object['title'];

            $daily_report->date                 = $object['date'];

            $daily_report->weather              = $object['weather'];

            $daily_report->weather_scale        = $object['weather_scale'];

            $daily_report->weather_condition    = $object['weather_condition'];

            $daily_report->weather_address              = $object['weather_address'] ?? null;

            // $daily_report->country              = $object['country'] ?? null;

            // $daily_report->city                 = $object['city'] ?? null;

            $daily_report->description          = $object['description'];

            $daily_report->save();

            if (isset($daily_report->id)) {

                $daily_report_worker                      = new DailyReportWorker();

                $daily_report_visitor                     = new DailyReportVisitor();

                foreach ($object['sub_contractor_id'] as $key => $value) {

                    // Ensure that all necessary fields are present
                    if (!empty($value)) {

                        $form_collect['daily_report_id']         =  $daily_report->id;

                        $form_collect['sub_contractor_id']      =  $value;

                        $form_collect['total_workers']           =  $object['total_workers'][$key];

                        $form_collect['trade']                   =  $object['trade'][$key];

                        // $form_collect['work_description']        =  $object['work_description'][$key];

                        $form_collect['work_description'] = isset($object['work_description'][$key]) ? $object['work_description'][$key] : null;

                        $daily_report_worker->addDailyReportWorkers($form_collect);
                    }
                }

                foreach ($object['visitor_name'] as $key => $value) {

                    // Check if the visitor name and representing fields are not empty
                    if (!empty($value)) {

                        $form_collect['daily_report_id']      =  $daily_report->id;;

                        $form_collect['visitor_name']        =  $value;

                        $form_collect['representing']            =  $object['representing'][$key];

                        $form_collect['visitor_date']            =  $object['visitor_date'][$key];

                        $daily_report_visitor->addDailyReportVistors($form_collect);
                    }
                }
            }

            if (isset($object['rendom_id'])) {

                $inputs['generic_table'] = $this->getGenericTable();

                $inputs['generic_table_id'] = $daily_report->id;

                $inputs['rendom_id'] = $object['rendom_id'];

                $system_file = new SystemFile;

                $system_file->linkSystemFileswithGenericTable($inputs);
            }

            return $daily_report;
        });
    }

    public function updateDailyReport($object)
    {

        return DB::transaction(function () use ($object) {

            $daily_report = $this->getDailyReportById($object['daily_report_id']);

            if (isset($daily_report->id)) {

                $daily_report->title                = $object['title'];

                $daily_report->date                 = $object['date'];

                $daily_report->weather              = $object['weather'];

                $daily_report->weather_scale        = $object['weather_scale'];

                $daily_report->weather_condition    = $object['weather_condition'];

                $daily_report->description          = $object['description'];

                // $daily_report->country              = $object['country'] ?? null;

                // $daily_report->city                 = $object['city'] ?? null;

                $daily_report->weather_address              = $object['weather_address'] ?? null;

                $daily_report->update();


                if (isset($object['worker_ids']) && count(array_filter($object['worker_ids'])) > 0) {
                    $daily_report_worker = new DailyReportWorker();
                    // Update daily report worker
                    $daily_report_worker->updateDailyReportWorker($object);
                } else {
                    $daily_report_worker = new DailyReportWorker();
                    $daily_report_worker->addDailyReportWorkersIfNotExist($object);
                }

                if (isset($object['vistor_ids']) && count(array_filter($object['vistor_ids'])) > 0) {
                    $daily_report_visitor = new DailyReportVisitor();
                    // Update daily report visitor
                    $daily_report_visitor->updateDailyReportVisitor($object);
                } else {
                    $daily_report_visitor = new DailyReportVisitor();
                    $daily_report_visitor->addDailyReportVisitorsIfNotExist($object);
                }


                //add more worker while updating
                if (isset($object['daily_report_worker']) > 0) {

                    foreach ($object['daily_report_worker'] as $key => $value) {

                        $count = count($object['worker_ids']) + $key;

                        $form_collect['daily_report_id']         =  $daily_report->id;

                        $form_collect['sub_contractor_id']       =  $object['sub_contractor_id'][$count];

                        $form_collect['total_workers']           =  $object['total_workers'][$count];

                        $form_collect['trade']                   =  $object['trade'][$count];

                        // $form_collect['work_description']                   =  $object['work_description'][$count];

                        $form_collect['work_description'] = isset($object['work_description'][$count]) ? $object['work_description'][$count] : null;

                        $daily_report_worker->addDailyReportWorkers($form_collect);
                    }
                }


                //add more visitor while updating

                if (isset($object['daily_report_visitor']) > 0) {

                    foreach ($object['daily_report_visitor'] as $key => $value) {

                        $count = count($object['vistor_ids']) + $key;

                        $form_collect['daily_report_id']         =  $daily_report->id;;

                        $form_collect['visitor_name']            =  $object['visitor_name'][$count];;

                        $form_collect['representing']            =  $object['representing'][$count];

                        $form_collect['visitor_date']            =  $object['visitor_date'][$count];


                        $daily_report_visitor->addDailyReportVistors($form_collect);
                    }
                }
            }

            return with($daily_report);
        });
    }

    public function updateApiDailyReport($object)
    {

        return DB::transaction(function () use ($object) {

            $daily_report = $this->getDailyReportById($object['daily_report_id']);

            if (isset($daily_report->id)) {

                $daily_report->title                = $object['title'];

                $daily_report->date                 = $object['date'];

                $daily_report->weather              = $object['weather'];

                $daily_report->weather_scale        = $object['weather_scale'];

                $daily_report->weather_condition    = $object['weather_condition'];

                $daily_report->description          = $object['description'];

                $daily_report->weather_address              = $object['weather_address'] ?? null;

                $daily_report->update();


                if (isset($object['worker_ids']) && count(array_filter($object['worker_ids'])) > 0) {
                    $daily_report_worker = new DailyReportWorker();
                    // Update daily report worker
                    $daily_report_worker->updateApiDailyReportWorker($object);
                } else {
                    $daily_report_worker = new DailyReportWorker();
                    $daily_report_worker->addDailyReportWorkersIfNotExist($object);
                }

                if (isset($object['vistor_ids']) && count(array_filter($object['vistor_ids'])) > 0) {
                    $daily_report_visitor = new DailyReportVisitor();
                    // Update daily report visitor
                    $daily_report_visitor->updateApiDailyReportVisitor($object);
                } else {
                    $daily_report_visitor = new DailyReportVisitor();
                    $daily_report_visitor->addDailyReportVisitorsIfNotExist($object);
                }

                // if (isset($object['worker_ids']) && count(array_filter($object['worker_ids'])) > 0) {

                //     $daily_report_worker                      = new DailyReportWorker();
                //     //update daily report worker 

                //     $daily_report_worker->updateApiDailyReportWorker($object);
                // }
                // else{
                //     $daily_report_worker                      = new DailyReportWorker();

                //     $daily_report_worker->addDailyReportWorkersIfNotExist($object);
                // }

                // if (isset($object['vistor_ids']) && count(array_filter($object['vistor_ids'])) > 0) {


                //     $daily_report_visitor                     = new DailyReportVisitor();

                //     //update daily report visitor
                //     $daily_report_visitor->updateApiDailyReportVisitor($object);
                // }
                // else{
                //     $daily_report_visitor                     = new DailyReportVisitor();

                //     $daily_report_worker->addDailyReportVisitorsIfNotExist($object);
                // }

                //link system file with generic table
                if (isset($object['rendom_id'])) {

                    $inputs['generic_table'] = $this->getGenericTable();

                    $inputs['generic_table_id'] = $daily_report->id;

                    $inputs['rendom_id'] = $object['rendom_id'];

                    $system_file = new SystemFile;

                    $system_file->linkSystemFileswithGenericTable($inputs);
                }
            }

            return with($daily_report);
        });
    }

    public function deleteDailyReport($object)
    {
        return DB::transaction(function () use ($object) {

            $daily_report = $this->getDailyReportById($object['daily_report_id']);

            if (isset($daily_report->id)) {

                $system_files = $daily_report->systemFiles()->get();

                foreach ($system_files as $file) {
                    // Use helper to delete from B2
                    CH::deleteFileB2($file->file_path);

                    // Delete the record from the database
                    $file->delete();
                }

                $daily_report->delete();
            }

            return with($daily_report);
        });
    }

    public function getLatestFiveDailyReportsByProjectIds(array $projectIds)
    {
        return DailyReport::whereIn('project_id', $projectIds) // Filter DailyReport by project IDs
            ->latest()                                // Order by most recent DailyReport
            ->take(5)                                 // Limit to the latest 5 DailyReport
            ->with(['project:id,name'])                         // Eager load the project relationship
            ->get(['id', 'project_id', 'title', 'created_at']);                                  // Retrieve the data
    }

    public function getLatestFiveDailyReportsByProjectId($projectId)
    {
        $dailyReportsQuery = DailyReport::query()
            ->latest()
            ->take(5)
            ->with(['project:id,name']);

        if ($projectId) {
            $dailyReportsQuery->where('project_id', $projectId);
        }

        $dailyReports = $dailyReportsQuery->get(['id', 'project_id', 'title', 'created_at']);

        return $dailyReports;
    }

    //For Dashboard Start
    // public function getDailyReportsCount()
    // {
    //     return DailyReport::where('company_id', CH::getCompanyId())
    //         ->count();
    // }

    public function getDailyReportsCount()
    {
        $project = new Project();

        // Get the list of projects
        $project_list = $project->getProjects();

        $total_daily_reports = 0;

        if (count($project_list) > 0) {
            foreach ($project_list as $project) {
                // Get the list of daily reports for each project
                $daily_reports = $this->getDailyReportsProjectId($project->id);

                // Count all daily reports for the current project
                $total_daily_reports += $daily_reports->count();
            }
        }

        return $total_daily_reports;
    }


    public function getLastMonthDailyReportsCount()
    {
        return DailyReport::where('company_id', CH::getCompanyId())
            ->whereBetween('created_at', [
                now()->subMonth()->startOfMonth(),
                now()->subMonth()->endOfMonth()
            ])
            ->count();
    }
    //For Dashboard End

    public function createdBy()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }

    public function dailyReportVistors()
    {
        return $this->hasMany('App\Models\DailyReportVisitor', 'daily_report_id');
    }
    public function dailyReportWorkers()
    {
        return $this->hasMany('App\Models\DailyReportWorker', 'daily_report_id');
    }

    public function project()
    {
        return $this->belongsTo('App\Models\Project'::class);
    }

    public function systemFiles()
    {
        return $this->hasMany(SystemFile::class, 'generic_table_id')->where('generic_table', CH::filesGenericTables()[17]);
    }

    public function getDailyReportsCountByProject($project_id)
    {
        return $this->where('project_id', $project_id)
            ->count();
    }
}
