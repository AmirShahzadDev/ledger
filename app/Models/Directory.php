<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use CH;
use App\Models\DirectorySpecification;
use App\Models\DirectorySubAgency;
use App\Models\DirectoryAgency;
use App\Models\DirectoryAeors;
use App\Models\Spec;
use DB;

class Directory extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function addDirectory($object)
    {
        return DB::transaction(function () use ($object) {

            // dd($object);

            $directory = new Directory;

            $directory->company_id   = $object['company_id'];

            $directory->created_by      = $object['created_by'];

            $directory->company_name    = $object['company_name'];

            $directory->phone           = $object['phone'];

            $directory->date            = $object['date']; // add in date column

            $directory->fax             = $object['fax'];

            $directory->email           = $object['email'];

            $directory->union           = $object['union'];

            $directory->address         = $object['address'];

            $directory->description         = $object['description'] ?? null;

            $directory->save();

            if (isset($directory->id)) {



                $directory_agencies = new DirectoryAgency; // PIVOT

                $object['directory_id'] = $directory->id;

                $directory_agencies = $directory_agencies->addDirectoryAgencies($object);

                $directory_sub_agencies = new DirectorySubAgency;

                $directory_sub_agencies = $directory_sub_agencies->addDirectorySubAgencies($object);

                // $directory_specification = new DirectorySpecification;

                // $directory_specification = $directory_specification->addDirectorySpecs($object);


                //A/EOR
                $directory_aeors = new DirectoryAeors;

                $directory_aeors = $directory_aeors->addDirectoryAeors($object);
            }

            return with($directory);
        });
    }

    public function updateDirectory($object)
    {
        return DB::transaction(function () use ($object) {

            $directory = $this->getDirectoryById($object['directory_id']);

            if (isset($directory->id)) {

                $directory->company_name = $object['company_name'];

                $directory->phone        = $object['phone'];

                $directory->date         = $object['date'];

                $directory->fax          = $object['fax'];

                $directory->email        = $object['email'];

                $directory->union        = $object['union'];

                $directory->address      = $object['address'];

                $directory->description         = $object['description'] ?? null;

                $directory->update();

                if (isset($directory->id)) {

                    $directory_agencies = new DirectoryAgency;

                    $object['directory_id'] = $directory->id;

                    $directory_agencies = $directory_agencies->updateDirectoryAgencies($object);

                    $directory_sub_agencies = new DirectorySubAgency;

                    $directory_sub_agencies = $directory_sub_agencies->updateDirectorySubAgencies($object);

                    $directory_aeors = new DirectoryAeors;

                    $directory_aeors = $directory_aeors->updateDirectoryAeors($object);
                }
            }

            return with($directory);
        });
    }

    public function deleteDirectory($id)
    {

        return DB::transaction(function () use ($id) {

            $directory = $this->getDirectoryById($id);

            $is_delete = false;

            if (isset($directory->id)) {

                if ($directory->delete()) {

                    $directory_agencies = new DirectoryAgency;

                    $is_deleted = $directory_agencies->deleteAgenciesByDirectoryId($id);

                    if ($is_deleted) {

                        $directory_sub_agencies = new DirectorySubAgency;

                        $delete = $directory_sub_agencies->deleteSubAgenciesByDirectoryId($id);

                        $is_delete = true;

                        if ($delete) {
                            $directory_specification = new DirectorySpecification;

                            $directory_specification->deleteDirectorySpecsByDirectoryId($id);

                            $directory_aeor = new DirectoryAeors;

                            $directory_aeor->deleteAeorByDirectoryId($id);

                            $is_delete = true;
                        }
                    }
                }
            }

            return with($is_delete);
        });
    }

    public function getDirectoryList($company_id)
    {
        return Directory::where('company_id', $company_id)->orderBy('id', 'DESC')->get();
    }

    public function getDirectoryListCompanyAndProject($companyId, $projectId)
    {
        return $this->where('company_id', $companyId)
            ->whereNotIn('id', function ($query) use ($projectId) {
                $query->select('directory_id')
                    ->from('invite_subcontractors')
                    ->where('project_id', $projectId);
            })
            ->get();
    }


    public function getDirectoryListForYajra($company_id)
    {
        return Directory::where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();
    }

    public function getDirectoryById($id)
    {
        return Directory::where('id', $id)->first();
    }

    public function getDirectoriesByCompanyId($company_id)
    {
        return Directory::where('company_id', $company_id)->get();
    }

    public function directoryAgencies()
    {
        return $this->hasMany(DirectoryAgency::class, 'directory_id');
    }

    public function specs()
    {
        return $this->belongsToMany(Spec::class, 'directory_specifications', 'directory_id', 'agency_specification_id');
    }


    public function agencies()
    {
        return $this->belongsToMany(Agency::class , 'directory_agencies' , 'directory_id', 'agency_id');
    }

    // public function agency()
    // {
    //     return $this->belongsToMany(Agency::class, 'directory_agencies', 'directory_id', 'agency_id')
    //         ->latest()  // Gets the most recently added agency
    //         ->take(1);
    // }

    public function subagencies()
    {
        return $this->belongsToMany(SubAgency::class, 'directory_sub_agencies', 'directory_id', 'sub_agency_id');
    }

    public function aeors()
    {
        return $this->belongsToMany(Aeor::class, 'directory_aeors', 'directory_id', 'aeor_id');
    }


    public function directorySubAgencies()
    {
        return $this->hasMany(DirectorySubAgency::class, 'directory_id');
    }

    public function directoryAeors()
    {
        return $this->hasMany(DirectoryAeors::class, 'directory_id');
    }

    public function directoryAgency()
    {
        return $this->hasMany(DirectoryAgency::class, 'directory_id');
    }

    // public function directoryAgency()
    // {
    //     return $this->hasOne(DirectoryAgency::class, 'directory_id');
    // }
}
