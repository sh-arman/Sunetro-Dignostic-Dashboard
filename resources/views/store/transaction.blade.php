<!DOCTYPE html>

<html class="app-ui">

<head>
  <!-- Meta -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />

  <!-- Document title -->
  <title>Maa Hospital || Transaction History</title>

  <meta name="description" content="AppUI - Admin Dashboard Template & UI Framework" />
  <meta name="author" content="rustheme" />
  <meta name="robots" content="noindex, nofollow" />

  <!-- Favicons -->
  <link rel="apple-touch-icon" href="assets/img/favicons/apple-touch-icon.png" />
  <link rel="icon" href="assets/img/favicons/favicon.ico" />

  <!-- Google fonts -->
  <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400" />
  <link rel="stylesheet" href="assets/js/plugins/datatables/jquery.dataTables.min.css" />
  <!-- AppUI CSS stylesheets -->
  <link rel="stylesheet" href="assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker3.min.css" />
  <link rel="stylesheet" href="assets/js/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css" />
  <link rel="stylesheet" href="assets/js/plugins/select2/select2.min.css" />
  <link rel="stylesheet" href="assets/js/plugins/select2/select2-bootstrap.css" />
  <link rel="stylesheet" id="css-font-awesome" href="assets/css/font-awesome.css" />
  <link rel="stylesheet" id="css-ionicons" href="assets/css/ionicons.css" />
  <link rel="stylesheet" id="css-bootstrap" href="assets/css/bootstrap.css" />
  <link rel="stylesheet" id="css-app" href="assets/css/app.css" />
  <link rel="stylesheet" id="css-app-custom" href="assets/css/app-custom.css" />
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
              <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#header-navbar-collapse" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
              </button>
              <button class="pull-left hidden-lg hidden-md navbar-toggle" type="button" data-toggle="layout" data-action="sidebar_toggle">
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
              <ul class="nav navbar-nav navbar-right navbar-toolbar hidden-sm hidden-xs">
                <li>
                  <a href="#" onclick="App.initHelper( 'print-page' );"><i class="ion-printer m-r-xs"></i> <span>Print</span></a>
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
          <div class="col-md-12 hidden-xs">
            <a class="card">
              <div class="card-block clearfix">
                <div class="text-center">
                  <h5>Add Store Transaction History</h5><hr>
                </div>
                <div class="row">
                  <form class="form-horizontal" action="{{ route('store_transaction_create')}}" method="post">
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
                            <select class="js-select2 form-control" name="stock_item_id" style="width: 100%;" required data-placeholder="Choose one..">
                              <option value=""></option>
                              @if(!empty($stock))
                                    @foreach($stock as $stock)
                                        <option value="{{$stock->id}}">{{ $stock->item_name }}</option>
                                    @endforeach
                              @endif
                            </select>
                            <label for="example2-select2">Select Item</label>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-3 col-xs-12">
                      <div class="form-group">
                        <div class="col-xs-12">
                          <div class="form-material">
                            <select class="js-select2 form-control" name="type" style="width: 100%;" required data-placeholder="Choose one..">
                              <option value=""></option>
                              <option value="Buy">Buy</option>
                              <option value="Uses">Uses</option>
                              <option value="Damage">Damage</option>
                            </select>
                            <label for="example2-select2">Select Type</label>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-3 col-xs-12">
                      <div class="form-material">
                        <input class="form-control" type="text" id="material-text" name="quantity">
                        <label for="material-text">Quantity</label>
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
          <div class="col-md-12">
            <div class="card">
              <div class="card-header hidden-xs">
                <form class="form-horizontal" action="{{ route('store_transaction_search')}}" method="post">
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
                <div class="col-md-12">
                  <h4 class="text-center">Stock Transaction History</h4>
                </div>
                <table class="table table-bordered table-vcenter table-condensed js-dataTable-full">
                  <thead>
                    <tr>
                      <th class="text-center"></th>
                      <th>Date</th>
                      <th>Item</th>
                      <th>Type</th>
                      <th>Quantity</th>
                      <th class="hidden-xs">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($store_trans as $store_trans)
                        <tr>
                        <td class="text-center">{{$loop->iteration}}</td>
                        <td>{{$store_trans->date}}</td>
                        <td>{{$store_trans->item_name}}</td>
                        <td>{{$store_trans->type}}</td>
                        <td> 
                          @if($store_trans->type=='Buy')
                              {{$store_trans->buy}}
                          @elseif($store_trans->type=='Uses')
                            {{$store_trans->uses}}
                          @else
                            {{$store_trans->damage}}
                          @endif
                          
                        </td>
                        <td class="text-center hidden-xs">
                            <div class="btn-group">
                                <a href="" onclick="if(confirm('Do you want to delete this record ?'))event.preventDefault(); document.getElementById('delete-{{$store_trans->id}}').submit();" class="btn btn-xs btn-default" type="button" data-toggle="tooltip" title="Remove"><i class="ion-close"></i></a>
                                <form id="delete-{{$store_trans->id}}" method="post" action="{{route('store_transaction_destroy',$store_trans->id)}}" style="display: none;">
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
  <script src="assets/js/core/jquery.min.js"></script>
  <script src="assets/js/core/bootstrap.min.js"></script>
  <script src="assets/js/core/jquery.slimscroll.min.js"></script>
  <script src="assets/js/core/jquery.scrollLock.min.js"></script>
  <script src="assets/js/core/jquery.placeholder.min.js"></script>
  <script src="assets/js/app.js"></script>
  <script src="assets/js/app-custom.js"></script>
  <script src="assets/js/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
  <script src="assets/js/plugins/select2/select2.full.min.js"></script>

  <!-- Page JS Code -->
  <script src="assets/js/pages/base_tables_datatables.js"></script>
  <script>
    $(function() {
      // Init page helpers (BS Datepicker + BS Colorpicker + Select2 + Masked Input + Tags Inputs plugins)
      App.initHelpers(['datepicker', 'colorpicker', 'select2', 'masked-inputs', 'tags-inputs']);
    });
  </script>

</body>

</html>
