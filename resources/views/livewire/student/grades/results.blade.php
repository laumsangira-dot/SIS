<div>
    <x-slot name="header">My Results</x-slot>

    <div class="mb-6">
        <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">My Academic Results</h2>
        <p class="text-gray-500 mt-1 text-sm">View your grades and academic performance by semester.</p>
    </div>

    {{-- Filters --}}
    <div class="flex gap-3 mb-6">
        <select wire:model.live="academic_year" class="rounded-md border border-border px-3 py-2 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
            @foreach($years as $year)
                <option value="{{ $year }}">{{ $year }}</option>
            @endforeach
        </select>
        <select wire:model.live="semester" class="rounded-md border border-border px-3 py-2 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
            <option value="1">Semester 1</option>
            <option value="2">Semester 2</option>
        </select>
    </div>

    {{-- GPA Summary Card --}}
    <div class="bg-gradient-to-r from-primary to-blue-700 rounded-[10px] p-6 mb-6 text-white shadow-md">
        <p class="text-white/70 text-xs uppercase tracking-wider mb-4">Academic Summary</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div>
                <p class="text-white/60 text-xs mb-1">Term GPA</p>
                <p class="text-3xl font-bold font-heading">{{ $summary['term_gpa'] }}</p>
            </div>
            <div>
                <p class="text-white/60 text-xs mb-1">Cumulative GPA</p>
                <p class="text-3xl font-bold font-heading">{{ $summary['cumulative_gpa'] }}</p>
            </div>
            <div>
                <p class="text-white/60 text-xs mb-1">Credits Earned</p>
                <p class="text-3xl font-bold font-heading">{{ $summary['credits_earned'] }}</p>
            </div>
            <div>
                <p class="text-white/60 text-xs mb-1">Standing</p>
                <div class="flex items-center gap-2 mt-1">
                    <span class="w-2 h-2 {{ $summary['cumulative_gpa'] >= 2.0 ? 'bg-green-400' : 'bg-red-400' }} rounded-full"></span>
                    <p class="text-base font-semibold">{{ $summary['standing'] }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Results Table --}}
    <div class="bg-white border border-border rounded-[10px] shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-border flex items-center justify-between bg-gray-50">
            <h3 class="font-semibold text-navy font-heading text-sm">Course Results</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Course Code</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Course Name</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Credits</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Score</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Grade</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Points</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @php $totalWeightedPoints = 0; $totalCredits = 0; @endphp
                    @forelse($results as $r)
                        @php 
                            $totalScore = $r->ca_score + $r->exam_score; 
                            $grade = $r->grade ?? \App\Models\Assessment::calculateGrade($totalScore);
                            $points = \App\Models\Assessment::getGradePointsForGrade($grade);
                            $credits = $r->course->credits ?? 0;
                            $totalWeightedPoints += ($points * $credits);
                            $totalCredits += $credits;
                        @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-sm font-semibold text-primary bg-blue-50 px-2 py-0.5 rounded">{{ $r->course->code }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-navy">{{ $r->course->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $credits }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <div class="w-16 bg-gray-100 rounded-full h-1.5">
                                    <div class="h-1.5 rounded-full {{ $totalScore >= 70 ? 'bg-green-500' : ($totalScore >= 50 ? 'bg-primary' : 'bg-red-500') }}" style="width: {{ $totalScore }}%"></div>
                                </div>
                                <span class="text-sm font-medium text-navy">{{ $totalScore }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $totalScore >= 50 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">{{ $grade }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-navy font-semibold">{{ number_format($points, 1) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                            No results found for the selected period.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if(count($results) > 0)
                <tfoot>
                    <tr class="bg-gray-50 border-t-2 border-border">
                        <td class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase" colspan="2">Total / Weighted Average</td>
                        <td class="px-6 py-3 font-semibold text-navy">{{ $totalCredits }}</td>
                        <td class="px-6 py-3 font-semibold text-navy"></td>
                        <td class="px-6 py-3"></td>
                        <td class="px-6 py-3 font-bold text-navy text-base">{{ $totalCredits > 0 ? number_format($totalWeightedPoints / $totalCredits, 2) : '0.00' }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
