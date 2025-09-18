<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use DB;
use CH;

class SubmittalSection extends Model
{
    use HasFactory;


    public function addSubmittalSection($object)
    {

        return DB::transaction(function () use ($object) {

            $submittal_section = new SubmittalSection();
            foreach ($object['spec_section'] as $key => $specification_number) {

                $submittal_section = new SubmittalSection();

                $submittal_section->project_id = $object['project_id'];

                $submittal_section->user_id = $object['user_id'];

                $submittal_section->company_id = $object['company_id'];

                $submittal_section->submittal_divison_id = $object['submittal_divison_id'];

                $submittal_section->spec_section = $specification_number;

                $submittal_section->section_title = $object['section_title'][$key];

                $submittal_section->save();
            }


            $submittal_section->save();

            return with($submittal_section);
        });
    }

    public function updateSubmittalSection($object)
    {
        return DB::transaction(function () use ($object) {

            $submittal_section = $this->getSubmittalSectionById($object['submittal_section_id']);

            if (isset($submittal_section->id)) {

                $submittal_section->spec_section = $object['spec_section'];

                $submittal_section->section_title = $object['section_title'];

                $submittal_section->update();
            }


            return with($submittal_section);
        });
    }

    public function getSubmittalSectionById($id)
    {
        return SubmittalSection::where('id', $id)->first();
    }


    // public function deleteSubmittalSection($object)
    // {
    //     return DB::transaction(function () use ($object) {

    //         $submiital_section = $this->getSubmittalSectionById($object['submittal_section_id']);

    //         if (isset($submiital_section->id)) {

    //             $submiital_section->delete();
    //         }
    //         return with($submiital_section);
    //     });
    // }

    public function deleteSubmittalSection($object)
    {
        return DB::transaction(function () use ($object) {
            $submittal_section = $this->getSubmittalSectionById($object['submittal_section_id']);

            if (isset($submittal_section->id)) {
                // Iterate over each submittal in the section
                foreach ($submittal_section->submittals as $submittal) {
                    // Delete the related submittalType, if exists
                    if ($submittal->submittalType) {
                        $submittal->submittalType->delete();
                    }

                    // Delete the submittal itself
                    $submittal->delete();
                }

                // Finally, delete the submittal section
                $submittal_section->delete();
            }

            return with($submittal_section);
        });
    }


    public function submittals()
    {
        return $this->hasMany('App\Models\Submittal');
    }
}
