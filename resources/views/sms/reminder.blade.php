<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Reminder Notification</title>

    <meta name="description" content="Stolas - Your Business Assistant"/>
    <meta name="author" content="rustheme"/>
    <meta name="robots" content="noindex, nofollow"/>

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="{{ asset('assets/img/favicons/apple-touch-icon.png') }}"/>
    <link rel="icon" href="{{ asset('assets/img/favicons/favicon.ico') }}"/>

    <!-- Google fonts -->
    <link rel="stylesheet"
          href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400"/>
    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" id="css-font-awesome" href="{{ asset('assets/css/font-awesome.css') }}"/>
    <link rel="stylesheet" id="css-ionicons" href="{{ asset('assets/css/ionicons.css') }}"/>
    <link rel="stylesheet" id="css-bootstrap" href="{{ asset('assets/css/bootstrap.css') }}"/>
    <link rel="stylesheet" id="css-app" href="{{ asset('assets/css/app.css') }}"/>
    <link rel="stylesheet" id="css-app-custom" href="{{ asset('assets/css/app-custom.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2-bootstrap.css') }}"/>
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

                Set &ndash; Reminder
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
                <div class="card">
                    <div class="card-block clearfix">
                        <form class="" action="{{ route('reminder_store')}}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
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

                                        <input type="hidden" name="patient_id" id="patient_id">
                                        <div class="col-xs-6"><br>
                                            <div class="form-material">
                                                <input class="form-control" type="date" id="date" name="date"/>
                                                <label for="material-text">Date For Reminder</label>
                                            </div>
                                        </div>
                                        <div class="col-xs-12"><br>
                                            <div class="form-material">
                                                <textarea class="form-control" id="p_sms" name="p_sms" rows="5"
                                                          placeholder="Write reminder sms for patient"></textarea>
                                                <label for="material-textarea-small">Reminder SMS</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <div class="col-xs-12">
                                            <div class="card">
                                                <div class="pull-left">
                                                    <p class="h6 profile-title m-t m-b-xs" id="patient_id1"></p>
                                                    <p class="small text-muted" id="fullname"><br></p>
                                                    <p class="small text-muted" id="phone"><br></p>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group m-b-0">
                                <div class="col-md-12">
                                    <button class="btn btn-app navbar-right" type="submit">Set Reminder</button>
                                </div>
                            </div>
                        </form>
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

<!-- Page JS Code -->
<script src="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/select2/select2.full.min.js') }}"></script>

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
                        '<li class="list-group-item link-class" onclick="showInformation(this)" data-id="' + searchField + '" data-name="' + value.fullname + '" data-phone="' + value.phone + '" data-gender="' + value.gender + '" data-address="' + value.address + '" data-doctor="' + value.doctor_id + '"> <b>Patient Name:</b> ' + value.fullname + ' (Contact  :' + value.phone + ')</li>');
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

        $("#patient_id1").html("App. ID: "+p_id);
        $("#fullname").html("Full Name: "+patient_name);
        $("#phone").html("Phone: "+patient_phone);

        console.log(p_id, patient_name, doctor_id);
    }
</script>
</body>

</html>
