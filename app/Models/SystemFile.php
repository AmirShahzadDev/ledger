<?php

namespace App\Models;

use CH;
use DB;
use App\Models\Project;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\StorageTrait;

class SystemFile extends Model
{
    use HasFactory, StorageTrait;

    // protected $fillable = ['user_id', 'generic_table', 'generic_table_id', 'company_id', 'project_id', 'rendom_id', 'file_name', 'original_name', 'file_path', 'file_size', 'file_type', 'file_url', 'file_status', 'type', 'created_at', 'updated_at', 'description'];

    protected $fillable = [
        'user_id',
        'generic_table',
        'generic_table_id',
        'company_id',
        'project_id',
        'rendom_id',
        'file_name',
        'original_name',
        'file_path',
        'file_size',
        'file_size_unit',
        'file_type',
        'file_url',
        'size',
        'file_status',
        'type',
        'description',
        'is_final_file',
    ];


    // public function uploadSystemFiles($object)
    // {


    //     if (isset($object['files']) && !is_array($object['files'])) {

    //         return $this->uploadSystemFile($object);
    //     }
    //     return DB::transaction(function () use ($object) {

    //         $flag = false;

    //         $project = new Project;

    //         $project_name = '';

    //         if (isset($object['project_id'])) {
    //             $project = $project->getProjectById($object['project_id']);

    //             if (isset($project->id)) {

    //                 $project_name = $project->name;
    //             }
    //         }

    //         $rendom_id = null;

    //         if (isset($object['rendom_id'])) {

    //             $rendom_id = $object['rendom_id'];
    //         }

    //         if (isset($object['contractor_id'])) {

    //             $s3_path = getS3FilePathForApi($object['generic_table'], $object['contractor_id'], $project_name);
    //         } else {

    //             $s3_path = CH::getB2FilePath($object['generic_table'], $project_name);
    //         }

    //         $file_status = false;

    //         if (isset($object['file_status'])) {
    //             $file_status = $object['file_status'];
    //         }

    //         foreach ($object['files'] as $key => $files) {

    //             if (is_array($files)) {

    //                 foreach ($files as $key => $file) {

    //                     $fileNameWithExt = $file->getClientOriginalName();

    //                     $filename = pathinfo($file, PATHINFO_FILENAME);

    //                     $extension = $file->getClientOriginalExtension();

    //                     if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {

    //                         $file_type = 'image';
    //                     } else {

    //                         $file_type = 'not_image';
    //                     }

    //                     if (isset($object['contractor_id'])) {

    //                         $file_name = uploadFileS3ForApi($file, $s3_path, $object['contractor_id']);
    //                     } else {

    //                         $file_name = CH::uploadFileB2($file, $s3_path);
    //                     }


    //                     $file_url = getFileNB2($file_name, $s3_path);

    //                     $size = getS3FileSize($s3_path . '/' . $file_name);

    //                     $size_in_mbs = $size / 1048576; // 1MB = 1048576 KB

    //                     $description = null;

    //                     $type = false;

    //                     if (isset($object['type'])) {
    //                         $type = $object['type'];
    //                     }

    //                     if (isset($object['image_description'])) {

    //                         $description = $object['image_description'][$key];
    //                     }


    //                     $flag = SystemFile::create([

    //                         'user_id'           => $object['user_id'],

    //                         'generic_table'     => $object['generic_table'],

    //                         'generic_table_id'  => $object['generic_table_id'],

    //                         'contractor_id'     => $object['contractor_id'],

    //                         'rendom_id'         => $rendom_id,

    //                         'file_name'         => $file_name,

    //                         'file_path'         => $s3_path,

    //                         'file_size'         => round($size_in_mbs, 2),

    //                         'file_type'         => $file_type,

    //                         'file_url'          => $file_url,

    //                         'file_status'       => $file_status,

    //                         'type'              => $type,

    //                         'description'       => $description,
    //                     ]);
    //                 }
    //             } else {
    //                 $file = $files;
    //                 $file_size = $file->getSize(); // in bytes
    //                 $fileNameWithExt = $file->getClientOriginalName();

    //                 $filename = pathinfo($file, PATHINFO_FILENAME);

    //                 $extension = $file->getClientOriginalExtension();

    //                 if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {

    //                     $file_type = 'image';
    //                 } else {

    //                     $file_type = 'not_image';
    //                 }

    //                 if (isset($object['contractor_id'])) {

    //                     $file_name = uploadFileS3ForApi($file, $s3_path, $object['contractor_id']);
    //                 } else {

    //                     $file_name = CH::uploadFileB2($file, $s3_path);
    //                 }

    //                 $file_url = CH::getFileB2($file_name['b2_destination']);

    //                 $file_name = $file_name['file_name'];

    //                 $size_in_mbs = $file_size / 1048576; // 1MB = 1048576 KB

