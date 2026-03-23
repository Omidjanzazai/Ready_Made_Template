<div class="aside-menu flex-column-fluid">
    <!--begin::Aside Menu-->
    <div class="hover-scroll-overlay-y my-2 py-2" id="kt_aside_menu_wrapper" data-kt-scroll="true"
        data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto"
        data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer" data-kt-scroll-wrappers="#kt_aside_menu"
        data-kt-scroll-offset="0">
        <!--begin::Menu-->
        <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500"
            id="#kt_aside_menu" data-kt-menu="true">
            <!--begin:Menu item-->
            <div data-kt-menu-trigger="click" class="menu-item here menu-accordion {{ Request::is('home*') ? 'show' : '' }}">
                <!--begin:Menu link-->
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="bi bi-grid fs-3"></i>
                    </span>
                    <span class="menu-title">Dashboards</span>
                    <span class="menu-arrow"></span>
                </span>
                <!--end:Menu link-->
                <!--begin:Menu sub-->
                <div class="menu-sub menu-sub-accordion">
                    <!--begin:Menu item-->
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ Route::is('home') ? 'active' : '' }}" href="{{route('home')}}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Dashboard</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                    <!--end:Menu item-->
                </div>
                <!--end:Menu sub-->
            </div>
            <!--end:Menu item-->
            
            <!--begin:Menu item-->
            {{-- <div class="menu-item pt-5">
                <!--begin:Menu content-->
                <div class="menu-content">
                    <span class="menu-heading fw-bold text-uppercase fs-7">Pages</span>
                </div>
                <!--end:Menu content-->
            </div> --}}
            <!--end:Menu item-->

            <!--begin:Menu item-->
            @canany(['View Users', 'Create User', 'Edit User', 'Delete User', 'View Roles', 'Create Role', 'Edit Role', 'Delete Role'])
            <div data-kt-menu-trigger="click" class="menu-item here menu-accordion {{ Request::is('user-management*') ? 'show' : '' }}">
                <!--begin:Menu link-->
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="bi bi-grid fs-3"></i>
                    </span>
                    <span class="menu-title">Users Management</span>
                    <span class="menu-arrow"></span>
                </span>
                <!--end:Menu link-->
                <!--begin:Menu sub-->
                <div class="menu-sub menu-sub-accordion">
                    <!--begin:Menu item-->
                    @canany(['View Users', 'Create User', 'Edit User', 'Delete User'])
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{Route::is('user-management.index') ? 'active' : ''}}" href="{{route('user-management.index')}}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Users Management</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                    @endcanany
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @canany(['View Roles', 'Create Role', 'Edit Role', 'Delete Role'])
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{Route::is('role-management.index') ? 'active' : ''}}" href="{{route('role-management.index')}}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Roles Management</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                    @endcanany
                    <!--end:Menu item-->
                </div>
                <!--end:Menu sub-->
            </div>
            @endcanany
            <!--end:Menu item-->
        </div>
        <!--end::Menu-->
    </div>
</div>
