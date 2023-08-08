<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Atlas Software Park</title>

    <meta name="description" content="AppUI - Admin Dashboard Template & UI Framework"/>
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

					Send Your &ndash; Custome SMS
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
                <h2 class="section-title">SMS Send</h2>
                <div class="row">
                    <div class="col-md-12">
                        <!-- Floating Labels -->
                        <div class="card">
                            <div class="card-block">
                                <form class="form-horizontal m-t-sm" action="base_forms_elements_modern.html"
                                      method="post" onsubmit="return false;">
                                    <div class="form-group">
                                        <div class="col-sm-9">
                                            <div class="form-material">
                                                <input class="form-control" type="number" id="number"
                                                       name="material-text"
                                                       placeholder="Please enter your valid phone number"/>
                                                <label for="material-text">Phone Number</label>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="form-group">
                                        <div class="col-xs-12">
                                            <div class="form-material">
                                                <textarea class="form-control" id="message"
                                                          name="material-textarea-large" rows="8"
                                                          placeholder="write your text"></textarea>
                                                <label for="material-textarea-large">Text</label>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="form-group m-b-0">
                                        <div class="col-sm-9">
                                            <button class="btn btn-app navbar-right" type="button" onclick="sendsms()">
                                                Send
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- .card-block -->
                        </div>
                        <!-- .card -->
                        <!-- End Floating Labels -->
                    </div>
                </div>
            </div>

            <!-- End Page Content -->
        </main>

    </div>
    <!-- .app-layout-container -->
</div>
<!-- End Apps Modal -->

<div class="app-ui-mask-modal"></div>

<!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->


<script>
    function sendsms() {
        var number = $('#number').val();
        var message = $('#message').val();
        $.ajax({
            url: "{{ route("reminder_sms") }}",
            type: 'GET',
            data: {
                p_id: number,
                message: message
            },
            success: function (data) {
                // alert(data);  data:'_token = php echo csrf_token() ?>',
                alert("Message Send Successfully !!!!");
                window.location.reload(true);

            }, error: function () {
                alert('error');
            }
        });
    }
</script>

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

</body>

</html>
