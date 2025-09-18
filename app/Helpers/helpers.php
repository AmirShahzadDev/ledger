<?php

// use StorageTrait;
use App\Models\User;
use App\Models\Project;
use BackblazeB2\Client;
use Illuminate\Http\File;
use App\Models\SystemFiles;
use App\Models\SystemFile;
use App\Models\ProjectUser;
// use App\Traits\StorageTrait;
use Illuminate\Http\Request;
use App\Models\SystemFileZip;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use App\Models\NotificationPusher;
use Spatie\Permission\Models\Role;
use App\Models\NotificationSetting;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use BackblazeB2\Exceptions\NotFoundException;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
// use Imagick;
// use DateTime;
use App\Helpers\helpers;
use Illuminate\Support\Facades\DB;

if (!function_exists('format_money')) {
    function format_money($amount, $currency = 'USD')
    {
        return number_format($amount, 2) . ' ' . $currency;
    }
}

if (!function_exists('format_us_date')) {
    function format_us_date($date)
    {
        if (!$date) return '';
        if ($date instanceof \DateTimeInterface) {
            return $date->format('m/d/Y');
        }
        $timestamp = strtotime($date);
        if ($timestamp === false) return '';
        return date('m/d/Y', $timestamp);
    }
}

if (!function_exists('getAdminRoles')) {
    function getAdminRoles()
    {
        return [
            'Admin', //0
            'Super Admin', //1
        ];
    }
}

if (!function_exists('filesGenericTables')) {
    function filesGenericTables()
    {
        return [
            'project_portals', //0
            'submittals', //1
            'daily_reports', //2
            'project_portal_invitation', //3
            'track_locations', //4
            'pg_photos', //5
            'project_checklists', //6
            'project_expenses', //7
            'sovs', //8
            'about_us', //9
            'rfis', //10
            'workers', //11
            'projects', //12
            'users', //13
            'companies', //14
            'project_documents', //15
            'progress_photos', //16
            'daily_reports', //17
            'submittals', //18
            'project_check_list', //19
            'project_portals', //20
            'cloud_bucket_trees' //21
        ];
    }
}

if (!function_exists('getContractor')) {
    function getContractor()
    {
        if (Auth::user()->hasRole('Contractor') || Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Super Admin')) {
            $contractor = Auth::user();
        } else {
            $contractor = Auth::user()->contractor;
        }
        return $contractor;
    }
}

if (!function_exists('getCompany')) {
    function getCompany()
    {
        return getContractor()->company;
    }
}

if (!function_exists('getCompanyId')) {
    function getCompanyId()
    {
        return getContractor()->company->id;
    }
}

if (!function_exists('getAuthUser')) {
    function getAuthUser()
    {
        return Auth::user();
    }
}

if (!function_exists('getAuthUserId')) {
    function getAuthUserId()
    {
        return Auth::user()->id;
    }
}

if (!function_exists('getCompanyByUser')) {
    function getCompanyByUser(User $user)
    {
        $contractor = ($user->user_type === 'Contractor' || $user->position === 'Contractor') ? $user : $user->contractor;
        return optional($contractor)->company;
    }
}

if (!function_exists('getSegment')) {
    function getSegment($array = [], $call_back = 'active')
    {
        if (count($array) > 1) {
            $call_back = $call_back . ' open';
        }
        if (in_array(\Request::segment(2), $array)) {
            return $call_back . ' open';
        }
        if (in_array(\Request::segment(3), $array)) {
            return $call_back;
        } else {
            return \Request::segment(2);
        }
    }
}

if (!function_exists('getGenericCondition')) {
    function getGenericCondition()
    {
        return ['company_id' => getCompanyId()];
    }
}

// if (!function_exists('dateFormat')) {
//     function dateFormat($value)
//     {
//         return str_replace('01-Jan-1970', ' ', date('m-d-Y', strtotime($value)));
//     }
// }

if (!function_exists('dateFormat')) {
    function dateFormat($value)
    {
        // Return empty string for null, empty, or non-string/non-DateTime values
        if (empty($value) || (!is_string($value) && !$value instanceof \DateTimeInterface)) {
            return '';
        }

        // If value is a DateTimeInterface, format directly
        if ($value instanceof \DateTimeInterface) {
            return $value->format('m-d-Y');
        }

        // Try to parse string date
        $timestamp = strtotime($value);
        if ($timestamp === false) {
            return ''; // Return empty string for invalid dates
        }

        // Format valid date
        return date('m-d-Y', $timestamp);
    }
}

// if (!function_exists('dateHtml')) {
//     function dateHtml($value)
//     {
//         return str_replace('1970-01-01', ' ', date('Y-m-d', strtotime($value)));
//     }
// }

if (!function_exists('dateHtml')) {
    function dateHtml($value)
    {
        // Return empty string for null, empty, or non-string/non-DateTime values
        if (empty($value) || (!is_string($value) && !$value instanceof \DateTimeInterface)) {
            return '';
        }

        // If value is a DateTimeInterface, format directly
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        // Try to parse string date
        $timestamp = strtotime($value);
        if ($timestamp === false) {
            return ''; // Return empty string for invalid dates
        }

        // Format valid date
        return date('Y-m-d', $timestamp);
    }
}

if (!function_exists('numberFormat')) {
    function numberFormat($value, $sign = '')
    {
        return $sign . number_format($value, 2);
    }
}

if (!function_exists('forceAssignPermission')) {
    function forceAssignPermission($user, $permissionId)
    {
        $permission = Permission::where('id', $permissionId)
            ->where('guard_name', 'web')
            ->first();

        if (!$permission) {
            throw new \Exception("Permission `{$permissionId}` with guard `web` not found.");
        }

        if (!$user->permissions->contains($permission->id)) {
            $user->permissions()->attach($permission->id);
        }
    }
}

if (!function_exists('getNameFromEmail')) {
    function getNameFromEmail(string $email): string
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return '';
        }
        $atPos = strpos($email, '@');
        if ($atPos === false) {
            return '';
        }
        $name = substr($email, 0, $atPos);
        return preg_replace('/[^a-zA-Z]/', '', $name);
    }
}

