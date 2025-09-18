<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use CH;
use App\Models\SystemFile;
// use Illuminate\Database\Eloquent\SoftDeletes;

class CloudBucketTree extends Model
{
    use HasFactory;

    protected $generic_table;
    protected $system_file;

    protected $fillable = [
        'parent_id',
        'project_id',
        'contractor_id',
        'folder_name',
        'file_name',
        'created_at',
        'updated_at',
        'file_path',
        'file_url',

    ];

    public function __construct()
    {
        $this->setGenericTable(CH::filesGenericTables()[21]);

        $this->system_file = new SystemFile;
    }

    public function setGenericTable($generic_table)
    {
        $this->generic_table = $generic_table;
    }
    
    public function getGenericTable()
    {
        return $this->generic_table;
    }


    public function addFolder($object)
    {
        return DB::transaction(function() use($object) {

            $cloud_bucket_tree = new CloudBucketTree;

            // Set the properties from the data array
            $cloud_bucket_tree->folder_name = $object['folderName'];
            $cloud_bucket_tree->project_id = $object['project_id'];
            $cloud_bucket_tree->company_id = $object['company_id'];


            if (isset($object['parent_id']) && !is_null($object['parent_id'])) {
                $cloud_bucket_tree->parent_id = $object['parent_id'];
            }

            // Save the folder to the database
            $cloud_bucket_tree->save();

            return $cloud_bucket_tree;
        });
    }

    public function updateFolder($object)
    {
        return DB::transaction(function() use($object) {
            // Fetch the existing folder by ID
            $cloud_bucket_tree = $this->getCloudBucketTreeById($object['folder_id']);

            // Check if the folder exists
            if (isset($cloud_bucket_tree->id)) {
                // Update the existing folder's properties
                $cloud_bucket_tree->folder_name = $object['folderName'];
                $cloud_bucket_tree->project_id = $object['project_id'];
                $cloud_bucket_tree->company_id = $object['company_id'];

                // Save the changes to the database
                $cloud_bucket_tree->update();

                return $cloud_bucket_tree;
            }
        });
    }

    public function deleteProjectFileFolder($object)
    {
        return DB::transaction(function () use ($object) {
            $cloud_bucket_tree = $this->getCloudBucketTreeById($object['folder_id']);

            if ($cloud_bucket_tree) {
                // Recursively delete all child folders and their files
                $this->deleteChildFolders($cloud_bucket_tree);

                // Delete files associated with the current folder
                $this->deleteFolderFiles($cloud_bucket_tree->id);

                // Delete the folder itself
                $cloud_bucket_tree->delete();

                return true;
            }

            return false;
        });
    }

    public function deleteChildFolders($parentFolder)
    {
        // Fetch all child folders
        $childFolders = $parentFolder->children()->get();

        foreach ($childFolders as $childFolder) {
            // Recursively delete child folders
            $this->deleteChildFolders($childFolder);

            // Delete files associated with the child folder
            $this->deleteFolderFiles($childFolder->id);

            // Delete the child folder itself
            $childFolder->delete();
        }
    }

    public function deleteFolderFiles($folder_id)
    {
        $generic_table = $this->getGenericTable();

        // Prepare condition for deleting related system files
        $condition = [
            'generic_table_id' => $folder_id, 
            'generic_table' => $generic_table
        ];

        // Use the existing method to delete files based on the condition
        $this->system_file->deleteSystemFilesByCondition($condition);
    }


    public function uploadProjectFile($object)
    {
        return DB::transaction(function () use ($object) {

            if (isset($object['rendom_id'])) {

                $inputs['generic_table']        = $object['generic_table'];

                $inputs['generic_table_id']     = $object['generic_table_id'];

                $inputs['rendom_id']            = $object['rendom_id'];

                $system_file                    = new SystemFile;

                $result = $system_file->linkSystemFileswithGenericTable($inputs);
            }

            return  with($result);
        });
    }


    public function updateProjectFile($object)
    {
        return DB::transaction(function () use ($object) {
            $result = false;
    
            if (isset($object['rendom_id'])) {
                $inputs = [
                    'generic_table' => $object['generic_table'],
                    'generic_table_id' => $object['generic_table_id'],
                    'rendom_id' => $object['rendom_id'],
                ];
    
                // Link the new files
                $system_file = new SystemFile;
                $result = $system_file->linkSystemFileswithGenericTable($inputs);
    
                // Prepare condition for deleting old system files
                $condition = [
                    'id' => $object['file_id'],
                    'generic_table' => $object['generic_table'],
                ];
    
                // Delete the old files
                $this->system_file->deleteSystemFilesByCondition($condition);
            }
    
            return $result;
        });
    }
    

    public function getAncestors()
    {
        $ancestors = collect();
        $current = $this;

        while ($current->parent) {
            $ancestors->prepend($current->parent);
            $current = $current->parent;
        }

        return $ancestors;
    }

    public function getRootFolders($project_id)
    {
        return $this->where('project_id', $project_id)
                    ->whereNull('parent_id')
                    ->get();
    }

    public function getRootFolder($project_id)
    {
        return CloudBucketTree::where('project_id', $project_id)
                    ->whereNull('parent_id')
                    ->first();
    }


    public function getFolderByIdAndProjectId($id, $project_id)
    {
        return CloudBucketTree::where('id', $id)
                    ->where('project_id', $project_id)
                    ->first();
    }


    public function getCurrentFolder($folder_id)
    {
        return CloudBucketTree::where('id', $folder_id)
                            ->firstOrFail();
    }

    public function getChildFolders($parent_id)
    {
        return CloudBucketTree::where('parent_id', $parent_id)->get();
    }

  
    public function getCloudBucketTreeById($id)
    {
        return CloudBucketTree::where('id', $id)
                            ->firstOrFail();
    }


    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function files()
    {
        return $this->hasMany(SystemFile::class, 'generic_table_id')->where('generic_table', 'cloud_bucket_trees');
    }


    public function parent()
    {
        return $this->belongsTo(CloudBucketTree::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(CloudBucketTree::class, 'parent_id');
    }
 
}
