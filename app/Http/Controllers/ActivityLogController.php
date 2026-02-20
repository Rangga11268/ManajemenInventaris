<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->get('search');
        $action  = $request->get('action');
        $dateFrom = $request->get('date_from');
        $dateTo  = $request->get('date_to');

        $logs = ActivityLog::with('user')
            ->when($search, fn($q) => $q->where('description', 'like', "%{$search}%"))
            ->when($action,  fn($q) => $q->where('action', $action))
            ->when($dateFrom, fn($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo,  fn($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->latest('created_at')
            ->paginate(20)
            ->appends($request->query());

        return view('activityLog.index', compact('logs', 'search', 'action', 'dateFrom', 'dateTo'));
    }
}
