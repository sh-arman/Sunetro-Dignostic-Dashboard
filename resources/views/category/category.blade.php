<!DOCTYPE html>

<html class="app-ui">

<head>
  <!-- Meta -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />

  <!-- Document title -->
  <title>Maa Hospital || Head Of Category</title>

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

                Head Of Category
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
                    <a href="room_setup.html" data-toggle="modal" data-target="#modal-small1"><i class="fa fa-plus-circle"></i> New Category</a>
                  </div>
                </div>
                <div class="card-block">
                  <table class="table table-bordered table-vcenter table-condensed js-dataTable-full">
                    <thead>
                      <tr>
                        <th class="text-center"></th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Stats</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @if(!empty($category))
                        @foreach ($category as $category)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="font-500">{{$category->category_name}}</td>
                                <td>{{$category->description}}</td>
                                <td>
                                    @if($category->status =='Active')         
                                        <span class="label m-r-xs" style=" background-color: green;">{{ $category->status }}</span>     
                                    @else
                                        <span class="label m-r-xs" style=" background-color: red;">{{ $category->status }}</span>   
                                    @endif
                                </td>
                                <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-xs btn-default" onclick="getCategoryInfo({{ $category->id }})" data-toggle="modal" data-target="#modal-small" title="Edit"><i class="ion-edit"></i></button>
                                    <a href="" onclick="if(confirm('Do you want to delete this record ?'))event.preventDefault(); document.getElementById('delete-{{$category->id}}').submit();" class="btn btn-xs btn-default" type="button" data-toggle="tooltip" title="Remove"><i class="ion-close"></i></a>
                                        <form id="delete-{{$category->id}}" method="post" action="{{route('category_destroy',$category->id)}}" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                </div>
                                </td>
                          </tr>

                        @endforeach
                      @endif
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
      <div class="modal-content" id="model_content">
        @include('category.category_edit')
      </div>
    </div>
  </div>

  <div class="modal" id="modal-small1" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="card-header bg-green bg-inverse">
          <h4>New Category</h4>
          <ul class="card-actions">
            <li>
              <button data-dismiss="modal" type="button"><i class="ion-close"></i></button>
            </li>
          </ul>
        </div>
        <div class="card-block">
          <form class="form-horizontal m-t-sm" action="{{ route('category_store')}}" method="post">
              @csrf
            <div class="form-group">
              <div class="col-xs-12">
                <div class="form-material">
                  <input class="form-control" type="text" id="category_name" name="category_name" placeholder="Category Title here">
                  <label for="category_name">Category Title</label>
                </div>
              </div>
              <div class="col-xs-12">
                <div class="form-material">
                  <input class="form-control" type="text" id="description" name="description" placeholder="description here..">
                  <label for="description">Description</label>
                </div>
              </div>
              <div class="col-xs-12">
                <div class="form-material">
                  <select class="form-control" id="status" name="status" size="1">
                    <option value="">select one...</option>
                    <option value="Active" selected>Active</option>
                    <option value="Inactive">Inactive</option>
                  </select>
                  <label for="status">Status</label>
                </div>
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
  <script>
    function getCategoryInfo(value) {

        $.ajax({
            url: "{{ route("category_edit") }}",
            type: "get",
            data: {value: value},
            success: function (response) {
                $("#model_content").html(response);

            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log(textStatus, errorThrown);
            }
        });

    }
</script>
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