    //                 $description = null;

    //                 $type = false;

    //                 if (isset($object['type'])) {
    //                     $type = $object['type'];
    //                 }

    //                 if (isset($object['file_description'])) {

    //                     $description = $object['file_description'][$key];
    //                 }

    //                 if (isset($object['image_description'])) {

    //                     $description = $object['image_description'][$key];
    //                 }

    //                 $flag = SystemFile::create([

    //                     'user_id'           => $object['user_id'],

    //                     'generic_table'     => $object['generic_table'],

    //                     'generic_table_id'  => $object['generic_table_id'],

    //                     'company_id'        => $object['company_id'],

    //                     'rendom_id'         => $rendom_id,

    //                     'file_name'         => $file_name,

    //                     'file_path'         => $s3_path,

    //                     'file_size'         => round($size_in_mbs, 2),

    //                     'file_type'         => $file_type,

    //                     'file_url'          => $file_url,

    //                     'file_status'       => $file_status,

    //                     'type'              => $type,

    //                     'description'       => $description,


    //                 ]);
    //             }
    //         }

    //         return with($flag);
    //     });
    // }

    public function uploadSystemFiles($object)
    {

        if (isset($object['files']) && !is_array($object['files'])) {
            return $this->uploadSystemFile($object);
        }

        return DB::transaction(function () use ($object) {

            $project = new Project;

            // Initialize variables
            $project_name = '';
            $flag = false;

            // Fetch project details if project_id is provided
            if (!empty($object['project_id'])) {

                $project = $project->getProjectById($object['project_id']);

                $project_name = $project->name ?? '';
            }


            // Get random ID if provided
            $rendom_id = $object['rendom_id'] ?? null;

            if (isset($object['root_folder_name'])) {

                $root_folder_name = $object['root_folder_name'];
            } else {
                $root_folder_name = '';
            }

            // Define B2 destination
            // $b2_destination = CH::getB2FilePath($object['generic_table'], $project_name);
            $b2_destination = CH::getB2FilePath($object['generic_table'], $project_name, $root_folder_name);


            // Get file status, default to false
            $file_status = $object['file_status'] ?? false;

            // Validate if files are present
            if (empty($object['files']) || !is_array($object['files'])) {
                throw new \InvalidArgumentException('No valid files provided for upload.');
            }

            foreach ($object['files'] as $index => $file) {
                // Validate the file object
                if (!$file || !$file->isValid()) {
                    throw new \RuntimeException('Invalid file detected.');
                }

                // Determine file size and type
                $file_size = $file->getSize();
                $extension = strtolower($file->getClientOriginalExtension());
                $file_type = in_array($extension, ['jpg', 'jpeg', 'png', 'gif']) ? 'image' : 'not_image';

                // Upload file to B2
                $file_info = CH::uploadFileB2($file, $b2_destination);

                // Generate file metadata
                $file_url = CH::getFileB2($file_info['b2_destination']);
                $file_name = $file_info['file_name'];
                // $size_in_mbs = round($file_size / 1048576, 2); // Convert bytes to MB
                $size_in_mbs = $file_size / 1048576;  // 1 MB = 1,048,576 bytes

                // Get optional fields
                $description = $object['image_description'][$index] ?? null;

                $type = $object['type'] ?? false;

                // Save file record in SystemFile
                $flag = SystemFile::create([
                    'user_id' => $object['user_id'],
                    'generic_table' => $object['generic_table'],
                    'generic_table_id' => $object['generic_table_id'],
                    // 'company_id' => $object['company_id'],
                    'project_id' => $object['project_id'] ?? null,
                    'company_id' => isset($object['company_id']) ? $object['company_id'] : null,
                    'rendom_id' => $rendom_id,
                    'file_name' => $file_name,
                    'original_name'         => $file->getClientOriginalName() ?? null,
                    'file_path' => $file_info['b2_destination'],
                    'file_size' => round($size_in_mbs, 2),
                    'file_type' => $file_type,
                    'file_url' => $file_url,
                    'file_status' => $file_status,
                    'type' => $type,
                    'description' => $description,
                ]);

                // Update user storage_consumed only if file created
                // if ($flag && isset($object['user_id'])) {
                //     User::where('id', $object['user_id'])->increment('storage_consumed', round($size_in_mbs, 2));
                // }
            }

            // Return the operation status
            return $flag;
        });
    }


    public function uploadSystemFile($object)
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

            // $originalName = $file->getClientOriginalName();

            $file_size = $file->getSize(); // in bytes

            // Check storage limit Start
            // $storageCheck = $this->canUploadFile(auth()->user(), $file_size);
            // dd($storageCheck);
            //End

            $b2_destination = CH::getB2FilePath($object['generic_table'], $project_name, $root_folder_name);

