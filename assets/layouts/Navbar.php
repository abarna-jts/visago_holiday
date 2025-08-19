<!-- Loader End -->
<!-- TAGLINE START-->

<style>
    .sub-menu-item {
        /* font-weight: bold !important; */
        /* font-size: 1.03rem !important; */
        font-family: 'DM Sans' !important;
        /* color: #0747a9 !important;  */
    }
</style>
<!-- <div class="tagline bg-slate-900">
    <div class="container relative">
        <div class="grid grid-cols-1">
            <div class="flex items-center justify-between">
                <ul class="list-none">
                    <li class="inline-flex items-center">
                        <i data-feather="clock" class="text-red-500 size-4"></i>
                        <span class="ms-2 text-slate-300">Mon-Sat: 9am to 6pm</span>
                    </li>
                    <li class="inline-flex items-center ms-2">
                        <i data-feather="map-pin" class="text-red-500 size-4"></i>
                        <span class="ms-2 text-slate-300">No 26/59 - Nanganallur, Chennai</span>
                    </li>
                </ul>

                <ul class="list-none">
                    <li class="inline-flex items-center">
                        <i data-feather="mail" class="text-red-500 size-4"></i>
                        <a href="mailto:visagoholidays@gmail.com" class="ms-2 text-slate-300 hover:text-slate-200">visagoholidays@gmail.com</a>
                    </li>
                    <li class="inline-flex items-center ms-2">
                        <ul class="list-none">
                            <li class="inline-flex mb-0"><a href="#!" class="text-slate-300 hover:text-red-500"><i data-feather="facebook" class="size-4 align-middle" title="facebook"></i></a></li>
                            <li class="inline-flex ms-2 mb-0"><a href="#!" class="text-slate-300 hover:text-red-500"><i data-feather="instagram" class="size-4 align-middle" title="instagram"></i></a></li>
                            <li class="inline-flex ms-2 mb-0"><a href="#!" class="text-slate-300 hover:text-red-500"><i data-feather="twitter" class="size-4 align-middle" title="twitter"></i></a></li>
                            <li class="inline-flex ms-2 mb-0"><a href="tel:+152534-468-854" class="text-slate-300 hover:text-red-500"><i data-feather="phone" class="size-4 align-middle" title="phone"></i></a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div> -->
<!--end tagline-->
<!-- TAGLINE END-->
<!-- Start Navbar -->
<nav id="topnav" class="defaultscroll is-sticky tagline-height">
    <div class="container relative">
        <!-- Logo container-->
        <a class="logo" href="index.php">
            <span class="inline-block dark:hidden">
                <!-- <img src="assets/images/logo-dark.png" class="h-7 l-dark" alt="">
                        <img src="assets/images/logo-light.png" class="h-7 l-light" alt=""> -->
                <img src="assets/images/logo_pg.png" class="h-20 l-dark" alt="" style="background: #fff239;">
                <img src="assets/images/logo_pg.png" class="h-20 l-light bg-logo" alt="">
            </span>
            <img src="assets/images/logo_pg.png" class="hidden dark:inline-block" alt="">
        </a>
        <!-- End Logo container-->

        <!-- Start Mobile Toggle -->
        <div class="menu-extras">
            <div class="menu-item">
                <a class="navbar-toggle" id="isToggle" onclick="toggleMenu()">
                    <div class="lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </a>
            </div>
        </div>
        <div id="navigation">
            <!-- Navigation Menu-->
            <ul class="navigation-menu nav-right !justify-end nav-light">
                <li class=""><a href="index.php" class="sub-menu-item">Home</a></li>
                <li><a href="aboutUs.php" class="sub-menu-item">About Us</a></li>
                <!-- <li><a href="" class="sub-menu-item">Domestric Tours</a></li> -->
                <li class="has-submenu parent-parent-menu-item">
                    <a href="javascript:void(0)">Domestric Tours</a><span class="menu-arrow"></span>
                    <ul class="submenu">
                        <!-- <li><a href="aboutus.html" class="sub-menu-item">About Us</a></li> -->

                        <li class="has-submenu parent-menu-item"><a href="javascript:void(0)"> Pilgrimage Tours</a><span class="submenu-arrow"></span>
                            <ul class="submenu">
                                <li><a href="shirdi_template.php" class="sub-menu-item ">Chennai to Shirdi Package</a></li>
                                <!-- <li><a href="user-billing.html" class="sub-menu-item">Billing</a></li>
                                        <li><a href="user-payment.html" class="sub-menu-item">Payment</a></li>
                                        <li><a href="user-invoice.html" class="sub-menu-item">Invoice</a></li>
                                        <li><a href="user-social.html" class="sub-menu-item">Social</a></li>
                                        <li><a href="user-notification.html" class="sub-menu-item">Notification</a></li>
                                        <li><a href="user-setting.html" class="sub-menu-item">Setting</a></li> -->
                            </ul>
                        </li>
                    </ul>
                </li>
                <li><a href="contact.php" class="sub-menu-item">Contact Us</a></li>
                <li><a href="payment.php" class="sub-menu-item">Payment Option</a></li>

            </ul><!--end navigation menu-->
        </div>
        <!--end navigation-->
    </div><!--end container-->
</nav>
<!--end header-->
<!-- End Navbar -->