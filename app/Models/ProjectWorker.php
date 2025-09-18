<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use CH;
use DB;
use App\Models\WageSchdeule;

class ProjectWorker extends Model
{
    use HasFactory;



    public function addProjectWorker($object)
    {

        return DB::transaction(function () use ($object) {

            if (isset($object['worker_id'])) {

                foreach ($object['worker_id'] as $worker) {

                    $project_worker = new ProjectWorker;

                    if (isset($object['trade'])) {

                        $project_worker->wage_id            = $object['trade'];
                    }

                    $project_worker->project_wage_schdeule_id = $object['project_wage_schdeule_id'];

                    $project_worker->worker_id               = $worker;


                    if (isset($object['start_time'])) {

                        $project_worker->start_time     = $object['start_time'];
                    }

                    if (isset($object['end_time'])) {

                        $project_worker->end_time       = $object['end_time'];
                    }


                    if (isset($object['deduct_time'])) {

                        $project_worker->deduct_time    = $object['deduct_time'];
                    }

                    $project_worker->save();
                }
            }


            return with($project_worker);
        });
    }

    public function updateProjectWorker($object)
    {
        return DB::transaction(function () use ($object) {

            $project_worker = $this->getProjectWorkerById($object['worker_id']);

            if (isset($project_worker->id)) {

                if (isset($object['trade'])) {

                    $project_worker->wage_id        = $object['trade'];
                }

                if (isset($object['wage_schedule_id'])) {

                    $project_worker->wage_schedule_id = $object['wage_schedule_id'];
                }
                if (isset($object['worker'])) {

                    $project_worker->worker_id      = $object['worker'];
                }
                if (isset($object['supervisor'])) {

                    $project_worker->supervisode_by = $object['supervisor'];
                }

                if (isset($object['start_time'])) {

                    $project_worker->start_time     = $object['start_time'];
                }

                if (isset($object['end_time'])) {

                    $project_worker->end_time       = $object['end_time'];
                }

                if (isset($object['date'])) {

                    $project_worker->date           = $object['date'];
                }

                if (isset($object['deduct_time'])) {

                    $project_worker->deduct_time    = $object['deduct_time'];
                }

                $project_worker->save();
            }

            return with($project_worker);
        });
    }


    public function deleteProjectWorkforce($id)
    {
          
        return ProjectWorker::where('id', $id)->delete();
    }

    public function getProjectWorkersByDate($date)
    {
        return ProjectWorker::where(['date' => $date] + CH::getGenericCondition())->with('wage', 'worker', 'wageSchedule')->orderBy('id', 'Desc')->get();
    }

    public function getProjectWorkerById($id)
    {
        return ProjectWorker::where('id', $id)->first();
    }



    public function wage()
    {
        return $this->belongsTo('App\Models\Wage', 'wage_id')->withDefault();
    }

    public function worker()
    {
        return $this->belongsTo('App\Models\Worker', 'worker_id')->withDefault();
    }

    public function projectWageSchedule()
    {
        return $this->belongsTo('App\Models\ProjectWageSchedule', 'project_wage_schdeule_id')->withDefault();
    }
}
