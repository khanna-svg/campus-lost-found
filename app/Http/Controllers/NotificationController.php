<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\ClaimRequest;
use App\Models\FoundItem;
use App\Models\LostItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Display the authenticated user's notification center.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $filter = $request->query('filter', 'all');

        $query = $user->notifications()->latest();

        if ($filter === 'unread') {
            $query->whereNull('read_at');
        }

        $notifications = $query->paginate(15)->withQueryString();

        // Batch-check whether related records still exist so we never render broken 404 "View" buttons
        $items = $notifications->getCollection();
        $lostIds = $items->where('related_type', 'lost_item')->pluck('related_id')->filter()->unique();
        $foundIds = $items->where('related_type', 'found_item')->pluck('related_id')->filter()->unique();
        $claimIds = $items->where('related_type', 'claim_request')->pluck('related_id')->filter()->unique();

        $existingLost = $lostIds->isNotEmpty() ? LostItem::whereIn('id', $lostIds)->pluck('id')->flip() : collect();
        $existingFound = $foundIds->isNotEmpty() ? FoundItem::whereIn('id', $foundIds)->pluck('id')->flip() : collect();
        $existingClaims = $claimIds->isNotEmpty() ? ClaimRequest::whereIn('id', $claimIds)->pluck('id')->flip() : collect();

        $items->each(function (AppNotification $notification) use ($existingLost, $existingFound, $existingClaims) {
            $exists = match ($notification->related_type) {
                'lost_item' => $existingLost->has($notification->related_id),
                'found_item' => $existingFound->has($notification->related_id),
                'claim_request' => $existingClaims->has($notification->related_id),
                default => false,
            };
            $notification->setAttribute('target_exists', $exists);
        });

        $unreadCount = $user->unreadNotifications()->count();

        return view('notifications.index', compact('notifications', 'filter', 'unreadCount'));
    }

    /**
     * Mark a single notification as read and optionally navigate to its target resource.
     */
    public function markAsRead(Request $request, AppNotification $notification): RedirectResponse|JsonResponse
    {
        if ($notification->user_id !== $request->user()->id) {
            abort(403);
        }

        $notification->markAsRead();

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        if ($notification->action_url) {
            if ($notification->relatedTargetExists()) {
                return redirect($notification->action_url);
            }

            return back()->with('info', 'Notification marked as read. The referenced item or claim is no longer available.');
        }

        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all notifications for the authenticated user as read.
     */
    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
