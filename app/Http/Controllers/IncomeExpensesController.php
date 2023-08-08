<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\IncomeExpenses;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use DB;

class IncomeExpensesController extends Controller
{
    public function index()
    {
        $category = DB::select('select * from categories where status="Active" ');
        $income = DB::table('income_expenses')
            ->join('categories', 'income_expenses.category_id', '=', 'categories.id')
            ->select('income_expenses.*', 'categories.category_name')
            ->get();
        $total_income = DB::select("select sum(amount) as income from income_expenses  where type='1' ");
        $total_expenses = DB::select("select sum(amount) as expenses from income_expenses  where type='2' ");

        return view('income.income', compact('category', 'income', 'total_income', 'total_expenses' ));
    }
    public function store(Request $request)
    {
        $income = new IncomeExpenses();
        $income->date= $request->date;
        $income->category_id= $request->category_id;
        $income->type= $request->type;
        $income->amount= $request->amount;
        $income->created_at = Carbon::now();
        $income->save();
        toastr()->success('New Created Successfully.');
        return Redirect()->back();
    }
    public function destroy($id)
    {
        $income = IncomeExpenses::findOrFail($id);
        $income->delete();
        toastr()->error(' Income or Expenses Deleted Successfully.');
        return Redirect()->back();
    }
    public function search(Request $request)
    {
        $fromDate = $request->fromDate;
        $toDate = $request->toDate;
        $income = DB::table('income_expenses')
            ->join('categories', 'income_expenses.category_id', '=', 'categories.id')
            ->select('income_expenses.*', 'categories.category_name')
            ->where('date', '>=', $fromDate)
            ->where('date', '<=', $toDate)
            ->get();

        $category = DB::select('select * from categories where status="Active" ');
        $total_income = DB::select("select sum(amount) as income from income_expenses  where type='1' ");
        $total_expenses = DB::select("select sum(amount) as expenses from income_expenses  where type='2' ");

        return view('income.income', compact('category', 'income', 'total_income', 'total_expenses' ));
    }
}
