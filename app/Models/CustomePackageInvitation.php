<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Jobs\CustomPackageInvitationMailJob;
// use Illuminate\Database\Eloquent\SoftDeletes;

use DB;

class CustomePackageInvitation extends Model
{
    use HasFactory;

    public function inviteOnCustomPackage($object)
    {
        return DB::transaction(function() use($object){

            $custome_package_invitation                 = new CustomePackageInvitation;

            $custome_package_invitation->package_id     = $object['id'];

            $custome_package_invitation->invited_email  = $object['email'];

            $custome_package_invitation->description    = $object['description'];

            $custome_package_invitation->subject        = $object['subject'];

            $custome_package_invitation->save();

            if(isset($custome_package_invitation->id))
            {
                $object['package_id']   = $object['id'];

                $object['id']           = $custome_package_invitation->id;
            }

            dispatch(new CustomPackageInvitationMailJob($object));

            // $mailService                = new MailService;

            // $mailService->sendCustomPackageInvitationMail($object);

            return with($custome_package_invitation);
        });

    }

    public function customPackageInvitationVisitted($object)
    {
        return DB::transaction(function() use($object){

            $custome_package_invitation     = $this->getCustomPaqckageInvitationByid($object['id']);

            if(isset($custome_package_invitation->id)){
                CustomePackageInvitation::where('id',$custome_package_invitation->id)->update([
                    'is_invited_lint_visit' => true,
                ]);
            }
        });
    }

    public function getCustomPaqckageInvitationByid($id)
    {
        return CustomePackageInvitation::where('id',$id)->first();
    }
}
