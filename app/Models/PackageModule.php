<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use DB;


class PackageModule extends Model
{
    use HasFactory;

    public function storePackageModule($object)
    {
        return DB::transaction(function() use($object){

            $data = [];
            $is_insert = false;

            foreach($object['sub_module'] as $sub_module_id){

                $sub_module = new SubModule;

                $sub_module = $sub_module->getSubMobuleById($sub_module_id);

                
                if(isset($sub_module->id))
                {
                    $data[] = [
                        'package_id'=>  $object['package_id'],
                        'module_id' =>  $sub_module->module_id,
                        'sub_module_id' =>  $sub_module->id,
                        'created_at' =>  now(),
                        'updated_at' =>  now(),
                    ];

                }

                
            }

            if(sizeof($data) > 0){
                $is_insert = PackageModule::insert($data);
            }

            return with($is_insert);
        });
    }

    public function getPackageModulesByPackageId($package_id){

        return PackageModule::where(['package_id'=>$package_id])->get();
    }
    public function empityThePackage($package_id)
    {
        return PackageModule::where('package_id',$package_id)->delete();
    }

    public function getModule()
    {
        return $this->belongsTo(Module::class,'module_id')->withDefault();
    }
}
