<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use CH;

class DirectorySpecification extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function addDirectorySpecs($object)
    {
        return DB::transaction(function() use($object){

            $is_stored = false;

            if(isset($object['specifications']))
            {
                foreach($object['specifications'] as $spec_id){

                    $specs = new DirectorySpecification;

                    $insert_data[] = [
                        'directory_id'              => $object['directory_id'],
                        'company_id'             => $object['company_id'],
                        'agency_specification_id'   => $spec_id,
                    ];
                }

                $is_stored = DirectorySpecification::insert($insert_data);
            }

            return with($is_stored);
            
        });
    }

    public function updateDirectorySpecs($object)
    {
        return DB::transaction(function() use($object){

            $spec_ids = $this->getDirectorySpecsByDirectoryId($object['directory_id'])->pluck('agency_specification_id')->toArray();

            if(isset($object['specifications']) && isset($spec_ids) && $spec_ids && $object['specifications']){
                $data = CH::getDeletingAndInsertingValues($spec_ids, $object['specifications']);

                $this->deleteDirectorySpecsByAgencySpecIds($data['to_delete']);
            }
           
            $is_stored = false;

            if(isset($object['specifications'])){

                $insert_data = [];

                foreach ($data['to_insert'] as $spec_id) {
    
                    $insert_data[] = [
                        'directory_id'              => $object['directory_id'],
                        'company_id'             => $object['company_id'],
                        'agency_specification_id'   => $spec_id,
                    ];
                }
    
                DirectorySpecification::insert($insert_data);

                $is_stored = true;
            }
    
            return $is_stored;

        });
    }

    public function deleteDirectorySpecsByDirectoryId($directory_id)
    {
        return DB::transaction(function() use($directory_id){

            $is_deleted =  DirectorySpecification::where('directory_id',$directory_id)->Delete();

            return with($is_deleted);
            
        });
    }

    public function deleteDirectorySpecsByAgencySpecIds($agency_spec_ids)
    {
        return DB::transaction(function() use($agency_spec_ids){

            $is_deleted =  DirectorySpecification::whereIn('agency_specification_id', $agency_spec_ids)->delete();

            return with($is_deleted);
            
        });
    }

    public function specifications()
    {
        return $this->belongsTo(Spec::class, "agency_specification_id");
    }

    public function getDirectorySpecsByDirectoryId($directory_id)
    {
        return DirectorySpecification::where('directory_id' , $directory_id)->get();
    }
}