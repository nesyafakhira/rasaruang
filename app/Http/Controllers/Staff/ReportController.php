<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(Request $r, ReportService $reports): View
    {
        $v = $r->validate(['from' => ['nullable', 'date_format:Y-m-d'], 'to' => ['nullable', 'date_format:Y-m-d']]);

        $to = isset($v['to']) ? Carbon::parse($v['to']) : today();
        $from = isset($v['from']) ? Carbon::parse($v['from']) : $to->copy()->subDays(6);
        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }
        if ($from->diffInDays($to) > 92) {
            $from = $to->copy()->subDays(92); // batasi rentang agar query tetap ringan
        }

        return view('staff.reports', [
            'role' => $r->segment(1), 'area' => $r->segment(1),
            'from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d'),
            'data' => $reports->summary($from, $to),
        ]);
    }
}