if (!function_exists('sanitizeCurrency')) {
    function sanitizeCurrency($value)
    {
        return floatval(preg_replace('/[^\d.]/', '', $value));
    }
}

if (!function_exists('calculateDiscount')) {
    function calculateDiscount($totalAmount, $percentage)
    {
        if ($percentage < 0 || $percentage > 100) {
            throw new \InvalidArgumentException('Percentage must be between 0 and 100.');
        }
        return ($totalAmount * $percentage) / 100;
    }
}

if (!function_exists('formatAmount')) {
    function formatAmount($amount)
    {
        return number_format((float)$amount, 2, '.', '');
    }
}

if (!function_exists('getConstrootName')) {
    function getConstrootName()
    {
        return '<span style="color:#01B2DC;">Const</span><span style="color:#F89A5A;">ROOT | Daily Logs</span>';
    }
}

if (!function_exists('getB2Client')) {
    function getB2Client()
    {
        $options = ['auth_timeout_seconds' => 60];
        $client = new Client(env('B2_ACCOUNT_ID'), env('B2_APP_KEY'));
        return $client;
    }
}

if (!function_exists('getB2BucketName')) {
    function getB2BucketName()
    {
        if (env('B2_BUCKET_NAME')) {
            return env('B2_BUCKET_NAME');
        } else {
            throw new NotFoundException('B2 Bucket Name not exist in variable B2_BUCKET_NAME of .env file');
        }
    }
}

if (!function_exists('uploadFileB2')) {
    function uploadFileB2($file, $b2_destination = null, $is_storage_consumed = false)
    {
        $extension = $file->getClientOriginalExtension();
        $name = uniqid() . '.' . $extension;
        $b2_destination = $b2_destination . "/" . $name;
        $client = getB2Client();

        $file_upload = $client->upload([
            'BucketName' => getB2BucketName(),
            'FileName' => $b2_destination,
            'Body' => file_get_contents($file->getRealPath())
        ]);

        if ($is_storage_consumed) {
            $file_size = $file->getSize() / 1048576; // Convert bytes to MB
            updateConsumedStorage($file_size);
        }

        return ['b2_destination' => $b2_destination, 'file_name' => $name];
    }
}

if (!function_exists('uploadZipFileB2')) {
    function uploadZipFileB2($file, $b2_destination = null, $is_storage_consumed = false, $prefix = 'Uploaded_File_')
    {
        $extension = $file->getClientOriginalExtension();
        $name = $prefix . uniqid() . '.' . $extension;
        $b2_destination = $b2_destination . "/" . $name;
        $client = getB2Client();

        $file_upload = $client->upload([
            'BucketName' => getB2BucketName(),
            'FileName' => $b2_destination,
            'Body' => file_get_contents($file->getRealPath())
        ]);

        if ($is_storage_consumed) {
            $file_size = $file->getSize() / 1048576; // Convert bytes to MB
            updateConsumedStorage($file_size);
        }

        return ['b2_destination' => $b2_destination, 'file_name' => $name];
    }
}

if (!function_exists('updateConsumedStorage')) {
    function updateConsumedStorage($file_size, $plus_minus = 'plus')
    {
        $user = new User;
        $user->updateConsumedStorage($file_size, $plus_minus);
    }
}

if (!function_exists('uploadSystemGeneratedFileB2')) {
    function uploadSystemGeneratedFileB2($file, $b2_destination = null, $is_storage_consumed = false)
    {
        $extension = 'pdf';
        $name = uniqid() . '.' . $extension;
        $b2_destination = $b2_destination . "/" . $name;
        $client = getB2Client();

        $file_upload = $client->upload([
            'BucketName' => getB2BucketName(),
            'FileName' => $b2_destination,
            'Body' => $file
        ]);

        if ($is_storage_consumed) {
            $file_size = strlen($file) / 1048576; // Convert bytes to MB
            updateConsumedStorage($file_size);
        }

        return ['b2_destination' => $b2_destination, 'file_name' => $name];
    }
}

if (!function_exists('getFileB2')) {
    function getFileB2($location)
    {
        $client = getB2Client();
        $fileContent = $client->getFileUri([
            'BucketName' => getB2BucketName(),
            'FileName' => $location,
        ]);
        return $fileContent['Uri'];
    }
}

if (!function_exists('deleteFileB2')) {
    function deleteFileB2($path, $contractor_id = null)
    {
        $client = getB2Client();
        $is_deleted = true;
        $bucket = [
            'BucketName' => getB2BucketName(),
            'FileName' => $path,
        ];

        if ($client->fileExists($bucket)) {
            $is_deleted = $client->deleteFile($bucket);
        }
        return $is_deleted;
    }
}

if (!function_exists('getS3FileSize')) {
    function getS3FileSize($s3_file_path)
    {
        return Storage::disk('b2')->size($s3_file_path);
    }
}

if (!function_exists('getB2FilePath')) {
    function getB2FilePath($module_name = '', $project_name = '', $root_folder_name = '')
    {
        $module_name = str_replace(' ', '_', strtolower($module_name));
        $project_name = str_replace(' ', '_', strtolower($project_name));
        $root_folder_name = str_replace(' ', '_', strtolower($root_folder_name));
        $today_date = date('m-d-Y');
        $path = $module_name . '/' . $today_date;

        if (Auth::check() && !(Auth::user()->hasRole('Super Admin') || Auth::user()->hasRole('Admin'))) {
            $company = getCompany();
            if ($company && isset($company->external_bucket_folder)) {
                $external_bucket_folder = $company->external_bucket_folder;
                $root_folder_name = $root_folder_name ? '/' . $root_folder_name : '';
                $project_name = $project_name ? '/' . $project_name : '';
                $module_name = $module_name ? '/' . $module_name : '';
                $today_date = '/' . $today_date;
                $path = $external_bucket_folder . $root_folder_name . $project_name . $module_name . $today_date;
            }
        }
        return $path;
    }
}

