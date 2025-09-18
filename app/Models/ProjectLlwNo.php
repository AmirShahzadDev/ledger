<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

use DB;

class ProjectLlwNo extends Model
{
    use HasFactory;

    protected $table = 'project_llw_nos';

    protected $guarded = [];

    public function addProjectLlwNos($object, $project_id)
    {
        return DB::transaction(function () use ($object, $project_id) {


            if (isset($object['llw_no'])) {

                foreach ($object['llw_no'] as $llw_no) {
                    $project_Llw_no = new ProjectLlwNo();

                    $project_Llw_no->llw_no = $llw_no;
                    $project_Llw_no->project_id = $project_id;
                    $project_Llw_no->save();
                }
            }
        });
    }


    public function updateProjectLlwNos($object)
    {
        return DB::transaction(function () use ($object) {

            $is_update = false;

            // Handle deletions if any
            if (isset($object['deleted_llw_ids']) && !empty($object['deleted_llw_ids'])) {
                foreach ($object['deleted_llw_ids'] as $deleted_id) {
                    $this->getById($deleted_id)->delete();
                    $is_update = true;
                }
            }

            foreach ($object['old_llw_no'] as $key => $llw_id) {

                if (!isset($object['llw_ids'][$key])) {
                    continue; // Skip this iteration if no matching 'llw_ids' key
                }

                $project_llw_no = $this->getById($object['llw_ids'][$key]);

                if (isset($project_llw_no->id)) {

                    $project_llw_no->llw_no = $object['old_llw_no'][$key];

                    $project_llw_no->update();

                    $is_update = true;
                }
            }

            return with($is_update);
        });
    }
    public function deleteProjectLlw($project_Llw)
    {
        return DB::transaction(function () use ($project_Llw) {

            foreach ($project_Llw as $project_llws) {
                $project_llws->delete();
            }
        });
    }
    public function getById($id)
    {
        return ProjectLlwNo::where('id', $id)->first();
    }

    public function deleteProjectLlwNo($project_Llw_no)
    {
        return DB::transaction(function () use ($project_Llw_no) {
            return $project_Llw_no->delete();
        });
    }
}
