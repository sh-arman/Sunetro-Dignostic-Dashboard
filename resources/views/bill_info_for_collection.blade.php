<form action="{{ route("store_collection_payment") }}" method="post">
    @csrf
    <input type="hidden" value="{{isset($bill_list[0]->bill_id)? $bill_list[0]->bill_id:''}}" name="bill_id">
    <input type="hidden" value="{{isset($bill_list[0]->fullname)? $bill_list[0]->fullname:''}}" name="fullname">
    <input type="hidden" value="{{isset($bill_list[0]->phone)? $bill_list[0]->phone:''}}" name="phone">
    <input type="hidden" value="{{isset($bill_list[0]->address)? $bill_list[0]->address:''}}" name="address">
    <input type="hidden" value="{{isset($bill_list[0]->bill_id)? $bill_list[0]->bill_id:''}}" name="bill_id">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="pull-left">
                    <p class="h6 profile-title m-t m-b-xs">
                        Patient: {{ isset($bill_list[0]->fullname)? $bill_list[0]->fullname:''}}</p>
                    <p class="small text-muted"> Phone: {{ isset($bill_list[0]->phone)? $bill_list[0]->phone:''}} <br>
                        Address:
                        {{ isset($bill_list[0]->address)? $bill_list[0]->address:''}} </p>
                </div>
                <div class="pull-right"><br>
                    <img class="img-avatar" src="assets/img/avatars/dsd.jpg"
                         alt="">
                </div>
            </div>
        </div>
        <div class="col-md-offset-3 col-md-4">
            <div class="card">
                <div class="pull-left">
                    @php
                        $due = isset($bill_list[0]->t_paid)? $bill_list[0]->sub_total-$bill_list[0]->t_paid-$bill_list[0]->t_discount :0;
                      $due=number_format($due, 2, '.', '');



                    @endphp
                    <p class="h6 profile-title m-t m-b-xs">Bill ID:
                        {{ isset($bill_list[0]->bill_id)? $bill_list[0]->bill_id:''}}</p>
                    <p class="small text-muted">Bill Amount:
                        ৳ {{ isset($bill_list[0]->sub_total)? $bill_list[0]->sub_total:''}} <br>
                        Pay: ৳
                        {{ isset($bill_list[0]->t_paid)? $bill_list[0]->t_paid:''}} <br> Due:
                        ৳ {{ $due}}
                    </p>

                </div>
                @if($due==0)
                    <div class="pull-right"><br>
                        <span class="label m-r-xs"
                              style=" background-color: green">PAID</span>
                    </div>
                @else
                    <div class="pull-right"><br>
                        <span class="label m-r-xs"
                              style=" background-color: #F7AC00;">DUE</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-sm-offset-8 col-md-4">
            <div class="input-group">
                <span class="input-group-addon">&nbsp;Subtotal:</span>
                <input class="form-control" type="text"
                       name="subtotal" id="subtotal"
                       value="{{ $due }}" readonly/>
            </div>
            <div class="input-group">
                <span class="input-group-addon">Discount:</span>
                <input class="form-control" type="text"
                       onkeyup="calculateTotal()" onkeypress="calculateTotal()" id="discount" name="discount"
                       placeholder="৳"/>
            </div>
            <div class="input-group">
                                        <span
                                            class="input-group-addon">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total:</span>
                <input class="form-control" type="text"
                       name="total" id="total"
                       value="{{ $due }}" readonly/>
            </div>
            <div class="input-group">
                                        <span
                                            class="input-group-addon">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Paid:</span>
                <input class="form-control" type="text"
                       name="paid"
                       placeholder="৳"/>
            </div>
            <div class="form-group m-b-0 pull-left"><br>
                <div class="col-xs-4">
                    <button class="btn btn-sm btn-app-cyan-outline"
                            type="submit">Collect
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
    function calculateTotal() {
        var subtotal = $("#subtotal").val() * 1;
        var discount = $("#discount").val() * 1;
        var total = subtotal - discount;
        console.log(subtotal, discount);
        $("#total").val(total)
    }
</script>
