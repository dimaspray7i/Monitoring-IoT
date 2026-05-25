<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::where('user_id', Auth::id());

        // Filter by activity type
        if ($request->has('activity') && $request->activity) {
            $query->where('activity', $request->activity);
        }

        // Filter by date range
        if ($request->has('from_date') && $request->from_date) {
            $query->whereDate('activity_time', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date) {
            $query->whereDate('activity_time', '<=', $request->to_date);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        // Eager load user and paginate
        $logs = $query->with('user')
            ->latest('activity_time')
            ->paginate(25);

        return view('activity-logs.index', compact('logs'));
    }
}