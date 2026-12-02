<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    /**
     * Pengumuman aktif.
     */
    public function index(): View
    {
        return view('announcements.index', [
            'announcements' => Announcement::query()->active()->orderByNewest()->paginate(15),
        ]);
    }
}
