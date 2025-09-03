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
     * @return array                    <-- نُرجِع Array وليس JsonResponse
     */
    public function generate(string $from, string $to, ?int $farmId = null, ?string $saleStatus = 'تم البيع'): array
    {
        $userId = Auth::guard('user')->id();

        // ====== Queries أساسيات ======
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

        // (اختياري) ربط السجلات المالية بالمزرعة إن كان لديك أسلوب ترميز داخل الوصف
        if ($farmId) {
            // إذا عندك عمود farm_id في FinancialRecord استخدمه مباشرة بدل الـdescription
            // $incomeQuery->where('farm_id', $farmId);
            // $expenseQuery->where('farm_id', $farmId);

            // وإلا استخدم تلميح نصّي (حسب ما كان في شيفرتك):
            $incomeQuery->where('description', 'like', "%farm:$farmId%");
            $expenseQuery->where('description', 'like', "%farm:$farmId%");
            $salesQuery->where('farm_id', $farmId);
        }

        if ($saleStatus) {
            $salesQuery->where('status', $saleStatus);
        }

        // ====== إجماليات ======
        $totalIncome   = (float) $incomeQuery->sum('amount');
        $totalExpense  = (float) $expenseQuery->sum('amount');
        $totalSalesAmt = (float) $salesQuery->sum('total_price');

        $grossRevenue  = $totalIncome + $totalSalesAmt;
        $netProfit     = $grossRevenue - $totalExpense;

        // ====== تفصيلات ======
        $incomeByCategory = $this->groupFinancialByCategory($userId, $from, $to, 'دخل', $farmId);
        $expenseByCategory = $this->groupFinancialByCategory($userId, $from, $to, 'نفقات', $farmId);

        $salesByCrop = CropSale::select(
                'crop_name',
                DB::raw('SUM(total_price) as total_sales'),
                DB::raw('SUM(quantity) as total_quantity')
            )
            ->where('user_id', $userId)
            ->when($farmId, fn($q) => $q->where('farm_id', $farmId))
            ->when($saleStatus, fn($q) => $q->where('status', $saleStatus))
            ->whereBetween('sale_date', [$from, $to])
            ->groupBy('crop_name')
            ->orderByDesc('total_sales')
            ->get()
            ->toArray();  // نعيد كمصفوفة وليس Collection

        // ====== نعيد مصفوفة موحّدة (ليست JsonResponse) ======
        return [
            'message' => 'تم توليد التقرير بنجاح',
            'period'  => [
                'from' => $from,
                'to'   => $to,
            ],
            'filters' => [
                'farm_id'     => $farmId,
                'sale_status' => $saleStatus,
            ],
            'totals'  => [
                'income'         => $totalIncome,
                'expenses'       => $totalExpense,
                'sales'          => $totalSalesAmt,
                'gross_revenue'  => $grossRevenue,
                'net_profit'     => $netProfit,
                'net_is_positive'=> $netProfit >= 0,
            ],
            'breakdowns' => [
                'income_by_category'  => $incomeByCategory,
                'expense_by_category' => $expenseByCategory,
                'sales_by_crop'       => $salesByCrop,
            ],
        ];
    }

    /**
     * تجميع السجلات المالية حسب التصنيف
     */
    private function groupFinancialByCategory(int $userId, string $from, string $to, string $direction, ?int $farmId = null): array
    {
        $q = FinancialRecord::select('category', DB::raw('SUM(amount) as total'))
            ->where('user_id', $userId)
            ->where('direction', $direction)
            ->whereBetween('date', [$from, $to]);

        if ($farmId) {
            // إن كان لديك عمود farm_id في FinancialRecord استخدمه هنا:
            // $q->where('farm_id', $farmId);

            // أو استخدم الإشارة النصّية كما في الأعلى
            $q->where('description', 'like', "%farm:$farmId%");
        }

        return $q->groupBy('category')
            ->orderByDesc('total')
            ->get()
            ->toArray(); // نعيد كمصفوفة
    }
}
