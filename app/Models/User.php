<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'old_password',
        'under_authority',
        'company_id',
        'folder_name',
        'phone',
        'address',
        'file_url',
        'color',
        'position',
        'user_type',
        'storage_consumed',
        'status',
        'verification_token',
        'is_agency_created',
        'storage',
        'unit',
        'storage_limit_in_gb',
        'last_login_at',
        'timezone',
        'stripe_id',
        'pm_type',
        'pm_last_four',
        'brand',
        'trial_ends_at',
        'has_used_free_trial',
        'billing_address',
        'pm_expiry',
        'pending_deletion_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    // protected function casts(): array
    // {
    //     return [
    //         'email_verified_at' => 'datetime',
    //         'password' => 'hashed',
    //     ];
    // }

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'email_verified_at' => 'datetime',
        'trial_ends_at' => 'datetime',
        'last_login_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'pending_deletion_at' => 'datetime',

    ];

    public function company()
    {
        // If the user is directly associated with a company, return the company relationship
        if ($this->company_id) {
            return $this->belongsTo('App\Models\Company', 'company_id');
        }

        // If not associated directly, check if the user is under a under_authority
        if ($this->under_authority) {
            $authority = $this->belongsTo('App\Models\User', 'under_authority')->first();
            return $authority ? $authority->company() : null;
        }

        // If neither is set, return null
        return null;
    }

    public function contractor()
    {
        $contractor = $this->belongsTo('App\Models\User', 'contractor_id')->withDefault();

        if (!isset($contractor->id)) {
            $contractor = $this->belongsTo('App\Models\User', 'under_authority')->withDefault();
        }

        return $contractor;
    }

    public function package()
    {
        return $this->belongsTo('App\Models\Package', 'user_id')->withDefault();
    }

    public function agencies()
    {
        return $this->belongsToMany(Agency::class, 'contect_people', 'generic_table_id')->where('generic_table', 'agencies');
    }

    // public function subAgencies()
    // {
    //     return $this->belongsToMany(SubAgency::class, 'contect_people', 'generic_table_id')->where('generic_table', 'sub_agencies');
    // }
    // public function userProfileFile()
    // {
    //     return $this->hasOne(SystemFile::class, 'generic_table_id')->where('generic_table', CH::filesGenericTables()[13])->orderBy('created_at', 'DESC')->withDefault();
    // }

    public function projectUser()
    {
        return $this->belongsTo('App\Models\ProjectUser', 'id', 'user_id')->select('id', 'user_id');
    }

    // public function ContectPerson()
    // {
    //     return $this->hasOne(ContectPerson::class); // assuming one-to-one relationship
    // }

    // // User can use only one coupon at a time
    // public function userCouponHistory()
    // {
    //     return $this->hasOne(UserCouponHistory::class);
    // }

    public function hasAnyPermissionCustom(array $permissionNames, $user_id)
    {
        // Convert permission names to permission IDs
        $permissions = Permission::whereIn('name', $permissionNames)->pluck('id');

        // Check the model_has_permissions table to see if the user has any of the specified permissions
        $userHasPermission = DB::table('model_has_permissions')
            ->whereIn('permission_id', $permissions)
            ->where('model_id', $user_id)
            ->exists();

        return $userHasPermission;
    }

    // public function refund()
    // {
    //     return $this->hasOne(Refund::class);
    // }

    //   public function subscription()
    // {
    //     return $this->hasOne(Subscription::class);
    // }

    public function activeSubscription()
    {
        $subscription = $this->subscription;

        if ($subscription && $subscription->stripe_status === 'active') {
            return $subscription;
        }

        return null;
    }

    public function hasActiveSubscription()
    {
        $subscription = $this->subscription;

        return $subscription && $subscription->stripe_status === 'active';
    }

    public function hasPackage($packageId)
    {
        $subscription = optional($this->subscription);

        return $subscription->stripe_status === 'active' &&
            $subscription->package_id == $packageId;
    }

    public function getTeamMembers($contractorId, $user_type)
    {
        return User::where('under_authority', $contractorId)
            ->where('user_type', $user_type)
            ->orderByDesc('id')
            ->get();
    }
}