if (!function_exists('isFileExist')) {
    function isFileExist($location)
    {
        return Storage::disk('b2')->exists($location);
    }
}

if (!function_exists('renameB2File')) {
    function renameB2File($oldFilePath, $newFilePath)
    {
        if (isFileExist($oldFilePath)) {
            $fileContents = Storage::disk('b2')->get($oldFilePath);
            $newFilePathEncoded = urlencode($newFilePath);
            Storage::disk('b2')->put($newFilePathEncoded, $fileContents);
            Storage::disk('b2')->delete($oldFilePath);
            return true;
        }
        return false;
    }
}

if (!function_exists('constRootSettings')) {
    function constRootSettings()
    {
        return [
            'address' => '6614 Ave U Unit #699 Brooklyn, NY 11234',
            'contact' => '(347) 315-1504',
            'email' => 'info@constroot.com',
            'company_name' => 'ConstROOT | Daily Logs System Inc.',
            'end_url' => 'https://logs.constroot.com/'
        ];
    }
}

if (!function_exists('getDesignation')) {
    function getDesignation()
    {
        return [
            'CEO Constroot', //0
            'CEO', //1
            'Team Lead (Laravel Developer)', //2
            'Analaytical Head', //3
            'Jr-Laravel Developer', //4
            'Jr-Flutter Developer', //5
        ];
    }
}

if (!function_exists('getSubmittalStatus')) {
    function getSubmittalStatus()
    {
        return [
            0 => 'Pending',
            1 => 'Approved',
            2 => 'Rejected',
        ];
    }
}

if (!function_exists('getB2Folders')) {
    function getB2Folders()
    {
        return [
            'constroot_employees/', //0
        ];
    }
}

if (!function_exists('getRoleByNameIgnoreGuard')) {
    function getRoleByNameIgnoreGuard(string $roleName): ?Role
    {
        return Role::where('name', $roleName)->first();
    }
}

if (!function_exists('getPermissionByIdIgnoreGuard')) {
    function getPermissionByIdIgnoreGuard($id)
    {
        return Permission::where('id', $id)->first();
    }
}

if (!function_exists('hasPermissionIgnoreGuard')) {
    function hasPermissionIgnoreGuard($user, $permissionName)
    {
        $permission = Permission::where('name', $permissionName)->first();
        if (!$permission) return false;
        return $user->permissions->contains('name', $permissionName);
    }
}

if (!function_exists('givePermissionIgnoreGuard')) {
    function givePermissionIgnoreGuard($user, $permissionName)
    {
        $permission = Permission::where('name', $permissionName)->first();
        if (!$permission) {
            throw new \Exception("Permission `{$permissionName}` does not exist.");
        }
        $exists = DB::table('model_has_permissions')
            ->where('permission_id', $permission->id)
            ->where('model_id', $user->id)
            ->where('model_type', get_class($user))
            ->exists();
        if (!$exists) {
            DB::table('model_has_permissions')->insert([
                'permission_id' => $permission->id,
                'model_id' => $user->id,
                'model_type' => get_class($user),
            ]);
        }
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }
}

if (!function_exists('getContractorRoles')) {
    function getContractorRoles()
    {
        return [
            'Contractor', //0
            'Project Manager', //1
            'Assistant Project Manager', //2
            'Supervisor', //3
            'Superintendent', //4
        ];
    }
}

if (!function_exists('getAllRoles')) {
    function getAllRoles()
    {
        return array_merge(getAdminRoles(), getContractorRoles());
    }
}


if (!function_exists('getAvailableRoles')) {
    function getAvailableRoles()
    {
        $user = Auth::user();

        if ($user->hasRole('Admin')) {
            return Role::whereIn('name', ['Developer', 'Support Agent'])
                ->orderBy('id', 'desc')
                ->get();
        }

        if ($user->hasRole('Contractor') || $user->hasRole('Project Manager')) {
            return Role::whereNotIn('name', ['Developer', 'Support Agent', 'Admin', 'Super Admin', 'Contractor'])
                ->orderBy('id', 'desc')
                ->get();
        }

        return collect(); // empty collection if none match
    }
}


if (!function_exists('sendMessage')) {
    function sendMessage($send_to, $message)
    {
        $basic = new \Vonage\Client\Credentials\Basic("484359ef", "a5Z2opu1ygcvuavz");
        $client = new \Vonage\Client($basic);
        $response = $client->sms()->send(
            new \Vonage\SMS\Message\SMS($send_to, "vonage", $message)
        );
        $message = $response->current();
        if ($message->getStatus() == 0) {
            return [
                'status' => true,
                'message' => 'Message sent successfully.',
            ];
        }
        return [
            'status' => false,
            'message' => 'The message failed with status: ' . $message->getStatus(),
        ];
    }
}

if (!function_exists('getSuperAdmin')) {
    function getSuperAdmin()
    {
        return DB::table('users')->where('position', 'Super Admin')->first();
    }
}

if (!function_exists('strLimit')) {
    function strLimit($text, $limit = 100, $end = '...')
    {
        if (mb_strwidth($text, 'UTF-8') <= $limit) {
            return $text;
        }
        return rtrim(mb_strimwidth($text, 0, $limit, '', 'UTF-8')) . $end;
    }
}

if (!function_exists('getContactPersonGenericTables')) {
    function getContactPersonGenericTables()
    {
        return [
            'agencies', //0
            'sub_agencies', //1
            'aeors' //2
        ];
    }
}

if (!function_exists('getUserType')) {
    function getUserType()
    {
        return [
            'Contact Person', //0
            'Team Member', //1
        ];
    }
}

if (!function_exists('isModuleBelongsToPackage')) {
    function isModuleBelongsToPackage($module_id, $package_id)
    {
        $is_module_has_package = DB::table('package_modules')->where(['module_id' => $module_id, 'package_id' => $package_id, 'deleted_at' => null])->first();
        return isset($is_module_has_package->id);
    }
}

