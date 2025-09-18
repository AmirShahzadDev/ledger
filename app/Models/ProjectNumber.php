<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class ProjectNumber extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'number', 'project_id'];


    // public function addProjectNumbers($object, $project_id)
    // {
    //     return DB::transaction(function () use ($object, $project_id) {
    //         if (isset($object['title']) && isset($object['number'])) {

    //             foreach ($object['title'] as $key => $title) {
    //                 $projectNumber = new ProjectNumber();
    //                 $projectNumber->title = $title;
    //                 $projectNumber->number = $object['number'][$key] ?? null;
    //                 $projectNumber->project_id = $project_id;
    //                 $projectNumber->save();
    //             }
    //         }
    //     });
    // }

    public function addProjectNumbers($object, $project_id)
    {
        return DB::transaction(function () use ($object, $project_id) {
            if (!empty($object['title']) && is_array($object['title'])) {
                foreach ($object['title'] as $key => $title) {
                    // Ensure title and number are not both empty
                    $number = $object['number'][$key] ?? null;

                    if (!empty($title) || !empty($number)) { // Prevent empty record creation
                        $projectNumber = new ProjectNumber();
                        $projectNumber->title = $title;
                        $projectNumber->number = $number;
                        $projectNumber->project_id = $project_id;
                        $projectNumber->save();
                    }
                }
            }
        });
    }

    public function updateProjectNumbers($object)
    {
        return DB::transaction(function () use ($object) {

            $is_update = false;

            // 🔹 Delete removed project numbers
            $deletedIds = json_decode($object['deleted_project_number_ids'] ?? '[]', true);
            if (!empty($deletedIds)) {
                foreach ($deletedIds as $deletedId) {
                    $this->getById($deletedId)?->delete();
                    $is_update = true;
                }
            }

            // 🔹 Update existing project numbers
            if (!empty($object['project_number_ids'])) {
                foreach ($object['project_number_ids'] as $key => $number_id) {
                    $project_number = $this->getById($number_id);

                    if ($project_number) {
                        $new_title = $object['title'][$key] ?? $project_number->title;
                        $new_number = $object['number'][$key] ?? $project_number->number;

                        // Update only if values are changed
                        if ($project_number->title !== $new_title || $project_number->number !== $new_number) {
                            $project_number->update([
                                'title'  => $new_title,
                                'number' => $new_number,
                            ]);
                            $is_update = true;
                        }
                    }
                }
            }

            // 🔹 Insert new project numbers (only if they don't have an existing ID)
            if (!empty($object['title']) && !empty($object['number'])) {
                foreach ($object['title'] as $key => $title) {
                    // If an ID exists at this key, it's an update, not an insert
                    if (isset($object['project_number_ids'][$key])) {
                        continue;
                    }

                    // Insert new project number
                    $this->create([
                        'title'  => $title,
                        'number' => $object['number'][$key],
                        'project_id' => $object['project_id']
                    ]);

                    $is_update = true;
                }
            }

            return $is_update;
        });
    }

    public function updateProjectNumbersApi($object, $project_id)
    {
        return DB::transaction(function () use ($object, $project_id) {
            $is_update = false;

            // 🔹 Update existing project numbers
            if (!empty($object['project_number_ids'])) {
                foreach ($object['project_number_ids'] as $key => $number_id) {
                    $project_number = $this->getById($number_id);
                    if ($project_number) {
                        $new_title = $object['title'][$key] ?? $project_number->title;
                        $new_number = $object['number'][$key] ?? $project_number->number;
                        // Update only if values are changed
                        if ($project_number->title !== $new_title || $project_number->number !== $new_number) {
                            $project_number->update([
                                'title' => $new_title,
                                'number' => $new_number,
                            ]);
                            $is_update = true;
                        }
                    }
                }
            }

            // 🔹 Add new project numbers from new_title[] and new_number[] fields
            if (!empty($object['new_title']) && !empty($object['new_number'])) {
                foreach ($object['new_title'] as $key => $title) {
                    if (isset($object['new_number'][$key])) {
                        // Insert new project number
                        $this->create([
                            'title' => $title,
                            'number' => $object['new_number'][$key],
                            'project_id' => $project_id
                        ]);
                        $is_update = true;
                    }
                }
            }

            return $is_update;
        });
    }



    public function deleteProjectNumbers($projectNumbers)
    {
        return DB::transaction(function () use ($projectNumbers) {
            foreach ($projectNumbers as $project_number) {
                $project_number->delete();
            }
        });
    }


    public function getById($id)
    {
        return ProjectNumber::where('id', $id)->first();
    }


    public function deleteProjectNumber($projectNumber)
    {
        return DB::transaction(function () use ($projectNumber) {
            if ($projectNumber) {
                return $projectNumber->delete();
            }
            return false;
        });
    }


    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
