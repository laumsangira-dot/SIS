<div>
    <x-slot name="header">My Results</x-slot>

    <div class="mb-6">
        <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">My Academic Results</h2>
        <p class="text-gray-500 mt-1 text-sm">View your grades and academic performance by semester.</p>
    </div>

    {{-- Filters --}}
    <div class="flex gap-3 mb-6">
        <select class="rounded-md border border-border px-3 py-2 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
            <option>Year 2</option>
            <option>Year 1</option>
        </select>
        <select class="rounded-md border border-border px-3 py-2 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
            <option>Semester 1</option>
            <option>Semester 2</option>
        </select>
    </div>

    {{-- GPA Summary Card --}}
    <div class="bg-gradient-to-r from-primary to-blue-700 rounded-[10px] p-6 mb-6 text-white shadow-md">
        <p class="text-white/70 text-xs uppercase tracking-wider mb-4">Academic Summary — Year 2, Semester 1</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div>
                <p class="text-white/60 text-xs mb-1">Term GPA</p>
                <p class="text-3xl font-bold font-heading">3.8</p>
            </div>
            <div>
                <p class="text-white/60 text-xs mb-1">Cumulative GPA</p>
                <p class="text-3xl font-bold font-heading">3.75</p>
            </div>
            <div>
                <p class="text-white/60 text-xs mb-1">Credits Earned</p>
                <p class="text-3xl font-bold font-heading">18</p>
            </div>
            <div>
                <p class="text-white/60 text-xs mb-1">Standing</p>
                <div class="flex items-center gap-2 mt-1">
                    <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                    <p class="text-base font-semibold">Excellent</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Results Table --}}
    <div class="bg-white border border-border rounded-[10px] shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-border flex items-center justify-between bg-gray-50">
            <h3 class="font-semibold text-navy font-heading text-sm">Course Results — Semester 1, 2024</h3>
            <button class="flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-border bg-white text-xs font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Download Transcript
            </button>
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
                    @php
                        $results = [
                            ['code'=>'CS301','name'=>'Software Engineering',  'credits'=>3,'score'=>88,'grade'=>'B+','points'=>3.5,'badge'=>'bg-blue-50 text-primary'],
                            ['code'=>'CS302','name'=>'Database Systems',      'credits'=>3,'score'=>92,'grade'=>'A', 'points'=>4.0,'badge'=>'bg-green-50 text-green-700'],
                            ['code'=>'CS201','name'=>'Data Structures',       'credits'=>3,'score'=>75,'grade'=>'B', 'points'=>3.0,'badge'=>'bg-indigo-50 text-indigo-600'],
                            ['code'=>'MATH201','name'=>'Calculus II',         'credits'=>3,'score'=>81,'grade'=>'B+','points'=>3.5,'badge'=>'bg-blue-50 text-primary'],
                            ['code'=>'ENG101','name'=>'Technical Writing',    'credits'=>2,'score'=>90,'grade'=>'A', 'points'=>4.0,'badge'=>'bg-green-50 text-green-700'],
                            ['code'=>'CS303','name'=>'Computer Networks',     'credits'=>3,'score'=>70,'grade'=>'B', 'points'=>3.0,'badge'=>'bg-indigo-50 text-indigo-600'],
                        ];
                    @endphp
                    @foreach($results as $r)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-sm font-semibold text-primary bg-blue-50 px-2 py-0.5 rounded">{{ $r['code'] }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-navy">{{ $r['name'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $r['credits'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <div class="w-16 bg-gray-100 rounded-full h-1.5">
                                    <div class="h-1.5 rounded-full {{ $r['score'] >= 90 ? 'bg-green-500' : ($r['score'] >= 70 ? 'bg-primary' : 'bg-amber-500') }}" style="width: {{ $r['score'] }}%"></div>
                                </div>
                                <span class="text-sm font-medium text-navy">{{ $r['score'] }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $r['badge'] }}">{{ $r['grade'] }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-navy font-semibold">{{ $r['points'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-gray-50 border-t-2 border-border">
                        <td class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase" colspan="2">Total / Weighted Average</td>
                        <td class="px-6 py-3 font-semibold text-navy">17</td>
                        <td class="px-6 py-3 font-semibold text-navy">82.7%</td>
                        <td class="px-6 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-primary">B+</span>
                        </td>
                        <td class="px-6 py-3 font-bold text-navy text-base">3.8</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
