<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::where('account_id', $request->user()->account_id)
            ->with(['site', 'mikrotikDevice'])
            ->latest()
            ->limit(100)
            ->get();

        return view('activity.index', [
            'events' => $events,
        ]);
    }
}
