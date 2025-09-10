<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Entry;

class ProjectSummaryService
{
    public function summary(Project $project)
    {
        $entries = Entry::where('project_id', $project->id)->with('architect')->get();
        $byArchitect = $entries->groupBy('architect_id')->map(function ($entries) {
            return [
                'architect_name' => $entries->first()->architect->name ?? 'Unknown',
                'revenue' => $entries->where('type', 'revenue')->sum('amount'),
                'expense' => $entries->where('type', 'expense')->sum('amount'),
                'net' => $entries->where('type', 'revenue')->sum('amount') - $entries->where('type', 'expense')->sum('amount'),
            ];
        })->values();

        $totalRevenue = $entries->where('type', 'revenue')->sum('amount');
        $totalExpense = $entries->where('type', 'expense')->sum('amount');

        return [
            'by_architect' => $byArchitect,
            'revenue' => $totalRevenue,
            'expense' => $totalExpense,
            'net' => $totalRevenue - $totalExpense,
        ];
    }
}

