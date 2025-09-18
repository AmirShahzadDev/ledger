<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Services\MailService;
use App\Models\ProjectPortal;
use App\Models\Project;
use DB;
use CH;
class ProjectPortalInvitation extends Model
{
    use HasFactory;

    public function inviteContractor($object)
    {
        return DB::transaction(function() use($object){

            $project_portal = new ProjectPortal();

            $project_portal = $project_portal->getProjectPortalById($object['project_portal_id']);

            $project_portal_invitation = new ProjectPortalInvitation;

            $project_portal_invitation->project_id = $object['project_id'];

            $project_portal_invitation->company_id = $object['company_id'];

            $project_portal_invitation->project_portal_id = $object['project_portal_id'];

            $project_portal_invitation->directory_id = $object['directory_id'];

            $project_portal_invitation->description = $object['description'];

            $project_portal_invitation->save();

            if(isset($project_portal_invitation->id)){

                $mailService = new MailService;

                $data['email'] = $object['email'];

                $data['mail_to_cc'] = [];

                if(isset($object['mail_to_cc'])){

                    $data['mail_to_cc'] = $object['mail_to_cc'];
                }

                $data['subject'] = $object['subject'];

                $data['contractor_name'] = $object['contractor_name'];

                $data['project_id'] = $object['project_id'];

                $data['company_id'] = $object['company_id'];

                $data['project_portal_id'] = $object['project_portal_id'];

                $mailService->sendEmailProjectPortalInvitation($data+['project_portal' => $project_portal, 'project_portal_invitation' => $project_portal_invitation]);

                $project_portal = new ProjectPortal();

                $project_portal->contractorInvited($object['project_portal_id']);
               
            }

            return with($project_portal_invitation);
        });
    }

    public function getInvitedRequestsByCondition($condition = [])
    {
        return ProjectPortalInvitation::where($condition)->get();
    }

    public function getInvitedRequestByCondition($condition = [])
    {
        return ProjectPortalInvitation::where($condition)->first();
    }

    public function getInvitedRequestByConditionForYajra($condition = [])
    {
        return ProjectPortalInvitation::where($condition)->groupBy('project_portal_id')->orderBy('id','DESC');
    }

    public function projectPortal()
    {
        return $this->belongsTo(ProjectPortal::class,'project_portal_id')->withDefault();
    }

    public function project()
    {
        return $this->belongsTo(Project::class,'project_id')->withDefault();
    }
}
