<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use DB;
use CH;
use Symfony\Component\HttpFoundation\FileBag;

class ProjectCheckList extends Model
{
    use HasFactory;


    public function getProjectCheckLisForYajra($project_id)
    {
        return  ProjectCheckList::where('project_id', $project_id)->orderBy('id', 'desc')->get();
    }

    public function getProjectCheckListById($id)
    {
        return ProjectCheckList::where('id', $id)->first();
    }

    public function addProjectCheckList($object)
    {
        return DB::transaction(function () use ($object) {

            $project_check_list = new ProjectCheckList;

            $project_check_list->project_id = $object['project_id'];

            $project_check_list->company_id = $object['company_id'];

            $project_check_list->description = $object['description'];

            $project_check_list->due_date = $object['due_date'];

            $project_check_list->reminder_date = $object['reminder_date'];

            $project_check_list->save();


            if (isset($project_check_list->id)) {

                $system_file = new SystemFile;

                $object['generic_table'] = CH::filesGenericTables()[19];  //project_check_lists

                $object['generic_table_id'] = $project_check_list->id;

                $object['project_id'] = $project_check_list->project_id;

                $object['type'] = 'Request';

                $object['file_status'] = true;

                $system_file_ids = $system_file->uploadSystemFiles($object);

              

            }

            return with($project_check_list);
        });
    }

    public function updateProjectCheckList($object)
    {

        return DB::transaction(function () use ($object) {

            $project_check_list = $this->getProjectCheckListById($object['project_check_list_id']);

            if (isset($project_check_list->id)) {

                $project_check_list->description = $object['description'];

                $project_check_list->due_date = $object['due_date'];

                $project_check_list->reminder_date = $object['reminder_date'];

                $project_check_list->save();
            }


            if (isset($project_check_list->id) && isset($object['files']) && is_array($object['files']) && count($object['files']) > 0) {


                $system_file = new SystemFile;

                $object['generic_table'] = CH::filesGenericTables()[19]; //project_check_lists

                $object['generic_table_id'] = $project_check_list->id;

                $object['project_id'] = $project_check_list->project_id;

                $object['type'] = 'Request';

                $object['file_status'] = true;

                $system_file->uploadSystemFiles($object);

                
            }


            return with($project_check_list);
        });
    }

    public function deleteProjectCheckList($project_check_list_id)
    {
        return DB::transaction(function () use ($project_check_list_id) {

            $project_check_list = $this->getProjectCheckListById($project_check_list_id);

            if (isset($project_check_list->id)) {

                $project_check_list->delete();
            }

            return with($project_check_list);
        });
    }

    public function systemFiles()
    {
        return $this->hasMany(SystemFile::class, 'generic_table_id')->where('generic_table', CH::filesGenericTables()[19]);
    }
}
