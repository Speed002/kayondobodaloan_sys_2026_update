<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class UpdateClientLoanInfoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function __invoke(Request $request, Loan $loan, $field){
        //this function updates all the fields
        $loan->$field = $request->$field; //same as: $client->[name] = $request->[name]
        $loan->save();
        cache()->forget("loan.{$loan->common_set_key}");
        return back()->with('toast', $field .' updated successfully');
    }
}