if (!function_exists('isSubModuleBelongsToPackage')) {
    function isSubModuleBelongsToPackage($sub_module_id, $package_id)
    {
        $is_module_has_package = DB::table('package_modules')->where(['sub_module_id' => $sub_module_id, 'package_id' => $package_id, 'deleted_at' => null])->first();
        return isset($is_module_has_package->id);
    }
}

if (!function_exists('isWholeModuleBelongsToPackage')) {
    function isWholeModuleBelongsToPackage($package_id, $module_id)
    {
        $count_module_has_package = DB::table('package_modules')->where(['package_id' => $package_id, 'module_id' => $module_id, 'deleted_at' => null])->count();
        $count_module = DB::table('sub_modules')->where(['module_id' => $module_id, 'deleted_at' => null])->count();
        return $count_module_has_package == $count_module;
    }
}

if (!function_exists('getDeletingAndInsertingValues')) {
    function getDeletingAndInsertingValues($old_values, $new_values)
    {
        $to_delete = array_diff($old_values, $new_values);
        $to_insert = array_diff($new_values, $old_values);
        return [
            'to_delete' => $to_delete,
            'to_insert' => $to_insert
        ];
    }
}

if (!function_exists('getProjectStatusList')) {
    function getProjectStatusList()
    {
        return [
            'Awarded',
            'Lost',
            'Completed'
        ];
    }
}

if (!function_exists('dailyReportWeatherScale')) {
    function dailyReportWeatherScale()
    {
        return [
            'C' => 'Celsius',
            'F' => 'Fahrenheit',
        ];
    }
}

if (!function_exists('dailyReportWeatherCondition')) {
    function dailyReportWeatherCondition()
    {
        return [
            'Sunny',
            'Cloudy',
            'Rainy',
        ];
    }
}

if (!function_exists('getSubmittalType')) {
    function getSubmittalType()
    {
        return [
            'Resubmission',
            'Product Data',
            'Samples',
            'Certification',
            'Shop Drawing',
            'Test Report',
            'Design Data',
            'As-Built',
            'Contract Closeout Docs',
        ];
    }
}

if (!function_exists('getProjectContractType')) {
    function getProjectContractType()
    {
        return [
            'Prime Contract',
            'Sub Contract',
            'Purchase Order(PO)'
        ];
    }
}

if (!function_exists('systemFileTypes')) {
    function systemFileTypes()
    {
        return [
            'Request', //0
            'Response', //1
            'Profile', //2
            'Logo', //3
            'Final File', //4
        ];
    }
}

if (!function_exists('getRootFolderName')) {
    function getRootFolderName()
    {
        return [
            'teams', //0
            'projects', //1
            'directory', //2
            'workforce', //3
        ];
    }
}

if (!function_exists('uploadFiles')) {
    function uploadFiles($input)
    {
        $system_file = new SystemFile();
        $form_collect['files'] = $input['file'];
        $form_collect['user_id'] = getAuthUserId();
        $form_collect['company_id'] = getCompanyId();
        $form_collect['root_folder_name'] = $input['root_folder_name'] ?? null;
        $form_collect['generic_table'] = $input['generic_table'] ?? null;
        $form_collect['generic_table_id'] = $input['generic_table_id'] ?? null;
        $form_collect['project_id'] = $input['project_id'] ?? null;
        $form_collect['rendom_id'] = $input['unique_id'] ?? null;
        $form_collect['type'] = $input['response_type'] ?? $input['request_type'] ?? null;

        $file = $form_collect['files'];
        $file_size = $file->getSize();
        $main_user = getContractor();
        $storageData = calculateUserStorage($main_user);
        $incomingFileSizeInMB = convertBytesToMB($file_size);
        $remainingInMB = floatval($storageData['remaining']['in_mb']);

        if ($incomingFileSizeInMB > $remainingInMB) {
            $errorMessage = sprintf(
                'Storage limit reached. You have used %s out of %s. Available space: %s',
                $storageData['consumed']['formatted'],
                $storageData['limit']['formatted'],
                $storageData['remaining']['formatted']
            );
            return response()->json([
                'status' => false,
                'message' => $errorMessage
            ], 400);
        }

        $uploadResult = $system_file->uploadSystemFile($form_collect);
        if ($uploadResult) {
            return response()->json([
                'status' => true,
                'message' => 'File Uploaded Successfully',
            ], 200);
        }
        return response()->json([
            'status' => false,
            'message' => 'File upload failed'
        ], 400);
    }
}

if (!function_exists('uploadMultipleFiles')) {
    function uploadMultipleFiles($input)
    {
        $system_file = new SystemFile();
        $form_collect['files'] = $input['files'];
        $form_collect['user_id'] = getAuthUserId();
        $form_collect['company_id'] = getCompanyId();
        $form_collect['generic_table'] = $input['generic_table'] ?? null;
        $form_collect['generic_table_id'] = $input['generic_table_id'] ?? null;
        $form_collect['root_folder_name'] = $input['root_folder_name'] ?? null;
        $form_collect['project_id'] = $input['project_id'] ?? null;
        $form_collect['rendom_id'] = $input['unique_id'] ?? null;
        $form_collect['type'] = $input['response_type'] ?? $input['request_type'] ?? null;

        $files = $form_collect['files'];
        $totalSizeInMB = 0;
        foreach ($files as $file) {
            $totalSizeInMB += convertBytesToMB($file->getSize());
        }

        $main_user = getContractor();
        $storageData = calculateUserStorage($main_user);
        $remainingInMB = floatval($storageData['remaining']['in_mb']);

        if ($totalSizeInMB > $remainingInMB) {
            $errorMessage = sprintf(
                'Storage limit reached. You have used %s out of %s. Available space: %s',
                $storageData['consumed']['formatted'],
                $storageData['limit']['formatted'],
                $storageData['remaining']['formatted']
            );
            return response()->json([
                'status' => false,
                'message' => $errorMessage
            ], 400);
        }

        if ($system_file->uploadSystemFiles($form_collect)) {
            return response()->json([
                'status' => true,
                'message' => 'Files Uploaded Successfully'
            ], 200);
        }
        return response()->json([
            'status' => false,
            'message' => 'File upload failed'
        ], 400);
    }
}

