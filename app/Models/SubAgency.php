<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Models\ContectPerson;
use CH;


class SubAgency extends Model
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $table = 'sub_agencies';
    protected $fillable = ['company_id', 'address', 'name', 'agency_id'];

    private $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function addSubAgency($object)
    {
        return DB::transaction(function () use ($object) {

            $subagency  = new SubAgency;

            $subagency->name = $object['sub_agency_name'];

            $subagency->address = $object['sub_agency_address'];
            $subagency->company_id = $object['company_id'];
            $subagency->agency_id = $object['agency_id'];
            $subagency->save();

            // if (isset($object['name']) && is_array($object['name']) && isset($subagency->id)) {
            if (
                isset($object['name'], $object['email']) &&
                is_array($object['name']) &&
                is_array($object['email']) &&
                isset($subagency->id)
            ) {

                foreach ($object['name'] as $key => $data) {

                    if ($object['name'][$key] != null) {
                        $contact_person = new User();

                        $form_collect['name'] = $object['name'][$key];

                        $form_collect['phone'] = isset($object['phone'][$key]) ? $object['phone'][$key] : null;

                        $form_collect['email'] = $object['email'][$key];

                        $form_collect['under_authority'] = $object['under_authority'];

                        $form_collect['user_type'] = CH::getUserType()[0];

                        $form_collect['password'] = $object['name'][$key];

                        $user = $contact_person->addUser($form_collect);

                        if (isset($user->id)) {

                            $object['user_id'] = $user->id;

                            $object['generic_table_id'] = $subagency->id;

                            $object['generic_table'] = CH::getContactPersonGenericTables()[1];

                            $contact_person = new ContectPerson;

                            $contact_person->addContactPerson($object);
                        }
                    }
                }
            }


            return with($subagency);
        });
    }

    public function updateSubAgency($object)
    {
        return DB::transaction(function () use ($object) {

            $subAgency  = $this->getById($object['sub_agencies_id']);

            if (!empty($subAgency)) {

                $subAgency->name = $object['sub_agency_name'];

                $subAgency->address = $object['sub_agency_address'];

                $subAgency->update();

                // if (isset($object['user_id']) && count($object['user_id']) > 0) {

                // Ensure 'user_id', 'name', 'phone', 'email' exist and are arrays
                if (
                    isset($object['user_id'], $object['name'], $object['email']) &&
                    is_array($object['user_id']) &&
                    is_array($object['name']) &&
                    is_array($object['email']) &&
                    count($object['user_id']) > 0
                ) {

                    $user = new User();

                    foreach ($object['user_id'] as $key => $data) {

                        $form_collect['name'] = $object['name'][$key];

                        $form_collect['phone'] = isset($object['phone'][$key]) ? $object['phone'][$key] : null;

                        $form_collect['email'] = $object['email'][$key];

                        $form_collect['user_id'] = $object['user_id'][$key];

                        $form_collect['address'] = null;

                        $user = $user->updateUser($form_collect);
                    }
                }
                // if (isset($object['contact_person']) > 0) {

                if (
                    isset($object['contact_person'], $object['name'], $object['email']) &&
                    is_array($object['contact_person']) &&
                    count($object['contact_person']) > 0
                ) {

                    $user = new User();

                    $contact_person = new ContectPerson;

                    foreach ($object['contact_person'] as $key => $data) {

                        // $count = count($object['user_id']) + $key;
                        // Calculate index for contact person details
                        $count = (array_key_exists('user_id', $object) && is_array($object['user_id']))
                            ? count($object['user_id']) + $key
                            : $key;

                        $form_collect['name'] = $object['name'][$count];

                        $form_collect['phone'] = isset($object['phone'][$count]) && !empty($object['phone'][$count])
                            ? $object['phone'][$count]
                            : null;

                        $form_collect['email'] = $object['email'][$count];

                        $form_collect['under_authority'] = $object['under_authority'];

                        $form_collect['user_type'] = CH::getUserType()[0];

                        $form_collect['password'] = $object['name'][$key];

                        $user = $user->addUser($form_collect);

                        if (isset($user->id)) {

                            $object['user_id'] = $user->id;

                            $object['generic_table_id'] = $subAgency->id;

                            $object['generic_table'] = CH::getContactPersonGenericTables()[1];

                            $contact_person->addContactPerson($object);
                        }
                    }
                }
            }

            return with($subAgency);
        });
    }
    
    public function deleteSubAgency($subAgency)
    {

        return DB::transaction(function () use ($subAgency) {

            foreach ($subAgency->users as $user) {

                $user->ContectPerson->delete();
                
                $user->delete();
            }

            // $contact_person= new ContectPerson();
            // $contact_person->deleteContactPerson($subAgency->id);
            $this->deleteContactPerson($subAgency->id);

            $subAgency->delete();

            return with($subAgency);
        });
    }


    public function deleteContactPerson($subAgencyId)
    {
        return DB::transaction(function () use ($subAgencyId) {
            return ContectPerson::where(['generic_table' => CH::getContactPersonGenericTables()[1], 'generic_table_id' => $subAgencyId])->delete();
        });
    }

    public function getById($id)
    {
        return SubAgency::where('id', $id)->with('users')->first();
    }

    public function geSubAgencyById($subAgncy_id)
    {
        return SubAgency::where('id', $subAgncy_id)->with('users')->get();
    }

    public function deleteSubAgencyContactPerson($sub_agency_id)
    {
        return DB::transaction(function () use ($sub_agency_id) {

            $contact_person = $this->user->getUserById($sub_agency_id);

            if (isset($contact_person->id)) {
                $contact_person->delete();
                return with($contact_person);
            }
        });
    }


    public function users()
    {
        return $this->belongsToMany(User::class, 'contect_people', 'generic_table_id')->where('generic_table', 'sub_agencies');
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class)->withDefault();
    }
}
