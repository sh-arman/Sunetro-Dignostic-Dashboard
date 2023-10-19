<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Add Doctor</title>

    <meta name="description" content="Druglix - Pharmacy Management System" />
    <meta name="author" content="techlozi" />
    <meta name="robots" content="noindex, nofollow" />

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="{{ asset('assets/img/favicons/apple-touch-icon.png') }}" />
    <link rel="icon" href="{{ asset('assets/img/favicons/favicon.ico') }}" />

    <!-- Google fonts -->
    <link rel="stylesheet"
        href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400" />

    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker3.min.css') }}" />
    <link rel="stylesheet" id="css-font-awesome" href="{{ asset('assets/css/font-awesome.css') }}" />
    <link rel="stylesheet" id="css-ionicons" href="{{ asset('assets/css/ionicons.css') }}" />
    <link rel="stylesheet" id="css-bootstrap" href="{{ asset('assets/css/bootstrap.css') }}" />
    <link rel="stylesheet" id="css-app" href="{{ asset('assets/css/app.css') }}" />
    <link rel="stylesheet" id="css-app-custom" href="{{ asset('assets/css/app-custom.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2-bootstrap.css') }}" />
    <!-- End Stylesheets -->
</head>

<body class="app-ui layout-has-drawer layout-has-fixed-header">
    <div class="app-layout-canvas">
        <div class="app-layout-container">

            <!-- Drawer -->
            @include('nav')
            <!-- End drawer -->

            <!-- Header -->
            <header class="app-layout-header">
                <nav class="navbar navbar-default">
                    <div class="container-fluid">
                        <div class="navbar-header">
                            <button class="pull-left hidden-lg hidden-md navbar-toggle" type="button"
                                data-toggle="layout" data-action="sidebar_toggle">
                                <span class="sr-only">Toggle drawer</span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
                            <span class="navbar-page-title">Doctor Profile</span>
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
                            <!-- Select2 (Default forms) -->
                            <div class="card">
                                <div class="card-header">
                                    <h4>#Update Doctor Profile</h4>
                                    <ul class="card-actions">
                                        <li>
                                            <a href="{{ route('doctors') }}"><i
                                                    class="fa fa-list"></i>&nbsp;&nbsp;Doctor's List</a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-block">
                                    <form class="form-horizontal" action="{{ route('update_doctors', $doctors->id) }}"
                                        method="post" enctype="multipart/form-data">
                                        @csrf

                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-3 col-xs-6">
                                                    <label for="firstname">Doctor Name:</label>
                                                    <input class="form-control" required type="text"
                                                        value="{{ $doctors->doctor_name }}" id="firstname"
                                                        name="doctor_name" placeholder="First Name" />

                                                </div>
                                                <div class="col-md-3 col-xs-6">
                                                    <label for="example-phone-input">Phone number:</label>
                                                    <input class="form-control" required type="phone"
                                                        value="{{ $doctors->phone }}" id="example-phone-input"
                                                        name="phone" placeholder="+8801700000000" />

                                                </div>
                                                <div class="col-md-3 col-xs-6">
                                                    <label for="example-input-normal">Gender:</label>
                                                    <select class="form-control" name="gender" required>
                                                        <option value="">Select One..</option>
                                                        <option value="Male"
                                                            {{ $doctors->gender == 'Male' ? 'Selected' : '' }}>Male
                                                        </option>
                                                        <option value="Female"
                                                            {{ $doctors->gender == 'Female' ? 'Selected' : '' }}>
                                                            Female</option>
                                                        <option value="Other"
                                                            {{ $doctors->gender == 'Other' ? 'Selected' : '' }}>Other
                                                        </option>
                                                    </select>

                                                </div>
                                                <div class="col-md-3 col-xs-6">
                                                    <label for="example-phone-input">NID/Pass Number:</label>
                                                    <input class="form-control" value="{{ $doctors->nid }}"
                                                        type="phone" id="nid" name="nid"
                                                        placeholder="+8801700000000" />

                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4 col-xs-6">
                                                    <label for="example-input-normal">Department:</label>
                                                    <select class="form-control" name="department_id" required>
                                                        <option value="">Select One..</option>
                                                        @foreach ($departments as $departments)
                                                            <option value="{{ $departments->id }}"
                                                                {{ $departments->id == $doctors->department_id ? 'selected' : '' }}>
                                                                {{ $departments->department_name }}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                <div class="col-md-4 col-xs-6">
                                                    <label for="designation">Designation:</label>
                                                    <input class="form-control" required
                                                        value="{{ $doctors->designation }}" type="text"
                                                        id="designation" name="designation"
                                                        placeholder="Designation" />

                                                </div>
                                                <div class="col-md-4 col-xs-6">
                                                    <label for="specialist">Specialist:</label>
                                                    <input class="form-control" required
                                                        value="{{ $doctors->specialist }}" type="text"
                                                        id="specialist" name="specialist" placeholder="Specialist" />

                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4 col-xs-6">
                                                    <label for="email">Email:</label>
                                                    <input class="form-control" type="text"
                                                        value="{{ $doctors->email }}" id="email" name="email"
                                                        placeholder="example@gmail.com" />

                                                </div>
                                                <div class="col-md-4 col-xs-6">
                                                    <label for="example-password-input">Password:</label>
                                                    <input class="form-control" type="password"
                                                        value="{{ $doctors->password }}" id="password"
                                                        name="password" placeholder="Password.." />

                                                </div>
                                                <div class="col-md-4 col-xs-6">
                                                    <label for="example-input-normal">Birth Of Date:</label>
                                                    <input class="form-control" type="date"
                                                        value="{{ $doctors->date_of_birth }}" id="date_of_birth"
                                                        name="date_of_birth" data-date-format="dd/mm/yy"
                                                        placeholder="dd/mm/yy">

                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4 col-xs-6">
                                                    <label for="biography">Biography:</label>
                                                    <textarea name="bio" class="form-control" placeholder="write about doctor's biography......" rows="7">{{ $doctors->bio }}</textarea>

                                                </div>

                                                <div class="col-md-4 col-xs-6">
                                                    <label for="address">Address:</label>
                                                    <textarea name="address" class="form-control" placeholder="write your address" rows="7">{{ $doctors->address }}</textarea>

                                                </div>
                                                <div class="col-md-4 col-xs-6">
                                                    <label for="education">Education/Degree:</label>
                                                    <textarea name="education" class="form-control" placeholder="write your educational background" rows="7">{{ $doctors->education }}</textarea>

                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4 col-xs-6">
                                                    <label for="picture">Picture:</label>
                                                    <input type="file" id="example-file-input" name="picture"
                                                        value="{{ $doctors->picture }}">

                                                </div>
                                                <div class="col-md-4 col-xs-6">
                                                    <label for="picture">Signature:</label>
                                                    <input type="file" id="example-file-input" name="signature"
                                                        {{ $doctors->signature }}>

                                                </div>

                                                <div class="col-md-4 col-xs-6">
                                                    <label for="signature">Template Type:</label>
                                                    <select name="template_type" class="form-control" id="">
                                                        <option value="0">Default</option>
                                                        <option value="1">Special</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 col-xs-6">
                                                    <label for="visit_fee">Visit Fee(Appointment Fee)</label>
                                                    <input class="form-control" type="text" id="visit_fee"
                                                        required name="visit_fee"
                                                        placeholder="Visit Fee(Appointment Fee)" value="{{ $doctors->visit_fee }}" />

                                                </div>

                                                <div class="col-md-4 col-xs-6">
                                                    <label for="followup">Followup</label>
                                                    <input class="form-control" type="text" id="followup"
                                                        required name="followup" placeholder="Followup" value="{{ $doctors->followup }}" />

                                                </div>


                                                <div class="col-md-4 col-xs-6">
                                                    <label for="report">Report:</label>
                                                    <input class="form-control" type="text" id="report"
                                                        required name="report" placeholder="Report" value="{{ $doctors->report }}" />

                                                </div>



                                                <div class="col-md-4 col-xs-6">
                                                    <label for="picture">Status:</label>
                                                    <div class="form-check">
                                                        <label class="radio-inline"><input type="radio"
                                                                name="status" value="Active"
                                                                {{ $doctors->status == 'Active' ? 'checked' : '' }}>Active</label>
                                                        <label class="radio-inline"><input type="radio"
                                                                name="status" value="Inactive"
                                                                {{ $doctors->status == 'Inactive' ? 'checked' : '' }}>Inactive</label>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group m-b-0">
                                            {{-- <div class="col-md-4 col-xs-6">
                        <img class="img-avatar" src="{{ asset('/image/' . $doctors->picture)}}" alt="" />
                      </div>
                      <div class="col-md-4 col-xs-6">
                        <img class="img-avatar" src="{{ asset('/image/' . $doctors->signature)}}" alt="" />
                      </div> --}}
                                            <div class="col-sm-8">
                                                <button class="btn btn-app blue navbar-right"
                                                    type="submit">Update</button>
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
    <script src="{{ asset('assets/js/core/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/jquery.slimscroll.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/jquery.scrollLock.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/jquery.placeholder.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="{{ asset('assets/js/app-custom.js') }}"></script>

    <script src="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/bootstrap-colorpicker/bootstrap-colorpicker.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/select2/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/masked-inputs/jquery.maskedinput.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/dropzonejs/dropzone.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/jquery-tags-input/jquery.tagsinput.min.js') }}"></script>

    <!-- Page JS Code -->
    <script>
        $(function() {
            // Init page helpers (BS Datepicker + BS Colorpicker + Select2 + Masked Input + Tags Inputs plugins)
            App.initHelpers(['datepicker', 'colorpicker', 'select2', 'masked-inputs', 'tags-inputs']);
        });
    </script>

</body>

</html>
