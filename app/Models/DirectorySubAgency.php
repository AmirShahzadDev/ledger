<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use CH;

class DirectorySubAgency extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function addDirectorySubAgencies($object)
    {
        return DB::transaction(function () use ($object) {

            $is_stored = false;

            if (isset($object['sub_agencies']) && !empty($object['sub_agencies'])) {

                foreach ($object['sub_agencies'] as $sub_agency_id) {

                    $directory_sub_agencies = new DirectorySubAgency;

                    if ($sub_agency_id !== null && $sub_agency_id !== '') {


                        $insert_data[] = [
                            'directory_id'  => $object['directory_id'],
                            'company_id' => $object['company_id'],
                            'sub_agency_id' => $sub_agency_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                $is_stored = DirectorySubAgency::insert($insert_data);
            }

            return with($is_stored);
        });
    }

    public function updateDirectorySubAgencies($object)
    {
        return DB::transaction(function () use ($object) {

            // dd($object);

            $sub_agency_ids = $this->getDirectorySubAgenciesByDirectoryId($object['directory_id'])->pluck('sub_agency_id')->toArray();

            $object['sub_agencies'] = $object['sub_agencies'] ?? [];

            $data = CH::getDeletingAndInsertingValues($sub_agency_ids, $object['sub_agencies']);

            $this->deleteSubAgenciesBySubAgencyIds($data['to_delete'], $object['directory_id']);

            $insert_data = [];

            $is_stored = false;

            if (isset($object['sub_agencies'])) {

                foreach ($data['to_insert'] as $sub_agency_id) {

                    $insert_data[] = [
                        'directory_id'  => $object['directory_id'],
                        'company_id' => $object['company_id'],
                        'sub_agency_id'     => $sub_agency_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                DirectorySubAgency::insert($insert_data);

                $is_stored =  true;
            }

            return $is_stored;
        });
    }

    public function deleteSubAgenciesByDirectoryId($directory_id)
    {
        return DB::transaction(function () use ($directory_id) {

            $is_deleted = DirectorySubAgency::where('directory_id', $directory_id)->delete();

            return with($is_deleted);
        });
    }

    public function deleteSubAgenciesBySubAgencyIds($sub_agency_ids, $directory_id)
    {
        return DB::transaction(function () use ($sub_agency_ids, $directory_id) {

            $is_deleted = DirectorySubAgency::where('directory_id', $directory_id)->whereIn('sub_agency_id', $sub_agency_ids)->delete();

            return with($is_deleted);
        });
    }

    public function getDirectorySubAgenciesByDirectoryId($directory_id)
    {
        return DirectorySubAgency::where('directory_id', $directory_id)->get();
    }
}
