{{-- <div class="scrollbar side-menu-bg" style="overflow: scroll"> --}}
<div class="scrollbar side-menu-bg" style="">
    <ul class="nav navbar-nav side-menu" id="sidebarnav">
        <!-- menu item Dashboard-->

        <li>
            <a href="{{ url('/dashboard') }}">
                <div class="pull-left"><i class="ti-home"></i><span class="right-nav-text">Dashboard</span>
                </div>
                <div class="clearfix"></div>
            </a>
        </li>
        <!-- menu title -->
        <li class="mt-10 mb-10 text-muted pl-4 font-medium menu-title">Brain Bleeding Detection</li>

        <!-- Accounts Management-->

            <li>
                <a href="{{ route('admins.index')}}"><i class="fas fa-user-tie"></i><span
                        class="right-nav-text">Admins</span></a>
            </li>

            <li>
                <a href="{{ route('doctors.index')}}"><i class="fas fa-user-tie"></i><span
                        class="right-nav-text">Doctors</span></a>
            </li>

            <li>
                <a href="{{ route('radiologists.index')}}"><i class="fas fa-user-tie"></i><span
                        class="right-nav-text">Radiologists</span></a>
            </li>

            <li>
                <a href="{{ route('patients.index')}}"><i class="fas fa-user-tie"></i><span
                        class="right-nav-text">Patients</span></a>
            </li>


            <!-- الملف الشخصي-->
        <!-- الملف الشخصي-->
        <li>
            <a href="{{ route('admin.profile',session('user')->id )}}"><i class="fas fa-book-open"></i><span
                    class="right-nav-text">Profile</span></a>
        </li>





    </ul>
</div>
