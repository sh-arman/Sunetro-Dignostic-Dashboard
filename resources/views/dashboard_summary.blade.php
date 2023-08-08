<div class="row">
    <div class="col-xs-6 col-lg-4">
        <p class="h6 small text-muted">Total Bill...</p>
        <p class="h3 m-t-0 m-b-md">৳ {{ isset($all_amount[0]->purchase_total)? $all_amount[0]->purchase_total:0 }}</p>
        <div class="progress progress-mini m-b-sm">
            <div class="progress-bar progress-bar-green" role="progressbar"
                 aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"
                 style="width: 90%"></div>
        </div>
    </div>
    <div class="col-xs-6 col-lg-4 b-r">
        <p class="h6 small text-muted">Collection...</p>
        <p class="h3 m-t-0 m-b-md">৳ {{ isset($all_amount[0]->total_paid)? $all_amount[0]->total_paid:0 }}</p>
        <div class="progress progress-mini m-b-sm">
            <div class="progress-bar progress-bar-green" role="progressbar"
                 aria-valuenow="76" aria-valuemin="0" aria-valuemax="100"
                 style="width: 76%"></div>
        </div>
    </div>
    <div class="col-xs-6 col-lg-4 b-r visible-lg">
        <p class="h6 small text-muted">Discount...</p>
        <p class="h3 m-t-0 m-b-md">৳ {{ isset($all_amount[0]->total_discount)? $all_amount[0]->total_discount:0 }}</p>
        <div class="progress progress-mini m-b-sm">
            <div class="progress-bar progress-bar-green" role="progressbar"
                 aria-valuenow="84" aria-valuemin="0" aria-valuemax="100"
                 style="width: 84%"></div>
        </div>
    </div>
</div>
