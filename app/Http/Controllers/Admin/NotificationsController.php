<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * set all notifications of the user as read.
     *
     * @return \Illuminate\Http\Response
     */
    public function markAllAsRead()
    {
        Notification::where("receiver_id", session()->get("user"))->update("unread", 0);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function loadNotificationsAjax(Request $request, Notification $notification, $action = "all")
    {
        $notifications = null;
        switch ($action) {
            case 'unviewed':
                $notifications['notifications'] = Notification::where("receiver_id", session()->get("user"))
                ->where("viewed", 0)
                ->where("id", ">", $request->last_fetched_notification_id)
                ->with("sender:id,first_name,surname,avatar")
                ->get();
                $notifications['count'] = $notification->count();
            break;
            case "set_as_viewed":
                try {
                    Notification::where("receiver_id", session()->get("user"))
                                ->where("id", "<=", $request->last_fetched_notification_id)
                                ->update(["viewed" => 1]);
                } catch (\Exception $ex) {
                    return ["error" => "Failed to set notifications as viewed."];
                }
            break;
            case "recent":
                $notifications = Notification::where("receiver_id", session()->get("user"))
                ->with("sender:id,first_name,surname,avatar")
                ->limit(30)
                ->get();
            break;
        }
        
        return $notifications;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function edit(Notification $notification)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Notification $notification)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function destroy(Notification $notification)
    {
        //
    }
}
