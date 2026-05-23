<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function download(Request $request)
    {
        $type = $request->input('type', 'general');
        $academic_year = $request->input('academic_year');
        $semester = $request->input('semester');
        $department_id = $request->input('department_id');

        // Since we are generating PDF, we'll just build a generic template for now.
        $data = [
            'type' => ucfirst(str_replace('_', ' ', $type)),
            'academic_year' => $academic_year ?? 'All Years',
            'semester' => $semester ?? 'All Semesters',
            'department_id' => $department_id ?? 'All Departments',
            'date' => now()->format('Y-m-d H:i:s'),
        ];

        $html = "
            <html>
            <head>
                <style>
                    body { font-family: sans-serif; color: #333; }
                    h1 { color: #1d4ed8; border-bottom: 2px solid #1d4ed8; padding-bottom: 10px; }
                    .info { margin-bottom: 20px; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    th { background-color: #f3f4f6; }
                </style>
            </head>
            <body>
                <h1>Student Information System - {$data['type']} Report</h1>
                <div class='info'>
                    <p><strong>Generated On:</strong> {$data['date']}</p>
                    <p><strong>Academic Year:</strong> {$data['academic_year']}</p>
                    <p><strong>Semester:</strong> {$data['semester']}</p>
                </div>
                <p>This is a system generated report. Full dataset generation logic would be appended here based on the selected type.</p>
            </body>
            </html>
        ";

        $pdf = Pdf::loadHTML($html);
        
        return $pdf->download("report-{$type}-" . now()->format('Ymd') . ".pdf");
    }
}
