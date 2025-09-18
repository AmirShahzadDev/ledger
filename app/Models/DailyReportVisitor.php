<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DailyReportVisitor extends Model
{
    use HasFactory;

    public function addDailyReportVistors($object)
    {
        // Validate required fields
        if (
            !empty($object['daily_report_id']) &&
            !empty($object['visitor_name']) &&
            !empty($object['representing']) &&
            !empty($object['visitor_date'])
        ) {
            $daily_report_visitor = new DailyReportVisitor();

            $daily_report_visitor->daily_report_id = $object['daily_report_id'];
            $daily_report_visitor->visitor_name = $object['visitor_name'];
            $daily_report_visitor->representing = $object['representing'];
            $daily_report_visitor->visitor_date = $object['visitor_date'];

            $daily_report_visitor->save();

            return $daily_report_visitor; // Return the saved model instance if needed
        }

        return null; // Return null if the input is invalid
    }


    public function addDailyReportVisitorsIfNotExist($object)
    {
        // Validate the structure of inputs
        if (
            !empty($object['daily_report_id']) &&
            isset($object['visitor_name']) &&
            isset($object['representing']) &&
            isset($object['visitor_date'])
        ) {
            $savedVisitors = [];

            // Loop through the provided visitor data
            foreach ($object['visitor_name'] as $index => $visitor_name) {
                // Skip invalid entries
                if (
                    empty($visitor_name) ||
                    empty($object['representing'][$index]) ||
                    empty($object['visitor_date'][$index])
                ) {
                    continue;
                }

                $daily_report_visitor = new DailyReportVisitor();

                $daily_report_visitor->daily_report_id = $object['daily_report_id'];
                $daily_report_visitor->visitor_name = $visitor_name;
                $daily_report_visitor->representing = $object['representing'][$index];
                $daily_report_visitor->visitor_date = $object['visitor_date'][$index];

                $daily_report_visitor->save();

                // Collect saved visitors if needed
                $savedVisitors[] = $daily_report_visitor;
            }

            return $savedVisitors; // Return an array of saved visitors if needed
        }

        return null; // Return null if the input is invalid
    }


    public function updateDailyReportVisitor($object)
    {
        $is_update = false;

        foreach ($object['vistor_ids'] as $key => $vistor_id) {
            // Validate required fields for the current visitor
            if (
                !empty($object['visitor_name'][$key]) &&
                !empty($object['representing'][$key]) &&
                !empty($object['visitor_date'][$key])
            ) {
                // Find the existing visitor record by ID
                $daily_report_visitor = $this->getDailyReportVisitorById($vistor_id);

                if ($daily_report_visitor) {
                    // Update the visitor record
                    $daily_report_visitor->visitor_name = $object['visitor_name'][$key];
                    $daily_report_visitor->representing = $object['representing'][$key];
                    $daily_report_visitor->visitor_date = $object['visitor_date'][$key];

                    $daily_report_visitor->update();
                    $is_update = true;
                }
            }
        }

        return $is_update;
    }



    // public function addDailyReportVistors($object)
    // {

    //     $daily_report_visitor                       = new DailyReportVisitor();

    //     $daily_report_visitor->daily_report_id      = $object['daily_report_id'];

    //     $daily_report_visitor->visitor_name         = $object['visitor_name'];

    //     $daily_report_visitor->representing         = $object['representing'];

    //     $daily_report_visitor->visitor_date         = $object['visitor_date'];

    //     $daily_report_visitor->save();
    // }

    // public function updateDailyReportVisitor($object)
    // {
    //     $is_update = false;

    //     foreach ($object['vistor_ids'] as $key => $vistor_id) {

    //         $daily_report_visitor  = $this->getDailyReportVisitorById($object['vistor_ids'][$key]);


    //         if (isset($daily_report_visitor->id)) {


    //             $daily_report_visitor->visitor_name = $object['visitor_name'][$key];

    //             $daily_report_visitor->representing = $object['representing'][$key];

    //             $daily_report_visitor->visitor_date = $object['visitor_date'][$key];


    //             $daily_report_visitor->update();

    //             $is_update = true;
    //         }
    //     }

    //     return with($is_update);
    // }

    // public function updateApiDailyReportVisitor($object)
    // {
    //     $is_update = false;

    //     foreach ($object['vistor_ids'] as $key => $visitor_id) {
    //         // Check if the visitor exists
    //         $daily_report_visitor = $this->getDailyReportVisitorById($visitor_id);

    //         if ($daily_report_visitor) {
    //             // Update existing visitor record
    //             $daily_report_visitor->visitor_name = $object['visitor_name'][$key];
    //             $daily_report_visitor->representing = $object['representing'][$key];
    //             $daily_report_visitor->visitor_date = $object['visitor_date'][$key];
    //             $daily_report_visitor->update();
    //             $is_update = true;
    //         } else {
    //             // Insert new visitor record
    //             $new_visitor = new DailyReportVisitor();
    //             $new_visitor->daily_report_id = $object['daily_report_id'];
    //             $new_visitor->visitor_name = $object['visitor_name'][$key];
    //             $new_visitor->representing = $object['representing'][$key];
    //             $new_visitor->visitor_date = $object['visitor_date'][$key];
    //             $new_visitor->save();
    //             $is_update = true;
    //         }
    //     }

    //     return $is_update;
    // }


    public function updateApiDailyReportVisitor($object)
    {
        $is_update = false;

        foreach ($object['vistor_ids'] as $key => $visitor_id) {
            // Validate required fields for each visitor
            if (
                !empty($object['daily_report_id']) &&
                !empty($object['visitor_name'][$key]) &&
                !empty($object['representing'][$key]) &&
                !empty($object['visitor_date'][$key])
            ) {
                // Check if the visitor exists
                $daily_report_visitor = $this->getDailyReportVisitorById($visitor_id);

                if ($daily_report_visitor) {
                    // Update existing visitor record
                    $daily_report_visitor->visitor_name = $object['visitor_name'][$key];
                    $daily_report_visitor->representing = $object['representing'][$key];
                    $daily_report_visitor->visitor_date = $object['visitor_date'][$key];
                    $daily_report_visitor->update();
                } else {
                    // Insert new visitor record
                    $new_visitor = new DailyReportVisitor();
                    $new_visitor->daily_report_id = $object['daily_report_id'];
                    $new_visitor->visitor_name = $object['visitor_name'][$key];
                    $new_visitor->representing = $object['representing'][$key];
                    $new_visitor->visitor_date = $object['visitor_date'][$key];
                    $new_visitor->save();
                }
                $is_update = true;
            }
        }

        return $is_update;
    }



    public function deleteDailyReportVisitor($object)
    {
        return DB::transaction(function () use ($object) {

            $daily_report_visitor = $this->getDailyReportVisitorById($object['visitor_id']);

            if (isset($daily_report_visitor->id)) {

                $daily_report_visitor->delete();
            }

            return with($daily_report_visitor);
        });
    }

    public function getDailyReportVisitorById($daily_report_visitor_id)
    {

        return DailyReportVisitor::where('id', $daily_report_visitor_id)->first();
    }
}