if (!function_exists('uploadZipFilesToBackblaze')) {
    function uploadZipFilesToBackblaze($input)
    {
        $system_file_zip = new SystemFileZip();
        $form_collect['files'] = $input['file'];
        $form_collect['user_id'] = getAuthUserId();
        $form_collect['company_id'] = getCompanyId();
        $form_collect['root_folder_name'] = $input['root_folder_name'] ?? null;
        $form_collect['generic_table'] = $input['generic_table'] ?? null;
        $form_collect['generic_table_id'] = $input['generic_table_id'] ?? null;
        $form_collect['project_id'] = $input['project_id'] ?? null;
        $form_collect['rendom_id'] = $input['unique_id'] ?? null;
        $form_collect['type'] = $input['response_type'] ?? $input['request_type'] ?? null;
        $form_collect['prefix'] = $input['prefix'] ?? 'Uploaded_File_';

        $file = $form_collect['files'];
        $file_size = $file->getSize();
        $storageCheck = canUploadFile(getAuthUser(), $file_size);

        if (!$storageCheck['can_upload']) {
            $errorMessage = sprintf(
                'Storage limit reached. You have used %s out of %s. Available space: %s',
                $storageCheck['current_usage'],
                $storageCheck['limit'],
                $storageCheck['available']
            );
            return null;
        }

        return $system_file_zip->uploadSystemZipFileToB2($form_collect);
    }
}

if (!function_exists('canUploadFile')) {
    function canUploadFile($user, $file_size)
    {
        $storageData = calculateUserStorage($user);
        $incomingFileSizeInMB = convertBytesToMB($file_size);
        $remainingInMB = floatval($storageData['remaining']['in_mb']);
        return [
            'can_upload' => $incomingFileSizeInMB <= $remainingInMB,
            'message' => $incomingFileSizeInMB > $remainingInMB ? 'Storage limit reached. Cannot upload the file.' : 'Storage available.',
            'current_usage' => $storageData['consumed']['formatted'],
            'limit' => $storageData['limit']['formatted'],
            'available' => $storageData['remaining']['formatted']
        ];
    }
}

if (!function_exists('generateAvatarFile')) {
    function generateAvatarFile($name)
    {
        $initials = implode('', array_map(fn($word) => strtoupper($word[0]), explode(' ', trim($name))));
        $avatar = Image::canvas(100, 100, '#007bff');
        $avatar->text($initials, 50, 50, function ($font) {
            $font->file(public_path('fonts/arial.ttf'));
            $font->size(40);
            $font->color('#ffffff');
            $font->align('center');
            $font->valign('middle');
        });

        $filename = 'avatar_' . time() . '.png';
        $tempFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $filename;
        $avatar->save($tempFile, 100, 'png');

        $uploadedFile = new UploadedFile(
            $tempFile,
            $filename,
            'image/png',
            null,
            true
        );

        register_shutdown_function(function () use ($tempFile) {
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
        });

        return $uploadedFile;
    }
}

if (!function_exists('systemFilesCancel')) {
    function systemFilesCancel($input)
    {
        $cancel_files = new SystemFile();
        $form_collect['rendom_id'] = $input['unique_id'];
        $is_cancel = $cancel_files->cancelFilesByRendomId($form_collect);
        $response = ['status' => $is_cancel, 'message' => $is_cancel ? 'File Cancel Successfully.' : 'Something went wrong.'];
        return response()->json($response);
    }
}

if (!function_exists('deleteSystemFileById')) {
    function deleteSystemFileById($input)
    {
        $delete_files = new SystemFile();
        $form_collect['id'] = $input['document_id'];
        $is_deleted = $delete_files->deleteSystemFileById($form_collect);
        $response = ['status' => $is_deleted, 'message' => $is_deleted ? 'File Deleted Successfully.' : 'Something went wrong.'];
        return response()->json($response);
    }
}

if (!function_exists('deleteSystemFileByUniqueIdAndFileName')) {
    function deleteSystemFileByUniqueIdAndFileName($input)
    {
        $delete_files = new SystemFile();
        $form_collect['unique_id'] = $input['unique_id'] ?? null;
        $form_collect['filename'] = $input['filename'];
        $is_deleted = isset($input['unique_id'])
            ? $delete_files->deleteSystemFileByUniqueIdAndFileName($form_collect)
            : $delete_files->deleteSystemFileByFileName($form_collect);
        $response = ['status' => $is_deleted, 'message' => $is_deleted ? 'File Deleted Successfully.' : 'Something went wrong.'];
        return response()->json($response);
    }
}

if (!function_exists('isSystemFilesCanceled')) {
    function isSystemFilesCanceled($input)
    {
        $system_file = new SystemFile();
        $form_collect['rendom_id'] = $input['unique_id'];
        $system_files = $system_file->getFilesByRendomId($form_collect['rendom_id']);
        return [
            'status' => !$system_files,
            'message' => $system_files ? 'File not canceled' : 'File already canceled'
        ];
    }
}

if (!function_exists('neglectMutedNotificationUsers')) {
    function neglectMutedNotificationUsers($project, $column = '')
    {
        $project_id = $project;
        if (!$project_id) return [];

        $notifyable_users = [];
        $project_users = array_merge(
            ProjectUser::where('project_id', $project_id)->pluck('user_id')->toArray(),
            [getContractor()->id]
        );

        if ($project_users) {
            $user_list = User::whereIn('id', $project_users)->select('id', 'name', 'email')->get();
            $user_ids = $user_list->pluck('id')->toArray();
            $settings = $column
                ? NotificationSetting::where(['notification_settings.project_id' => $project_id, 'notification_settings.' . $column => '1'])
                ->whereIn('user_id', $user_ids)
                ->pluck('user_id')->toArray()
                : [];

            foreach ($user_list as $user) {
                if (!in_array($user->id, $settings)) {
                    $notifyable_users[] = $user;
                }
            }
        }
        return $notifyable_users;
    }
}

