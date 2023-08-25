<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Stock</title>

    <meta name="description" content="Stolas - Your Business Assistant"/>
    <meta name="author" content="rustheme"/>
    <meta name="robots" content="noindex, nofollow"/>

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="assets/img/favicons/apple-touch-icon.png"/>
    <link rel="icon" href="assets/img/favicons/favicon.ico"/>

    <!-- Google fonts -->
    <link rel="stylesheet"
          href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400"/>
    <link rel="stylesheet" href="assets/js/plugins/datatables/jquery.dataTables.min.css"/>
    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" id="css-font-awesome" href="assets/css/font-awesome.css"/>
    <link rel="stylesheet" id="css-ionicons" href="assets/css/ionicons.css"/>
    <link rel="stylesheet" id="css-bootstrap" href="assets/css/bootstrap.css"/>
    <link rel="stylesheet" id="css-app" href="assets/css/app.css"/>
    <link rel="stylesheet" id="css-app-custom" href="assets/css/app-custom.css"/>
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

                Head Of Category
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
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="pull-left hidden-xs">
                                    <a href="#" data-toggle="modal" data-target="#modal-small"><i
                                            class="fa fa-plus-circle"></i> New Category</a>
                                </div>
                            </div>
                            <div class="card-block">
                                <table class="table table-bordered table-vcenter table-condensed js-dataTable-full">
                                    <thead>
                                    <tr>
                                        <th class="text-center"></th>
                                        <th>Category</th>
                                        <th>Item</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th class="hidden-xs">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($stock as $stock)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="font-500">{{$stock->category_name}}</td>
                                            <td>{{$stock->item_name}}</td>
                                            <td>
                                                @if (isset($stock->stock))
                                                    {{$stock->stock}} {{$stock->item_unit}}
                                                @else
                                                    0 {{$stock->item_unit}}
                                                @endif
                                            </td>
                                            <td>
                                                @if ($stock->stock >0)
                                                    <span class="label m-r-xs" style=" background-color: green;">In Stock</span>
                                                @else
                                                    <span class="label m-r-xs" style=" background-color: red;"> Stock Out</span>
                                                @endif

                                            </td>
                                            <td class="text-center hidden-xs">
                                                <div class="btn-group">
                                                    <a href=""
                                                       onclick="if(confirm('Do you want to delete this record ?'))event.preventDefault(); document.getElementById('delete-{{$stock->id}}').submit();"
                                                       class="btn btn-xs btn-default" type="button"
                                                       data-toggle="tooltip" title="Remove"><i
                                                            class="ion-close"></i></a>
                                                    <form id="delete-{{$stock->id}}" method="post"
                                                          action="{{route('stock_destroy',$stock->id)}}"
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
                </div>
            </div>
    </div>
    <!-- End Page Content -->
    </main>

</div>
<!-- .app-layout-container -->
</div>
<!-- .app-layout-canvas -->
<div class="modal" id="modal-small" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="card-header bg-green bg-inverse">
                <h4>Add New</h4>
                <ul class="card-actions">
                    <li>
                        <button data-dismiss="modal" type="button"><i class="ion-close"></i></button>
                    </li>
                </ul>
            </div>
            <div class="card-block">
                <form class="form-horizontal m-t-sm" action="{{ route('stock_create')}}" method="post">
                    @csrf
                    <div class="form-group">
                        <div class="col-xs-12">
                            <div class="form-material">
                                <select class="form-control" id="store_category_id" name="store_category_id" size="1"
                                        required>
                                    <option value="">select one...</option>
                                    @if(!empty($store_category))
                                        @foreach($store_category as $store_category)
                                            <option
                                                value="{{$store_category->id}}">{{ $store_category->category_name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <label for="material-select">Select Category</label>
                            </div>
                        </div>
                        <div class="col-xs-12">
                            <div class="form-material">
                                <input class="form-control" type="text" id="item_name" name="item_name"
                                       placeholder="Item name here" required>
                                <label for="material-gridf">Item Name</label>
                            </div>
                        </div>
                        <div class="col-xs-12">
                            <div class="form-material">
                                <select class="form-control" id="material-select" name="item_unit" size="1" required>
                                    <option value="">select one...</option>
                                    <option value="Pices">Pices</option>
                                    <option value="Kg">Kg</option>
                                    <option value="Carton">Carton</option>
                                </select>
                                <label for="material-select">Item Unit</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group m-b-0">
                        <div class="col-sm-9">
                            <button class="btn btn-app" type="submit">Add</button>
                        </div>
                    </div>
                </form>
                <br>
            </div>
        </div>
    </div>
</div>

<!-- Apps Modal -->

<div class="app-ui-mask-modal"></div>
@jquery
@toastr_js
@toastr_render
<!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
<script src="assets/js/core/jquery.min.js"></script>
<script src="assets/js/core/bootstrap.min.js"></script>
<script src="assets/js/core/jquery.slimscroll.min.js"></script>
<script src="assets/js/core/jquery.scrollLock.min.js"></script>
<script src="assets/js/core/jquery.placeholder.min.js"></script>
<script src="assets/js/app.js"></script>
<script src="assets/js/app-custom.js"></script>
<script src="assets/js/plugins/datatables/jquery.dataTables.min.js"></script>

<!-- Page JS Code -->
<script src="assets/js/pages/base_tables_datatables.js"></script>
<script>
    $(function () {
        // Init page helpers (Table Tools helper)
        App.initHelpers('table-tools');
    });
</script>

</body>

</html>
