<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('home');
    }

    public function dashboard()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            // Статистика для администратора
            $totalAssignments = Assignment::count();
            $inProgressAssignments = Assignment::where('status', 'in_progress')->count();
            $completedAssignments = Assignment::where('status', 'completed')->count();
            $lateAssignments = Assignment::where('status', 'late')->count();

            // Получаем все задания для администратора
            $assignments = Assignment::with('student')->latest()->paginate(10);
        } else {
            // Статистика для студента
            $totalAssignments = $user->assignments()->count();
            $inProgressAssignments = $user->assignments()->where('status', 'in_progress')->count();
            $completedAssignments = $user->assignments()->where('status', 'completed')->count();
            $lateAssignments = $user->assignments()->where('status', 'late')->count();

            // Получаем задания только этого студента
            $assignments = $user->assignments()->latest()->paginate(10);
        }

        // Добавляем текст статуса для отображения
        $assignments->getCollection()->transform(function ($assignment) {
            $statusTexts = [
                'pending' => 'Ожидает',
                'in_progress' => 'В процессе',
                'completed' => 'Выполнено',
                'late' => 'Просрочено',
            ];

            $statusColors = [
                'pending' => 'secondary',
                'in_progress' => 'warning',
                'completed' => 'success',
                'late' => 'danger',
            ];

            $assignment->status_text = $statusTexts[$assignment->status] ?? $assignment->status;
            $assignment->status_color = $statusColors[$assignment->status] ?? 'secondary';

            return $assignment;
        });

        return view('dashboard', compact(
            'totalAssignments',
            'inProgressAssignments',
            'completedAssignments',
            'lateAssignments',
            'assignments'
        ));
    }
}
