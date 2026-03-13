<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\InstructorAuditLog;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        if (auth()->id() === $user->id) {
            return back()->with('error', 'Admin cannot delete own account.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    public function auditLogs(Request $request)
    {
        $logs = InstructorAuditLog::with(['instructor', 'course'])
            ->when($request->filled('instructor_id'), function ($query) use ($request) {
                $query->where('instructor_id', $request->instructor_id);
            })
            ->dateRange($request->from, $request->to)
            ->latest()
            ->paginate(20);

        return view('admin.audit-logs', compact('logs'));
    }
}