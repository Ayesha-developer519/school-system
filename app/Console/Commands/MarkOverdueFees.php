<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\FeePayment;
use App\Models\Student;
use Carbon\Carbon;

#[Signature('fees:mark-overdue')]
#[Description('Command description')]
class MarkOverdueFees extends Command
{
    protected $signature = 'fees:mark-overdue';

    protected $description = 'Mark pending fees as overdue once the due date has passed';

    public function handle(): int
    {
        $dueDay = min((int) config('school.fee_overdue.due_day', 10), 28);
        $today = now();

        // 1. Pending fees jin ki due date guzar chuki hai
        $markedOverdue = 0;

        FeePayment::where('status', 'pending')->get()->each(function ($payment) use ($dueDay, $today, &$markedOverdue) {
            $dueDate = $this->dueDateFor($payment->month, $dueDay);

            if ($dueDate && $today->gt($dueDate)) {
                $payment->update(['status' => 'overdue']);
                $markedOverdue++;
            }
        });

        // 2. Is mahine ka record hi nahi, aur due date guzar gayi
        $created = 0;

        if (config('school.fee_overdue.create_missing', true)) {
            $month = $today->format('F Y');
            $dueDate = $this->dueDateFor($month, $dueDay);

            if ($dueDate && $today->gt($dueDate)) {
                $students = Student::whereDoesntHave('feePayments', fn ($query) => $query->where('month', $month))
                    ->whereDate('admission_date', '<=', $dueDate)
                    ->get();

                foreach ($students as $student) {
                    FeePayment::create([
                        'student_id' => $student->id,
                        'month' => $month,
                        'amount_paid' => 0,
                        'payment_date' => $today->toDateString(),
                        'status' => 'overdue',
                    ]);
                    $created++;
                }
            }
        }

        $this->info("Marked overdue: {$markedOverdue}, new overdue records created: {$created}");

        return self::SUCCESS;
    }

    // "September 2026" se us mahine ki due date (due day ki raat 11:59 tak)
    private function dueDateFor(string $month, int $dueDay): ?Carbon
    {
        try {
            return Carbon::createFromFormat('!F Y', trim($month))->day($dueDay)->endOfDay();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
