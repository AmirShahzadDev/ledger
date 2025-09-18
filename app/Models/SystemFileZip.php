<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use CH;
use DB;
use App\Models\Project;

class SystemFileZip extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'generic_table',
        'generic_table_id',
        'company_id',
        'rendom_id',
        'file_name',
        'file_path',
        'file_size',
        'file_type',
        'file_url',
        'file_status',
        'type',
        'description',
        'created_at',
        'updated_at'
    ];

    public function uploadSystemZipFileToB2($object)
    {

        // VERIFIED WITH B2
        return DB::transaction(function () use ($object) {

            $flag = false;

            $project = new Project;

            $project_name = '';

            if (isset($object['project_id'])) {

                $project = $project->getProjectById($object['project_id']);

                if (isset($project->id)) {

                    $project_name = $project->name;
                }
            }


            if (isset($object['root_folder_name'])) {

                $root_folder_name = $object['root_folder_name'];
            } else {
                $root_folder_name = '';
            }

            $rendom_id = null;

            if (isset($object['rendom_id'])) {

                $rendom_id = $object['rendom_id'];
            }

            $file = $object['files'];

            $file_size = $file->getSize(); // in bytes

            $prefix = $object['prefix'];

            // Check storage limit Start
            // $storageCheck = $this->canUploadFile(auth()->user(), $file_size);
            // dd($storageCheck);
            //End

            $b2_destination = CH::getB2FilePath($object['generic_table'], $project_name, $root_folder_name);

            $file_status = false;

            if (isset($object['file_status'])) {
                $file_status = $object['file_status'];
            }

            $extension = strtolower($file->getClientOriginalExtension());

            $file_type =  $extension ?? null;

            $file_info = CH::uploadZipFileB2($file, $b2_destination, '', $prefix);

            $file_url = CH::getFileB2($file_info['b2_destination']);

            $file_name = $file_info['file_name'];

            $size_in_mbs = $file_size / 1048576; // 1MB = 1048576 KB

            $description = null;

            $type = false;

            if (isset($object['type'])) {
                $type = $object['type'];
            }

            if (isset($object['file_description'])) {

                // $description = $object['file_description'][$key];
                $description = $object['file_description'];
            }

            $fileRecord = SystemFileZip::create([

                'user_id'           => $object['user_id'],

                'generic_table'     => $object['generic_table'],

                'generic_table_id'  => $object['generic_table_id'],

                'company_id' => isset($object['company_id']) ? $object['company_id'] : null,

                'rendom_id'         => $rendom_id,

                'file_name'         => $file_name,

                'file_path'         => $file_info['b2_destination'],

                'file_size'         => round($size_in_mbs, 2),

                'file_type'         => $file_type,

                'file_url'          => $file_url,

                'file_status'       => $file_status,

                'type'              => $type,

                'description'       => $description,

            ]);

            // Return the file 
            return $fileRecord;
        });
    }
}
