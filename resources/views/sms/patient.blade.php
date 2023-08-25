<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| SMS Sending</title>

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
    <link rel="stylesheet" id="css-font-awesome" href="{{ asset('assets/css/font-awesome.css') }}"/>
    <link rel="stylesheet" id="css-ionicons" href="{{ asset('assets/css/ionicons.css') }}"/>
    <link rel="stylesheet" id="css-bootstrap" href="{{ asset('assets/css/bootstrap.css') }}"/>
    <link rel="stylesheet" id="css-app" href="{{ asset('assets/css/app.css') }}"/>
    <link rel="stylesheet" id="css-app-custom" href="{{ asset('assets/css/app-custom.css') }}"/>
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

                SMS Send &ndash; to Patient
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
                                <h4>Patient List....</h4>
                            </div>
                            <form class="" action="index.html" method="post">
                                <div class="card-block">
                                    <!-- DataTables init on table by adding .js-dataTable-full class, functionality initialized in js/pages/base_tables_datatables.js -->
                                    <table
                                        class="js-table-checkable table table-vcenter table-bordered table-condensed table-hover">
                                        <thead>
                                        <tr>
                                            <th class="text-center w-5">
                                                <label class="css-input css-checkbox css-checkbox-default m-t-0 m-b-0">
                                                    <input type="checkbox" id="check-all" name="check-all"><span></span>
                                                </label>
                                            </th>
                                            <th class="hidden-xs">PID</th>
                                            <th class="hidden-xs">Name</th>
                                            <th class="hidden-xs">Phone</th>
                                            <th class="hidden-xs">Address</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @php
                                            $counter =1;
                                        @endphp
                                        @if(!empty($patient))
                                            @foreach ($patient as $pat)
                                                <tr>
                                                    <td class="text-center">
                                                        <label class="css-input css-checkbox css-checkbox-default">
                                                            <input type="checkbox" id="P_{{$counter}}" name="row_1"
                                                                   value="{{$pat->id }}"><span></span>
                                                        </label>
                                                    </td>
                                                    <td>#P-{{$pat->id}}</td>
                                                    <td>{{$pat->patient_name}}</td>
                                                    <td>{{$pat->phone}}</td>
                                                    <td>{{$pat->address}}</td>
                                                </tr>
                                                @php
                                                    $counter =$counter+1;
                                                @endphp
                                            @endforeach
                                        @endif

                                        <input type="hidden" id="lastid" value="{{$counter}}">
                                        </tbody>
                                        <tfoot>
                                        <th colspan="6">
                                            <div class="form-group m-b-0">
                                                <div class="col-md-12">
                                                    <button class="btn btn-app navbar-right" type="button"
                                                            data-toggle="modal" data-target="#modal-small">Next
                                                    </button>
                                                </div>
                                            </div>
                                        </th>
                                        </tfoot>
                                    </table>
                                </div>
                            </form>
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
<div class="modal" id="modal-small" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="card-header bg-green bg-inverse">
                <h4>Write Your Text</h4>
                <ul class="card-actions">
                    <li>
                        <button data-dismiss="modal" type="button"><i class="ion-close"></i></button>
                    </li>
                </ul>
            </div>
            <div class="card-block">
                <form class="form-horizontal m-t-sm" action="base_forms_elements_modern.html" method="post"
                      onsubmit="return false;">
                    <div class="form-group">
                        <div class="col-xs-12">
                            <div class="form-material">
                              <textarea class="form-control" id="message"
                                        name="material-textarea-large" rows="8"
                                        placeholder="Please Write Your Text"></textarea>
                                <label for="material-textarea-large">Text</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group m-b-0">
                        <div class="col-sm-9">
                            <button class="btn btn-app" type="button" onclick="sendsms()">Send</button>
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
<script>
    function sendsms() {


        var lastid = $('#lastid').val();
        var message = $('#message').val();
        var i = 0;
        for (i = 1; i <= lastid; i++) {
            var p_id = $('#P_' + i).val();
            if ($('#P_' + i).is(':checked')) {

                $.ajax({
                    url: "{{ route("paitent_sms") }}",
                    type: 'GET',
                    data: {
                        message: message,
                        p_id: p_id
                    },
                    success: function (data) {

                    }, error: function () {
                        alert('error');
                    }
                });
            }


        }
        i = i - 1;
        if (i == lastid) {
            alert("Message Send Successfully !!!!");
            window.location.reload(true);

        }
    }
</script>
<!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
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
    $(function () {
        // Init page helpers (Table Tools helper)
        App.initHelpers('table-tools');
    });
</script>

</body>

</html>
