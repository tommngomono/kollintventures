<?php

namespace App\Http\Controllers;

use App\Models\Communication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationsController extends Controller
{
    /**
     * Show notifications for the authenticated user
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Communication::where(function($q) use ($user) {
            // Direct messages to user
            $q->where('recipient_id', $user->id)
              // Or broadcast messages to user's role
              ->orWhere(function($q2) use ($user) {
                  $q2->where('is_broadcast', true)
                     ->whereJsonContains('target_groups', $user->role);
              })
              // Or broadcast to all users
              ->orWhere(function($q3) {
                  $q3->where('is_broadcast', true)
                     ->whereJsonContains('target_groups', 'all');
              });
        })->with(['sender', 'company']);

        // Apply filters
        if ($request->filter === 'unread') {
            $query->where('is_read', false);
        } elseif ($request->filter === 'project') {
            $query->where('type', 'project_update');
        } elseif ($request->filter === 'announcement') {
            $query->where('type', 'announcement');
        }

        $notifications = $query->latest('sent_at')->paginate(15);

        // Get counts
        $unreadCount = Communication::where(function($q) use ($user) {
            $q->where('recipient_id', $user->id)
              ->orWhere(function($q2) use ($user) {
                  $q2->where('is_broadcast', true)
                     ->whereJsonContains('target_groups', $user->role);
              })
              ->orWhere(function($q3) {
                  $q3->where('is_broadcast', true)
                     ->whereJsonContains('target_groups', 'all');
              });
        })->where('is_read', false)->count();

        $totalCount = Communication::where(function($q) use ($user) {
            $q->where('recipient_id', $user->id)
              ->orWhere(function($q2) use ($user) {
                  $q2->where('is_broadcast', true)
                     ->whereJsonContains('target_groups', $user->role);
              })
              ->orWhere(function($q3) {
                  $q3->where('is_broadcast', true)
                     ->whereJsonContains('target_groups', 'all');
              });
        })->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount',
            'totalCount'
        ));
    }

    /**
     * Mark a notification as read
     */
    public function markAsRead(Communication $notification)
    {
        $user = Auth::user();
        
        // Verify user can access this notification
        if ($notification->recipient_id === $user->id || 
            ($notification->is_broadcast && 
             (in_array($user->role, $notification->target_groups ?? []) || 
              in_array('all', $notification->target_groups ?? [])))) {
            
            $notification->markAsRead();
        }

        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        $user = Auth::user();
        
        Communication::where(function($q) use ($user) {
            $q->where('recipient_id', $user->id)
              ->orWhere(function($q2) use ($user) {
                  $q2->where('is_broadcast', true)
                     ->whereJsonContains('target_groups', $user->role);
              })
              ->orWhere(function($q3) {
                  $q3->where('is_broadcast', true)
                     ->whereJsonContains('target_groups', 'all');
              });
        })->where('is_read', false)
          ->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Delete a notification
     */
    public function delete(Communication $notification)
    {
        $user = Auth::user();
        
        // Only allow deletion of direct messages to the user
        if ($notification->recipient_id === $user->id) {
            $notification->delete();
            return back()->with('success', 'Notification deleted.');
        }

        return back()->with('error', 'Cannot delete this notification.');
    }

    /**
     * Get unread count for navbar
     */
    public function getUnreadCount()
    {
        $user = Auth::user();
        
        $count = Communication::where(function($q) use ($user) {
            $q->where('recipient_id', $user->id)
              ->orWhere(function($q2) use ($user) {
                  $q2->where('is_broadcast', true)
                     ->whereJsonContains('target_groups', $user->role);
              })
              ->orWhere(function($q3) {
                  $q3->where('is_broadcast', true)
                     ->whereJsonContains('target_groups', 'all');
              });
        })->where('is_read', false)->count();

        return response()->json(['count' => $count]);
    }
}
