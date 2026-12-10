<?php

namespace App\Support;

use App\Models\LOANAPPLICATION;
use Illuminate\Support\Facades\DB;

/**
 * Credit Operation (COP) lists. A loan reaches COP when Credit Admin initiates the disbursement (stage INITIATED) or a
 * rejection (INITIATED_REJECTION) and the loan is still TRANSACTION_STATUS = Approved.
 *
 *  - waiting():  loans COP still has to act on (no COP rejection yet, loan not rejected / cancelled / deduction-stopped)
 *  - rejected(): loans COP rejected. The gateway only sets LOAN_STATUS = Rejected on a COP rejection, so the transaction
 *                stays Approved; these used to stay in Waiting COP.
 *  - onHold():   loans waiting for COP whose loan was rejected or cancelled on ESS or whose deduction was stopped
 */
class CopQueue
{
    public const TABS = [
        'rejected' => 'Rejected by COP',
        'onhold'   => 'On hold (stopped / cancelled)',
    ];

    /** LOAN_STATUS values that take a loan out of COP's work queue. */
    public const HOLD_STATUSES = ['Rejected', 'Cancelled', 'Deduction Stopped'];

    private const STAGES = "disburment_approval_stages";

    /** Approved loans Credit Admin has sent to COP. */
    private static function base($query = null)
    {
        return ($query ?? LOANAPPLICATION::query())
            ->where('TRANSACTION_STATUS', 'Approved')
            ->whereExists(fn ($q) => $q->select(DB::raw(1))->from(self::STAGES . ' as s')
                ->whereColumn('s.loan_id', 'LOAN_APPLICATION.ID')->whereIn('s.status', ['INITIATED', 'INITIATED_REJECTION']));
    }

    private static function copRejected($query, bool $rejected)
    {
        $method = $rejected ? 'whereExists' : 'whereNotExists';
        return $query->$method(fn ($q) => $q->select(DB::raw(1))->from(self::STAGES . ' as r')
            ->whereColumn('r.loan_id', 'LOAN_APPLICATION.ID')->where('r.status', 'REJECTED'));
    }

    /** Limits any LOAN_APPLICATION query to the loans COP must work on (used by the dashboard with its own scope). */
    public static function scopeWaiting($query)
    {
        return self::copRejected(self::base($query), false)
            ->where(fn ($w) => $w->whereNull('LOAN_STATUS')->orWhereNotIn('LOAN_STATUS', self::HOLD_STATUSES));
    }

    /** Waiting COP: what COP must work on, oldest waiting first (since Credit Admin initiated). */
    public static function waiting()
    {
        return self::scopeWaiting(null)
            ->orderByRaw("COALESCE((SELECT MAX(s2.initiator_date) FROM " . self::STAGES . " s2 WHERE s2.loan_id = LOAN_APPLICATION.ID"
                . " AND s2.status IN ('INITIATED','INITIATED_REJECTION')), LOAN_APPLICATION.APPROVED_DATE) asc")
            ->orderBy('LOAN_APPLICATION.ID', 'asc');
    }

    /** COP Review tab: rejected by COP (latest rejection first) or on hold (oldest waiting first). */
    public static function review(string $tab)
    {
        if ($tab === 'rejected') {
            return self::copRejected(self::base(), true)
                ->orderByRaw("(SELECT MAX(r2.initiator_date) FROM " . self::STAGES . " r2 WHERE r2.loan_id = LOAN_APPLICATION.ID AND r2.status = 'REJECTED') desc")
                ->orderBy('LOAN_APPLICATION.ID', 'desc');
        }
        return self::copRejected(self::base(), false)
            ->whereIn('LOAN_STATUS', self::HOLD_STATUSES)
            ->orderBy('LOAN_APPLICATION.APPROVED_DATE', 'asc')
            ->orderBy('LOAN_APPLICATION.ID', 'asc');
    }

    /** Counts for the menu and the COP Review tabs (once per request). */
    public static function counts(): array
    {
        static $counts = null;
        if ($counts === null) {
            try {
                $counts = [
                    'waiting'  => self::waiting()->reorder()->count(),
                    'rejected' => self::review('rejected')->reorder()->count(),
                    'onhold'   => self::review('onhold')->reorder()->count(),
                ];
            } catch (\Throwable $e) {
                $counts = ['waiting' => 0, 'rejected' => 0, 'onhold' => 0];
            }
        }
        return $counts;
    }
}
