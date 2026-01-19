<div class="container-fluid">
    <div class="row">
        <!-- Left Sidebar start-->
        <div class="side-menu-fixed">

            @if (auth('admin')->check())
                @include('layouts.main-sidebar.admin-sidebar')
            @elseif (auth('doctor')->check())
                @include('layouts.main-sidebar.doctor-sidebar')
            @elseif (auth('radiologist')->check())
                @include('layouts.main-sidebar.radiologist-sidebar')
            @endif

        </div>

        <!-- Left Sidebar End-->

        <!--=================================
