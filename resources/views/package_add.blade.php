<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Service Create</title>

    <meta name="description" content="Druglix - Pharmacy Management System"/>
    <meta name="author" content="techlozi"/>
    <meta name="robots" content="noindex, nofollow"/>

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="assets/img/favicons/apple-touch-icon.png"/>
    <link rel="icon" href="assets/img/favicons/favicon.ico"/>

    <!-- Google fonts -->
    <link rel="stylesheet"
          href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400"/>
    <link rel="stylesheet" href="../../assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker3.min.css"/>
    <link rel="stylesheet" href="../../assets/js/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css"/>
    <link rel="stylesheet" href="../../assets/js/plugins/select2/select2.min.css"/>
    <link rel="stylesheet" href="../../assets/js/plugins/select2/select2-bootstrap.css"/>
    <link rel="stylesheet" href="../../assets/js/plugins/dropzonejs/dropzone.min.css"/>
    <link rel="stylesheet" href="../../assets/js/plugins/jquery-tags-input/jquery.tagsinput.min.css"/>
    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" id="css-font-awesome" href="../../assets/css/font-awesome.css"/>
    <link rel="stylesheet" id="css-ionicons" href="../../assets/css/ionicons.css"/>
    <link rel="stylesheet" id="css-bootstrap" href="../../assets/css/bootstrap.css"/>
    <link rel="stylesheet" id="css-app" href="../../assets/css/app.css"/>
    <link rel="stylesheet" id="css-app-custom" href="../../assets/css/app-custom.css"/>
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
                        <button class="pull-left hidden-lg hidden-md navbar-toggle" type="button" data-toggle="layout"
                                data-action="sidebar_toggle">
                            <span class="sr-only">Toggle drawer</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <span class="navbar-page-title">Create Service</span>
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
                    <div class="col-sm-10">
                        <!-- Select2 (Default forms) -->
                        <div class="card">
                            <div class="card-header">
                                <h4>#Create Package</h4>
                                <ul class="card-actions">
                                    <li>
                                        <a href="{{ route("package.index") }}"><i class="fa fa-list"></i>&nbsp;&nbsp;Package's List</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-block">
                                <form class="form-horizontal" action="{{ route("package.store") }}" method="post">
                                    @csrf
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">Package Name</label>
                                        <div class="col-md-8">
                                            <input name="p_name" type="text" class="form-control" id="name"
                                                   placeholder="Package Name" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label"
                                               for="example-daterange1">Description</label>
                                        <div class="col-md-8">
                                            <textarea name="desc" class="form-control" placeholder="Description"
                                                      rows="7"></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="example-select2">Select
                                            Service</label>
                                        <div class="col-md-8">
                                            <select class="js-select2 form-control" name="example-select2"
                                                    style="width: 100%;" onchange="addToSelectedService(this.value)">
                                                <option>Select one...</option>
                                                @if(!empty($service))
                                                    @foreach($service as $row)
                                                        <option
                                                            value="{{ $row->id }}_{{ $row->title  }}">{{ $row->title }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-md-4 control-label" for="example-select2">Selected
                                            Service</label>
                                        <div class="col-md-8">
                                            <table class="table table-condensed table-bordered" id="myTableId">
                                                <thead>
                                                <tr>
                                                    <th class="text-center" style="width: 50px;">#</th>
                                                    <th>Items</th>
                                                    <th class="w-15">Quantity</th>
                                                    <th class="w-15">Action</th>
                                                </tr>
                                                </thead>
                                                <tbody id="append_item">


                                                </tbody>
                                                <tfoot>
                                                <tr>
                                                    <td class="text-center">#</td>
                                                    <td><b>Total Rate</b></td>
                                                    <td><input class="form-control" style=" width: 200px;" type="text"
                                                               name="total" placeholder="৳"/></td>
                                                </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">Status</label>
                                        <div class="col-md-8">
                                            <div class="form-check">
                                                <label class="radio-inline"><input type="radio" name="status" value="Active"
                                                                                   checked>Active</label>
                                                <label class="radio-inline"><input type="radio" name="status" value="Inactive">Inactive</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group m-b-0">
                                        <div class="col-md-4 col-md-offset-8">
                                            <button class="btn btn-app" type="submit">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- .card-block -->
                        </div>
                        <!-- .card -->
                        <!-- End Select2 (Default forms) -->
                    </div>
                </div>
            </div>
            <!-- .container-fluid -->
            <!-- End Page Content -->

        </main>

    </div>
    <!-- .app-layout-container -->
</div>
<!-- .app-layout-canvas -->

<div class="app-ui-mask-modal"></div>

<!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
<script src="../../assets/js/core/jquery.min.js"></script>
<script src="../../assets/js/core/bootstrap.min.js"></script>
<script src="../../assets/js/core/jquery.slimscroll.min.js"></script>
<script src="../../assets/js/core/jquery.scrollLock.min.js"></script>
<script src="../../assets/js/core/jquery.placeholder.min.js"></script>
<script src="../../assets/js/app.js"></script>
<script src="../../assets/js/app-custom.js"></script>

<script src="../../assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
<script src="../../assets/js/plugins/bootstrap-colorpicker/bootstrap-colorpicker.min.js"></script>
<script src="../../assets/js/plugins/select2/select2.full.min.js"></script>
<script src="../../assets/js/plugins/masked-inputs/jquery.maskedinput.min.js"></script>
<script src="../../assets/js/plugins/dropzonejs/dropzone.min.js"></script>
<script src="../../assets/js/plugins/jquery-tags-input/jquery.tagsinput.min.js"></script>

<!-- Page JS Code -->
<script>
    $(function () {
        // Init page helpers (BS Datepicker + BS Colorpicker + Select2 + Masked Input + Tags Inputs plugins)
        App.initHelpers(['datepicker', 'colorpicker', 'select2', 'masked-inputs', 'tags-inputs']);
    });

    function addToSelectedService(value) {
        var counter = $("#myTableId > tbody > tr").length;
        console.log(counter);
        counter = counter + 1;
        var item_name = value.split('_');
        var item_data = " <tr>\n" +
            " <input type='hidden' name='item_name[]' value='" + item_name[1] + "'> <input type='hidden' name='item_id[]' value='" + item_name[0] + "'>                                                   <td class=\"text-center\">" + counter + "</td>\n" +
            "                                                    <td>" + item_name[1] + "</td>\n" +
            "                                                    <td><input class=\"form-control\" type=\"text\"\n" +
            "                                                               name=\"quantity[]\" placeholder=\"Quantity\"/>\n" +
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
    function removeRow(element) {
            $(element).closest("tr").remove();
    }
</script>

</body>

</html>
