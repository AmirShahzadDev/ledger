<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\ProjectWorker;
use CH;

class ProjectWageSchedule extends Model
{
    use HasFactory;

    private $project_worker;

    public function __construct()
    {
        $this->project_worker = new ProjectWorker();
    }

    public function addProjectWageSchdeule($object)
    {
        return DB::transaction(function () use ($object) {


            $project_wage_schdeule                        = new ProjectWageSchedule();

            $project_wage_schdeule->company_id            = $object['company_id'];

            $project_wage_schdeule->project_id            = $object['project_id'];

            $project_wage_schdeule->wage_schedule_id      = $object['wage_schedule_id'];

            $project_wage_schdeule->supervisode_by         = $object['supervisor_id'];

            $project_wage_schdeule->date                  = $object['date'];


            $project_wage_schdeule->save();

            if (isset($project_wage_schdeule->id)) {

                $object['project_wage_schdeule_id'] = $project_wage_schdeule->id;

                $this->project_worker->addProjectWorker($object);
            }
            return with($project_wage_schdeule);
        });
    }

    public function updateProjectSupervisor($object)
    {
        return DB::transaction(function () use ($object) {

            $project_wage_schedule = $this->getProjectWageSchdeuleById($object['project_wage_schedule_id']);
           
            if (isset($project_wage_schedule->id)) {


                $project_wage_schedule->supervisode_by         = $object['supervisor_id'];

                $project_wage_schedule->date                  = $object['date'];

                $project_wage_schedule->save();
            }

            return with($project_wage_schedule);
        });
    }

    public function getProjectWorkerListForYajra($project_id)
    {

        return ProjectWageSchedule::where('project_id', $project_id)->orderBy('id', 'DESC')->get();
    }

    public function deleteProjectWageSchedule($project_wage_schedule_id)
    { 
      
        return $this->getProjectWageSchdeuleById($project_wage_schedule_id)->delete();
    }
   
    public function getProjectWageSchdeuleById($id)
    {
        return ProjectWageSchedule::where('id', $id)->first();
    }
  
   

    public function ProjectWorkers()
    {
        return $this->hasMany('App\Models\ProjectWorker', 'project_wage_schdeule_id');
    }

    public function supervisodBy()
    {
        return $this->belongsTo('App\Models\User', 'supervisode_by')->withDefault();
    }
}
