<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use DB;
use CH;
class ProjectPortal extends Model
{
    use HasFactory;



    public function getProjectPortalLisForYajra($project_id)
    {
        return  ProjectPortal::where('project_id', $project_id)->orderBy('id', 'desc')->get();
    }


    public function contractorInvited($id)
    {
        return DB::transaction(function() use($id){

            $project_portal = $this->getProjectPortalById($id);

            if(isset($project_portal->id)){

                ProjectPortal::where(['id'=>$id])->update(['is_invited'=>'Yes']);
            }

            return with($project_portal);
        });
    }
    public function getProjectPortalById($id)
    {
        return ProjectPortal::where('id', $id)->first();
    }



    public function addProjectPortal($object)
    {
        return DB::transaction(function () use ($object) {

            $project_portal = new ProjectPortal();

            $project_portal->project_id = $object['project_id'];

            $project_portal->company_id = $object['company_id'];

            $project_portal->description = $object['description'];

            $project_portal->title = $object['title'];

            $project_portal->due_date = $object['due_date'];

            $project_portal->save();

            if (isset($project_portal->id)) {

                $system_file = new SystemFile;

                $object['generic_table'] = CH::filesGenericTables()[20];  //project_portals

                $object['generic_table_id'] = $project_portal->id;

                $object['project_id'] = $project_portal->project_id;

                $object['type'] = 'Request';

                $object['file_status'] = true;

                $system_file_ids = $system_file->uploadSystemFiles($object);



            }

            return with($project_portal);
        });
    }

    public function UpdateProjectPortal($object)
    {

        return DB::transaction(function () use ($object) {

            $project_portal = $this->getProjectPortalById($object['project_portal_id']);

            if (isset($project_portal->id)) {

                $project_portal->description = $object['description'];

                $project_portal->title = $object['title'];

                $project_portal->due_date = $object['due_date'];

                $project_portal->save();
            }


            if (isset($project_portal->id) && isset($object['files']) && is_array($object['files']) && count($object['files']) > 0) {


                $system_file = new SystemFile;

                $object['generic_table'] = CH::filesGenericTables()[20]; //project_portal

                $object['generic_table_id'] = $project_portal->id;

                $object['project_id'] = $project_portal->project_id;

                $object['type'] = 'Request';

                $object['file_status'] = true;

                $system_file->uploadSystemFiles($object);


            }


            return with($project_portal);
        });
    }

    public function deleteProjectPortal($project_portal_id)
    {
        return DB::transaction(function () use ($project_portal_id) {

            $project_portal= $this->getProjectPortalById($project_portal_id);

            if (isset($project_portal->id)) {

                $project_portal->delete();
            }

            return with($project_portal);
        });


    }


    public function systemFiles()
    {
        return $this->hasMany(SystemFile::class, 'generic_table_id')->where('generic_table', CH::filesGenericTables()[20]);
    }

}