            $file_status = false;

            if (isset($object['file_status'])) {
                $file_status = $object['file_status'];
            }

            // $file = $object['files'];

            // $file_size = $file->getSize(); // in bytes

            // $extension = $file->getClientOriginalExtension();

            $extension = strtolower($file->getClientOriginalExtension());

            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {

                $file_type = 'image';
            } else {

                $file_type = 'not_image';
            }

            $file_info = CH::uploadFileB2($file, $b2_destination);

            $file_url = CH::getFileB2($file_info['b2_destination']);

            $file_name = $file_info['file_name'];

            $size_in_mbs = $file_size / 1048576; // 1 MB = 1,048,576 bytes

            $description = null;

            $type = false;

            if (isset($object['type'])) {
                $type = $object['type'];
            }

            if (isset($object['file_description'])) {

                // $description = $object['file_description'][$key];
                $description = $object['file_description'];
            }

            $flag = SystemFile::create([

                'user_id'           => $object['user_id'],

                'generic_table'     => $object['generic_table'],

                'generic_table_id'  => $object['generic_table_id'],

                // 'company_id'        => $object['company_id'],

                'project_id' => $object['project_id'] ?? null,

                'company_id' => isset($object['company_id']) ? $object['company_id'] : null,

                'rendom_id'         => $rendom_id,

                'file_name'         => $file_name,

                'original_name'         => $file->getClientOriginalName() ?? null,

                'file_path'         => $file_info['b2_destination'],

                'file_size'         => round($size_in_mbs, 2),

                'file_type'         => $file_type,

                'file_url'          => $file_url,

                'file_status'       => $file_status,

                'type'              => $type,

                'description'       => $description,

            ]);

            // Update user storage_consumed only if file created
            // if ($flag && isset($object['user_id'])) {
            //     User::where('id', $object['user_id'])->increment('storage_consumed', round($size_in_mbs, 2));
            // }

