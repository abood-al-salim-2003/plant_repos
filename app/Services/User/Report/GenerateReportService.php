<?php

namespace App\Services\User\Report;

use App\Models\FinancialRecord;
use App\Models\CropSale;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GenerateReportService
{
    /**
     * إنشاء تقرير مالي وتجاري بين تاريخين مع خيار التصفية بمزرعة/حالة المبيع.
     *
     * @param  string      $from        تاريخ البداية (Y-m-d)
     * @param  string      $to          تاريخ النهاية (Y-m-d)
     * @param  int|null    $farmId      (اختياري) فلترة على مزرعة معينة
     * @param  string|null $saleStatus  (اختياري) افتراضي "تم البيع"
     * @return \Illuminate\Http\JsonResponse
     */
    public function generate(string $from, string $to, ?int $farmId = null, ?string $saleStatus = 'تم البيع')
    {
        $userId = Auth::id();

        // الدخل
        $incomeQuery = FinancialRecord::where('user_id', $userId)
            ->where('direction', 'دخل')
            ->whereBetween('date', [$from, $to]);

        // النفقات
        $expenseQuery = FinancialRecord::where('user_id', $userId)
            ->where('direction', 'نفقات')
            ->whereBetween('date', [$from, $to]);

        // المبيعات
        $salesQuery = CropSale::where('user_id', $userId)
            ->whereBetween('sale_date', [$from, $to]);

        if ($farmId) {
            $incomeQuery->where('description', 'like', "%farm:$farmId%"); // فقط إذا عندك ربط وصفي
            $expenseQuery->where('description', 'like', "%farm:$farmId%");
            $salesQuery->where('farm_id', $farmId);
        }

        if ($saleStatus) {
            $salesQuery->where('status', $saleStatus); // عادة نأخذ "تم البيع" كدخل
        }

        // الإجماليات
        $totalIncome  = (float) $incomeQuery->sum('amount');
        $totalExpense = (float) $expenseQuery->sum('amount');
        $totalSales   = (float) $salesQuery->sum('total_price');

        $grossRevenue = $totalIncome + $totalSales;
        $netProfit    = $grossRevenue - $totalExpense;

        // تفصيلات حسب التصنيف/المحصول
        $incomeByCategory = $this->groupFinancialByCategory($userId, $from, $to, 'دخل');
        $expenseByCategory = $this->groupFinancialByCategory($userId, $from, $to, 'نفقات');

        $salesByCrop = CropSale::select('crop_name', DB::raw('SUM(total_price) as total_sales'), DB::raw('SUM(quantity) as total_quantity'))
            ->where('user_id', $userId)
            ->when($farmId, fn($q) => $q->where('farm_id', $farmId))
            ->when($saleStatus, fn($q) => $q->where('status', $saleStatus))
            ->whereBetween('sale_date', [$from, $to])
            ->groupBy('crop_name')
            ->orderByDesc('total_sales')
            ->get();

        return response()->json([
            'message' => 'تم توليد التقرير بنجاح',
            'period'  => [
                'from' => $from,
                'to'   => $to,
            ],
            'filters' => [
                'farm_id'    => $farmId,
                'sale_status'=> $saleStatus,
            ],
            'totals'  => [
                'income'        => $totalIncome,
                'expenses'      => $totalExpense,
                'sales'         => $totalSales,
                'gross_revenue' => $grossRevenue,
                'net_profit'    => $netProfit,
                'net_is_positive' => $netProfit >= 0,
            ],
            'breakdowns' => [
                'income_by_category'  => $incomeByCategory,
                'expense_by_category' => $expenseByCategory,
                'sales_by_crop'       => $salesByCrop,
            ],
        ], 200);
    }

    private function groupFinancialByCategory(int $userId, string $from, string $to, string $direction)
    {
        return FinancialRecord::select('category', DB::raw('SUM(amount) as total'))
            ->where('user_id', $userId)
            ->where('direction', $direction)
            ->whereBetween('date', [$from, $to])
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();
    }
}
