<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Expenses</title>

    <meta name="description" content="AppUI - Admin Dashboard Template & UI Framework"/>
    <meta name="author" content="rustheme"/>
    <meta name="robots" content="noindex, nofollow"/>

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="{{ asset('assets/img/favicons/apple-touch-icon.png') }}"/>
    <link rel="icon" href="{{ asset('assets/img/favicons/favicon.ico') }}"/>

    <!-- Google fonts -->
    <link rel="stylesheet"
          href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/datatables/jquery.dataTables.min.css') }}"/>
    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker3.min.css') }}"/>
    <link rel="stylesheet"
          href="{{ asset('assets/js/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2-bootstrap.css') }}"/>
    <link rel="stylesheet" id="css-font-awesome" href="{{ asset('assets/css/font-awesome.css') }}"/>
    <link rel="stylesheet" id="css-ionicons" href="{{ asset('assets/css/ionicons.css') }}"/>
    <link rel="stylesheet" id="css-bootstrap" href="{{ asset('assets/css/bootstrap.css') }}"/>
    <link rel="stylesheet" id="css-app" href="{{ asset('assets/css/app.css') }}"/>
    <link rel="stylesheet" id="css-app-custom" href="{{ asset('assets/css/app-custom.css') }}"/>
    <!-- End Stylesheets -->
    @toastr_css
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

                Income/Expenses &ndash; Note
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

        <main class="app-layout-content">
            <!-- Page Content -->
            <div class="container-fluid p-y-md">
                <div class="col-md-12">
                    <a class="card">
                        <div class="card-block clearfix">
                            <div class="text-center">
                                <h5>Add Inventory History</h5>
                                <hr>
                            </div>
                            <div class="row">
                                <form class="form-horizontal" action="{{ route('income_store')}}" method="post">
                                    @csrf
                                    <div class="col-md-3 col-xs-12">
                                        <div class="form-material">
                                            <input class="form-control" type="date" id="date" name="date">
                                            <label for="material-text">Select Date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-xs-12">
                                        <div class="form-group">
                                            <div class="col-xs-12">
                                                <div class="form-material">
                                                    <select class="js-select2 form-control" id="category_id"
                                                            name="category_id" style="width: 100%;"
                                                            data-placeholder="Choose one..">
                                                        <option></option>
                                                        @foreach($category as $category)
                                                            <option
                                                                value="{{$category->id}}">{{ $category->category_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <label for="category_id">Select Category</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-xs-12">
                                        <div class="form-group">
                                            <div class="col-xs-12">
                                                <div class="form-material">
                                                    <select class="js-select2 form-control" name="type" id="type"
                                                            style="width: 100%;" data-placeholder="Choose one..">
                                                        <option></option>
                                                        <option value="1">Income</option>
                                                        <option value="2">Expenses</option>
                                                    </select>
                                                    <label for="type">Select Type</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-xs-12">
                                        <div class="form-material">
                                            <input class="form-control" type="text" id="amount" name="amount">
                                            <label for="amount">Amount</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 pull-right">
                                        <button class="btn btn-xs btn-pill btn-app" type="submit">Okay</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </a>
                </div>
                <h3 class="section-title">Expenses list</h3>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <form class="form-horizontal" action="{{ route('income_search')}}" method="post" >
                              @csrf
                                <div class="form-group">
                                    <label class="col-md-12" for="example-daterange1">View the report using the date
                                        range</label>
                                    <div class="col-md-8">
                                        <div class="input-group" >
                                            <input class="form-control" type="date" id="fromDate"
                                                   name="fromDate" autocomplete="off" placeholder="From">
                                            <span class="input-group-addon"><i class="ion-chevron-right"></i></span>
                                            <input class="form-control" type="date" id="toDate"
                                                   name="toDate" autocomplete="off" placeholder="To">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <button class="btn btn-app" type="submit">Check</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="card-block">
                            <!-- DataTables init on table by adding .js-dataTable-full class, functionality initialized in js/pages/base_tables_datatables.js -->
                            <table class="table table-bordered table-vcenter table-condensed js-dataTable-full">
                                <thead>
                                <tr>
                                    <th class="text-center"></th>
                                    <th>Date</th>
                                    <th>Expenses By</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($income as $income)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{$income->date}}</td>
                                        <td>{{$income->category_name}}</td>
                                        <td>
                                            @if($income->type == '1')
                                                <span class="label m-r-xs"
                                                      style=" background-color: green;">Income</span>
                                            @else
                                                <span class="label m-r-xs"
                                                      style=" background-color: red;">Expenses</span>
                                            @endif
                                        </td>
                                        <td><span class="label m-r-xs"
                                                  style=" background-color: green;">{{$income->amount}}</span></td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href=""
                                                   onclick="if(confirm('Do you want to delete this record ?'))event.preventDefault(); document.getElementById('delete-{{$income->id}}').submit();"
                                                   class="btn btn-xs btn-default" type="button" data-toggle="tooltip"
                                                   title="Remove"><i class="ion-close"></i></a>
                                                <form id="delete-{{$income->id}}" method="post"
                                                      action="{{route('income_destroy',$income->id)}}"
                                                      style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- .card-block -->
                    </div>
                </div>
                <div class="col-md-12">
                    <!-- Yearly summary widget -->
                    <div class="card">
                        <div class="card-header">
                            <h4>Summary....</h4>
                        </div>
                        <!-- .card-header -->
                        <div class="card-block">
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="h6 small text-muted">Income.....</p>
                                    <p class="h3 m-t-0">
                                        ৳ {{ isset($total_income[0]->income)? $total_income[0]->income:0 }}</p>
                                </div>
                                <div class="col-sm-4">
                                    <p class="h6 small text-muted">Expenses.....</p>
                                    <p class="h3 m-t-0">
                                        ৳ {{ isset($total_expenses[0]->expenses)? $total_expenses[0]->expenses:0 }}</p>
                                </div>
                                <div class="col-sm-4">
                                    <p class="h6 small text-muted">Balances.....</p>
                                    <p class="h3 m-t-0">৳ {{  isset($total_income[0]->income)?$total_income[0]->income- $total_expenses[0]->expenses : '' }}</p>
                                </div>
                            </div>
                        </div>
                        <!-- .card-block -->
                    </div>
                    <!-- .card -->
                    <!-- End Yearly summary widget -->
                </div>
            </div>
    </div>
    <!-- End Page Content -->
    </main>

</div>
<!-- .app-layout-container -->
</div>
<!-- .app-layout-canvas -->

<!-- Apps Modal -->

<div class="app-ui-mask-modal"></div>
@jquery
@toastr_js
@toastr_render
<!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
<script src="{{ asset('assets/js/core/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/core/jquery.slimscroll.min.js') }}"></script>
<script src="{{ asset('assets/js/core/jquery.scrollLock.min.js') }}"></script>
<script src="{{ asset('assets/js/core/jquery.placeholder.min.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/app-custom.js') }}"></script>
<script src="{{ asset('assets/js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/select2/select2.full.min.js') }}"></script>

<!-- Page JS Code -->
<script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>
<script>
    $(function () {
        // Init page helpers (BS Datepicker + BS Colorpicker + Select2 + Masked Input + Tags Inputs plugins)
        App.initHelpers(['datepicker', 'colorpicker', 'select2', 'masked-inputs', 'tags-inputs']);
    });
</script>

</body>

</html>
