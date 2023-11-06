<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Billing</title>

    <meta name="description" content="Stolas - Your Business Assistant"/>
    <meta name="author" content="rustheme"/>
    <meta name="robots" content="noindex, nofollow"/>

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="../../assets/img/favicons/apple-touch-icon.png"/>
    <link rel="icon" href="../../assets/img/favicons/favicon.ico"/>

    <!-- Google fonts -->
    <link rel="stylesheet"
          href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400"/>
    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" id="css-font-awesome" href="../../assets/css/font-awesome.css"/>
    <link rel="stylesheet" id="css-ionicons" href="../../assets/css/ionicons.css"/>
    <link rel="stylesheet" id="css-bootstrap" href="../../assets/css/bootstrap.css"/>
    <link rel="stylesheet" id="css-app" href="../../assets/css/app.css"/>
    <link rel="stylesheet" id="css-app-custom" href="../../assets/css/app-custom.css"/>
    <link rel="stylesheet" href="../../assets/js/plugins/select2/select2.min.css"/>
    <link rel="stylesheet" href="../../assets/js/plugins/select2/select2-bootstrap.css"/>
    <!-- End Stylesheets -->
</head>

<body class="app-ui layout-has-drawer layout-has-fixed-header">
<div class="app-layout-canvas">
    <div class="app-layout-container">

        <!-- Drawer -->
    @include("nav")
    <!-- End drawer -->

        <!-- Header -->
        <header class="app-layout-header">
            <nav class="navbar navbar-default">
                <div class="container-fluid">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                                data-target="#header-navbar-collapse" aria-expanded="false">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <button class="pull-left hidden-lg hidden-md navbar-toggle" type="button" data-toggle="layout"
                                data-action="sidebar_toggle">
                            <span class="sr-only">Toggle drawer</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <span class="navbar-page-title">

                Create &ndash; Billing
              </span>
                    </div>

                    <div class="collapse navbar-collapse" id="header-navbar-collapse">
                    </div>
                </div>
                <!-- .container-fluid -->
            </nav>
            <!-- .navbar-default -->
        </header>
        <!-- End header -->
        <form action="{{ route("billing.store") }}" method="post">
            @csrf
            <main class="app-layout-content">
                <!-- Page Content -->
                <div class="container-fluid p-y-md">
                    <div class="card">
                        <div class="card-block clearfix">

                            <div class="form-group">
                                <div class="input-group">
                                    <input class="form-control" type="search" id="search"
                                           placeholder="Search..." autocomplete="off"/>
                                    <span class="input-group-btn">
                                                    <button class="btn" type="button"><i
                                                            class="ion-ios-search-strong"></i></button>
                                                </span>
                                </div>
                            </div>
                            <ul class="list-group" id="result"></ul>
                            <div class="row">
                                <div class="form-group">
                                    <!-- <div class="col-md-3 col-xs-6">
                                      <label for="example-input-normal">Select billing Date:</label>
                                      <input class="form-control" type="date" id="example-input-normal" name="" placeholder="select drug" />
                                    </div> -->

                                    <input type="hidden" name="patient_id" id="patient_id">
                                    <div class="col-md-3 col-xs-6">
                                        <label for="name">Full Name:</label>
                                        <input class="form-control" type="text" id="fullname" name="fullname"
                                            required   placeholder="Full Name"/>
                                    </div>
                                    <div class="col-md-3 col-xs-6">
                                        <label for="phone">Phone No:</label>
                                        <input class="form-control" type="text" id="phone" name="phone"
                                               required  placeholder="+8801700000000"/>
                                    </div>
                                    <div class="col-md-3 col-xs-6">
                                        <label for="age">Address:</label>
                                        <input class="form-control" type="text" id="age" name="address"
                                               required  placeholder="Enter Patient address"/>
                                    </div>

                                    <div class="col-md-3 col-xs-6">
                                        <label for="age">Age:</label>
                                        <input class="form-control" type="text" id="age" name="age"
                                               required  placeholder="Enter Patient age"/>
                                    </div>





                                    <div class="col-md-3 col-xs-6">
                                        <br>
                                        <div class="form-material">
                                            <select class=" form-control" name="doctor_id" id="doctor_id"
                                                    style="width: 100%;"
                                                    data-placeholder="Choose Dr..">
                                                <option value="0">Select One</option>
                                                @if(!empty($doctor))
                                                    @foreach($doctor as $row)
                                                        <option value="{{ $row->id }}">{{ $row->doctor_name }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <label for="example2-select2">Ref Doctor:</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h3 class="section-title">New Billing</h3>
                    <div class="card">
                        <div class="card-header">
                            <div class="col-xs-4">
                                <br>
                                <div class="form-material">
                                    <select class="js-select2 form-control" name="sda" style="width: 100%;"
                                            data-placeholder="Choose one.." onchange="addToSelectedService(this.value)">
                                        <option></option>
                                        @if(!empty($service))
                                            @foreach($service as $row)
                                                <option
                                                    value="{{ $row->id }}_{{ $row->title }}_{{ $row->rate }}">{{ $row->title }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <label for="example2-select2">Select Service:</label>
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <br>
                                <div class="form-material">
                                    <select class="js-select2 form-control" name="sda" style="width: 100%;"
                                            data-placeholder="Choose one.." onchange="addToSelectedService(this.value)">
                                        <option></option>
                                        @if(!empty($package))
                                            @foreach($package as $row)
                                                <option
                                                    value="{{ $row->id }}_{{ $row->p_name }}_{{ $row->total }}">{{ $row->p_name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <label for="example2-select2">Select Package:</label>
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <label for="example-input-normal">Date</label>
                                <input class="form-control" type="date" id="example-input-normal" name="date"
                                       placeholder="select drug" required/>
                            </div>
                        </div>
                        <div class="card-block">
                            <div class="row">
                                <table id="myTableId" class="table table-condensed table-bordered js-dataTable-full">
                                    <thead>
                                    <tr>
                                        <th class="text-center"></th>
                                        <th style="width:30%">Item</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="append_item">
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="col-md-4 col-md-offset-8">
                                    <div class="input-group">
                                        <span class="input-group-addon">Subtotal:</span>
                                        <input class="form-control" type="text" name="sub_total" id="sub_total"
                                               value="৳ " readonly/>
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-addon">Discount:</span>
                                        <input class="form-control" type="text" name="discount" id="discount"
                                               onkeyup="calculateTotal(this)" onfocusout="calculateTotal(this)"
                                               placeholder="৳"/>
                                    </div>
                                    <div class="input-group">
                                        <span
                                            class="input-group-addon">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rf By:</span>
                                        <input class="form-control" type="text" name="ref_name"
                                               placeholder="Dr. xxx"/>
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-addon">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total:</span>
                                        <input class="form-control" type="text" name="final_total" id="final_total"
                                               value="৳ " readonly/>
                                    </div>
                                    <div class="input-group">
                                        <span
                                            class="input-group-addon">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Paid:</span>
                                        <input class="form-control" type="text" name="paid" id="paid"
                                               onkeyup="calculateTotal(this)" onfocusout="calculateTotal(this)"
                                               placeholder="৳"/>
                                    </div>
                                    <div class="input-group">
                                        <span
                                            class="input-group-addon">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Due:</span>
                                        <input class="form-control" type="text" name="due" id="due"
                                               onkeyup="calculateTotal(this)" onfocusout="calculateTotal(this)"
                                               placeholder="৳"/>
                                    </div>
                                </div>
                                <div class="form-group m-b-0 pull-right"><br>
                                    <div class="col-xs-6">

                                            <button class="btn btn-sm btn-app-cyan-outline" type="submit">Recept
                                            </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

                <!-- End Page Content -->
            </main>
        </form>
    </div>
    <!-- .app-layout-container -->
</div>
<!-- .app-layout-canvas -->
<!-- Apps Modal -->

<div class="app-ui-mask-modal"></div>

<!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
<script src="../../assets/js/core/jquery.min.js"></script>
<script src="../../assets/js/core/bootstrap.min.js"></script>
<script src="../../assets/js/core/jquery.slimscroll.min.js"></script>
<script src="../../assets/js/core/jquery.scrollLock.min.js"></script>
<script src="../../assets/js/core/jquery.placeholder.min.js"></script>
<script src="../../assets/js/app.js"></script>
<script src="../../assets/js/app-custom.js"></script>

<!-- Page JS Code -->
<script src="../../assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
<script src="../../assets/js/plugins/select2/select2.full.min.js"></script>

<!-- Page JS Code -->
<script>
    $(function () {
        // Init page helpers (BS Datepicker + BS Colorpicker + Select2 + Masked Input + Tags Inputs plugins)
        App.initHelpers(['datepicker', 'colorpicker', 'select2', 'masked-inputs', 'tags-inputs']);
    });
    $('#search').keyup(function () {
        $('#result').html('');
        $('#state').val('');
        var searchField = $('#search').val();
        // var expression = new RegExp(searchField, "i");

        $.ajax({
            type: 'get',
            url: "{{ route("search_patient_by_appointment_id") }}",
            data: {
                searchField: searchField
            },
            success: function (data) {
                $.each(JSON.parse(data), function (key, value) {
                    $('#result').html('');
                    $('#result').append('<input type="hidden" id="' + value.id + '" value="' + value.fullname + '" >' +
                        '<li class="list-group-item link-class" onclick="showInformation(this)" data-id="' + value.id + '" data-name="' + value.fullname + '" data-phone="' + value.phone + '" data-gender="' + value.gender + '" data-address="' + value.address + '" data-doctor="' + value.doctor_id + '"> <b>Patient Name:</b> ' + value.fullname + ' (Contact  :' + value.phone + ')</li>');
                });
            }
        });


        // $.getJSON('data.json', function (data) {
        //     $.each(data, function (key, value) {
        //         if (value.name.search(expression) != -1 || value.location.search(expression) != -1) {
        //             $('#result').append('<li class="list-group-item link-class"><img src="' + value.image + '" height="40" width="40" class="img-thumbnail" /> ' + value.name + ' | <span class="text-muted">' + value.location + '</span></li>');
        //         }
        //     });
        // });
    });
    $('#result').on('click', 'li', function () {
        var click_text = $(this).text().split('|');
        // $('#search').val($.trim(click_text[0]));
        $('#search').val('');
        $("#result").html('');
    });

    function showInformation(element) {
        var p_id = $(element).attr("data-id");
        var patient_name = $(element).attr("data-name");
        var patient_phone = $(element).attr("data-phone");
        var age = $(element).attr("data-address");
        var doctor_id = $(element).attr("data-doctor");
        $("#fullname").val(patient_name);
        $("#phone").val(patient_phone);
        $("#age").val(age);
        $("#doctor_id").val(doctor_id);
        $("#patient_id").val(p_id);
        console.log(p_id, patient_name, doctor_id);
    }

    function addToSelectedService(value) {
        var counter = $("#myTableId > tbody > tr").length;
        console.log(counter);
        counter = counter + 1;
        var item_name = value.split('_');
        var item_data = " <tr>\n" +
            " <input type='hidden' name='item_name[]' value='" + item_name[1] + "'> <input type='hidden' name='item_id[]' value='" + item_name[0] + "'>                                                   <td class=\"text-center\">" + counter + "</td>\n" +
            "                                                    <td>" + item_name[1] + "</td>\n" +
            "                                                    <td><input class=\"form-control quantity\" type=\"text\"\n" +
            "                                                   onfocusout='calculateTotal(this)'            onkeyup='calculateTotal(this)'  name=\"quantity[]\" placeholder=\"Quantity\"/>\n" +
            "                                                    </td>\n" +
            "                                                    <td><input class=\"form-control price\" type=\"text\"\n" +
            "                                                           readonly value='" + item_name[2] + "'    name=\"unit_price[]\" placeholder=\"Unit Price\"/>\n" +
            "                                                    </td>\n" +
            "                                                    <td><input class=\"form-control total\" type=\"text\"\n" +
            "                                                              readonly name=\"p_total[]\" placeholder=\"Total\"/>\n" +
            "                                                    </td>\n" +
            "                                                    <td class=\"text-center\">\n" +
            "                                                        <div class=\"btn-group\">\n" +
            "                                                            <button class=\"btn btn-xs btn-default\" type=\"button\"\n" +
            "                                                                 onclick='removeRow(this)'   data-toggle=\"tooltip\"><i class=\"fa fa-trash-o\"></i>\n" +
            "                                                            </button>\n" +
            "                                                        </div>\n" +
            "                                                    </td>\n" +
            "                                                </tr>";
        $("#append_item").append(item_data);


    }

    function calculateTotal(element) {
        var item_qty = 0;
        var item_price = 0;
        var item_total = 0;
        var total = 0;
        $("#append_item tr").each(function () {
            item_qty = $(this).find(".quantity").val() * 1;
            item_price = $(this).find(".price").val() * 1;
            item_total = item_price * item_qty;
            total += item_total;
            $(this).find(".total").val(item_total)
        });
        $("#sub_total").val(total.toFixed(2));
        var discount = $("#discount").val() * 1;
        var paid = $("#paid").val() * 1;
        total = total - discount;
        var due = total - paid;
        $("#due").val(due.toFixed(2));
        $("#final_total").val(total.toFixed(2));
    }
    function removeRow(element) {
        $(element).closest("tr").remove();
        calculateTotal(element);
    }
</script>
</body>

</html>
