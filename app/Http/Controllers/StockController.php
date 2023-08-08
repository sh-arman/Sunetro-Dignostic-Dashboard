<?php

namespace App\Http\Controllers;
use App\Models\Stock;
use App\Models\StoreCategory;
use App\Models\StoreTransaction;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class StockController extends Controller
{
    public function index()
    {

        $stock = DB::select('select store_categories.*,stocks.*, (sum(buy) - sum(uses) - sum(damage)) AS stock from stocks
                            Join store_categories  ON store_categories.id = stocks.store_category_id
                           LEFT Join store_transactions ON stocks.id=store_transactions.stock_item_id
                            group by stocks.id'
        );


        $store_category = StoreCategory::all();
        return view('store.stock', compact('store_category','stock'));
    }
    public function store(Request $request)
    {
        $stock = new Stock();
        $stock->store_category_id= $request->store_category_id;
        $stock->item_name= $request->item_name;
        $stock->item_unit= $request->item_unit;
        $stock->created_at = Carbon::now();
        $stock->save();
        toastr()->success('New Created Successfully.');
        return Redirect()->back();
    }

    public function destroy($id)
    {
        $stock = DB::SELECT("select * from stocks where id='$id'");
        //Stock::findOrFail($id);
        $stock_id = $stock[0]->id;

        // dd($stock);
        $store_transaction = DB::SELECT("select * from store_transactions where stock_item_id='$stock_id'");
        // $store_transaction->delete();
        // StoreTransaction::where('stock_item_id',$stock);
        // dd($store_transaction);
        for ($i=0; $i<count(array($store_transaction)); $i++) {
            $store_transaction = StoreTransaction::where('stock_item_id',$stock_id);
            //DB::select("select * from store_transactions where stock_item_id='$stock_id'");
            $store_transaction->delete();
        }
        $stock = Stock::findOrFail($id);
        $stock->delete();
        toastr()->error('Stock Deleted Successfully.');
        return Redirect()->back();
    }
}
