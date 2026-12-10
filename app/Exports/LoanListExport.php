<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

/** Any list of loans, in the same Excel layout as the other loan lists. */
class LoanListExport implements FromView
{
    private $loans;

    public function __construct($loans)
    {
        $this->loans = $loans;
    }

    public function view(): View
    {
        return view('admin.intermediaries.branches_excel', ['loans' => $this->loans]);
    }
}
