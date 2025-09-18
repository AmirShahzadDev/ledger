<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DailyReportWorker extends Model
{
    use HasFactory;


    public function addDailyReportWorkers($object)
    {
        // Validate inputs before saving
        if (
            !empty($object['daily_report_id']) &&
            !empty($object['sub_contractor_id']) &&
            !empty($object['total_workers']) &&
            !empty($object['trade'])
        ) {

            $daily_report_worker = new DailyReportWorker();

            $daily_report_worker->daily_report_id = $object['daily_report_id'];
            $daily_report_worker->sub_contractor_id = $object['sub_contractor_id'];
            $daily_report_worker->total_workers = $object['total_workers'];
            $daily_report_worker->trade = $object['trade'];
            $daily_report_worker->work_description = $object['work_description'];


            $daily_report_worker->save();
        }
    }


    public function addDailyReportWorkersIfNotExist($object)
    {
        // Validate the structure of inputs
        if (
            !empty($object['daily_report_id']) &&
            isset($object['sub_contractor_id']) &&
            isset($object['total_workers']) &&
            isset($object['trade'])
        ) {
            // Loop through the provided data if they are arrays
            foreach ($object['sub_contractor_id'] as $index => $sub_contractor_id) {
                // Skip invalid entries
                if (
                    empty($sub_contractor_id) ||
                    empty($object['total_workers'][$index]) ||
                    empty($object['trade'][$index])
                ) {
                    continue;
                }

                $daily_report_worker = new DailyReportWorker();

                $daily_report_worker->daily_report_id = $object['daily_report_id'];
                $daily_report_worker->sub_contractor_id = $sub_contractor_id;
                $daily_report_worker->total_workers = $object['total_workers'][$index];
                $daily_report_worker->trade = $object['trade'][$index];
                $daily_report_worker->work_description = $object['work_description'][$index];

                $daily_report_worker->save();
            }
        }
    }



    // public function updateDailyReportWorker($object)
    // {


    //     $is_update = false;

    //     foreach ($object['worker_ids'] as $key => $worker_id) {


    //         $daily_report_worker = $this->getDailyReportWorkById($object['worker_ids'][$key]);

    //         if (isset($daily_report_worker->id)) {

    //             $daily_report_worker->sub_contractor_id = $object['sub_contractor_id'][$key];

    //             $daily_report_worker->total_workers = $object['total_workers'][$key];

    //             $daily_report_worker->trade = $object['trade'][$key];


    //             $daily_report_worker->update();

    //             $is_update = true;
    //         }
    //     }

    //     return with($is_update);
    // }


    public function updateDailyReportWorker($object)
    {
        $is_update = false;

        foreach ($object['worker_ids'] as $key => $worker_id) {
            // Check if all fields for this worker are valid
            if (
                !empty($worker_id) &&
                !empty($object['sub_contractor_id'][$key]) &&
                !empty($object['total_workers'][$key]) &&
                !empty($object['trade'][$key])
            ) {

                $daily_report_worker = $this->getDailyReportWorkById($worker_id);

                if (isset($daily_report_worker->id)) {
                    $daily_report_worker->sub_contractor_id = $object['sub_contractor_id'][$key];
                    $daily_report_worker->total_workers = $object['total_workers'][$key];
                    $daily_report_worker->trade = $object['trade'][$key];
                    $daily_report_worker->work_description = $object['work_description'][$key];

                    $daily_report_worker->update();
                    $is_update = true;
                }
            }
        }

        return $is_update;
    }

    public function updateApiDailyReportWorker($object)
    {
        $is_update = false;

        foreach ($object['worker_ids'] as $key => $worker_id) {
            // Validate required fields for each worker
            if (
                !empty($object['daily_report_id']) &&
                !empty($object['sub_contractor_id'][$key]) &&
                !empty($object['total_workers'][$key]) &&
                !empty($object['trade'][$key])
            ) {
                // Check if the worker exists
                $daily_report_worker = $this->getDailyReportWorkById($worker_id);

                if ($daily_report_worker) {
                    // Update existing worker record
                    $daily_report_worker->sub_contractor_id = $object['sub_contractor_id'][$key];
                    $daily_report_worker->total_workers = $object['total_workers'][$key];
                    $daily_report_worker->trade = $object['trade'][$key];
                    $daily_report_worker->work_description = $object['work_description'][$key];
                    $daily_report_worker->update();
                } else {
                    // Insert new worker record
                    $new_worker = new DailyReportWorker();
                    $new_worker->daily_report_id = $object['daily_report_id'];
                    $new_worker->sub_contractor_id = $object['sub_contractor_id'][$key];
                    $new_worker->total_workers = $object['total_workers'][$key];
                    $new_worker->trade = $object['trade'][$key];
                    $new_worker->work_description = $object['work_description'][$key];
                    
                    $new_worker->save();
                }
                $is_update = true;
            }
        }

        return $is_update;
    }

    // public function updateApiDailyReportWorker($object)
    // {
    //     $is_update = false;

    //     foreach ($object['worker_ids'] as $key => $worker_id) {

    //         // Check if the worker exists
    //         $daily_report_worker = $this->getDailyReportWorkById($worker_id);

    //         if ($daily_report_worker) {
    //             // Update existing worker record
    //             $daily_report_worker->sub_contractor_id = $object['sub_contractor_id'][$key];
    //             $daily_report_worker->total_workers = $object['total_workers'][$key];
    //             $daily_report_worker->trade = $object['trade'][$key];
    //             $daily_report_worker->update();
    //             $is_update = true;
    //         } else {
    //             // Insert new worker record
    //             $new_worker = new DailyReportWorker();
    //             $new_worker->daily_report_id = $object['daily_report_id'];
    //             $new_worker->sub_contractor_id = $object['sub_contractor_id'][$key];
    //             $new_worker->total_workers = $object['total_workers'][$key];
    //             $new_worker->trade = $object['trade'][$key];
    //             $new_worker->save();
    //             $is_update = true;
    //         }
    //     }

    //     return $is_update;
    // }


    public function deleteDailyReportWorker($object)
    {
        return DB::transaction(function () use ($object) {
            $daily_report_worker = $this->getDailyReportWorkById($object['worker_id']);
            if (isset($daily_report_worker->id)) {
                $daily_report_worker->delete();
            }

            return with($daily_report_worker);
        });
    }

    public function getDailyReportWorkers($object)
    {
        $daily_report_workers = DailyReportWorker::where('sub_contractor_id', $object['sub_contractor_id'])->get();

        return with($daily_report_workers);
    }

    public function getDailyReportWorkById($worker_id)
    {
        return DailyReportWorker::where('id', $worker_id)->first();
    }
}
