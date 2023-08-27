<aside class="app-layout-drawer">

    <!-- Drawer scroll area -->
    <div class="app-layout-drawer-scroll">
        <!-- Drawer logo -->
        <div id="logo" class="drawer-header">
            <a href="{{ route('home') }}">
                {{-- <img class="img-responsive" src="{{ asset("assets/img/logo/logo1.jpeg") }}" title="Sunetro Dignostic Centre" alt="NodeTech Solutions"/></a> --}}
                <h4 class="text-center">Sunetro Dignostic Centre</h4>
            </a>
        </div>

        <!-- Drawer navigation -->
        <nav class="drawer-main">
            <ul class="nav nav-drawer">

                {{-- <li class="nav-item nav-drawer-header">Apps</li> --}}
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="fa fa-tachometer"></i>Dashboard</a>
                    <ul class="nav nav-subnav">
                        {{-- <li>
                            <a href="{{ route('home') }}">Quick access</a>
                        </li> --}}
                        <li>
                            <a href="{{ route('dashboard') }}">Dashboard 2</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item nav-drawer-header">Reception Section</li>
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="fa fa-calendar"></i>Appointment</a>
                    <ul class="nav nav-subnav">
                        <li>
                            <a href="{{ route('Appointment.index') }}">New Appointment</a>
                        </li>
                        <li>
                            <a href="{{ route('appointment_list') }}">View List</a>
                        </li>
                        <li>
                            <a href="{{ route('appointment_list', 'EMG') }}">On Emergency</a>
                        </li>

                    </ul>
                </li>
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="fa fa-wheelchair"></i>Patient</a>
                    <ul class="nav nav-subnav">
                        <li>
                            <a href="{{ route('create_patient') }}">Patient Registration</a>
                        </li>
                        <li>
                            <a href="{{ route('patient') }}">Patient List</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="fa fa-user-md"></i>Doctor</a>
                    <ul class="nav nav-subnav">
                        <li>
                            <a href="{{ route('doctors') }}">Doctor's</a>
                        </li>
                        <li>
                            <a href="{{ route('AssignDoctorSchedule.create') }}">Assign Doctor Schedule</a>
                        </li>

                        <li>
                            <a href="{{ route('AssignDoctorSchedule.index') }}">All schedules</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="fa fa-hospital-o"></i>Departments</a>
                    <ul class="nav nav-subnav">
                        <li>
                            <a href="{{ route('department') }}">Department</a>
                        </li>
                        <li>
                            <a href="{{ route('room') }}">Room Setup</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="fa fa-certificate"></i>Certificate</a>
                    <ul class="nav nav-subnav">
                        <li>
                            <a href="{{ route('create_born') }}">Create Certificate</a>
                        </li>
                        <li>
                            <a href="{{ route('born') }}">All Record's</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item nav-drawer-header">Account's Section</li>
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="fa fa-hospital-o"></i>Billing</a>
                    <ul class="nav nav-subnav">
                        <li>
                            <a href="{{ route('billing.create') }}">Create Bill</a>
                        </li>
                        <li>
                            <a href="{{ route('billing.index') }}">All Bill's</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="fa fa-money"></i>Payment</a>
                    <ul class="nav nav-subnav">
                        <li>
                            <a href="{{ route('collect_payment') }}">Collect Payment</a>
                        </li>
                        <li>
                            <a href="{{ route('pay_list') }}">All Payment's</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="fa fa-stack-overflow"></i>Service</a>
                    <ul class="nav nav-subnav">
                        <li>
                            <a href="{{ route('create_service') }}">Create Service</a>
                        </li>
                        <li>
                            <a href="{{ route('service') }}">All Service's</a>
                        </li>
                        <li>
                            <a href="{{ route('package.create') }}">Create Package</a>
                        </li>
                        <li>
                            <a href="{{ route('package.index') }}">All Package's</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item nav-drawer-header">Inventory Section</li>
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="ion-clipboard"></i>Inventory</a>
                    <ul class="nav nav-subnav">
                        <li>
                            <a href="{{ route('category') }}">Head Of Category</a>
                        </li>
                        <li>
                            <a href="{{ route('income') }}">Income/Expenses</a>
                        </li>
                    </ul>
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="ion-clipboard"></i>Store</a>
                    <ul class="nav nav-subnav">
                        <li>
                            <a href="{{ route('store_category') }}">Head Of Category</a>
                        </li>
                        <li>
                            <a href="{{ route('stock') }}">Stock</a>
                        </li>
                        <li>
                            <a href="{{ route('store_transaction') }}">Stock Transaction</a>
                        </li>
                    </ul>
                </li>
                </li>
                {{-- <li class="nav-item">
                    <a href="#"><i class="fa fa-sitemap"></i>Summary For Pharmacy</a>
                </li> --}}
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="ion-clipboard"></i>Reports</a>
                    <ul class="nav nav-subnav">
                        <li>
                            <a href="{{ route('appointment-report') }}">Appointment Reports</a>
                        </li>
                        <li>
                            <a href="{{ route('store_category') }}">Sales Reports</a>
                        </li>

                    </ul>
                </li>
                {{-- <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="ion-android-textsms"></i>SMS Services</a>
                    <ul class="nav nav-subnav">

                        <li>
                            <a href="{{ route('doctor_index') }}">SMS to Doctor</a>
                        </li>

                        <li>
                            <a href="{{ route('patient_index') }}">SMS to Patient</a>
                        </li>
                        <li>
                            <a href="{{ route('reminder') }}">Set Reminder</a>
                        </li>
                        <li>
                            <a href="{{ route('sms_history_index') }}">History List</a>
                        </li>
                        <li>
                            <a href="{{ route('custom_sms') }}">Custom List</a>
                        </li>

                    </ul>
                </li> --}}
                {{-- <li class="nav-item nav-drawer-header">System Setup</li>
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="fa fa-stack-overflow"></i>Menu</a>
                    <ul class="nav nav-subnav">
                        <li>
                            <a href="{{ route('create_menu') }}">Create Menu</a>
                        </li>
                        <li>
                            <a href="{{ route('menu') }}">Preview Menu's</a>
                        </li>
                    </ul>
                </li> --}}
                <li class="nav-item nav-item-has-subnav">
                    <a href="javascript:void(0)"><i class="fa fa-stack-overflow"></i>User Role</a>
                    <ul class="nav nav-subnav">
                        <li>
                            <a href="{{ route('create_users') }}">Create User</a>
                        </li>
                        <li>
                            <a href="{{ route('users') }}">Manage Users</a>
                        </li>
                        {{-- <li>
                            <a href="#">Role Management</a>
                        </li>
                        <li>
                            <a href="#">Users Role Setup</a>
                        </li>
                        <li>
                            <a href="#">Manage Role Setup</a>
                        </li> --}}
                    </ul>
                </li>
                <li class="nav-item nav-drawer-header">Settings Section</li>
                <li class="nav-item">
                    <a href="#"><i class="fa fa-key"></i>Subscription</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('settings') }}"><i class="ion-android-settings"></i>Settings</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"><i
                            class="ion-log-out"></i>Log Out</a>
                </li>
                <div class="drawer-footer">
                    <p class="copyright">NodeTech Solution &copy;</p>
                    <a href="https://www.nodetechit.com/" target="_blank" rel="nofollow">Visit us...</a>
                </div>
            </ul>
        </nav>
    </div>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
    <!-- End drawer scroll area -->
</aside>
