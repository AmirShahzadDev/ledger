<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use CH;


class DirectoryAeors extends Model
{
    use HasFactory;

    protected $guarded = [];

    // public function addDirectoryAeors($object)
    // {
    //     return DB::transaction(function () use ($object) {

    //         $is_stored = false;

    //         if (isset($object['aeors'])) {

    //             foreach ($object['aeors'] as $aeor_id) {

    //                 $directory_aeors = new DirectoryAeors;

    //                 $insert_data[] = [
    //                     'directory_id'  => $object['directory_id'],
    //                     'company_id'    => $object['company_id'],
    //                     'aeor_id'       => $aeor_id,
    //                 ];
    //             }

    //             $is_stored = DirectoryAeors::insert($insert_data);
    //         }

    //         return with($is_stored);
    //     });
    // }

    public function addDirectoryAeors($object)
    {
        return DB::transaction(function () use ($object) {
            $is_stored = false;
            if (isset($object['aeors']) && !empty($object['aeors'])) {
                $insert_data = [];
                foreach ($object['aeors'] as $aeor_id) {
                    // Only add to insert data if aeor_id has a valid value

                    if($aeor_id !== null && $aeor_id !== '') {

                        $insert_data[] = [
                            'directory_id'  => $object['directory_id'],
                            'company_id'    => $object['company_id'],
                            'aeor_id'       => $aeor_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                // Only attempt to insert if we have valid records
                if (!empty($insert_data)) {
                    $is_stored = DirectoryAeors::insert($insert_data);
                } else {
                    $is_stored = true; // Nothing to insert but no error
                }
            } else {
                $is_stored = true; // No aeors data but no error
            }

            return with($is_stored);
        });
    }

    public function updateDirectoryAeors($object)
    {
        return DB::transaction(function () use ($object) {

            $aeor_ids = $this->getDirectoryAeorsByDirectoryId($object['directory_id'])->pluck('aeor_id')->toArray();

            if (isset($object['aeors']) && isset($aeor_ids) && $aeor_ids && $object['aeors']) {

                $data = CH::getDeletingAndInsertingValues($aeor_ids, $object['aeors']);

                $this->deleteAeorsByAeorIds($data['to_delete'], $object['directory_id']);

                $is_stored = false;

                if (isset($object['aeors'])) {
                    $insert_data = [];


                    foreach ($data['to_insert'] as $aeor_id) {

                        $insert_data[] = [
                            'directory_id'  => $object['directory_id'],
                            'company_id'    => $object['company_id'],
                            'aeor_id'       => $aeor_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }

                    DirectoryAeors::insert($insert_data);

                    $is_stored =  true;
                }

                return $is_stored;
            } elseif (isset($object['aeors']) && $object['aeors']) {

                $this->addDirectoryAeors($object);

                return true;
            } else {

                $this->deleteAeorByDirectoryId($object['directory_id']);

                return true;
            }
        });
    }

    public function deleteAeorByAeorId($aeor_id)
    {
        return DB::transaction(function () use ($aeor_id) {

            $is_deleted = DirectoryAeors::where('aeor_id', $aeor_id)->delete();

            return with($is_deleted);
        });
    }

    public function deleteAeorByDirectoryId($directory_id)
    {
        return DB::transaction(function () use ($directory_id) {

            $is_deleted = DirectoryAeors::where('directory_id', $directory_id)->delete();

            return with($is_deleted);
        });
    }

    public function deleteAeorsByAeorIds($aeor_ids, $directory_id)
    {
        return DB::transaction(function () use ($aeor_ids, $directory_id) {

            $is_deleted = DirectoryAeors::where('directory_id', $directory_id)->whereIn('aeor_id', $aeor_ids)->delete();

            return with($is_deleted);
        });
    }

    public function getDirectoryAeorsByDirectoryId($directory_id)
    {
        return DirectoryAeors::where('directory_id', $directory_id)->get();
    }
}