            return with($flag);
        });
    }

    public function linkSystemFileswithGenericTable($object)
    {
        return DB::transaction(function () use ($object) {

            $system_files   = $this->getFilesByRendomId($object['rendom_id']);

            $flag           = false;

            $type           = false;

            if (isset($object['type'])) {
                $type       = $object['type'];
            }


            if (count($system_files) > 0) {

                foreach ($system_files as $system_file) {

                    $flag = $system_file->update([

                        'generic_table_id'  => $object['generic_table_id'],

                        'generic_table'     => $object['generic_table'],

                        'rendom_id'         => null,

                        'type'              => $type

                    ]);
                }
            }

            return with($flag);
        });
    }

    public function deleteRemainingResponseFiles($submittalId)
    {
        // Get the latest response file
        $latestResponseFile = SystemFile::where('generic_table_id', $submittalId)
            ->where('generic_table', CH::filesGenericTables()[18])
            ->where('type', CH::systemFileTypes()[1])
            ->orderBy('created_at', 'desc')
            ->first(); // This will keep the latest response file

        // Delete all response files except the latest one
        $remainingResponseFiles = SystemFile::where('generic_table_id', $submittalId)
            ->where('generic_table', CH::filesGenericTables()[18])
            ->where('type', CH::systemFileTypes()[1])
            ->where('id', '!=', optional($latestResponseFile)->id) // Exclude the latest response file
            ->get();

        foreach ($remainingResponseFiles as $file) {
            $this->deleteSystemFileById($file->id);
        }
    }

    public function deleteSystemFileById($id)
    {
        return DB::transaction(function () use ($id) {

            $file = $this->getSystemFileById($id);

            $flag = false;

            if (isset($file->id)) {

                CH::deleteFileB2($file->file_path);

                SystemFile::where('id', $id)->delete();

                $flag = true;
            }

            return with($flag);
        });
    }

    public function deleteSystemFileByUniqueIdAndFileName($object)
    {
        return DB::transaction(function () use ($object) {

            $unique_id = $object['unique_id'];
            $filename = $object['filename'];

            $file = SystemFile::where('rendom_id', $unique_id)
                ->whereNotNull('original_name')
                ->where('original_name', $filename)
                ->first();

            $flag = false;

            // Check if file exists
            if ($file) {
                // Delete the actual file if it exists
                if (isset($file->file_path) && !empty($file->file_path)) {
                    CH::deleteFileB2($file->file_path);
                }

                // Delete the database record
                $file->delete();
                $flag = true;
            }

            return $flag;
        });
    }


    public function deleteSystemFileByFileName($object)
    {
        return DB::transaction(function () use ($object) {

            $filename = $object['filename'];

            $file = SystemFile::whereNotNull('original_name')
                ->where('original_name', $filename)
                ->orderByDesc('created_at') // Ensure it picks the latest one
                ->first();

            $flag = false;

            // Check if file exists
            if ($file) {
                // Delete the actual file if it exists
                if (isset($file->file_path) && !empty($file->file_path)) {
                    CH::deleteFileB2($file->file_path);
                }

                // Delete the database record
                $file->delete();
                $flag = true;
            }

            return $flag;
        });
    }

    public function getSystemFileById($id)
    {
        return SystemFile::where('id', $id)->first();
    }

    public function getSystemFiles($generic_table, $generic_table_id)
    {

        return SystemFile::where(['generic_table' => $generic_table, 'generic_table_id' => $generic_table_id])->get();
    }

    public function getSystemFilesForProgressPhotosGallery($fromDate = null, $toDate = null, $project_id)
    {
        $query = SystemFile::join('progress_photos', function ($join) {
            $join->on(DB::raw("system_files.generic_table_id::bigint"), '=', 'progress_photos.id');
        })
            ->where('system_files.generic_table', 'progress_photos')
            ->select('system_files.*', 'progress_photos.date');

        // Apply project_id filter directly if passed
        $query->when($project_id, function ($query) use ($project_id) {
            $query->where('system_files.project_id', $project_id);
        });

        // Apply Date Range Filter
        if ($fromDate && $toDate) {
            $query->whereBetween('progress_photos.date', [$fromDate, $toDate]);
        }

        return $query->orderBy('progress_photos.date', 'desc')->get();
    }

    public function getSystemFilesForDailyReportsGallery($fromDate = null, $toDate = null, $project_id)
    {
        $query = SystemFile::join('daily_reports', function ($join) {
            $join->on(DB::raw("system_files.generic_table_id::bigint"), '=', 'daily_reports.id');
        })
            ->where('system_files.generic_table', 'daily_reports')
            ->select('system_files.*', 'daily_reports.date');

        // Apply project_id filter directly if passed
        $query->when($project_id, function ($query) use ($project_id) {
            $query->where('system_files.project_id', $project_id);
        });

        // Apply Date Range Filter
        if ($fromDate && $toDate) {
            $query->whereBetween('daily_reports.date', [$fromDate, $toDate]);
        }

        return $query->orderBy('daily_reports.date', 'desc')->get();
    }


    public function getSystemFileByCondition($condition)
    {
        return SystemFile::where($condition)->first();
    }

    public function getSystemFilesByIds($ids)
    {
        return SystemFile::whereIn('id', $ids)->get();
    }

    public function deleteSystemFilesByGenericTableIdsAndGenericTable($generic_table_ids, $generic_table)
    {
        return DB::transaction(function () use ($generic_table_ids, $generic_table) {


            $files = SystemFile::whereIn('generic_table_id', $generic_table_ids)->where('generic_table', $generic_table)->get();
            $flage = false;

            foreach ($files as $file) {

                $file = $this->deleteSystemFileById($file->id);

                $flage = true;
            }

            return with($flage);
        });
    }
    public function deleteSystemFilesByCondition($condition = [])
    {
        return DB::transaction(function () use ($condition) {


            $files = SystemFile::where($condition)->get();
            $flage = false;

            foreach ($files as $file) {

                $file = $this->deleteSystemFileById($file->id);

                $flage = true;
            }

            return with($flage);
        });
    }

    public function updateSystemFileDescriptions($object)
    {
        return DB::transaction(function () use ($object) {

            $system_files = $this->getSystemFilesByIds($object['system_file_ids']);

            foreach ($system_files as $key => $file) {

                $file->description = $object['image_description'][$key];

                $file->save();
            }

            return true;
        });
    }

    public function projectPortal()
    {
        return $this->belongsTo(ProjectPortal::class, 'generic_table_id')->withDefault();
    }

    public function getTrashedFilesByRendomId($id)
    {
        return SystemFile::where(['rendom_id' => $id] + CH::getGenericCondition())->get();
    }


    public function getFilesByRendomId($id)
    {
        return SystemFile::where(['rendom_id' => $id] + CH::getGenericCondition())->get();
    }

    public function getSystemFilesByGenericTableId($id)
    {
        return SystemFile::where(['generic_table_id' => $id] + CH::getGenericCondition())->get();
    }

    public function getSystemFilesByGenericTableIdAndGenericTable($id, $generic_table)
    {
        return SystemFile::where('generic_table_id', $id)->where('generic_table', $generic_table)->get();
    }

    // public function projectExpenses()
    // {
    //     return $this->belongsTo(ProjectExpense::class, 'generic_table_id')->withDefault();
    // }

    public function cancelFilesByRendomId($id)
    {
        return DB::transaction(function () use ($id) {

            $files = $this->getFilesByRendomId($id);

            foreach ($files as $file) {

                $file = $this->deleteSystemFileById($file->id);
            }

            return with($file);
        });
    }
}