if (!function_exists('storeNotification')) {
    function storeNotification($from_user, $to_users, $route, $perameter, $type = 0, $message = null)
    {
        $to_user_ids = collect($to_users)->pluck('id')->toArray();
        $notify = new NotificationPusher();

        if ($to_user_ids) {
            $notify->project_id = $perameter;
            $notify->from_user_id = $from_user;
            $notify->seen_user_id = json_decode(json_encode($to_user_ids));
            $notify->is_toasted = json_decode(json_encode($to_user_ids));
            $notify->to_user_id = json_decode(json_encode($to_user_ids));
            $notify->route = $route;
            $notify->params = $perameter;
            $notify->type = $type;
            $notify->message = $message;
            $notify->save();
        }
        return $notify;
    }
}

if (!function_exists('neglectNotificationSeenUser')) {
    function neglectNotificationSeenUser($user_ids)
    {
        if (!$user_ids) return [];
        $user_list = User::whereIn('id', $user_ids)->select('id', 'name', 'email')->get();
        $notifyable_users = [];
        foreach ($user_list as $user) {
            if ($user->id != getAuthUserId()) {
                $notifyable_users[] = $user;
            }
        }
        return $notifyable_users;
    }
}

if (!function_exists('sendAppNotification')) {
    function sendAppNotification($user_list, $object)
    {
        $data = [];
        foreach ($user_list as $key => $user) {
            $data[$key] = [
                'type' => 'contractor',
                'notifiable_id' => $user->id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
                'data' => $object['data'],
                'notifiable_type' => $object['notifiable_type'],
            ];
            if (isset($object['description'])) {
                $data[$key]['description'] = $object['description'];
            }
        }
        DB::table('notifications')->insert($data);
    }
}

if (!function_exists('getFileIconClass')) {
    function getFileIconClass($fileExtension)
    {
        $extensionMap = [
            'jpeg' => 'fa-file-image',
            'jpg' => 'fa-file-image',
            'png' => 'fa-file-image',
            'pdf' => 'fa-file-pdf',
            'doc' => 'fa-file-word',
            'docx' => 'fa-file-word',
            'xls' => 'fa-file-excel',
            'xlsx' => 'fa-file-excel',
            'ppt' => 'fa-file-powerpoint',
            'pptx' => 'fa-file-powerpoint',
            'zip' => 'fa-file-archive',
            'rar' => 'fa-file-archive',
            'mp3' => 'fa-file-audio',
            'wav' => 'fa-file-audio',
            'mp4' => 'fa-file-video',
            'avi' => 'fa-file-video',
            'html' => 'fa-file-code',
            'css' => 'fa-file-code',
            'js' => 'fa-file-code',
            'txt' => 'fa-file-alt',
        ];
        $fileExtension = strtolower($fileExtension);
        return $extensionMap[$fileExtension] ?? 'fa-file';
    }
}

if (!function_exists('getFileExtension')) {
    function getFileExtension($fileUrl)
    {
        return pathinfo($fileUrl, PATHINFO_EXTENSION);
    }
}

if (!function_exists('getPermissionTypes')) {
    function getPermissionTypes()
    {
        return [
            0 => 'Super Admin',
            1 => 'Admin',
            2 => 'User',
            3 => 'Contractor',
        ];
    }
}

if (!function_exists('applyWatermark')) {
    function applyWatermark(UploadedFile $file, $project_id)
    {
        try {
            $project = Project::find($project_id);
            if (!$project) {
                return $file;
            }

            $project_name = $project->name ?? 'Unknown Project';
            $project_description = $project->description ?? 'No Description';
            $project_phone = $project->project_representative_phone ?? 'No Phone';
            $maxDescLength = 60;
            if (strlen($project_description) > $maxDescLength) {
                $project_description = substr($project_description, 0, $maxDescLength) . '...';
            }

            $agency_name = null;
            $contact_person = null;
            if (isset($project->sub_agency_id)) {
                $agency_name = $project->subAgency->name ?? null;
                $contact_person = $project->subAgencyFocalPerson->name ?? null;
            } elseif (isset($project->agency_id)) {
                $agency_name = $project->agency->name ?? null;
                $contact_person = $project->agencyFocalPerson->name ?? null;
            } elseif (isset($project->aeor_id)) {
                $agency_name = $project->aeor->name ?? null;
                $contact_person = $project->aeorFocalPerson->name ?? null;
            }

            $image = Image::make($file->getRealPath());
            $width = $image->width();
            $height = $image->height();
            $titleFontSize = min(max(floor($height * 0.025), 14), 26);
            $infoFontSize = max($titleFontSize * 0.85, 12);
            $padding = round($height * 0.02);
            $xPosition = $width - $padding;

            $watermarkText = array_filter([
                "Project: $project_name",
                "Description: $project_description",
                "Phone: $project_phone",
                $agency_name ? "Agency: $agency_name" : null,
                $contact_person ? "Contact: $contact_person" : null,
            ]);

            $boxHeight = count($watermarkText) * ($infoFontSize * 1.8);
            $boxPadding = 15;
            $boxWidth = max(array_map('strlen', $watermarkText)) * ($infoFontSize * 0.6);
            $yStart = $height - $padding - $boxHeight;

            $image->rectangle(
                $xPosition - $boxWidth - $boxPadding,
                $yStart - $boxPadding,
                $xPosition + $boxPadding,
                $yStart + $boxHeight + $boxPadding,
                function ($draw) {
                    $draw->background('rgba(0, 0, 0, 0.65)');
                }
            );

            $applyText = function ($text, $yOffset, $size) use ($image, $xPosition) {
                $image->text($text, $xPosition + 2, $yOffset + 2, function ($font) use ($size) {
                    $font->file(public_path('fonts/arial.ttf'));
                    $font->size($size);
                    $font->color('rgba(0, 0, 0, 0.6)');
                    $font->align('right');
                    $font->valign('top');
                });
                $image->text($text, $xPosition, $yOffset, function ($font) use ($size) {
                    $font->file(public_path('fonts/arial.ttf'));
                    $font->size($size);
                    $font->color('#ffffff');
                    $font->align('right');
                    $font->valign('top');
                });
            };

            $yPosition = $yStart;
            foreach ($watermarkText as $text) {
                $applyText($text, $yPosition, $infoFontSize);
                $yPosition += ($infoFontSize * 1.8);
            }

            $image->save($file->getRealPath());
            return new UploadedFile(
                $file->getRealPath(),
                $file->getClientOriginalName(),
                $file->getClientMimeType(),
                null,
                true
            );
        } catch (\Exception $e) {
            Log::error('Watermark error: ' . $e->getMessage());
            return $file;
        }
    }
}

