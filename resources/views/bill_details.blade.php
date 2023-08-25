<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>
    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Blank Prescription</title>
    <meta name="description" content="eledger - An Assistant for Your Business"/>
    <meta name="author" content="techlozi"/>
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
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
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

                Blank &ndash; Prescription
              </span>
                    </div>

                    <div class="collapse navbar-collapse" id="header-navbar-collapse">
                        <ul class="nav navbar-nav navbar-right navbar-toolbar hidden-sm hidden-xs">
                            <li>
                                <a href="#" onclick="App.initHelper( 'print-page' );"><i class="ion-printer m-r-xs"></i>
                                    <span>Print</span></a>
                            </li>
                        </ul>
                        <!-- .navbar-right -->
                    </div>
                </div>
                <!-- .container-fluid -->
            </nav>
            <!-- .navbar-default -->
        </header>
        <!-- End header -->

        <main class="app-layout-content">
            <!-- Page Content -->
            <div class="container-fluid p-y-md">
                <div class="card">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="js-slider slick-nav-white slick-nav-hover text-center">
                                <div style="margin-left: 20px;">
                                    <img class="img-responsive" src="../../assets/img/photos/h80.png" width="96%"
                                         alt=""/>
                                </div>
                            </div>
                        </div>
                        <div class="card-header">
                            <div class="col-md-12">
                                <div class="col-md-8 pull-left">
                                    <img
                                        src="data:image/png;base64,{{DNS1D::getBarcodePNG($invoice->patient_id, 'C39')}}"
                                        alt="barcode" height="25px;" width="60px;"/>
                                    <p><small>
                                            <b>Patient
                                                Id: {{ isset($invoice->patient_id )? "P-".$invoice->patient_id: ""}} </b><br>
                                            <b>Name: </b>{{ $invoice->fullname }} <br>
                                            <b>Phone: </b>{{ $invoice->phone }} <br>
                                            <b>Address: </b>{{ $invoice->address }}
                                            <br>
                                            <b>Ref.
                                                Doctor: </b>{{ isset($invoice->doctor_info->doctor_name)? $invoice->doctor_info->doctor_name: '' }}
                                            <br>
                                            <b>Ref: </b> {{ $invoice->ref_name }}<br>
                                        </small>
                                    </p>
                                </div>
                                <div class="col-md-4 text-right">

                                    @php
                                        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                                        $p_id =  isset($invoice->bill_id)? $invoice->bill_id: "Not Found";

                                        $barcode = '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($p_id, $generator::TYPE_CODE_128)) . '" style="width: 190px;" >';
                                    @endphp
                                    @php
                                        echo  $barcode;
                                    @endphp
                                    <p><small><b>Bill ID: {{ $invoice->bill_id }} </b> <br>
                                            <b>Date: </b> {{ date("d M,Y",strtotime( $invoice->created_at)) }}</small>
                                    </p>
                                    @php
                                        $due = 0;
                                    @endphp
                                    @if(!empty($bill_arr))
                                        @foreach($bill_arr as $total)
                                            @php
                                                $due += $total->paid+ $total->discount;
                                            @endphp
                                        @endforeach

                                    @endif
                                    @if(($due+$invoice->paid+$invoice->discount)==$invoice->sub_total)

                                        <h3><span class="label m-r-xs" style=" background-color: Green;">Paid</span>
                                        </h3>
                                    @else
                                        <h3><span class="label m-r-xs" style=" background-color: red;">DUE</span>
                                        </h3>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-block table-responsive">
                            <div class="col-md-12">
                                <table class="table table-bordered table-condensed">
                                    <thead>
                                    <tr>
                                        <th class="text-center"></th>
                                        <th>Item</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Total</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if(!empty($invoice_arr))
                                        @foreach($invoice_arr as $row)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ $row->item_name }}</td>
                                                <td>{{ $row->quantity }}</td>
                                                <td>৳ {{ $row->unit_price }}</td>
                                                <td>৳ {{ $row->p_total }}</td>
                                            </tr>
                                        @endforeach
                                    @endif

                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <td colspan="3"></td>
                                        <td class="font-500">Subtotal:</td>
                                        <td class="font-500">৳ {{ $invoice->sub_total }}</td>
                                    </tr>
                                    </tfoot>
                                </table>
                                <div class="col-md-12">
                                    {{--                                    <p class="text-left"><b>Total In Word:</b> Eighteen Thousand Taka Only</p>--}}
                                </div>
                                <table class="table table-bordered table-condensed">
                                    <small>
                                        <tbody>
                                        <tr>
                                            <th>Date</th>
                                            <th>Paid Amount</th>
                                            <th>Discount</th>
                                            <th>Remaining Due</th>
                                            <th>Collected by</th>
                                        </tr>
                                        <tr>
                                            <td>{{ date("d M,Y",strtotime($invoice->date)) }}</td>
                                            <td>৳ {{ $invoice->paid }}</td>
                                            <td>৳ {{ $invoice->discount }}</td>
                                            <td>৳ {{  $invoice->final_total - $invoice->paid }}</td>
                                            <td>{{  $invoice->collector_name }}</td>
                                        </tr>
                                        @if(!empty($bill_arr))
                                            @foreach($bill_arr as $total)
                                                <tr>
                                                    <td>{{ date("d M,Y",strtotime($total->date)) }}</td>
                                                    <td>৳ {{ $total->paid }}</td>
                                                    <td>৳ {{ $total->discount }}</td>
                                                    <td>৳ {{  $total->final_total - $total->paid }}</td>
                                                    <td>{{  $invoice->collector_name }}</td>
                                                </tr>
                                            @endforeach
                                        @endif
                                        </tbody>
                                    </small>
                                </table>
                            </div>
                        </div>
                        <hr>
                        <div class="col-md-12">
                            <p class="text-center text-muted"><small>System Generated Invoice, Powered By
                                    <b>'techlozi'</b></small></p>
                        </div>
                    </div>


                </div>
            </div>
            <!-- End Page Content -->

        </main>


    </div>
    <!-- .app-layout-container -->
</div>

<div class="app-ui-mask-modal"></div>

<!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
<script src="../../assets/js/core/jquery.min.js"></script>
<script src="../../assets/js/core/bootstrap.min.js"></script>
<script src="../../assets/js/core/jquery.slimscroll.min.js"></script>
<script src="../../assets/js/core/jquery.scrollLock.min.js"></script>
<script src="../../assets/js/core/jquery.placeholder.min.js"></script>
<script src="../../assets/js/app.js"></script>
<script src="../../assets/js/app-custom.js"></script>


</body>

</html>
