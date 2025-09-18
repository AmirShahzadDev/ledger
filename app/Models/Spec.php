<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\SpecDivision;
use App\Models\Agency;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Spec extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function addSpecification($object){

        return DB::transaction(function() use($object){

            $spec = new Spec;

            $spec->spec_no = $object['spec_no'];

            $spec->spec_description = $object['spec_description'];
            
            $spec->spec_division_id = $object['spec_division_id'];

            $spec->save();

            return with($spec);

        });
    }

    public function updateSpecification($object){

        return DB::transaction(function() use($object){

            $spec = $this->getSpecificationById($object['spec_id']);

            if(isset($spec->id)){

                $spec->spec_no = $object['spec_no'];

                $spec->spec_description = $object['spec_description'];
                
                $spec->update();

                return with($spec);

            }
            
        });
    }

    public function deleteSpecificationsByDivisionId($division_id){

        return DB::transaction(function() use($division_id){
   
            return with(Spec::where('spec_division_id' , $division_id)->delete());    

        });

    }

    public function getAgencySpecsByIds($ids = [])
    {
        return spec::whereIn('id',$ids)->get();
    }

    public function getSpecificationById($id){

        return Spec::where('id' , $id)->first();

    }

    public function deleteSpecification($id){

        return DB::transaction(function() use($id){

            $spec = $this->getSpecificationById($id);

            if(isset($spec->id)){

                $spec->delete();

                return with($spec);
            }
        });
    }

    public function directories()
    {
        return $this->belongsToMany(Directory::class , 'directory_specifications', 'directory_id', 'agency_specification_id');
    }

    public function specDivisions()
    {
        return $this->belongsTo(SpecDivision::class , 'spec_division_id');
    }
}