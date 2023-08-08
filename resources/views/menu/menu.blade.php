<!DOCTYPE html>

<html class="app-ui">

    <head>
        <!-- Meta -->
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />

        <!-- Document title -->
        <title>Maa Hospital || Preview Menu</title>

        <meta name="description" content="Stolas - Your Business Assistant" />
        <meta name="author" content="rustheme" />
        <meta name="robots" content="noindex, nofollow" />

        <!-- Favicons -->
        <link rel="apple-touch-icon" href="{{ asset('assets/img/favicons/apple-touch-icon.png') }}" />
        <link rel="icon" href="{{ asset('assets/img/favicons/favicon.ico') }}" />

        <!-- Google fonts -->
        <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400" />
        <link rel="stylesheet" href="{{ asset('assets/js/plugins/datatables/jquery.dataTables.min.css') }}" />
        <!-- AppUI CSS stylesheets -->
        <link rel="stylesheet" id="css-font-awesome" href="{{ asset('assets/css/font-awesome.css') }}" />
        <link rel="stylesheet" id="css-ionicons" href="{{ asset('assets/css/ionicons.css') }}" />
        <link rel="stylesheet" id="css-bootstrap" href="{{ asset('assets/css/bootstrap.css') }}" />
        <link rel="stylesheet" id="css-app" href="{{ asset('assets/css/app.css') }}" />
        <link rel="stylesheet" id="css-app-custom" href="{{ asset('assets/css/app-custom.css') }}" />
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

                Preview &ndash; Menu's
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
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="pull-left">
                    <h5>#Preview Menu's</h5>
                  </div>
                  <div class="pull-right">
                    <a href="{{ route ('create_menu')}}"><i class="fa fa-plus-circle"></i> Add New</a>
                  </div>
                </div>
                <div class="card-block">
                  <table class="js-table-sections table table-hover table-vcenter table-bordered table-condensed">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Icon's</th>
                        <th>Main </th>
                        <th>SubMain</th></th>
                        <th style="width: 20%;">url</th>
                        <th>Status</th>
                        <th class="hidden-xs w-20">Action</th>
                      </tr>
                    </thead>
                    <tbody class="js-table-sections-header">
                                @php($i=1)
                                @foreach ($menus as $menus)
                                    <tr>
                                        <td class="text-center">{{$i++}}</td>
                                        <td class="font-500"><i>{{$menus->icon}}</i></td>
                                        <td class="font-400">{{$menus->menu_name}}</td>
                                        <td class="font-400">{{$menus->menu->menu_name}}</td>
                                        <td>{{$menus->url}}</td>
                                        <td>
                                            @if($menus->status =='Active')         
                                                <span class="label m-r-xs" style=" background-color: green;">{{ $menus->status }}</span>     
                                            @else
                                                <span class="label m-r-xs" style=" background-color: red;">{{ $menus->status }}</span>   
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group"> 
                                                <a href="{{ route('edit_menu', $menus->id)}}"><button class="btn btn-xs btn-default" title="Edit"><i class="ion-edit"></i></button></a>
                                                <a href="" onclick="if(confirm('Do you want to delete this record ?'))event.preventDefault(); document.getElementById('delete-{{$menus->id}}').submit();" class="btn btn-xs btn-default" type="button" data-toggle="tooltip" title="Remove"><i class="ion-close"></i></a>
                                                <form id="delete-{{$menus->id}}" method="post" action="{{route('delete_menu',$menus->id)}}" style="display: none;">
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
          <h4>Edit Info</h4>
          <ul class="card-actions">
            <li>
              <button data-dismiss="modal" type="button"><i class="ion-close"></i></button>
            </li>
          </ul>
        </div>
        <div class="card-block">
          <form class="form-horizontal m-t-sm" action="base_forms_elements_modern.html" method="post" onsubmit="return false;">
            <div class="form-group">
              <div class="col-xs-12">
                <div class="form-material">
                  <input class="form-control" type="text" id="material-gridf" name="material-gridf" placeholder="Please enter your product group">
                  <label for="material-gridf">Group Name</label>
                </div>
              </div>
            </div><br>
            <div class="form-group">
              <div class="col-xs-12">
                <div class="form-material">
                  <input class="form-control" type="text" id="material-gridf" name="material-gridf" placeholder="Please enter your product name">
                  <label for="material-gridf">Product Name</label>
                </div>
              </div>
            </div><br>
            <div class="form-group">
              <div class="col-xs-12">
                <div class="form-material">
                  <input class="form-control" type="text" id="material-gridf" name="material-gridf" placeholder="Please enter your product unit">
                  <label for="material-gridf">Product Unit</label>
                </div>
              </div>
            </div>
            <div class="form-group m-b-0">
              <div class="col-sm-9">
                <button class="btn btn-app" type="submit">Update</button>
              </div>
            </div>
          </form>
          <br>
        </div>
      </div>
    </div>
  </div>

  <div class="modal" id="modal-small1" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="card-header bg-green bg-inverse">
          <h4>Add Product Category</h4>
          <ul class="card-actions">
            <li>
              <button data-dismiss="modal" type="button"><i class="ion-close"></i></button>
            </li>
          </ul>
        </div>
        <div class="card-block">
          <form class="form-horizontal m-t-sm" action="base_forms_elements_modern.html" method="post" onsubmit="return false;">
            <div class="form-group">
              <div class="col-xs-12">
                <div class="form-material">
                  <input class="form-control" type="text" id="material-gridf" name="material-gridf" placeholder="Please enter your product category">
                  <label for="material-gridf">Category</label>
                </div>
              </div>
            </div><br>
            <div class="form-group m-b-0">
              <div class="col-sm-9">
                <button class="btn btn-app" type="submit">Add New</button>
              </div>
            </div>
          </form>
          <br>
        </div>
      </div>
    </div>
  </div>
  <div class="modal" id="modal-small2" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="card-header bg-green bg-inverse">
          <h4>Add New Product</h4>
          <ul class="card-actions">
            <li>
              <button data-dismiss="modal" type="button"><i class="ion-close"></i></button>
            </li>
          </ul>
        </div>
        <div class="card-block">
          <form class="form-horizontal m-t-sm" action="base_forms_elements_modern.html" method="post" onsubmit="return false;">
            <div class="form-group">
              <div class="col-xs-12">
                <div class="form-material">
                  <select class="form-control" id="material-select" name="material-select" size="1">
                    <option>select one...</option>
                    <option value="1">Iron</option>
                    <option value="2">Cement</option>
                    <option value="3">Tin</option>
                  </select>
                  <label for="material-select">Select Category</label>
                </div>
                <br>
              </div>
              <div class="col-xs-12">
                <div class="form-material">
                  <input class="form-control" type="text" id="material-gridf" name="material-gridf" placeholder="Please enter your product name">
                  <label for="material-gridf">Product Name</label>
                </div>
                <br>
              </div>
              <div class="col-xs-12">
                <div class="form-material">
                  <select class="form-control" id="material-select" name="material-select" size="1">
                    <option>select one...</option>
                    <option value="1">Iron</option>
                    <option value="2">Cement</option>
                    <option value="3">Tin</option>
                  </select>
                  <label for="material-select">Select Product Unit</label>
                </div>
                <br>
              </div>
            </div>
            <div class="form-group m-b-0">
              <div class="col-sm-9">
                <button class="btn btn-app" type="submit">Add New</button>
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
        <script src="{{ asset('assets/js/core/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
        <script src="{{ asset('assets/js/core/jquery.slimscroll.min.js') }}"></script>
        <script src="{{ asset('assets/js/core/jquery.scrollLock.min.js') }}"></script>
        <script src="{{ asset('assets/js/core/jquery.placeholder.min.js') }}"></script>
        <script src="{{ asset('assets/js/app.js') }}"></script>
        <script src="{{ asset('assets/js/app-custom.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/datatables/jquery.dataTables.min.js') }}"></script>

        <!-- Page JS Code -->
        <script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>
  <script>
    $(function() {
      // Init page helpers (Table Tools helper)
      App.initHelpers('table-tools');
    });
  </script>

</body>

</html>