if (!function_exists('compressUploadedImage')) {
    function compressUploadedImage(UploadedFile $file)
    {
        try {
            $extension = strtolower($file->getClientOriginalExtension());
            $fileName = uniqid('compressed_', true) . '.' . $extension;
            $tempPath = storage_path('app/tmp/' . $fileName);

            if (!file_exists(dirname($tempPath))) {
                mkdir(dirname($tempPath), 0755, true);
            }

            $sourcePath = $file->getRealPath();
            copy($sourcePath, $tempPath . '.original');
            $sourcePath = $tempPath . '.original';

            $success = false;
            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff', 'tif', 'heic'])) {
                $success = compressImage($sourcePath, $tempPath, $extension);
            } elseif ($extension === 'pdf') {
                $success = compressPdf($sourcePath, $tempPath);
            } elseif (in_array($extension, ['cr2', 'nef', 'arw', 'dng', 'orf', 'rw2'])) {
                $success = compressRawImage($sourcePath, $tempPath);
            } else {
                $success = copy($sourcePath, $tempPath);
            }

            if (file_exists($sourcePath) && $sourcePath !== $file->getRealPath()) {
                unlink($sourcePath);
            }

            if (!$success || !file_exists($tempPath)) {
                throw new \Exception('Compression failed.');
            }

            return new UploadedFile(
                $tempPath,
                $file->getClientOriginalName(),
                $file->getMimeType(),
                $file->getError(),
                true
            );
        } catch (\Exception $e) {
            Log::error('Compression error: ' . $e->getMessage());
            return null;
        }
    }
}

if (!function_exists('compressImage')) {
    function compressImage($sourcePath, $tempPath, $extension)
    {
        try {
            if (!file_exists($sourcePath)) {
                return false;
            }
            if (!extension_loaded('gd')) {
                return copy($sourcePath, $tempPath);
            }

            $success = false;
            switch ($extension) {
                case 'jpg':
                case 'jpeg':
                    $image = @imagecreatefromjpeg($sourcePath);
                    if (!$image) return copy($sourcePath, $tempPath);
                    $success = imagejpeg($image, $tempPath, 90);
                    break;
                case 'png':
                    $image = @imagecreatefrompng($sourcePath);
                    if (!$image) return copy($sourcePath, $tempPath);
                    imagepalettetotruecolor($image);
                    imagealphablending($image, false);
                    imagesavealpha($image, true);
                    $success = imagepng($image, $tempPath, 6);
                    break;
                case 'gif':
                    $image = @imagecreatefromgif($sourcePath);
                    if (!$image) return copy($sourcePath, $tempPath);
                    $success = imagegif($image, $tempPath);
                    break;
                case 'bmp':
                    if (function_exists('imagecreatefrombmp') && function_exists('imagebmp')) {
                        $image = @imagecreatefrombmp($sourcePath);
                        if (!$image) return copy($sourcePath, $tempPath);
                        $success = imagebmp($image, $tempPath, true);
                    } else {
                        return copy($sourcePath, $tempPath);
                    }
                    break;
                case 'tiff':
                case 'tif':
                case 'heic':
                    if (isImageMagickAvailable()) {
                        exec("convert '$sourcePath' -compress jpeg -quality 90 '$tempPath'", $output, $return);
                        $success = ($return === 0);
                        if (!$success) return copy($sourcePath, $tempPath);
                    } else {
                        return copy($sourcePath, $tempPath);
                    }
                    break;
                default:
                    return copy($sourcePath, $tempPath);
            }

            if (isset($image) && is_resource($image)) {
                imagedestroy($image);
            }
            return $success && file_exists($tempPath);
        } catch (\Exception $e) {
            return copy($sourcePath, $tempPath);
        }
    }
}

if (!function_exists('compressPdf')) {
    function compressPdf($sourcePath, $tempPath)
    {
        try {
            if (!isGhostscriptAvailable()) {
                return copy($sourcePath, $tempPath);
            }
            $safeSourcePath = escapeshellarg($sourcePath);
            $safeTempPath = escapeshellarg($tempPath);
            $cmd = "gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/ebook -dNOPAUSE -dQUIET -dBATCH -sOutputFile=$safeTempPath $safeSourcePath";
            exec($cmd, $output, $return);
            return $return === 0 && file_exists($tempPath);
        } catch (\Exception $e) {
            return copy($sourcePath, $tempPath);
        }
    }
}

if (!function_exists('compressRawImage')) {
    function compressRawImage($sourcePath, $tempPath)
    {
        try {
            if (!isImageMagickAvailable()) {
                return copy($sourcePath, $tempPath);
            }
            $safeSourcePath = escapeshellarg($sourcePath);
            $safeTempPath = escapeshellarg($tempPath);
            exec("convert $safeSourcePath -quality 90 $safeTempPath", $output, $return);
            return $return === 0 && file_exists($tempPath);
        } catch (\Exception $e) {
            return copy($sourcePath, $tempPath);
        }
    }
}

if (!function_exists('isImageMagickAvailable')) {
    function isImageMagickAvailable()
    {
        exec("which convert", $output, $return);
        return $return === 0;
    }
}

if (!function_exists('isGhostscriptAvailable')) {
    function isGhostscriptAvailable()
    {
        exec("which gs", $output, $return);
        return $return === 0;
    }
}

