<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PackageModule;

use DB;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'monthly_price',
        'annual_price',
        'description',
        'status',
        'storage',
        'unit',
        'total_storage',
        // 'when_launch', // Uncomment if this column is added later
        'package_type',
        'device_limit',
        'team_members',
        'features',
        'stripe_product_id',
        'stripe_monthly_price_id',
        'stripe_annual_price_id',
        'is_monthly',
        'is_yearly',
    ];


    public function getPackageList($status = ['Active', 'Deactive'])
    {
        return Package::whereIn('status', $status)
            ->where('package_type', 'regular')
            ->orderBy('id', 'ASC')->get();
    }

    public function getFreeTierPackage($status = ['Active', 'Deactive'])
    {
        return Package::whereIn('status', $status)
            ->where('package_type', 'trial')
            ->first();
    }


    public function getPackageListForSubscription($status = ['Active', 'Deactive'])
    {
        return Package::whereIn('status', $status)
            ->where('package_type', 'regular')
            ->orderBy('id', 'ASC')->get();
    }

    

    public function getPackageListExcludeFreePakage($status = ['Active', 'Deactive'])
    {
        return Package::whereIn('status', $status)
            ->where('package_type', 'regular')
            ->where('monthly_price', '>', 0)
            ->where('monthly_price', '>', 0)
            ->orderBy('id', 'ASC')
            ->get();
    }


    public function getPackageById($id)
    {
        return Package::where('id', $id)->first();
    }

    public function getPackageByPackageTypeCoupon($package_type)
    {
        return Package::where('package_type', $package_type)->first();
    }


    public function getPackageByPrice($price = 0)
    {
        return Package::where('price', $price)->first();
    }

    public function storePackage($object)
    {
        return DB::transaction(function () use ($object) {

            $package = new Package;

            $package->name          = $object['package_name'];
            $package->price         = $object['price'];
            $package->description   = $object['description'];
            $package->storage       = $object['storage'];
            $package->unit          = $object['unit'];
            $package->total_storage = $object['total_storage'];
            $package->when_launch   = $object['when_launch'];
            $package->status        = 'Active';

            if ($object['when_launch'] == 'Custom Package') {
                $package->status = 'Deactive';
            }

            if ($object['package_type']) {
                $package->package_type = $object['package_type'];
            }

            $package->type          = 'Yearly';

            $package->save();

            if (isset($object['sub_module'])) {

                $package_module = new PackageModule;

                $object['package_id'] = $package->id;

                if ($package_module->storePackageModule($object)) {
                    return with($package);
                } else {
                    throw \Exception::withMessages(['module_lis' => 'Something wrong with assigning Sub modules']);
                }
            }

            return with($package);
        });
    }

    public function updatePackage($object)
    {
        return DB::transaction(function () use ($object) {

            $package = $this->getPackageById($object['package_id']);

            if (isset($package->id)) {
                $package->name = $object['package_name'];

                $package->status =  $object['status'];

                $package->price =  $object['price'];

                $package->storage       = $object['storage'];

                $package->unit          = $object['unit'];

                $package->total_storage = $object['total_storage'];

                $package->when_launch   = $object['when_launch'];

                $package->description =  $object['description'];

                if ($object['package_type']) {
                    $package->package_type = $object['package_type'];
                }

                $package->update();

                if (isset($object['sub_module'])) {

                    $package_module = new PackageModule;

                    $package_module->empityThePackage($package->id);

                    $object['package_id'] = $package->id;

                    if ($package_module->storePackageModule($object)) {
                        return with($package);
                    } else {
                        throw \Exception::withMessages(['module_lis' => 'Something wrong with assigning Sub modules']);
                    }
                }

                return with($package);
            }

            return with(false);
        });
    }

    public function deletePackage($package_id)
    {
        return DB::transaction(function () use ($package_id) {

            $package = $this->getPackageById($package_id);

            if (isset($package->id)) {

                Package::where('id', $package->id)->delete();
            }

            $package->delete(); // CASECADING THE PACKAGE MODULES

            return with($package);
            // $package_module = new PackageModule;

            // $package_module->empityThePackage($package->id);

            // if($package->delete())
            // {
            //     return with(true);
            // }
            // else{
            //     throw ValidationException::withMessages(['module_lis' => 'Something wrong with Sub modules insertion']);
            // }

        });
    }

    public function subscriptions()
    {
        return $this->hasMany('App\Models\Subscription', 'package_id');
    }
}
