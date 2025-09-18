<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Directory;
use DB;
use CH;

class DirectoryAgency extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function addDirectoryAgencies($object)
    {

        return DB::transaction(function () use ($object) {

            $is_stored = false;

            if (isset($object['agency_ids'])) {
                foreach ($object['agency_ids'] as $agency_id) {

                    $insert_data[] = [
                        'directory_id'  => $object['directory_id'],
                        'company_id' => $object['company_id'],
                        'agency_id'     => $agency_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                $is_stored = DirectoryAgency::insert($insert_data); // PIVOT

            }

            return with($is_stored);
        });
    }

    // public function addDirectoryAgencies($object)
    // {
    //     return DB::transaction(function () use ($object) {
    //         $is_stored = false;

    //         if (isset($object['agency_id'])) { // Single agency ID instead of array
    //             $insert_data = [
    //                 'directory_id' => $object['directory_id'],
    //                 'company_id'   => $object['company_id'],
    //                 'agency_id'    => $object['agency_id'], // Single agency selection
    //                 'created_at' => now(),
    //                 'updated_at' => now(),
    //             ];

    //             $is_stored = DirectoryAgency::create($insert_data); // Insert a single record
    //         }

    //         return with($is_stored);
    //     });
    // }


    public function updateDirectoryAgencies($object)
    {
        return DB::transaction(function () use ($object) {

            $agency_ids = $this->getDirectoryAgenciesByDirectoryId($object['directory_id'])->pluck('agency_id')->toArray();

            $data = CH::getDeletingAndInsertingValues($agency_ids, $object['agency_ids']);

            // dd($agency_ids, $data);

            // $this->deleteDirectoryAgenciesByAgencyIds($data['to_delete']);

            $this->deleteDirectoryAgenciesByAgencyIds($data['to_delete'], $object['directory_id']);

            $insert_data = [];

            $is_stored = false;

            if (isset($object['agency_ids'])) {

                foreach ($data['to_insert'] as $agency_id) {

                    $insert_data[] = [
                        'directory_id'  => $object['directory_id'],
                        'company_id' => $object['company_id'],
                        'agency_id'     => $agency_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                DirectoryAgency::insert($insert_data);

                $is_stored = true;
            }

            return $is_stored;
        });
    }


    // public function updateDirectoryAgencies($object)
    // {
    //     return DB::transaction(function () use ($object) {
    //         // Get existing agency IDs for this directory
    //         $existingAgencyIds = $this->getDirectoryAgenciesByDirectoryId($object['directory_id'])->pluck('agency_id')->toArray();

    //         // Ensure agency_id is always an array
    //         $newAgencyIds = is_array($object['agency_id']) ? $object['agency_id'] : [$object['agency_id']];

    //         // Get values to delete and insert
    //         $data = CH::getDeletingAndInsertingValues($existingAgencyIds, $newAgencyIds);

    //         // Delete agencies that are no longer needed
    //         if (!empty($data['to_delete'])) {
    //             $this->deleteDirectoryAgenciesByAgencyIds($data['to_delete']);
    //         }

    //         $is_stored = false;

    //         // Check if an agency already exists for this directory
    //         $existingAgency = DirectoryAgency::where('directory_id', $object['directory_id'])->first();

    //         if ($existingAgency) {
    //             // Update existing agency record
    //             $existingAgency->update([
    //                 'company_id' => $object['company_id'],
    //                 'agency_id'  => $object['agency_id'],
    //                 'updated_at' => now(),
    //             ]);
    //         } else {
    //             // Insert new agency record if none exists
    //             DirectoryAgency::create([
    //                 'directory_id' => $object['directory_id'],
    //                 'company_id'   => $object['company_id'],
    //                 'agency_id'    => $object['agency_id'],
    //                 'updated_at'   => now(),
    //             ]);
    //         }

    //         $is_stored = true;

    //         return $is_stored;
    //     });
    // }


    public function deleteAgenciesByDirectoryId($directory_id)
    {

        return DB::transaction(function () use ($directory_id) {

            $is_deleted = false;

            $is_deleted = DirectoryAgency::where('directory_id', $directory_id)->delete();

            return with($is_deleted);
        });
    }

    public function getDirectoryAgenciesByDirectoryId($directory_id)
    {
        return DirectoryAgency::where('directory_id', $directory_id)->get();
    }

    // public function deleteDirectoryAgenciesByAgencyIds($ids)
    // {
    //     return DirectoryAgency::whereIn('agency_id', $ids)->delete();
    // }

    public function deleteDirectoryAgenciesByAgencyIds($ids, $directory_id)
    {
        return DirectoryAgency::where('directory_id', $directory_id)
            ->whereIn('agency_id', $ids)
            ->delete();
    }
}