if (!function_exists('calculateMaxDimensions')) {
    function calculateMaxDimensions($memoryLimitInGB = 1.5)
    {
        $memoryLimitInBytes = $memoryLimitInGB * 1024 * 1024 * 1024;
        $bytesPerPixel = 3;
        $maxPixels = $memoryLimitInBytes / $bytesPerPixel;
        $maxDimension = sqrt($maxPixels);
        $maxWidth = (int) $maxDimension;
        $maxHeight = $maxWidth;
        return [$maxWidth, $maxHeight];
    }
}

if (!function_exists('gotenbergBaseUrl')) {
    function gotenbergBaseUrl()
    {
        return app()->environment('local') ? 'http://localhost:3000' : 'http://198.251.75.10:8080';
    }
}

if (!function_exists('getIpInfo')) {
    function getIpInfo($ipAddress)
    {
        $url = "http://ipinfo.io/{$ipAddress}/json";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);
        curl_close($ch);
        return json_decode($result, true);
    }
}

if (!function_exists('convertToMB')) {
    function convertToMB($storage, $unit)
    {
        switch (strtoupper($unit)) {
            case 'TB':
                return $storage * 1024 * 1024;
            case 'GB':
                return $storage * 1024;
            case 'MB':
                return $storage;
            default:
                throw new \InvalidArgumentException("Invalid unit provided: {$unit}");
        }
    }
}

if (!function_exists('getMaxImageDimensions')) {
    function getMaxImageDimensions()
    {
        return [
            'width' => 10000,
            'height' => 5000,
        ];
    }
}

if (!function_exists('logUserLogin')) {
    function logUserLogin()
    {
        $user = getAuthUser();
        $company_id = $user->company_id;
        if (is_null($company_id) && !is_null($user->under_authority)) {
            $authorityUser = User::find($user->under_authority);
            if ($authorityUser) {
                $company_id = $authorityUser->company_id;
            }
        }

        $existingLog = DB::table('login_logs')
            ->where('user_id', $user->id)
            ->where('company_id', $company_id)
            ->first();

        if ($existingLog) {
            DB::table('login_logs')
                ->where('user_id', $user->id)
                ->where('company_id', $company_id)
                ->update([
                    'last_login' => today(),
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('login_logs')->insert([
                'user_id' => $user->id,
                'company_id' => $company_id,
                'last_login' => today(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

if (!function_exists('calculateUserStorage')) {
    function calculateUserStorage(User $user)
    {
        $subscribedPlan = $user;
        $storageLimit = floatval($subscribedPlan->storage);
        $storageUnit = $subscribedPlan->unit;
        $storageLimitInMB = convertToMB($storageLimit, $storageUnit);

        $files = SystemFile::where('user_id', $user->id)
            ->whereNull('rendom_id')
            ->get();

        $consumedStorage = 0;
        foreach ($files as $file) {
            $fileSize = floatval($file->file_size);
            $fileSizeUnit = $file->file_size_unit;
            $consumedStorage += convertToMB($fileSize, $fileSizeUnit);
        }

        $consumedStorageInGB = $consumedStorage / 1024;
        $remainingStorageInMB = $storageLimitInMB - $consumedStorage;
        $remainingStorageInGB = $remainingStorageInMB / 1024;
        $usagePercentage = ($storageLimitInMB > 0) ? ($consumedStorage / $storageLimitInMB) * 100 : 0;

        return [
            'limit' => [
                'value' => $storageLimit,
                'unit' => $storageUnit,
                'in_mb' => $storageLimitInMB . ' MB',
                'formatted' => $storageLimit . ' ' . $storageUnit
            ],
            'consumed' => [
                'value' => round($consumedStorageInGB, 2),
                'unit' => 'GB',
                'in_mb' => $consumedStorage . ' MB',
                'formatted' => round($consumedStorageInGB, 2) . ' GB'
            ],
            'remaining' => [
                'value' => round($remainingStorageInGB, 2),
                'unit' => 'GB',
                'in_mb' => $remainingStorageInMB . ' MB',
                'formatted' => round($remainingStorageInGB, 2) . ' GB'
            ],
            'usage_percentage' => round($usagePercentage, 2),
            'remaining_percentage' => round(100 - $usagePercentage, 2),
            'usage_percentage_formatted' => round($usagePercentage, 2) . '%',
            'remaining_percentage_formatted' => round(100 - $usagePercentage, 2) . '%'
        ];
    }
}

if (!function_exists('letConvertToMB')) {
    function letConvertToMB($value, $unit)
    {
        switch (strtoupper($unit)) {
            case 'KB':
                return $value / 1024;
            case 'MB':
                return $value;
            case 'GB':
                return $value * 1024;
            case 'TB':
                return $value * 1024 * 1024;
            default:
                return $value;
        }
    }
}

if (!function_exists('convertBytesToMB')) {
    function convertBytesToMB($bytes)
    {
        return $bytes / (1024 * 1024);
    }
}

if (!function_exists('formatBillingPeriod')) {
    function formatBillingPeriod($startDate, $endDate, $timezone = 'UTC')
    {
        $start = \Carbon\Carbon::parse($startDate)->setTimezone($timezone);
        $end = \Carbon\Carbon::parse($endDate)->setTimezone($timezone);
        return $start->format('M d, Y H:i:s') . ' - ' . $end->format('M d, Y H:i:s');
    }
}

if (!function_exists('calculateDaysRemaining')) {
    function calculateDaysRemaining($startDate, $endDate)
    {
        $start = \Carbon\Carbon::parse($startDate);
        $end = \Carbon\Carbon::parse($endDate);
        $now = \Carbon\Carbon::now();
        $totalDays = $start->diffInDays($end);
        $hoursElapsed = $start->diffInHours($now);
        $daysElapsed = $hoursElapsed / 24;
        return max(0, floor($totalDays - $daysElapsed));
    }
}

if (!function_exists('getPackageByTier')) {
    function getPackageByTier($tier)
    {
        switch ((int) $tier) {
            case 0:
                return \App\Models\Package::where('name', 'Tier 1')->first();
            case 1:
                return \App\Models\Package::where('name', 'Tier 2')->first();
            default:
                return null;
        }
    }
}
