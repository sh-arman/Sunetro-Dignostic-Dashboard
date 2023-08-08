<?php

namespace App\Http\Controllers;
use App\Models\Stock;
use App\Models\StoreCategory;
use App\Models\StoreTransaction;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class StoreTransactionController extends Controller
{
    public function index()
    {
       $stock = Stock::all();
    //    $store_trans = StoreTransaction::all();
       $store_trans = DB::table('store_transactions')
       ->join('stocks', 'store_transactions.stock_item_id', '=', 'stocks.id')
       ->select('store_transactions.*', 'stocks.item_name')
       ->get();
       return view('store.transaction', compact('stock', 'store_trans'));
    }
    public function store(Request $request)
    {
        $trans = new StoreTransaction();
        $trans->date= $request->date;
        $trans->stock_item_id= $request->stock_item_id;

        if($request->type == 'Buy')
        {
            $trans->type= $request->type;
            $trans->buy= $request->quantity;
        }
        elseif($request->type == 'Uses')
        {
            $trans->type= $request->type;
            $trans->uses= $request->quantity;
        }
        else{
            $trans->type= $request->type;
            $trans->damage= $request->quantity;
        }

        $trans->created_at = Carbon::now();
        $trans->save();
        toastr()->success('New Created Successfully.');
        return Redirect()->back();
    }
    public function destroy($id)
    {
        $trans = StoreTransaction::findOrFail($id);
        $trans->delete();
        toastr()->error('Store Transaction Deleted Successfully.');
        return Redirect()->back();
    }

    public function search(Request $request)
    {
        $fromDate = $request->fromDate;
        $toDate = $request->toDate;
        $store_trans = DB::table('store_transactions')
            ->join('stocks', 'store_transactions.stock_item_id', '=', 'stocks.id')
            ->select('store_transactions.*', 'stocks.item_name')
            ->where('date', '>=', $fromDate)
            ->where('date', '<=', $toDate)
            ->get();

            $stock = Stock::all();

            return view('store.transaction', compact('stock', 'store_trans'));
    }
}
