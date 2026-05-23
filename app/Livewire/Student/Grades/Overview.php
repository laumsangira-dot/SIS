<?php

namespace App\Livewire\Student\Grades;

use App\Models\Assessment;
use App\Services\GradeService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Overview extends Component
{
    public function getProgressionProperty()
    {
        $assessments = Assessment::where('user_id', Auth::id())
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get()
            ->groupBy(function ($item) {
                return $item->academic_year . ' - S' . $item->semester;
            });

        $progression = [];
        foreach ($assessments as $period => $items) {
            $progression[$period] = GradeService::calculateGPA($items);
        }

        return $progression;
    }

    public function getCreditAccumulationProperty()
    {
        $passedAssessments = Assessment::where('user_id', Auth::id())
            ->whereRaw('(ca_score + exam_score) >= 50')
            ->with('course')
            ->get();

        $completedCredits = $passedAssessments->sum(fn($a) => $a->course->credits ?? 0);
        $totalRequired = 120; // Example requirement

        return [
            'completed' => $completedCredits,
            'required'  => $totalRequired,
            'pct'       => $totalRequired > 0 ? min(100, round(($completedCredits / $totalRequired) * 100)) : 0,
        ];
    }

    public function render()
    {
        return view('livewire.student.grades.overview', [
            'progression'        => $this->progression,
            'creditAccumulation' => $this->creditAccumulation,
        ])->layout('components.layouts.app');
    }
}
