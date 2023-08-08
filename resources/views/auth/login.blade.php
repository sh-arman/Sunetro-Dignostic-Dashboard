<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Login</title>

    <meta name="description" content="Stolas - Your Business Assistant"/>
    <meta name="robots" content="noindex, nofollow"/>

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="assets/img/favicons/apple-touch-icon.png"/>
    <link rel="icon" href="assets/img/favicons/favicon.ico"/>

    <!-- Google fonts -->
    <link rel="stylesheet"
          href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400"/>

    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" id="css-font-awesome" href="assets/css/font-awesome.css"/>
    <link rel="stylesheet" id="css-ionicons" href="assets/css/ionicons.css"/>
    <link rel="stylesheet" id="css-bootstrap" href="assets/css/bootstrap.css"/>
    <link rel="stylesheet" id="css-app" href="assets/css/app.css"/>
    <link rel="stylesheet" id="css-app-custom" href="assets/css/app-custom.css"/>
    <!-- End Stylesheets -->
</head>

<body class="app-ui">
<div class="app-layout-canvas">
    <div class="app-layout-container">

        <main class="app-layout-content">



            <!-- Page content -->
            <div class="page-content">
                <div class="container">
                    <div class="row">
                        <!-- Login card -->
                        <div class="col-sm-6 col-sm-offset-3">
                            <div class="card">
                                    <img class="img-responsive" src="assets/img/logo/logo2.jpeg" title="AppUI" alt="AppUI"/ style="width: 8rem; margin: 0 auto;">

                                <h4 class="card-header text-center">Login</h4>
                                <div class="card-block">
                                    <form method="POST" action="{{ route('login') }}">
                                        @csrf
                                        <div class="form-group">
                                            <label class="sr-only" for="frontend_login_email">Email</label>
                                            <input type="email" class="form-control" id="email" name="email"
                                                   placeholder="Email"/>
                                        </div>

                                        @error('email')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                        @enderror
                                        <div class="form-group">
                                            <label class="sr-only" for="frontend_login_password">Password</label>
                                            <input type="password" class="form-control" id="password" name="password"
                                                   placeholder="Password"/>

                                        </div>
                                        @error('password')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                             </span>
                                        @enderror
                                        <br>
                                        <button type="submit" class="btn btn-app btn-block">Login</button>
                                    </form>
                                </div>
                                <!-- .card-block -->
                            </div>
                            <!-- .card -->
                        </div>

                    </div>
                    <!-- .row -->
                </div>
                <!-- .container -->
            </div>

        </main>

        <footer class="app-layout-footer">
            <div class="container p-y-md">
                <div class="pull-right hidden-sm hidden-xs">
                    <a href="https://nodetechit.com" target="_blank" rel="nofollow">NodeTech Solutions</a>
                </div>
                <div class="pull-left text-center text-md-left">
                    Sunetro Dignostic Centre &copy; <span class="js-year-copy"></span>
                </div>
            </div>
        </footer>

    </div>
    <!-- .app-layout-container -->
</div>
<!-- .app-layout-canvas -->

<!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
<script src="assets/js/core/jquery.min.js"></script>
<script src="assets/js/core/bootstrap.min.js"></script>
<script src="assets/js/core/jquery.slimscroll.min.js"></script>
<script src="assets/js/core/jquery.scrollLock.min.js"></script>
<script src="assets/js/core/jquery.placeholder.min.js"></script>
<script src="assets/js/app.js"></script>
<script src="assets/js/app-custom.js"></script>

</body>

</html>


