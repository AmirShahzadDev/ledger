<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Company;
use App\Models\SystemFile;
use App\Models\Subscription;
use App\Models\SubscriptionItem;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Helpers\helpers;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user =  User::create([
            'name' => 'Super Admin',
            'position' => 'Super Admin',
            'user_type' => 'Super Admin',
            'email' => 'constrootoffice@gmail.com',
            'phone' => '000000000',
            'password' =>  Hash::make('Muzi1!234'),
            'email_verified_at' => now(),
            'address' => 'UK',
        ]);

        $user->assignRole(getAdminRoles()[1]); //Super Admin

        $user =  User::create([
            'name' => 'Admin',
            'position' => 'Admin',
            'user_type' => 'Super Admin',
            'email' => 'constrootpm@gmail.com',
            'phone' => '000000000',
            'password' =>  Hash::make('Muzi1!234'),
            'email_verified_at' => now(),
            'address' => 'UK',
        ]);

        $user->assignRole(getAdminRoles()[0]); //Admin

        //Company Account
        $company = Company::create([
            'name' => "Demo Company",
            'email' => "demo@constroot.com",
            'phone' => "03411553668",
            'address' => "Commercial Markeet, Murree Road Rwp.",
            'external_bucket_folder' => 'demo/test' . uniqid(),
        ]);

        $user =  User::create([
            'name' => 'Demo Account(Logs)',
            'position' => 'Contractor',
            'user_type' => 'Contractor',
            'email' => 'demo@constroot.com',
            'phone' => '(222) 222-2222',
            'password' =>  Hash::make('Egypt-1!234'),
            'email_verified_at' => now(),
            'address' => 'US',
            'company_id' => $company->id,
            'storage' => 2,
            'unit' => 'GB',
            'storage_limit_in_gb' => '2048 GB',
            'timezone' => 'America/New_York',
            'has_used_free_trial' => true,
        ]);

        $company->contractor_id = $user->id;
        $company->update();

        $user->assignRole('Contractor');

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'company_id' => $company->id,
            'package_id' => 1,
            'stripe_status' => "active",
            'stripe_price' =>  0.00,
            'package_billing_monthly' => true,
            'package_billing_yearly' => false,
            'current_period_start' => now('UTC'),
            'current_period_end' => now('UTC')->addMonth(),
            'type' => 'free',
            'payment_instance' => 'stripe',
            'is_free_trial' => true,
            'currency' => 'usd',
        ]);

        SubscriptionItem::create([
            'subscription_id' => $subscription->id,
            'stripe_id' => null,
            'stripe_product' => null,
            'stripe_price' => null,
            'quantity' => 1,
            'price_amount' => 0.00,
        ]);

        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $permission_list = \DB::table('permissions')->whereNotNull('module')->get();

        foreach ($permission_list as $permission) {

            if (isset($permission->id)) {
                if (!$user->hasAnyPermission($permission->id)) {
                    $user->givePermissionTo($permission->id);
                }
            }
        }
    }
}
