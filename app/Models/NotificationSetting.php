<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    use HasFactory;

    public function getMuteModulesByProjectId($project_id)
    {
        $notification_module = NotificationSetting::where('project_id', $project_id)->first();

        return $notification_module;
    }
}
