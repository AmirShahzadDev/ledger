<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use App\Models\Project;
use App\Models\User;
use Carbon\Carbon;
use DB;
use CH;
use Auth;
// use Illuminate\Database\Eloquent\SoftDeletes;

class NotificationPusher extends Model
{

    // use SoftDeletes;

    protected $casts = [
        'to_user_id' => 'array',
        'seen_user_id' => 'array',
        'is_toasted' => 'array'

    ];

    protected $hidden = [

        'updated_at'
    ];

    protected $fillable = ['seen_user_id'];

    public function storeNotification($event)
    {   
        return DB::transaction(function() use ($event){
            $notify = new NotificationPusher;

            $notify->from_user_id = $event->from_user;
            $notify->to_user_id   = $event->to_users;
            $notify->route        = $event->route;
            $notify->params       = $event->params; // JUST ONE ID
            $notify->type         = $event->type; 
            $notify->message      = $event->message; 

            $notify->save();

            return with($notify);

        });
    }

    public function getUserNotification()
    {
        // return NotificationPusher::where('is_seen',0)->whereJsonContains('to_user_id',Auth::user()->id)->orderBy('id','desc')->take(50)->get();
        return NotificationPusher::whereJsonContains('seen_user_id',Auth::user()->id)->whereJsonContains('to_user_id',Auth::user()->id)->orderBy('id','desc')->take(50)->get();
    }

    public function getToastedNotifications()
    {
        return NotificationPusher::whereJsonContains('is_toasted',Auth::user()->id)->whereJsonContains('to_user_id',Auth::user()->id)->orderBy('id','desc')->take(50)->get();
    }


    public function updateNotificationSeen($id)
    {
        $this->markNotificationAsSeen($id);
        return NotificationPusher::where('id',$id)->update(['is_seen' => 1]);
    }

    public function markNotificationAsSeen($id)
    {
        $notification = NotificationPusher::where('id',$id)->first();

        $user_list = CH::neglectNotificationSeenUser($notification->seen_user_id);
             
        if(sizeof($user_list) > 0)
        {
            $notification->seen_user_id   = collect($user_list)->pluck('id')->toArray();
        }    
        else{
            $notification->seen_user_id   = $user_list;
        }    
        $notification->update();

        // $seen_user_ids = [Auth::user()->id];

        // if(isset($notification->id))
        // {
        //     $seen_user = $notification->seen_user_id;

        //     if(is_array($seen_user)){

        //         $seen_user_ids = $seen_user+$seen_user_ids;
        //     }


        //     $notification->update(['seen_user_id'=>$seen_user_ids]);
        // }

        
    }

    public function updateNotificationSeenAll($id_list)
    {
        return NotificationPusher::whereIn('id',$id_list)->update(['seen_user_id' => []]);
    }

    public function updateNotificationAppear()
    {
        return NotificationPusher::where('is_appear',0)->whereJsonContains('to_user_id',Auth::user()->id)->update(['is_appear' => 1]);
    }

    public function updateToastedNotifications($toasred_ids)
    {
        $notification =  NotificationPusher::whereJsonContains('is_toasted',Auth::user()->id)->whereIn('id',$toasred_ids)->get();

        if(sizeof($notification) > 0)
        {
            foreach($notification as $notify){
                
                $user_list = CH::neglectNotificationSeenUser($notify->is_toasted);
             
                if(sizeof($user_list) > 0)
                {
                    $notify->is_toasted   = collect($user_list)->pluck('id')->toArray();
                }    
                else{
                    $notify->is_toasted   = $user_list;
                }    
                $notify->update();
            }

        }

    }

    public function getNotificationsByUserId($user_id)
    {
        return  NotificationPusher::whereJsonContains('to_user_id', $user_id)->orderBy('id','DESC')->get();
    }

    public function getLatestNotificationsByUserId($user_id)
    {
        
        return  NotificationPusher::whereJsonContains('to_user_id',$user_id)->orderBy('id','DESC')->limit(5)->get();
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'from_user_id', 'id')->withDefault();
    }

    public function deleteOldNotification(){

        $new = NotificationPusher::whereJsonContains('seen_user_id',Auth::user()->id)->whereJsonContains('to_user_id',Auth::user()->id)->orderBy('id','desc')->get();

        foreach($new as $new)
        {

            $old_date      = Carbon::parse($new->created_at);
            $current_date  = Carbon::parse(Carbon::now());
    
            $days = $current_date->diffInDays($old_date);

            if($days > 30){

                $new->delete();

            }
        }
    }

}
