<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Models\ContectPerson;
use CH;
use DB;

class Aeor extends Model
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $table = 'aeors';

    protected $fillable = ['company_id', 'address', 'name', 'agency_id'];

    private $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function addAeor($object)
    {
        return DB::transaction(function () use ($object) {

            $aeor  = new Aeor;

            $aeor->name = $object['aeor_name'];
            $aeor->address = $object['aeor_address'];
            $aeor->company_id = $object['company_id'];
            $aeor->agency_id = $object['agency_id'];
            $aeor->save();

            // if (isset($object['name']) && is_array($object['name']) && isset($aeor->id)) {

            if (
                isset($object['name'], $object['email']) && // Check if name, email, and phone exist
                is_array($object['name']) && is_array($object['email']) &&
                isset($aeor->id) // Ensure aeor->id is set
            ) {

                foreach ($object['name'] as $key => $data) {

                    if ($object['name'][$key] != null) {

                        $contact_person = new User();

                        $form_collect['name'] = $object['name'][$key];

                        $form_collect['phone'] = $object['phone'][$key] ? $object['phone'][$key] : null;

                        $form_collect['email'] = $object['email'][$key];

                        $form_collect['under_authority'] = $object['under_authority'];

                        $form_collect['user_type'] = CH::getUserType()[0];

                        $form_collect['password'] = $object['name'][$key];

                        $user = $contact_person->addUser($form_collect);

                        if (isset($user->id)) {

                            $object['user_id'] = $user->id;

                            $object['generic_table_id'] = $aeor->id;

                            $object['generic_table'] = CH::getContactPersonGenericTables()[2];

                            $contact_person = new ContectPerson;

                            $contact_person->addContactPerson($object);
                        }
                    }
                }
            }

            return with($aeor);
        });
    }

    public function updateAeor($object)
    {
        return DB::transaction(function () use ($object) {

            $agency_aeor  = $this->getById($object['aeor_id']);

            if (!empty($agency_aeor)) {

                $agency_aeor->name = $object['aeor_name'];

                $agency_aeor->address = $object['aeor_address'];

                $agency_aeor->update();

                if (isset($object['user_id']) && count($object['user_id']) > 0) {

                    $user = new User();

                    foreach ($object['user_id'] as $key => $data) {

                        // Ensure name, phone, and email are set and not empty for each user
                        if (
                            isset($object['name'][$key]) && isset($object['email'][$key]) &&
                            !empty($object['name'][$key]) && !empty($object['email'][$key])
                        ) {

                            $form_collect['name'] = $object['name'][$key];

                            $form_collect['phone'] = $object['phone'][$key] ? $object['phone'][$key] : null;

                            $form_collect['email'] = $object['email'][$key];

                            $form_collect['user_id'] = $object['user_id'][$key];

                            $form_collect['address'] = null;

                            $user = $user->updateUser($form_collect);
                        }
                    }
                }
                if (isset($object['contact_person']) > 0) {

                    $user = new User();

                    $contact_person = new ContectPerson;

                    foreach ($object['contact_person'] as $key => $data) {

                        // $count = count($object['user_id']) + $key;

                        // Calculate index for contact person details
                        $count = (array_key_exists('user_id', $object) && is_array($object['user_id']))
                            ? count($object['user_id']) + $key
                            : $key;

                        // Ensure name, phone, and email are set and not empty for each contact person
                        if (
                            isset($object['name'][$count]) && isset($object['email'][$count]) &&
                            !empty($object['name'][$count]) && !empty($object['email'][$count])
                        ) {

                            $form_collect['name'] = $object['name'][$count];

                            $form_collect['phone'] = $object['phone'][$count] ? $object['phone'][$count] : null;

                            $form_collect['email'] = $object['email'][$count];

                            $form_collect['under_authority'] = $object['under_authority'];

                            $form_collect['user_type'] = CH::getUserType()[0];

                            $form_collect['password'] = $object['name'][$key];

                            $user = $user->addUser($form_collect);

                            if (isset($user->id)) {

                                $object['user_id'] = $user->id;

                                $object['generic_table_id'] = $agency_aeor->id;

                                $object['generic_table'] = CH::getContactPersonGenericTables()[2];

                                $contact_person->addContactPerson($object);
                            }
                        }
                    }
                }
            }

            return with($agency_aeor);
        });
    }

    public function deleteAeor($aeor)
    {

        return DB::transaction(function () use ($aeor) {

            foreach ($aeor->users as $user) {
                $user->ContectPerson->delete();
                $user->delete();
            }

            // $contact_person= new ContectPerson();
            // $contact_person->deleteContactPerson($aeor->id);
            $this->deleteContactPerson($aeor->id);
            $aeor->delete();
            return with($aeor);
        });
    }

    public function deleteAeorContactPerson($aeor_id)
    {
        return DB::transaction(function () use ($aeor_id) {

            $contact_person = $this->user->getUserById($aeor_id);

            if (isset($contact_person->id)) {
                $contact_person->delete();
                return with($contact_person);
            }
        });
    }

    public function deleteContactPerson($aeorId)
    {
        return DB::transaction(function () use ($aeorId) {
            return ContectPerson::where(['generic_table' => CH::getContactPersonGenericTables()[2], 'generic_table_id' => $aeorId])->delete();
        });
    }

    public function getById($id)
    {
        return Aeor::where('id', $id)->with('users')->first();
    }

    public function getAllaeorById($agency_aeor_id)
    {
        return Aeor::where('id', $agency_aeor_id)->with('users')->get();
    }


    // public function users()
    // {
    //     return $this->belongsToMany(User::class, 'contect_people', 'generic_table_id')->where('generic_table', 'aeors');
    // }

    public function users()
    {
        return $this->belongsToMany(User::class, 'contect_people', 'generic_table_id')->where('generic_table', CH::getContactPersonGenericTables()[2]);
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class)->withDefault();
    }
}
