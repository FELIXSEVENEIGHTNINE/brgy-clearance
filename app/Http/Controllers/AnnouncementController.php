<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAnnouncementRequest;
use App\Models\Announcement;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * AnnouncementController
 *
 * Handles announcement creation and display workflows.
 */
class AnnouncementController extends Controller
{
    /**
     * Display all announcements.
     */
    public function index(): View
    {
        $announcements = Announcement::active()
            ->orderBy('start_date', 'desc')
            ->paginate(10);

        return view('announcements.index', compact('announcements'));
    }

    /**
     * Show the announcement creation form.
     */
    public function create(): View
    {
        return view('announcements.create');
    }

    /**
     * Store a new announcement.
     */
    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        try {
            Announcement::create($request->validated());

            return redirect()->back()
                ->with('success', 'Announcement posted successfully!');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to post announcement. Please try again.')
                ->withInput();
        }
    }
}

