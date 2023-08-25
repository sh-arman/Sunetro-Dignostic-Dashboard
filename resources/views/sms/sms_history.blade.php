<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Reminder History</title>

    <meta name="description" content="Stolas - Your Business Assistant"/>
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

					Reminder &ndash; History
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
                                <h4>#History List..</h4>
                                <ul class="card-actions">
                                    <li>
                                        <a href="{{ route('reminder')}}"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Set
                                            Reminder</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-block">
                                <table class="table table-bordered table-vcenter table-condensed js-dataTable-full">
                                    <thead>
                                    <tr>
                                        <th class="text-center">
                                            <label class="css-input css-checkbox css-checkbox-default m-t-0 m-b-0">
                                                <input type="checkbox" id="check-all" name="check-all"><span></span>
                                            </label>
                                        </th>
                                        <th>Patient ID</th>
                                        <th>Name</th>
                                        <th>Phone</th>

                                        <th>Reminder Date</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php
                                        $counter =1;
                                    @endphp

                                    @foreach ($reminder as $reminder)
                                        <tr>
                                            <td class="text-center">
                                                <label class="css-input css-checkbox css-checkbox-default">
                                                    <input type="checkbox" id="P_{{$counter}}" name="row_1"
                                                           data-text="{{ $reminder->p_sms  }}"
                                                           value="{{$reminder->patient_details->phone  }}"><span></span>
                                                </label>
                                            </td>
                                            <td class="font-400">
                                                @if($reminder->patient_details->patient_id !=0)
                                                    P-{{ $reminder->patient_details->patient_id  }}
                                                @else
                                                    Non Register
                                                @endif
                                            </td>
                                            <td>{{ $reminder->patient_details->fullname }}</td>
                                            <td>{{ $reminder->patient_details->phone }}</td>

                                            <td>{{ $reminder->date }}</td>

                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="{{ route("reminder_dlt",$reminder->id) }}"
                                                       onclick="return confirm('Are you sure you ?');"
                                                       class="btn btn-xs btn-default" type="button"
                                                       data-toggle="tooltip" title="Remove"><i
                                                            class="ion-close"></i></a>
                                                    <button class="btn btn-xs btn-default" type="button"
                                                            data-toggle="modal"
                                                            data-target="#modal-normal{{ $reminder->id }}"
                                                            title="Details"><i class="fa fa-file-text-o"></i></button>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>

                                        <div class="modal" id="modal-normal{{ $reminder->id }}" tabindex="-1"
                                             role="dialog"
                                             aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="card-header bg-green bg-inverse">
                                                        <h4>Details</h4>
                                                        <ul class="card-actions">
                                                            <li>
                                                                <button data-dismiss="modal" type="button"><i
                                                                        class="ion-close"></i></button>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="card-block">

                                                        <p>
                                                            <small>{{ $reminder->p_sms  }}</small>
                                                        </p>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <button class="btn btn-sm btn-default" type="button"
                                                                data-dismiss="modal">Close
                                                        </button>
                                                        <button class="btn btn-sm btn-app" type="button"
                                                                data-dismiss="modal"><i class="ion-checkmark"></i> Ok
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @php
                                        $counter++;
                                    @endphp
                                    @endforeach
                                    </tbody>
                                    <tfoot>
                                    <th colspan="7">
                                        <div class="form-group m-b-0">
                                            <div class="col-md-12">
                                                <button class="btn btn-app navbar-right" type="button"
                                                        onclick="sendsms()">Send
                                                </button>
                                            </div>
                                        </div>
                                    </th>
                                    </tfoot>
                                </table>
                                <input type="hidden" id="lastid" value="{{$counter}}">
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

<div class="app-ui-mask-modal"></div>
@jquery
@toastr_js
@toastr_render
<script>
    function sendsms() {


        var lastid = $('#lastid').val();

        var i = 0;
        for (i = 1; i <= lastid; i++) {
            var p_id = $('#P_' + i).val();
            var message = $('#P_' + i).attr('data-text');
            if ($('#P_' + i).is(':checked')) {

                $.ajax({
                    url: "{{ route("reminder_sms") }}",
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
