<?php

namespace App\Http\Controllers;

use App\Enums\ClaimRequestStatus;
use App\Enums\FoundItemStatus;
use App\Enums\LostItemStatus;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{

    public function welcome(Request $request): RedirectResponse
    {

        $user = $request->user();

        if ($user && $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('items.index');
    }

    public function home(Request $request): RedirectResponse
    {

        $user = $request->user();

        if ($user && $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('items.index');
    }

    public function index(Request $request): RedirectResponse
    {

        $user = $request->user();

        if ($user && $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('items.index');
    }

    public function placeholderItems(): RedirectResponse
    {
        return redirect()->route('dashboard')->with('info', 'Search and item discovery is being enabled in Phase 7.');
    }

    public function placeholderReportLost(): RedirectResponse
    {
        return redirect()->route('dashboard')->with('info', 'Lost item reporting form is being enabled in Phase 6.');
    }

    public function placeholderReportFound(): RedirectResponse
    {
        return redirect()->route('dashboard')->with('info', 'Found item reporting form is being enabled in Phase 6.');
    }

    public function placeholderClaims(): RedirectResponse
    {
        return redirect()->route('dashboard')->with('info', 'Claim tracking is being enabled in Phase 8.');
    }
}

