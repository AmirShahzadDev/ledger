<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

use DB;

class ProjectDesignNo extends Model
{
    use HasFactory;

    protected $table = 'project_design_nos';

    protected $guarded = [];

    public function addProjectDesignNos($object, $project_id)
    {

        return DB::transaction(function () use ($object, $project_id) {


            if (isset($object['design_no'])) {

                foreach ($object['design_no'] as $design_no) {
                    $project_design_no = new ProjectDesignNo;
                    $project_design_no->design_no = $design_no;
                    $project_design_no->project_id = $project_id;
                    $project_design_no->save();
                }
            }
        });
    }



    public function updateProjectDesignNos($object)
    {
        return DB::transaction(function () use ($object) {

            $is_update = false;

            // Handle deletions if any
            if (isset($object['deleted_design_ids']) && !empty($object['deleted_design_ids'])) {
                foreach ($object['deleted_design_ids'] as $deleted_id) {
                    $this->getById($deleted_id)->delete();
                    $is_update = true;
                }
            }

            foreach ($object['old_design_no'] as $key => $design_no) {

                if (!isset($object['design_no_ids'][$key])) {
                    continue; // Skip this iteration if no matching 'design_no_ids' key
                }

                $design_no = $this->getById($object['design_no_ids'][$key]);

                if (isset($design_no->id)) {

                    $design_no->design_no = $object['old_design_no'][$key];

                    $design_no->update();

                    $is_update = true;
                }
            }

            return with($is_update);
        });
    }
    public function deleteProjectDesign($project_design)
    {
        return DB::transaction(function () use ($project_design) {

            foreach ($project_design as $project_designs) {
                $project_designs->delete();
            }
        });
    }
    public function getById($id)
    {
        return ProjectDesignNo::where('id', $id)->first();
    }

    public function deleteProjectDesignNo($project_design_no)
    {
        return DB::transaction(function () use ($project_design_no) {
            return $project_design_no->delete();
        });
    }
}
