<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ClaimRequestStatus;
use App\Enums\FoundItemStatus;
use App\Enums\LostItemStatus;
use App\Http\Controllers\Controller;
use App\Models\ClaimRequest;
use App\Models\FoundItem;
use App\Models\ItemReturn;
use App\Models\LostItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{

    public function __invoke(Request $request): View
    {

        $stats = [
            'total_lost' => LostItem::count(),
            'total_found' => FoundItem::count(),
            'pending_claims' => ClaimRequest::whereIn('status', [
                ClaimRequestStatus::Pending,
                ClaimRequestStatus::UnderReview,
                ClaimRequestStatus::AdditionalInformationRequired,
            ])->count(),
            'returned_items' => FoundItem::where('status', FoundItemStatus::Returned)->count()
                + LostItem::where('status', LostItemStatus::Resolved)->count(),
        ];

        $pendingClaims = ClaimRequest::with(['claimant', 'foundItem.category'])
            ->whereIn('status', [
                ClaimRequestStatus::Pending,
                ClaimRequestStatus::UnderReview,
                ClaimRequestStatus::AdditionalInformationRequired,
            ])
            ->latest()
            ->get();

        $approvedClaims = ClaimRequest::with(['claimant', 'foundItem.category'])
            ->where('status', ClaimRequestStatus::Approved)
            ->latest('approved_at')
            ->take(10)
            ->get();

        $recentReturns = ItemReturn::with(['foundItem', 'claimRequest.claimant', 'recordedBy'])
            ->latest('returned_at')
            ->take(10)
            ->get();

        $recentLost = LostItem::with(['user', 'category'])->latest()->take(5)->get();
        $recentFound = FoundItem::with(['user', 'category'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats',
            'pendingClaims',
            'approvedClaims',
            'recentReturns',
            'recentLost',
            'recentFound'
        ));
    }
}

