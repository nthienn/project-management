<?php

namespace App\Http\Controllers;

use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingTasksCount = Task::query()
            ->where('status', 'pending')
            ->count();
        $myPendingTasksCount = Task::query()
            ->where('status', 'pending')
            ->where('assigned_user_id', auth()->id())
            ->count();

        $progressTasksCount = Task::query()
            ->where('status', 'in_progress')
            ->count();
        $myProgressTasksCount = Task::query()
            ->where('status', 'in_progress')
            ->where('assigned_user_id', auth()->id())
            ->count();

        $completedTasksCount = Task::query()
            ->where('status', 'completed')
            ->count();
        $myCompletedTasksCount = Task::query()
            ->where('status', 'completed')
            ->where('assigned_user_id', auth()->id())
            ->count();

        $activeTasks = Task::query()
            ->whereIn('status', ['pending', 'in_progress'])
            ->where('assigned_user_id', auth()->id())
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();
        $activeTasks = TaskResource::collection($activeTasks);

        return inertia('Dashboard', compact(
            'pendingTasksCount',
            'myPendingTasksCount',
            'progressTasksCount',
            'myProgressTasksCount',
            'completedTasksCount',
            'myCompletedTasksCount',
            'activeTasks'
        ));
    }
}