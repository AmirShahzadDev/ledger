<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
use App\Models\ContectPerson;
use App\Models\DirectoryAgency;
use App\Models\SpecDivision;
use App\Models\Spec;
use App\Models\User;
use DB;
use CH;


class Agency extends Model
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = ['company_id', 'address', 'name'];

    protected $table = 'agencies';
    private $user;

    public function __construct()
    {
        $this->user = new User();
    }

    // public function addAgency($object)
    // {
    //     return DB::transaction(function () use ($object) {

    //         $agency  = new Agency;

    //         $agency->name = $object['agency_name'];

    //         $agency->address = $object['agency_address'];

    //         $agency->company_id = $object['company_id'];

    //         $agency->save();

    //         if (isset($agency->id)) {

    //             foreach ($object['name'] as $key => $data) {

    //                 if ($object['name'][$key] != null) {
    //                     $contact_person = new User();

    //                     $form_collect['name'] = $object['name'][$key];

    //                     $form_collect['phone'] = $object['phone'][$key];

    //                     $form_collect['email'] = $object['email'][$key];

    //                     $form_collect['company_id'] = $object['company_id'];

    //                     $form_collect['user_type'] = CH::getUserType()[0];

    //                     $form_collect['password'] = $object['name'][$key];

    //                     $user = $contact_person->addUser($form_collect);

    //                     if (isset($user->id)) {

    //                         $object['user_id'] = $user->id;

    //                         $object['generic_table_id'] = $agency->id;

    //                         $object['generic_table'] = CH::getContactPersonGenericTables()[0];

    //                         $contact_person = new ContectPerson;

    //                         $contact_person->addContactPerson($object);
    //                     }
    //                 }
    //             }
    //         }



    //         return with($agency);
    //     });
    // }

    public function addAgency($object)
    {
        return DB::transaction(function () use ($object) {

            // Create new agency
            $agency  = new Agency;
            $agency->name = $object['agency_name'];
            $agency->address = $object['agency_address'];
            $agency->company_id = $object['company_id'];
            $agency->save();

            // Ensure 'name' key exists in $object before using it
            // if (isset($object['name']) && is_array($object['name']) && isset($agency->id))

            // Ensure 'name', 'phone', and 'email' keys exist in $object and are arrays, and $agency->id is set
            if (
                isset($object['name'], $object['phone'], $object['email'], $agency->id) &&
                is_array($object['name']) &&
                is_array($object['email'])
            ) {

                // Loop through the contact persons
                foreach ($object['name'] as $key => $data) {

                    if ($object['name'][$key] != null) {
                        $user = new User();

                        $form_collect['name'] = $object['name'][$key];
                        $form_collect['phone'] = isset($object['phone'][$key]) ? $object['phone'][$key] : null;
                        $form_collect['email'] = isset($object['email'][$key]) ? $object['email'][$key] : null;
                        $form_collect['under_authority'] = $object['under_authority'];
                        $form_collect['user_type'] = CH::getUserType()[0];
                        $form_collect['password'] = $object['name'][$key];

                        $user = $user->addUser($form_collect);

                        if (isset($user->id)) {
                            $object['user_id'] = $user->id;
                            $object['generic_table_id'] = $agency->id;
                            $object['generic_table'] = CH::getContactPersonGenericTables()[0];

                            // Create contact person
                            $contact_person = new ContectPerson;
                            $contact_person->addContactPerson($object);
                        }
                    }
                }
            }

            return with($agency);
        });
    }



    public function updateAgency($object)
    {
        return DB::transaction(function () use ($object) {

            // Fetch agency by ID
            $agency  = $this->getById($object['agencies_id']);

            // Check if agency exists
            if (!empty($agency)) {

                // Update agency details
                $agency->name = $object['agency_name'];
                $agency->address = $object['agency_address'];
                $agency->update();

                // Check if 'user_id' is set and not empty
                if (!empty($object['user_id']) && is_array($object['user_id'])) {

                    $user = new User();

                    // Loop through each user_id
                    foreach ($object['user_id'] as $key => $user_id) {

                        // Ensure all required fields exist before updating
                        if (
                            !empty($object['name'][$key]) &&
                            !empty($object['email'][$key])
                        ) {
                            $form_collect = [
                                'name'    => $object['name'][$key],
                                'phone'   => $object['phone'][$key] ? $object['phone'][$key] : null,
                                'email'   => $object['email'][$key],
                                'user_id' => $user_id,
                                'address' => null,
                            ];

                            // Update user
                            $user->updateUser($form_collect);
                        }
                    }
                }

                // Check if 'contact_person' exists and is non-empty
                if (isset($object['contact_person']) && count($object['contact_person']) > 0) {

                    $user = new User();
                    $contact_person = new ContectPerson();

                    // Loop through contact persons
                    foreach ($object['contact_person'] as $key => $data) {

                        // Calculate index for contact person details
                        $count = (array_key_exists('user_id', $object) && is_array($object['user_id']))
                            ? count($object['user_id']) + $key
                            : $key;

                        // Ensure all required fields exist before creating a user
                        if (
                            !empty($object['name'][$count]) &&
                            !empty($object['email'][$count]) &&
                            !empty($object['company_id'])
                        ) {

                            // Collect form data for adding user
                            $form_collect['name'] = $object['name'][$count];
                            $form_collect['phone'] = $object['phone'][$count] ? $object['phone'][$count] : null;
                            $form_collect['email'] = $object['email'][$count];
                            $form_collect['under_authority'] = $object['under_authority'];
                            $form_collect['user_type'] = CH::getUserType()[0];
                            $form_collect['password'] = $object['name'][$key];  // Assuming name as password for the example

                            // Add user
                            $user = $user->addUser($form_collect);

                            // If user was created, add contact person
                            if (isset($user->id)) {
                                $object['user_id'] = $user->id;
                                $object['generic_table_id'] = $agency->id;
                                $object['generic_table'] = CH::getContactPersonGenericTables()[0];

                                // Add contact person
                                $contact_person->addContactPerson($object);
                            }
                        }
                    }
                }
            }

            // Return updated agency
            return with($agency);
        });
    }


    // public function updateAgency($object)
    // {

    //     return DB::transaction(function () use ($object) {

    //         dd($object);

    //         $agency  = $this->getById($object['agencies_id']);

    //         if (!empty($agency)) {

    //             $agency->name = $object['agency_name'];

    //             $agency->address = $object['agency_address'];

    //             $agency->update();

    //             if (isset($object['user_id']) && count($object['user_id']) > 0) {

    //                 $user = new User();

    //                 foreach ($object['user_id'] as $key => $data) {

    //                     $form_collect['name'] = $object['name'][$key];

    //                     $form_collect['phone'] = $object['phone'][$key];

    //                     $form_collect['email'] = $object['email'][$key];

    //                     $form_collect['user_id'] = $object['user_id'][$key];

    //                     $form_collect['address'] = null;

    //                     $user = $user->updateUser($form_collect);
    //                 }
    //             }
    //             if (isset($object['contact_person']) > 0) {

    //                 $user = new User();

    //                 $contact_person = new ContectPerson;

    //                 foreach ($object['contact_person'] as $key => $data) {

    //                     $count = count($object['user_id']) + $key;

    //                     $form_collect['name'] = $object['name'][$count];

    //                     $form_collect['phone'] = $object['phone'][$count];

    //                     $form_collect['email'] = $object['email'][$count];

    //                     $form_collect['company_id'] = $object['company_id'];

    //                     $form_collect['user_type'] = CH::getUserType()[0];

    //                     $form_collect['password'] = $object['name'][$key];

    //                     $user = $user->addUser($form_collect);

    //                     if (isset($user->id)) {

    //                         $object['user_id'] = $user->id;

    //                         $object['generic_table_id'] = $agency->id;

    //                         $object['generic_table'] = CH::getContactPersonGenericTables()[0];

    //                         $contact_person->addContactPerson($object);
    //                     }
    //                 }
    //             }
    //         }

    //         return with($agency);
    //     });
    // }

    // public function deleteAgency($agency)
    // {
    //     return DB::transaction(function () use ($agency) {

    //         foreach ($agency->users as $user) {
    //             $user->delete();
    //         }
    //         $agency->delete();

    //         return with($agency);
    //     });
    // }

    // public function deleteAgency($agency)
    // {
    //     return DB::transaction(function () use ($agency) {
    //         // Delete users associated with the agency and their contect_people entries
    //         foreach ($agency->users as $user) {
    //             // Delete related entries in the contect_people table
    //             DB::table('contect_people')
    //                 ->where('user_id', $user->id)
    //                 ->delete();

    //             $user->delete();
    //         }

    //         // Delete associated sub-agencies and their users
    //         foreach ($agency->subAgencies as $subAgency) {
    //             foreach ($subAgency->users as $subAgencyUser) {
    //                 // Delete related entries in the contect_people table
    //                 DB::table('contect_people')
    //                     ->where('user_id', $subAgencyUser->id)
    //                     ->delete();

    //                 $subAgencyUser->delete();
    //             }
    //             $subAgency->delete();
    //         }

    //         // Delete associated A/EORs and their users
    //         foreach ($agency->Aeors as $aeor) {
    //             foreach ($aeor->users as $aeorUser) {
    //                 // Delete related entries in the contect_people table
    //                 DB::table('contect_people')
    //                     ->where('user_id', $aeorUser->id)
    //                     ->delete();

    //                 $aeorUser->delete();
    //             }
    //             $aeor->delete();
    //         }

    //         // Delete the agency itself
    //         $agency->delete();

    //         return $agency;
    //     });
    // }


    public function deleteAgency($agency)
    {
        return DB::transaction(function () use ($agency) {
            // Check and dump the divisions

            // Soft delete users associated with the agency and their contect_people entries
            foreach ($agency->users as $user) {
                // DB::table('contect_people')
                //     ->where('user_id', $user->id);

                $user->ContectPerson->delete();

                $user->delete();
            }

            // Soft delete associated sub-agencies and their users
            foreach ($agency->subAgencies as $subAgency) {
                foreach ($subAgency->users as $subAgencyUser) {
                    // DB::table('contect_people')
                    //     ->where('user_id', $subAgencyUser->id);

                    $subAgencyUser->ContectPerson->delete();

                    $subAgencyUser->delete();
                }
                $subAgency->delete();
            }

            // Soft delete associated A/EORs and their users
            foreach ($agency->Aeors as $aeor) {
                foreach ($aeor->users as $aeorUser) {
                    // DB::table('contect_people')
                    //     ->where('user_id', $aeorUser->id);

                    $aeorUser->ContectPerson->delete();

                    $aeorUser->delete();
                }
                $aeor->delete();
            }

            // Check if divisions exist and delete associated divisions and their specs
            if ($agency->divisions && $agency->divisions->isNotEmpty()) {
                foreach ($agency->divisions as $division) {


                    // Fetch all specs associated with the division
                    $specs = $division->specification;

                    // Soft delete each spec associated with the division
                    foreach ($specs as $spec) {
                        $spec->delete();
                    }

                    // Now delete the division
                    $division->delete();
                }
            }

            // Soft delete the agency itself
            $agency->delete();

            return $agency;
        });
    }

    public function getById($id)
    {
        return Agency::where('id', $id)->with('users')->first();
    }
    public function getAgenciesByCompanyId($company_id)
    {

        return Agency::where('company_id', $company_id)->with('users', 'subAgencies', 'Aeors')->get();
    }

    public function getAgencyById($id)
    {
        return Agency::where('id', $id)->first();
    }

    public function getAgenciesWithRelationships($company_id)
    {
        return $this
            ->with([
                'users',
                'divisions',
                'specs',
                'subAgencies.users',
                'Aeors.users'
            ])
            ->where('company_id', $company_id)
            ->get();
    }

    public function getAgenciesByIds($ids)
    {
        return Agency::whereIn('id', $ids)->get();
    }

    public function deleteAgencyContactPerson($agency_contact_person_id)
    {
        return DB::transaction(function () use ($agency_contact_person_id) {

            $user = $this->user->getUserById($agency_contact_person_id);

            if (isset($user->id)) {

                DB::table('contect_people')
                    ->where('user_id', $user->id)
                    ->delete();

                $user->delete();

                return with($user);
            }

            // If no contact person found, return null
            return null;
        });
    }


    public function users()
    {
        return $this->belongsToMany(User::class, 'contect_people', 'generic_table_id')->where('generic_table', CH::getContactPersonGenericTables()[0]);
    }

    public function subAgencies()
    {
        return $this->hasMany(SubAgency::class, 'agency_id', 'id');
    }

    public function Aeors()
    {
        return $this->hasMany(Aeor::class, 'agency_id', 'id');
    }

    public function divisions()
    {
        return $this->hasMany(SpecDivision::class, 'agency_id');
    }

    public function specs()
    {
        return $this->hasManyThrough(Spec::class, SpecDivision::class);
    }

    public function directoryAgency()
    {
        return $this->hasMany(DirectoryAgency::class, 'agency_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
