<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salary;
use App\Models\User;
use App\Models\SalaryPeriod;
use App\Models\AccountMovement;

class SalaryController extends Controller
{
    public function index()
    {

        // لتجربة تاريخ 1 أكتوبر
 
        $currentMonth = now()->format('Y-m');
        $prevMonth = now()->subMonth()->format('Y-m');

        // فتح الشهر الحالي تلقائيًا
        $currentPeriod = SalaryPeriod::firstOrCreate(
            ['month' => $currentMonth],
            ['status' => 'open', 'opened_at' => now()]
        );

        // غلق الشهر السابق إذا كل الرواتب مدفوعة
        $prevPeriod = SalaryPeriod::where('month', $prevMonth)->first();
        if ($prevPeriod && $prevPeriod->status === 'open') {
            $allPaid = Salary::where('salary_period_id', $prevPeriod->id)
                ->where('status', 'pending')
                ->count() === 0;
            if ($allPaid) {
                $prevPeriod->update([
                    'status' => 'closed',
                    'closed_at' => now(),
                ]);
            }
        }

        // جلب كل الرواتب مع بيانات الموظف والفترة
        $salaries = Salary::with('user', 'salaryPeriod')
            ->join('salary_periods', 'salaries.salary_period_id', '=', 'salary_periods.id')
            ->orderBy('salary_periods.month', 'desc')
            ->select('salaries.*')
            ->get();

        // تحقق إذا تم توليد الرواتب لهذا الشهر مسبقًا
        $alreadyGenerated = Salary::where('salary_period_id', $currentPeriod->id)->exists();

        // تجميع الرواتب حسب الشهر للعرض
        $groupedSalaries = $salaries->groupBy(function ($item) {
            return $item->salaryPeriod->month;
        });

        return view('salaries.index', compact('salaries', 'currentMonth', 'alreadyGenerated', 'groupedSalaries'));
    }

    public function generate(Request $request)
    {
        $month = now()->format('Y-m');

        // جلب أو إنشاء فترة الراتب للشهر الحالي
        $salaryPeriod = SalaryPeriod::firstOrCreate(
            ['month' => $month],
            ['status' => 'open', 'opened_at' => now()]
        );

        // تحقق من التكرار
        $alreadyGenerated = Salary::where('salary_period_id', $salaryPeriod->id)->exists();
        if ($alreadyGenerated) {
            return redirect()->route('salaries.index')->with('info', 'تم توليد رواتب هذا الشهر مسبقًا.');
        }

        // توليد الرواتب لكل الموظفين ذوي راتب > 0
        $users = User::where('base_salary', '>', 0)->get();
        foreach ($users as $user) {
            Salary::create([
                'user_id' => $user->id,
                'salary_period_id' => $salaryPeriod->id,
                'amount' => $user->base_salary,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('salaries.index')->with('success', 'تم فتح الشهر وتوليد الرواتب بنجاح.');
    }

    public function pay(Request $request, Salary $salary)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,transfer,cheque',
            'payment_note' => 'nullable|string',
        ]);

        // تحديث حالة الراتب
        $salary->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => $request->payment_method,
            'payment_note' => $request->payment_note,
        ]);

        // تسجيل الحركة المالية في جدول AccountMovements
        AccountMovement::create([
            'description' => 'صرف راتب الموظف: ' . $salary->user->name,
            'amount' => $salary->amount,
            'type' => 'expense', // حسب نظامك: expense / debit / credit
            'related_id' => $salary->id,
            'related_type' => 'salary',
            'created_by' => auth()->id(),
            'date' => now(),
            'account' => 'main', // أضف هذا السطر
        ]);

        return redirect()->back()->with('success', 'تم تسليم الراتب وتسجيل الحركة المالية بنجاح');
    }

    public function openMonth(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));

        $salaryPeriod = SalaryPeriod::where('month', $month)->first();

        if ($salaryPeriod) {
            if ($salaryPeriod->status === 'open') {
                return redirect()->route('salaries.index')->with('info', 'تم فتح مسير رواتب هذا الشهر مسبقًا.');
            } else {
                $salaryPeriod->update([
                    'status' => 'open',
                    'opened_at' => now(),
                    'closed_at' => null,
                ]);
                return redirect()->route('salaries.index')->with('success', 'تم إعادة فتح مسير رواتب هذا الشهر.');
            }
        }

        SalaryPeriod::create([
            'month' => $month,
            'status' => 'open',
            'opened_at' => now(),
        ]);

        return redirect()->route('salaries.index')->with('success', 'تم فتح مسير رواتب هذا الشهر بنجاح.');
    }

    public function closeMonth(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        $salaryPeriod = SalaryPeriod::where('month', $month)->first();

        if (!$salaryPeriod) {
            return redirect()->route('salaries.index')->with('error', 'لا يوجد شهر مفتوح للإغلاق.');
        }

        if ($salaryPeriod->status === 'closed') {
            return redirect()->route('salaries.index')->with('info', 'مسير الرواتب لهذا الشهر مغلق مسبقًا.');
        }

        $salaryPeriod->update([
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        return redirect()->route('salaries.index')->with('success', 'تم إغلاق مسير رواتب هذا الشهر.');
    }
}
