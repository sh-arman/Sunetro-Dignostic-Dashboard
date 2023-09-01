<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Appointment</title>

    <meta name="description" content="Druglix - Pharmacy Management System"/>
    <meta name="author" content="techlozi"/>
    <meta name="robots" content="noindex, nofollow"/>

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="assets/img/favicons/apple-touch-icon.png"/>
    <link rel="icon" href="assets/img/favicons/favicon.ico"/>

    <!-- Google fonts -->
    <link rel="stylesheet"
          href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400"/>

    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" href="assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker3.min.css"/>
    <link rel="stylesheet" id="css-font-awesome" href="assets/css/font-awesome.css"/>
    <link rel="stylesheet" id="css-ionicons" href="assets/css/ionicons.css"/>
    <link rel="stylesheet" id="css-bootstrap" href="assets/css/bootstrap.css"/>
    <link rel="stylesheet" id="css-app" href="assets/css/app.css"/>
    <link rel="stylesheet" id="css-app-custom" href="assets/css/app-custom.css"/>
    <link rel="stylesheet" href="assets/js/plugins/select2/select2.min.css"/>
    <link rel="stylesheet" href="assets/js/plugins/select2/select2-bootstrap.css"/>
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
                        <span class="navbar-page-title">

                Patient Appointment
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
                        <!-- Condensed Table -->
                        <div class="card">

                            <div class="card-block">
                                <div class="tab-pane active" id="btabs-static-home">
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
                                    <form class="" action="{{ route("Appointment.store") }}" method="post">
                                        @csrf
                                        <input type="hidden" name="patient_id" id="patient_id">
                                        <div class="row">
                                            <div class="col-xs-4">
                                                <label for="example-input-normal">Select Appointment Date</label>
                                                <input class="form-control" type="date" id="app_date" value="{{ date('Y-m-d') }}"
                                                       name="app_date" placeholder="select drug" required/>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-3 col-xs-6">
                                                    <label for="name">Full Name:</label>
                                                    <input class="form-control" type="text" id="fullname1"
                                                           name="fullname" placeholder="Full Name" required/>
                                                </div>
                                                <div class="col-md-3 col-xs-6">
                                                    <label for="age">Age:</label>
                                                    <input class="form-control" type="text" id="age1" name="age"
                                                           placeholder="Enter your age" required/>
                                                </div>
                                                <div class="col-md-3 col-xs-6">
                                                    <label for="example-input-normal">Gender:</label>
                                                    <select class="form-control" name="gender" id="gender1">
                                                        <option>Select One..</option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 col-xs-6">
                                                    <label for="phone">Phone No:</label>
                                                    <input class="form-control" type="text" id="phone1" name="phone"
                                                           placeholder="+8801700000000"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-3 col-xs-12">
                                                    <label for="example-input-normal">Problem:</label>
                                                    <textarea name="problem" class="form-control"
                                                              placeholder="State the problem breifly "
                                                              rows="3"></textarea>
                                                </div>
                                                <div class="col-md-3 col-xs-12">
                                                    <label for="example-input-normal">Address:</label>
                                                    <textarea name="address" class="form-control"
                                                              placeholder="Patient Address Here"
                                                              rows="3"></textarea>
                                                </div>
                                                <div class="col-md-3 col-xs-6">
                                                    <label for="bp">BP:</label>
                                                    <input class="form-control" type="text" id="bp" name="bp"
                                                           placeholder="120/70"/>
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="row">
                                            <div class="form-group">

                                                <div class="col-md-3 col-xs-6">
                                                    <div class="form-material">

                                                        <select class="js-select2 form-control" name="dept_id"
                                                                style="width: 100%;" data-placeholder="Choose one.."
                                                                onchange="departmentWiseDoctor(this.value)" required>
                                                            <option>Select One..</option>
                                                            @if(!empty($dept))
                                                                @foreach($dept as $row)
                                                                    <option
                                                                        value="{{ $row->id }}">{{ $row->department_name }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        <label for="example-input-normal">Department:</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-xs-6">
                                                    <div class="form-material">
                                                        <select class="js-select2 form-control" name="doctor_id"
                                                                id="doctor_id" onchange="showRoom(this.value)"
                                                                style="width: 100%;" data-placeholder="Choose one.."
                                                                required>
                                                            {{--                                                            @if(!empty($doctor))--}}
                                                            {{--                                                                @foreach($doctor as $row)--}}
                                                            {{--                                                                    <option--}}
                                                            {{--                                                                        value="{{ $row->id }}">{{ $row->doctor_name }}</option>--}}
                                                            {{--                                                                @endforeach--}}
                                                            {{--                                                            @endif--}}
                                                        </select>
                                                        <label for="example2-select2">Doctor Name:</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-xs-6">
                                                    <div class="form-material">
                                                        <select class="js-select2 form-control" name="room"
                                                                id="room_details" style="width: 100%;"
                                                                data-placeholder="Choose one..">
                                                            <option></option>
                                                            <!-- Required for data-placeholder attribute to work with Chosen plugin -->
                                                            {{--                                                            <option value="1">Room 1</option>--}}
                                                            {{--                                                            <option value="2">Room 2</option>--}}
                                                            {{--                                                            <option value="3">Room 3</option>--}}
                                                            {{--                                                            <option value="4">Room 4</option>--}}
                                                        </select>
                                                        <label for="example2-select2">Room No:</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-xs-6">
                                                    <div class="form-material">
                                                        <select class="js-select2 form-control" name="priority"
                                                                style="width: 100%;" data-placeholder="Choose one..">
                                                            <option value="Regular">Regular</option>
                                                            <option value="Emergency">Emergency</option>
                                                            <option value="Other">Other</option>
                                                        </select>
                                                        <label for="example-input-normal">Priority:</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-sm-10">
                                                    <button class="btn btn-app-cyan navbar-right" type="submit">Apoint
                                                    </button>

                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
{{--                                <div class="tab-pane" id="btabs-static-profile">--}}


{{--                                    <form class="" action="{{ route("Appointment.store") }}" method="post">--}}
{{--                                        @csrf--}}
{{--                                        <div class="row">--}}
{{--                                            <div class="col-xs-4">--}}
{{--                                                <label for="example-input-normal">Select Appointment Date</label>--}}
{{--                                                <input class="form-control" type="date" id="example-input-normal"--}}
{{--                                                       name="app_date" placeholder="select drug"/>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        <hr>--}}
{{--                                        <div class="row">--}}
{{--                                            <div class="form-group">--}}
{{--                                                <div class="col-md-3 col-xs-6">--}}
{{--                                                    <label for="name">Full Name:</label>--}}
{{--                                                    <input class="form-control" type="text" id="fullname1"--}}
{{--                                                           name="fullname" placeholder="Full Name"/>--}}
{{--                                                </div>--}}
{{--                                                <div class="col-md-3 col-xs-6">--}}
{{--                                                    <label for="age">Age:</label>--}}
{{--                                                    <input class="form-control" type="text" id="age1" name="age"--}}
{{--                                                           placeholder="Enter your age"/>--}}
{{--                                                </div>--}}
{{--                                                <div class="col-md-3 col-xs-6">--}}
{{--                                                    <label for="example-input-normal">Gender:</label>--}}
{{--                                                    <select class="form-control" name="gender" id="gender1">--}}
{{--                                                        <option>Select One..</option>--}}
{{--                                                        <option value="Male">Male</option>--}}
{{--                                                        <option value="Female">Female</option>--}}
{{--                                                        <option value="Other">Other</option>--}}
{{--                                                    </select>--}}
{{--                                                </div>--}}
{{--                                                <div class="col-md-3 col-xs-6">--}}
{{--                                                    <label for="phone">Phone No:</label>--}}
{{--                                                    <input class="form-control" type="text" id="phone1" name="phone"--}}
{{--                                                           placeholder="+8801700000000"/>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        <div class="row">--}}
{{--                                            <div class="form-group">--}}
{{--                                                <div class="col-md-6 col-xs-12">--}}
{{--                                                    <label for="example-input-normal">Problem:</label>--}}
{{--                                                    <textarea name="problem" class="form-control"--}}
{{--                                                              placeholder="State the problem breifly "--}}
{{--                                                              rows="3"></textarea>--}}
{{--                                                    <div class="col-md-3 col-xs-6">--}}
{{--                                                        <label for="bp">BP:</label>--}}
{{--                                                        <input class="form-control" type="text" id="bp" name="bp"--}}
{{--                                                               placeholder="120/70"/>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        <div class="row">--}}
{{--                                            <div class="form-group">--}}

{{--                                                <div class="col-md-3 col-xs-6">--}}
{{--                                                    <label for="example-input-normal">Department:</label>--}}
{{--                                                    <select class="js-select2 form-control" name="dept_id"--}}
{{--                                                            style="width: 100%;" data-placeholder="Choose one..">--}}
{{--                                                        <option>Select One..</option>--}}
{{--                                                        <option value="Allergy and Immunology">Allergy and Immunology--}}
{{--                                                        </option>--}}
{{--                                                        <option value="Anesthesiology">Anesthesiology</option>--}}
{{--                                                        <option value="Dermatology">Dermatology</option>--}}
{{--                                                        <option value="Diagnostic radiology ">Diagnostic radiology--}}
{{--                                                        </option>--}}
{{--                                                        <option value="Emergency medicine ">Emergency medicine</option>--}}
{{--                                                        <option value="Family medicine">Family medicine</option>--}}
{{--                                                        <option value="Internal medicine">Internal medicine</option>--}}
{{--                                                        <option value="Medical genetics">Medical genetics</option>--}}
{{--                                                        <option value="Cardiac Surgery - Adult">Cardiac Surgery ---}}
{{--                                                            Adult--}}
{{--                                                        </option>--}}
{{--                                                        <option value="Cardiology - Adult">Cardiology - Adult</option>--}}
{{--                                                        <option value="Microbiology">Microbiology</option>--}}
{{--                                                        <option value="Other">Other</option>--}}
{{--                                                    </select>--}}
{{--                                                </div>--}}
{{--                                                <div class="col-md-3 col-xs-6">--}}
{{--                                                    <label for="example-input-normal">Doctor:</label>--}}
{{--                                                    <select class="js-select2 form-control" name="doctor_id"--}}
{{--                                                            style="width: 100%;" data-placeholder="Choose one..">--}}
{{--                                                        @if(!empty($doctor))--}}
{{--                                                            @foreach($doctor as $row)--}}
{{--                                                                <option--}}
{{--                                                                    value="{{ $row->id }}">{{ $row->doctor_name }}</option>--}}
{{--                                                            @endforeach--}}
{{--                                                        @endif--}}
{{--                                                    </select>--}}
{{--                                                </div>--}}
{{--                                                <div class="col-md-3 col-xs-6">--}}
{{--                                                    <label for="example-input-normal">Priority:</label>--}}
{{--                                                    <select class="js-select2 form-control" name="priority"--}}
{{--                                                            style="width: 100%;" data-placeholder="Choose one..">--}}
{{--                                                        <option value="Regular">Regular</option>--}}
{{--                                                        <option value="Emergency">Emergency</option>--}}
{{--                                                        <option value="Other">Other</option>--}}
{{--                                                    </select>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        <hr>--}}
{{--                                        <div class="form-group">--}}
{{--                                            <div class="col-sm-10">--}}
{{--                                                <button class="btn btn-app-cyan navbar-right" type="submit">Apoint--}}
{{--                                                </button>--}}

{{--                                            </div>--}}
{{--                                        </div>--}}

{{--                                    </form>--}}
{{--                                </div>--}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="app-ui-mask-modal"></div>
</div>

<!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
<script src="assets/js/core/jquery.min.js"></script>
<script src="assets/js/core/bootstrap.min.js"></script>
<script src="assets/js/core/jquery.slimscroll.min.js"></script>
<script src="assets/js/core/jquery.scrollLock.min.js"></script>
<script src="assets/js/core/jquery.placeholder.min.js"></script>
<script src="assets/js/app.js"></script>
<script src="assets/js/app-custom.js"></script>
<script src="assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
<script src="assets/js/plugins/select2/select2.full.min.js"></script>
<script src="assets/js/plugins/datatables/jquery.dataTables.min.js"></script>

<!-- Page JS Code -->
<script src="assets/js/pages/base_tables_datatables.js"></script>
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
            url: "{{ route("search_patient") }}",
            data: {
                searchField: searchField
            },
            success: function (data) {
                $.each(JSON.parse(data), function (key, value) {
                    $('#result').html('');
                    $('#result').append('<input type="hidden" id="' + value.id + '" value="' + value.patient_name + '" >' +
                        '<li class="list-group-item link-class" onclick="showInformation(this)" data-id="' + value.id + '" data-name="' + value.patient_name + '" data-phone="' + value.phone + '" data-gender="' + value.gender + '"> <b>Patient Name:</b> ' + value.patient_name + ' (Contact  :' + value.phone + ')</li>');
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
        var patient_gender = $(element).attr("data-gender");
        $("#fullname1").val(patient_name);
        $("#phone1").val(patient_phone);
        $("#gender1").val(patient_gender);
        $("#patient_id").val(p_id);
        console.log(p_id, patient_name);
    }

    function departmentWiseDoctor(value) {
        var to_date=  $("#app_date").val();
        if(to_date ==""){
            alert("Please Select a date");
        }else{
            $.ajax({
                url: '{{ route("department-wise-doctor") }}',
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    value: value,
                    to_date:to_date,
                },

                success: function (output) {
                    var doctor = '<option value="">Select one</option>';
                    $.each(JSON.parse(output), function (i, item) {
                        //alert(item.doctor_name);
                        doctor += "<option value='" + item.id + "_" + item.room_no + "'>" + item.doctor_name + "</option>";
                    });
                    $("#doctor_id").html(doctor);
                }
            });
        }


    }

    function showRoom(value) {
        var room_arr = value.split('_');
        var room = room_arr[1].split(',');
        var room_dtls = '<option value="">Select one</option>';
        for (var i = 0; i < room.length; i++) {
            room_dtls += "<option value='" + room[i] + "'>" + room[i] + "</option>";
        }
        $("#room_details").html(room_dtls);
    }
</script>

</body>

</html>
