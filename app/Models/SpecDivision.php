<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\Spec;
use App\Models\Agency;
// use Illuminate\Database\Eloquent\SoftDeletes;

class SpecDivision extends Model
{
    use HasFactory;

    protected $guarded = [];


    public function addAgencySpecDivision($object)
    {

        return DB::transaction(function () use ($object) {

            $division                   = new SpecDivision;

            $division->division_no      = $object['division_no'];

            $division->division_name    = $object['division_name'];

            $division->agency_id        = $object['agency_id'];

            $division->company_id    = $object['company_id'];

            $division->save();

            return with($division);
        });
    }

    public function updateAgencySpecDivision($object)
    {

        return DB::transaction(function () use ($object) {

            $division = $this->getDivisionById($object['division_id']);

            if (isset($division->id)) {

                $division->division_no      = $object['division_no'];

                $division->division_name    = $object['division_name'];

                $division->save();
            }

            return with($division);
        });
    }

    // public function deleteAgencySpecDivision($id){

    //     return DB::transaction(function() use($id){

    //         $spec = new Spec;

    //         $division = $this->getDivisionById($id);

    //         if(isset($division->id)){

    //             $division->delete();

    //             $spec->deleteSpecificationsByDivisionId($id);

    //             if($spec){

    //                 return with($division);
    //             }
    //         }

    //     });
    // }

    public function deleteAgencySpecDivision($id)
    {
        return DB::transaction(function () use ($id) {
            // Fetch the division by ID
            $division = $this->getDivisionById($id);

            if ($division) {
                // Delete related specifications first
                $specDeleted = (new Spec)->deleteSpecificationsByDivisionId($id);

                if ($specDeleted) {
                    // Delete the division after specifications
                    if ($division->delete()) {
                        return $division; // Return the deleted division
                    }
                }
            }

            // Return null if deletion fails
            return null;
        });
    }


    public function getDivisionsByAgencyId($id)
    {

        return SpecDivision::where('agency_id', $id)->get();
    }

    public function getDivisionById($id)
    {

        return SpecDivision::where('id', $id)->first();
    }

    public function specification()
    {

        return $this->hasMany(Spec::class, 'spec_division_id');
    }

    public function agency()
    {

        return $this->belongsTo(Agency::class);
    }
}
