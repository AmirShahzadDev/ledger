<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Laravel\Prompts\Progress;
use CH;

class ProgressPhoto extends Model
{
    use HasFactory;


    public function getProgressPhotosByProjectId($project_id)
    {
        return ProgressPhoto::where('project_id', $project_id)->orderBy('id', 'Desc')->get();
    }

    public function getProgressPhotosByProjectIdAndByCompanyId($project_id, $company_id)
    {
        return ProgressPhoto::where('project_id', $project_id)->where('company_id', $company_id)->orderBy('id', 'Desc')->get();
    }

    public function addProgressPhotos($object)
    {
        return DB::transaction(function () use ($object) {

            $progress_photo               =     new ProgressPhoto();

            $progress_photo->company_id   =     $object['company_id'];

            $progress_photo->user_id      =     $object['user_id'];

            $progress_photo->project_id   =     $object['project_id'];

            $progress_photo->date         =     $object['date'];

            $progress_photo->description  =     $object['description'];

            $progress_photo->save();

            if (isset($object['rendom_id'])) {

                $inputs['generic_table']        = $object['generic_table'];

                $inputs['generic_table_id']     = $progress_photo->id;

                $inputs['rendom_id']            = $object['rendom_id'];

                $system_file                    = new SystemFile;

                $system_file->linkSystemFileswithGenericTable($inputs);
            }


            return  with($progress_photo);
        });
    }


    public function addApiProgressPhotos($object)
    {
        return DB::transaction(function () use ($object) {

            $progress_photo               =     new ProgressPhoto();

            $progress_photo->company_id   =     $object['company_id'];

            $progress_photo->user_id      =     $object['user_id'];

            $progress_photo->project_id   =     $object['project_id'];

            $progress_photo->date         =     $object['date'];

            $progress_photo->description  =     $object['description'];

            $progress_photo->save();

            // if (isset($object['rendom_id'])) {

            //     $inputs['generic_table']        = $object['generic_table'];

            //     $inputs['generic_table_id']     = $progress_photo->id;

            //     $inputs['rendom_id']            = $object['rendom_id'];

            //     $system_file                    = new SystemFile;

            //     $system_file->linkSystemFileswithGenericTable($inputs);
            // }


            return  with($progress_photo);
        });
    }

    public function getProgressPhotosAndFilesByProjectIds($projectIds)
    {
        return SystemFile::join('progress_photos', function ($join) {
            $join->on('progress_photos.id', '=', \DB::raw('CAST(system_files.generic_table_id AS BIGINT)'))
                ->where('system_files.generic_table', '=', CH::filesGenericTables()[16]);
        })
            ->whereIn('progress_photos.project_id', $projectIds)
            ->select('progress_photos.project_id', 'system_files.file_url', 'system_files.file_path')
            ->get();
    }
    
    public function getProgressPhotosAndFilesByProjectId($projectId)
    {
        return SystemFile::join('progress_photos', function ($join) {
            $join->on('progress_photos.id', '=', \DB::raw('CAST(system_files.generic_table_id AS BIGINT)'))
                ->where('system_files.generic_table', '=', CH::filesGenericTables()[16]);
        })
            ->when($projectId, function ($query, $projectId) {
                $query->where('progress_photos.project_id', $projectId);
            })
            ->select('progress_photos.project_id', 'system_files.file_url', 'system_files.file_path')
            ->get();
    }
    

    public function getProgresPhotoById($progress_photo_id)
    {
        return ProgressPhoto::where('id', $progress_photo_id)->first();
    }

    public function getProgresPhotosByProjectId($project_id)
    {
        return ProgressPhoto::where('project_id', $project_id)->get();
    }

    public function updateProgresPhoto($object)
    {
        return DB::transaction(function () use ($object) {

            $progress_photo = $this->getProgresPhotoById($object['progress_photo_id']);

            if (isset($progress_photo->id)) {

                $progress_photo->date               =    $object['date'];

                $progress_photo->description        =     $object['description'];

                $progress_photo->update();
            }
            return  with($progress_photo);
        });
    }

    public function updateApiProgresPhoto($object)
    {
        return DB::transaction(function () use ($object) {

            $progress_photo = $this->getProgresPhotoById($object['progress_photo_id']);

            if (isset($progress_photo->id)) {

                $progress_photo->date               =    $object['date'];

                $progress_photo->description        =     $object['description'];

                $progress_photo->update();

                // if (isset($object['rendom_id'])) {

                //     $inputs['generic_table']        = $object['generic_table'];

                //     $inputs['generic_table_id']     = $progress_photo->id;

                //     $inputs['rendom_id']            = $object['rendom_id'];

                //     $system_file                    = new SystemFile;

                //     $system_file->linkSystemFileswithGenericTable($inputs);
                // }
            }

            return  with($progress_photo);
        });
    }

    public function deleteProgresPhoto($object)
    {
        return DB::transaction(function () use ($object) {

            $progress_photo = $this->getProgresPhotoById($object['progress_photo_id']);

            if (isset($progress_photo->id)) {

                // Get all associated files
                $system_files = $progress_photo->systemFiles;

                foreach ($system_files as $file) {

                    // Use helper to delete from B2
                    CH::deleteFileB2($file->file_path);

                    // Delete the record from the database
                    $file->delete();
                }

                $progress_photo->delete();
            }

            return with($progress_photo);
        });
    }


    public function createdBy()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }

    public function systemFiles()
    {
        return $this->hasMany(SystemFile::class, 'generic_table_id')->where('generic_table', CH::filesGenericTables()[16]);
    }


    public function getProgressPhotosCountByProject($project_id)
    {
        return $this->where('project_id', $project_id)
            ->where('company_id', CH::getCompanyId())
            ->count();
    }

    public function getTotalProgressPhotosCount()
    {
        return $this->count();
    }

    public function getProgressPhotosCount()
    {
        $project = new Project();

        // Get the list of projects
        $project_list = $project->getProjects();

        $total_progress_photos = 0;

        if (count($project_list) > 0) {
            foreach ($project_list as $project) {
                // Get the list of progress photos for each project
                $progress_photos = $this->getProgresPhotosByProjectId($project->id);

                // Count all progress photos for the current project
                $total_progress_photos += $progress_photos->count();
            }
        }

        return $total_progress_photos;
    }
}
