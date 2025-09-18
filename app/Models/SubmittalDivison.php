<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Queue\Events\JobRetryRequested;
use Illuminate\Support\Facades\DB;

class SubmittalDivison extends Model
{
    use HasFactory;

    public function divisionTitle($project_id)
    {

        return SubmittalDivison::where(['project_id' => $project_id])->orderBy('title', 'DESC')->first();
    }
    public function getSubmittalDivisionsList($project_id)
    {

        return SubmittalDivison::where(['project_id' => $project_id])->orderBy('title', 'DESC')->get();
    }
    public function addSubmittalDivision($object)
    {
        return DB::transaction(function () use ($object) {

           
            $submiital_division = new SubmittalDivison();


            $submiital_division->project_id = $object['project_id'];

            $submiital_division->user_id = $object['user_id'];

            $submiital_division->company_id = $object['company_id'];

            $submiital_division->title = $object['title'];

            $submiital_division->save();

            return with($submiital_division);
        });
    }

    public function updateSubmittalDivision($object)
    {
        return DB::transaction(function () use ($object) {

            $submiital_division = $this->getById($object['submittal_id']);

            if (isset($submiital_division->id)) {

                $submiital_division->title = $object['title'];

                $submiital_division->update();
            }


            return with($submiital_division);
        });
    }

    public function getById($id)
    {
        return SubmittalDivison::where('id', $id)->first();
    }


    // public function deleteSubmittalDivision($object)
    // {
    //     return DB::transaction(function () use ($object) {

    //         $submiital_division = $this->getById($object['submittal_division_id']);

    //         if (isset($submiital_division->id)) {

    //             $submiital_division->delete();
    //         }
    //         return with($submiital_division);
    //     });
    // }

    public function deleteSubmittalDivision($object)
    {
        return DB::transaction(function () use ($object) {

            $submittalDivision = $this->getById($object['submittal_division_id']);

            if (isset($submittalDivision->id)) {
                // Soft delete each section and associated submittals
                foreach ($submittalDivision->submittalSections as $section) {
                    foreach ($section->submittals as $submittal) {

                        $submittal->submittalType->delete(); 
                        $submittal->delete(); // Soft delete each Submittal individually
                    }
                    
                    $section->delete(); // Soft delete the section
                }

                // Soft delete the submittal division itself
                $submittalDivision->delete();
            }

            return with($submittalDivision);
        });
    }






    public function submittalSections()
    {
        return $this->hasMany(SubmittalSection::class, 'submittal_divison_id', 'id')->with('submittals');
    }
}
