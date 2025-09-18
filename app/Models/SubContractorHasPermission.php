<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use CH;
class SubContractorHasPermission extends Model
{
    use HasFactory;

    public function assignSubContractorPermission($object){

        if(!isset($this->getAssignedPermissions($object['permission'],$object['id'])->id))
        {
  
            return DB::transaction(function() use($object){

                $sub_contractor_permissions                 = new SubContractorHasPermission;

                $sub_contractor_permissions->user_id        = $object['id'];

                $sub_contractor_permissions->permission_id  = $object['permission'];

                $sub_contractor_permissions->save();

                return with($sub_contractor_permissions);
            });
        }
        else{
            $data['user_id'] = $object['id'];

            $data['permission_list'] = [$object['permission']];

            return $this->removeModulePermissions($data);

        }
    }



    public function getAssignedPermissions($permission_id,$user_id){

        return SubContractorHasPermission::where(['permission_id'=>$permission_id,'user_id'=>$user_id])->first();
    }
}
