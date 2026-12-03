<?php

namespace App\Http\Livewire\Components\Vehicle;

use App\Models\LOANAPPLICATION;
use App\TIRAClient\Scripts\Classes\EsbClient;
use Livewire\Component;

class Details extends Component
{
    public $vehicle;
    public $approval_datils;
    public $status;
    public $essCheck = null; // last "Check status on ESS" answer in this page view

    /**
     * Asks ESS for the loan's state (LOAN_STATUS_REQUEST, API doc 2.6.5) through the gateway, which also saves the answer
     * on the loan (ESS_STATUS, ESS_STATUS_DESCRIPTION, ESS_STATUS_DATE).
     */
    public function checkEssStatus()
    {
        abort_if(optional(auth()->user())->role === 'Reports', 403);
        try {
            $r = EsbClient::SendesbRequesturl('loan-status/'.$this->vehicle->ID);
            $this->essCheck = [
                'ok'          => (int) ($r->statusCode ?? 0) === 200,
                'state'       => $r->essStatus ?? null,
                'description' => $r->essDescription ?? ($r->statusDescription ?? 'No answer from the ESS gateway'),
                'code'        => $r->essResponseCode ?? null,
            ];
        } catch (\Throwable $e) {
            \Log::warning('ESS status check for loan '.$this->vehicle->ID.' failed: '.$e->getMessage());
            $this->essCheck = ['ok' => false, 'state' => null, 'description' => 'The ESS gateway could not be reached', 'code' => null];
        }
        $this->vehicle = LOANAPPLICATION::find($this->vehicle->ID);
    }

    public function render()
    {
        // Restructuring: a restructure row points to the loan it replaces (ORIGINAL_LOAN_ID = original LOAN_ID)
        $original_loan = null;
        $restructures = collect();
        if ($this->vehicle->LOAN_TYPE === 'RESTRUCTURING' && !empty($this->vehicle->ORIGINAL_LOAN_ID)) {
            $original_loan = LOANAPPLICATION::where('LOAN_ID', $this->vehicle->ORIGINAL_LOAN_ID)->first();
        }
        if (!empty($this->vehicle->LOAN_ID)) {
            $restructures = LOANAPPLICATION::where('ORIGINAL_LOAN_ID', $this->vehicle->LOAN_ID)
                ->where('LOAN_TYPE', 'RESTRUCTURING')->orderBy('ID', 'desc')->get();
        }
        return view('livewire.components.vehicle.details', [
            'original_loan' => $original_loan,
            'restructures'  => $restructures,
        ]);
    }

    /**
     * Monthly instalment of a loan. MONTHLY_DEDUCTION holds the instalment for loans booked since Nov 2026 but the
     * employee's total deductions for older loans, so it is used only when it is not above TOTAL_AMOUNT_TO_PAY / TENURE.
     */
    public static function instalment($loan)
    {
        if ($loan == null) {
            return 0;
        }
        $monthly = (float) $loan->MONTHLY_DEDUCTION;
        if (empty($loan->TOTAL_AMOUNT_TO_PAY) || empty($loan->TENURE)) {
            return $monthly;
        }
        $totalOverTenure = (float) $loan->TOTAL_AMOUNT_TO_PAY / (int) $loan->TENURE;
        return ($monthly > 0 && $monthly <= $totalOverTenure + 1) ? $monthly : $totalOverTenure;
    }
    
    public function loanInitialApproval()
    {
        dd('helo');
        
    }
    public function liqudateLoanAccount($loanid)
    {
            $endPoint="liquidate/$loanid";
            $response = EsbClient::SendesbRequesturl($endPoint); 
            $status = $response->status;
            $statusDescription = $response->statusDescription;
            if ($response->statusCode === 200) 
                {
                    return to_route('staff-profile',['id' => $loanid])->with('success', ' <b>SUCCESS</b>, '.$statusDescription.' ');
                }
            else
                {
                  return to_route('staff-profile',['id' => $loanid])->with('success', ' <b>FAILED</b>, '.$statusDescription.' ');
                }
    }
}
