<?php

namespace App\Exports;

use App\Models\LOANAPPLICATION;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ApprovedCmExport implements FromView
{
  
    public function view(): View
    {
        // $loans_datails= LOANAPPLICATION::orderBy('id','desc')->get();
        // Same loans as the Waiting COP page
        $loans_datails = \App\Support\CopQueue::waiting()->get();
        return view('admin.intermediaries.branches_excel', ['loans' => $loans_datails]);   
    }
}
