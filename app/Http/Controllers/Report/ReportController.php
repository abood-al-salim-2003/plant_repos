<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Services\User\Report\GenerateReportService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function __construct(private GenerateReportService $service) {}

    public function summary(Request $request)
    {
        $data = $request->validate([
            'from'        => ['required', 'date', 'before_or_equal:to'],
            'to'          => ['required', 'date', 'after_or_equal:from'],
            'farm_id'     => ['nullable', 'integer', 'exists:farms,id'],
            'sale_status' => ['nullable', Rule::in(['تم البيع','قيد البيع','محجوز'])],
        ]);

        return $this->service->generate(
            $data['from'],
            $data['to'],
            $data['farm_id'] ?? null,
            $data['sale_status'] ?? 'تم البيع'
        );
    }
}
