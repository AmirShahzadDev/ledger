<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\Directory;
use CH;
// use Illuminate\Database\Eloquent\SoftDeletes;

class InviteSubcontractor extends Model
{
    use HasFactory;

    private $directory;

    public function __construct()
    {
        $this->directory = new Directory();
    }


    public function getInvitedSubContractorsByProjectIdListForYajra($project_id)
    {

        return InviteSubcontractor::with('directory')->where('project_id', $project_id)->orderBy('id', 'DESC')->get();
    }

    public function getInvitedSubContractorsByProjectId($project_id)
    {
        return InviteSubcontractor::where('project_id', $project_id)->get();
    }

    public function addSubcontractors($object)
    {

        return DB::transaction(function () use ($object) {

            $is_store = false;

            if (isset($object['companies'])) {

                foreach ($object['companies'] as $key => $company) {


                    $directory = $this->directory->getDirectoryById($company);

                    if (!$directory) {

                        parent::setResponse(false, 'Company Not Found');

                        return parent::getResponse();
                    }

                    $check_company = $this->getSubContractorByProjectIdAndDirectoryId($directory->id, $object['project_id']);


                    if (!$check_company) {

                        $invited_sub_contractor                 = new InviteSubcontractor();


                        $invited_sub_contractor->project_id     = $object['project_id'];

                        $invited_sub_contractor->directory_id   = $company;

                        if (!isset($object['is_invite'])) {

                            $invited_sub_contractor->saveQuietly();
                        } else {

                            $invited_sub_contractor->save();
                        }
                        $is_store = true;
                    }
                }
            }

            return with($is_store);
        });
    }

    public function addSubcontractorsApi($object)
    {
        return DB::transaction(function () use ($object) {
            $invited_sub_contractors = collect(); // Store successfully added subcontractors

            if (!empty($object['companies'])) {
                foreach ($object['companies'] as $company) {
                    $directory = $this->directory->getDirectoryById($company);

                    if (!$directory) {
                        parent::setResponse(false, 'Company Not Found');
                        return parent::getResponse();
                    }

                    // Check if the project_id and directory_id combination already exists
                    $exists = InviteSubcontractor::where('project_id', $object['project_id'])
                        ->where('directory_id', $company)
                        ->exists();

                    if (!$exists) {
                        $invited_sub_contractor = new InviteSubcontractor();
                        $invited_sub_contractor->project_id = $object['project_id'];
                        $invited_sub_contractor->directory_id = $company;

                        isset($object['is_invite'])
                            ? $invited_sub_contractor->save()
                            : $invited_sub_contractor->saveQuietly();

                        $invited_sub_contractors->push($invited_sub_contractor);
                    }
                }
            }

            return $invited_sub_contractors;
        });
    }




    public function getSubContractorByProjectIdAndDirectoryId($directory_id, $project_id)
    {

        return InviteSubcontractor::where('directory_id', $directory_id)->where('project_id', $project_id)->first();
    }

    public function getSubContractorsByProjectId($project_id)
    {
        return InviteSubcontractor::where('project_id', $project_id)->get();
    }

    public function getSubContratorById($id)
    {
        return InviteSubcontractor::where('id', $id)->first();
    }


    public function getDeleteSubContractor($contactor_id)
    {

        return DB::transaction(function () use ($contactor_id) {

            $sub_contractor = $this->getSubContratorById($contactor_id);

            if (isset($sub_contractor->id)) {

                $sub_contractor->delete();
            }

            return with($sub_contractor);
        });
    }


    public function deleteSubContractorsByProjectId($project_id)
    {
        return InviteSubcontractor::where('project_id', $project_id)->delete();
    }


    public function directory()
    {
        return $this->belongsTo('App\Models\Directory', 'directory_id')->withDefault();
    }
    public function projects()
    {
        return $this->hasMany('App\Models\Projects', 'Project_id');
    }
    public function project()
    {
        return $this->belongsTo('App\Models\Projects', 'Project_id')->withDefault();
    }
}
