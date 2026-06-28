<?php

namespace App\Livewire\Student\Grades;

use App\Models\Assessment;
use App\Services\GradeService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Results extends Component
{
    public $academic_year;
    public $semester;

    public function mount()
    {
        $this->academic_year = now()->year . '/' . (now()->year + 1);
        $this->semester = 1;
    }

    public function getYearsProperty()
    {
        return Assessment::where('user_id', Auth::id())
            ->select('academic_year')
            ->distinct()
            ->pluck('academic_year');
    }

    public function getResultsProperty()
    {
        $query = Assessment::where('user_id', Auth::id())
            ->with('course');

        if ($this->academic_year) {
            $query->where('academic_year', $this->academic_year);
        }
        if ($this->semester) {
            $query->where('semester', $this->semester);
        }

        return $query->get();
    }

    public function getSummaryProperty()
    {
        $results = $this->results;
        
        $termGpa = GradeService::calculateGPA($results);
        $cumGpa  = GradeService::getCumulativeGPA(Auth::user());
        
        $creditsEarned = $results->filter(fn($r) => ($r->ca_score + $r->exam_score) >= 50)
                                 ->sum(fn($r) => $r->course->credits ?? 0);

        return [
            'term_gpa'       => number_format($termGpa, 2),
            'cumulative_gpa' => number_format($cumGpa, 2),
            'credits_earned' => $creditsEarned,
            'standing'       => GradeService::getGpaClassification($cumGpa),
        ];
    }

    public function render()
    {
        return view('livewire.student.grades.results', [
            'results' => $this->results,
            'summary' => $this->summary,
            'years'   => $this->years,
        ])->layout('components.layouts.app');
    }
}
