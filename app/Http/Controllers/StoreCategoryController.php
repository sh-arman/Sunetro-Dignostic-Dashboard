<?php

namespace App\Http\Controllers;
use App\Models\Stock;
use App\Models\StoreCategory;
use App\Models\StoreTransaction;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use DB;
class StoreCategoryController extends Controller
{
    public function index()
    {
        // $store_category = StoreCategory::all();
        $store_category = DB::select('select store_categories.id as s_id, store_categories.*, (sum(buy) - sum(uses) - sum(damage)) AS stock from store_categories
            left Join stocks ON store_categories.id = stocks.store_category_id
            left Join store_transactions ON stocks.id=store_transactions.stock_item_id group by store_categories.id');
        // $store_category = DB::select('select store_categories.*,stocks.*, (sum(buy) - sum(uses) - sum(damage)) AS stock from stocks  Join store_transactions ON stocks.id=store_transactions.stock_item_id Join store_categories ON store_categories.id = stocks.store_category_id group by stocks.store_category_id');

        return view('store.store_category', compact('store_category'));
    }
    public function store(Request $request)
    {
        $store = new StoreCategory();
        $store->category_name= $request->category_name;
        $store->created_at = Carbon::now();
        $store->save();
        toastr()->success('New Created Successfully.');
        return Redirect()->back();
    }

    public function destroy($id)
    {

        $category = DB::select("select * from store_categories where id='$id'");

        $category_id = $category[0]->id;

        $stock = DB::select("select * from stocks where store_category_id='$category_id'");

        if (!empty($stock))
        {
            for ($i=0; $i<count($stock); $i++) {
                $stock_id = $stock[$i]->id;
                $store_transaction = StoreTransaction::where('stock_item_id',$stock_id);
                $store_transaction->delete();
            }
        }
        if(!empty($stock))
        {
            for ($i=0; $i<count(array($stock)); $i++) {
                $stock = Stock::where('store_category_id',$category_id);
                $stock->delete();
            }
        }

        $category = StoreCategory::where('id',$id);
        $category->delete();
        toastr()->error('Store Category Deleted Successfully.');
        return Redirect()->back();
    }
}
