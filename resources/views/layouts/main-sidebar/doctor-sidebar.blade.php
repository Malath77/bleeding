{{-- <div class="scrollbar side-menu-bg" style="overflow: scroll"> --}}
<div class="scrollbar side-menu-bg" style="">
    <ul class="nav navbar-nav side-menu" id="sidebarnav">
        <!-- menu item Dashboard-->

        <li>
            <a href="{{route('doctors.dashboard')}}">
                <div class="pull-left"><i class="ti-home"></i><span class="right-nav-text">Dashboard</span>
                </div>
                <div class="clearfix"></div>
            </a>
        </li>
        <!-- menu title -->
        <li class="mt-10 mb-10 text-muted pl-4 font-medium menu-title">Brain Bleeding Detection</li>

        <!-- Accounts Management-->

        <li>
            <a href="{{route('patient.list')}}"><i class="fas fa-users"></i><span
                    class="right-nav-text">Patients</span></a>
        </li>

            <li>
                <a href="{{route('doctor.waiting_images',session('user')->id)}}"><i class="fas fa-list"></i><span
                        class="right-nav-text">Waiting Requests</span></a>
            </li>

            <li>
                <a href="{{route('doctor.replied_images',session('user')->id)}}"><i class="fas fa-list"></i><span
                        class="right-nav-text">Replied Requests</span></a>
            </li>

            <li>
                <a href="{{route('doctor.seen_images',session('user')->id)}}"><i class="fas fa-history"></i><span
                        class="right-nav-text">History</span></a>
            </li>

            <!-- الملف الشخصي-->
        <!-- الملف الشخصي-->
        <li>
            <a href="{{ route('doctor.profile',session('user')->id )}}"><i class="fas fa-book-open"></i><span
                    class="right-nav-text">Profile</span></a>
        </li>





    </ul>
</div>
