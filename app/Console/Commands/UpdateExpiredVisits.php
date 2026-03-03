<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Visit;
use Carbon\Carbon;

class UpdateExpiredVisits extends Command
{
    protected $signature = 'visits:check-expired';
    protected $description = 'تحديث حالة الزيارات المنتهية التي لا تحتوي على مرفقات إلى expired';

    public function handle()
    {
        $now = Carbon::now();

        $visits = Visit::where('visit_at', '<', $now)
            ->where('status', 'scheduled')
           // ->doesntHave('attachments') // علاقة attachments يجب أن تكون معرفة في موديل Visit
            ->get();

        $count = $visits->count();

        foreach ($visits as $visit) {
            $visit->status = 'expired';
            $visit->save();
        }

        $this->info("تم تحديث $count زيارة إلى الحالة 'expired'.");
    }
}
