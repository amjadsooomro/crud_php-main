
<?php


session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>



<!DOCTYPE html>
<html lang="en">
<!-- dir="rtl"-->

<!-- Mirrored from www.adminuiux.com/adminuiux/ecommerce-uiux/ecommerce-dashboard.php by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 05 Jan 2026 08:46:26 GMT -->
<head>
    <!-- Required meta tags  -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

    <meta name="application-name" content="smartUIUX">
    <meta name="apple-mobile-web-app-title" content="smartUIUX">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="white">
    <link rel="apple-touch-icon" href="assets/img/logo-512.png">

    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>eCommerce UIUX - Bootstrap 5 Admin Dashboard HTML template - Invetory and Customer Management - adminuiux.com</title>
    <meta name="description" content="Smart Home Gardening Reminder Vehicle IOT App HTML Templates | Bootstrap 5 | UI/UX | Mobile | Admin | Dashboard | Universal App | Build stunning smart IOT Automation apps with our premium templates.">
    <link rel="icon" type="image/png" href="assets/img/favicon.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&amp;family=Poppins:wght@300;400;500;600&amp;display=swap" rel="stylesheet">

    <style>
        :root {
            --adminuiux-content-font: "Open Sans", serif;
            --adminuiux-content-font-weight: 400;
            --adminuiux-title-font: "Poppins", serif;
            --adminuiux-title-font-weight: 600;
        }
    </style>
<script defer src="assets/js/app5724.js?52233c8b4d233d89cd7c"></script><link href="assets/css/app5724.css?52233c8b4d233d89cd7c" rel="stylesheet"></head>

    <body class="main-bg main-bg-opac main-bg-blur roundedui adminuiux-header-standard adminuiux-sidebar-standard adminuiux-mobile-footer-fill-theme adminuiux-header-transparent theme-pista bg-r-gradient adminuiux-sidebar-fill-none scrollup" data-theme="theme-pista" data-sidebarfill="adminuiux-sidebar-fill-none" data-bs-spy="scroll" data-bs-target="#list-example" data-bs-smooth-scroll="true" tabindex="0" data-sidebarlayout="adminuiux-sidebar-standard"
        data-headerlayout="adminuiux-header-standard" data-headerfill="adminuiux-header-transparent" data-bggradient="bg-r-gradient" style="">
        <!-- Pageloader -->
<div class="pageloader">
    <div class="container h-100">
        <div class="row justify-content-center align-items-center text-center h-100 pb-ios">
            <div class="col-12 mb-auto pt-4"></div>
            <div class="col-auto">
                <img src="assets/img/logo.svg" alt="" class="height-80 mb-3">
                <p class="h2 mb-0 text-theme-accent-1">AdminUIUX</p>
                <p class="display-3 text-theme-1 fw-bold mb-4">eCommUIUX</p>
                <div class="loader12 mb-2 mx-auto"></div>
            </div>
            <div class="col-12 mt-auto pb-4">
                <p class="small text-secondary">Please wait we are preparing awesome things...</p>
            </div>
        </div>
    </div>
</div>
            <!-- standard header -->
<header class="adminuiux-header">
    <!-- Fixed navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <!-- main sidebar toggle -->
            <button class="btn btn-link btn-square sidebar-toggler" type="button" onclick="initSidebar()">
                <i class="sidebar-svg" data-feather="menu"></i>
            </button>
            <!-- logo -->
            <a class="navbar-brand" href="ecommerce-dashboard.php">
                <img data-bs-img="light" src="assets/img/logo-light.svg" alt="">
                <img data-bs-img="dark" src="assets/img/logo.svg" alt="">
                <div class="">
                    <span class="h4">eComm<span class="fw-bold">UI</span><span>UX</span></span>
                    <p class="company-tagline">Admin HTML template</p>
                </div>
            </a>

            <!-- right icons button -->
            <div class="ms-auto">
                <!-- fullscreen toggle -->
                <button class="btn btn-link btn-square btn-icon btn-link-header" type="button" data-bs-toggle="modal" data-bs-target="#searchmodalfull">
                    <i data-feather="search"></i>
                </button>
                <!-- dark mode -->
                <button class="btn btn-link btn-square btnsunmoon btn-link-header" id="btn-layout-modes-dark-page">
                    <i class="sun mx-auto" data-feather="sun"></i>
                    <i class="moon mx-auto" data-feather="moon"></i>
                </button>
                <!-- application list dropdown -->
                <div class="dropdown d-none d-sm-inline-block">
                    <button class="btn btn-link btn-square btn-icon btn-link-header dropdown-toggle no-caret" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i data-feather="grid"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end width-300 pt-0 px-0 overflow-hidden">
                        <div class="py-3 mb-2 dropdown-dontclose text-center">
                            <h5 class="mb-0">Applications</h5>
                            <p class="text-secondary small">Make your app innovative</p>
                        </div>
                        <div class="px-2">
                            <div class="row g-2 text-center mb-2">
                                <div class="col-4">
                                    <a class="dropdown-item square-item position-relative" href="#">
                                        <div class="avatar avatar-40 rounded mb-2">
                                            <i class="bi bi-bank fs-4 mx-0"></i>
                                        </div>
                                        <p class="mb-0">Finance</p>
                                        <p class="fs-12 opacity-50 mb-2">Accounting</p>
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a class="dropdown-item square-item position-relative" href="#">
                                        <div class="avatar avatar-40 rounded mb-2">
                                            <i class="bi bi-globe fs-4 mx-0"></i>
                                        </div>
                                        <p class="mb-0">Network</p>
                                        <p class="fs-12 opacity-50 mb-2">Stabilize</p>
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a class="dropdown-item square-item position-relative" href="#">
                                        <div class="avatar avatar-40 rounded mb-2">
                                            <i class="bi bi-box fs-4 mx-0"></i>
                                        </div>
                                        <p class="mb-0">Inventory</p>
                                        <p class="fs-12 opacity-50 mb-2">Assuring</p>
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a class="dropdown-item square-item position-relative" href="#">
                                        <div class="avatar avatar-40 rounded mb-2">
                                            <i class="bi bi-folder fs-4 mx-0"></i>
                                        </div>
                                        <p class="mb-0">Project</p>
                                        <p class="fs-12 opacity-50 mb-2">Management</p>
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a class="dropdown-item square-item position-relative" href="#">
                                        <div class="avatar avatar-40 rounded mb-2">
                                            <i class="bi bi-people fs-4 mx-0"></i>
                                        </div>
                                        <p class="mb-0">Social</p>
                                        <p class="fs-12 opacity-50 mb-2">Tracking</p>
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a class="dropdown-item square-item position-relative" href="#">
                                        <div class="avatar avatar-40 rounded mb-2">
                                            <i class="bi bi-journal-bookmark fs-4 mx-0"></i>
                                        </div>
                                        <p class="mb-0">eComm</p>
                                        <p class="fs-12 opacity-50 mb-2">Make-easy</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <a class="btn btn-link text-center" href="#">View all <i class="bi bi-arrow-right fs-14"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- language dropdown -->
                <div class="dropdown d-none d-sm-inline-block">
                    <button class="btn btn-link btn-square btn-icon btn-link-header dropdown-toggle no-caret" type="button" data-bs-toggle="dropdown" aria-expanded="false"> <i class="bi bi-translate"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item active" data-value="EN">EN - English</a></li>
                        <li><a class="dropdown-item" data-value="FR">FR - French</a></li>
                        <li><a class="dropdown-item" data-value="CH">CH - Chinese</a></li>
                        <li><a class="dropdown-item" data-value="HI">HI - Hindi</a></li>
                    </ul>
                </div>
                <!-- notification dropdown -->
                <button class="btn btn-link btn-square btn-icon btn-link-header position-relative" data-bs-toggle="offcanvas" data-bs-target="#view-notification">
                    <i data-feather="bell"></i>
                    <span class="position-absolute top-0 end-0 badge rounded-pill bg-danger p-1">
                        <small>9+</small>
                        <span class="visually-hidden">unread messages</span>
                    </span>
                </button>
                <!-- profile dropdown -->
                <div class="dropdown d-inline-block">
                    <a class="dropdown-toggle btn btn-link btn-link-header style-none" id="userprofiledd" data-bs-toggle="dropdown" aria-expanded="false" role="button">
                        <div class="row gx-0 d-inline-flex">
                            <div class="col-auto align-self-center">
                                <figure class="avatar avatar-28 rounded-circle coverimg vm">
                                    <img src="assets/img/modern-ai-image/user-1.jpg" alt="" id="userphotoonboarding2">
                                </figure>
                            </div>
                            <div class="col align-self-center d-none d-xl-block px-2 lh-14 text-start">
                                <span class="mb-0 small">Adminuiuxer <br><small class="opacity-75">Store Owner</small></span>
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end width-300 pt-0 px-0 sm-mi-45px" aria-labelledby="userprofiledd">
                        <div class="rounded p-3 dropdown-dontclose">
                            <div class="row gx-3 align-items-center">
                                <div class="col-auto">
                                    <figure class="avatar avatar-60 rounded coverimg vm">
                                        <img src="assets/img/modern-ai-image/user-1.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="col">
                                    <h5 class="mb-1"><i class="bi bi-wallet2 me-2"></i> $1100.00</h5>
                                    <p class="small opacity-50">Available Balance</p>
                                </div>
                            </div>
                        </div>
                        <div class="px-2">
                            <div><a class="dropdown-item" href="ecommerce-profile.php"><i data-feather="user" class="avatar avatar-18 me-1"></i> My
                                    Profile</a>
                            </div>
                            <div>
                                <a class="dropdown-item" href="ecommerce-dashboard.php">
                                    <div class="row g-0">
                                        <div class="col align-self-center"><i data-feather="layout" class="avatar avatar-18 me-1"></i>
                                            My Dashboard
                                        </div>
                                        <div class="col-auto avatar-group">
                                            <figure class="avatar avatar-20 coverimg rounded-circle">
                                                <img src="assets/img/modern-ai-image/user-1.jpg" alt="">
                                            </figure>
                                            <figure class="avatar avatar-20 coverimg rounded-circle">
                                                <img src="assets/img/modern-ai-image/user-2.jpg" alt="">
                                            </figure>
                                            <figure class="avatar avatar-20 coverimg rounded-circle">
                                                <img src="assets/img/modern-ai-image/user-4.jpg" alt="">
                                            </figure>
                                            <div class="avatar avatar-20 bg-theme-1 rounded-circle text-center vm">
                                                <small class="fs-10 vm">9+</small>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div>
                                <a class="dropdown-item" href="ecommerce-finance-billing.php">
                                    <i data-feather="dollar-sign" class="avatar avatar-18 me-1"></i> Earning
                                </a>
                            </div>
                            <div>
                                <a class="dropdown-item" href="ecommerce-mysubscription.php">
                                    <div class="row">
                                        <div class="col"><i data-feather="gift" class="avatar avatar-18 me-1"></i> Subscription</div>
                                        <div class="col-auto">
                                            <p class="small text-success">Upgrade</p>
                                        </div>
                                        <div class="col-auto"><span class="arrow bi bi-chevron-right"></span></div>
                                    </div>
                                </a>
                            </div>
                            <div class="dropdown open-left dropdown-dontclose">
                                <a class="dropdown-item" data-bs-toggle="dropdown" aria-expanded="false" role="button">
                                    <div class="row">
                                        <div class="col"><i class="bi bi-translate avatar avatar-18 me-1"></i> Language</div>
                                        <div class="col-auto"><small class="vm">EN - English</small> <i class="bi bi-translate"></i></div>
                                        <div class="col-auto"><span class="arrow bi bi-chevron-right"></span></div>
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <div><a class="dropdown-item active" data-value="EN">EN - English</a></div>
                                    <div><a class="dropdown-item" data-value="FR">FR - French</a></div>
                                    <div><a class="dropdown-item" data-value="CH">CH - Chinese</a></div>
                                    <div><a class="dropdown-item" data-value="HI">HI - Hindi</a></div>
                                </div>
                            </div>
                            <div>
                                <a class="dropdown-item" href="ecommerce-settings.php">
                                    <i data-feather="settings" class="avatar avatar-18 me-1"></i> Account Setting
                                </a>
                            </div>
                            <div>
                                <a class="dropdown-item theme-red" href="logout.php">
                                    <i data-feather="power" class="avatar avatar-18 me-1"></i> Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

</header>

<!-- full-screen search modal -->
<div class="modal fade" tabindex="-1" id="searchmodalfull" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-none border-0">
            <div class="modal-body z-index-1">
                <div class="input-group input-group-md w-100 rounded search-wrap mb-3 mb-lg-4">
                    <span class="input-group-text border-0 bg-none">
                        <i data-feather="search"></i>
                    </span>
                    <input class="form-control form-control-lg pe-0 border-0 bg-none" type="search" placeholder="Type something here..." id="searchglobal">
                    <div class="dropdown input-group-text border-0 px-2">
                        <button class="dropdown-toggle btn btn-link btn-square no-caret" type="button" id="searchfilter" data-bs-toggle="dropdown" aria-expanded="false">
                            <i data-feather="sliders"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end dropdown-dontclose width-300" aria-labelledby="searchfilter">
                            <ul class="nav adminuiux-nav" id="searchtab" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active" id="searchall-tab" data-bs-toggle="tab" data-bs-target="#searchall" type="button" role="tab" aria-controls="searchall" aria-selected="true">All</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link" id="searchorders-tab" data-bs-toggle="tab" data-bs-target="#searchorders" type="button" role="tab" aria-controls="searchorders" aria-selected="false" tabindex="-1">Orders</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link" id="searchcontacts-tab" data-bs-toggle="tab" data-bs-target="#searchcontacts" type="button" role="tab" aria-controls="searchcontacts" aria-selected="false" tabindex="-1">Contacts</button></li>
                            </ul>
                            <div class="tab-content py-3" id="searchtabContent">
                                <div class="tab-pane fade active show" id="searchall" role="tabpanel" aria-labelledby="searchall-tab">
                                    <ul class="list-group adminuiux-list-group list-group-flush bg-none show">
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col">Search apps</div>
                                                <div class="col-auto">
                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch1"> <label class="form-check-label" for="isearchswitch1"></label></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col">Include Pages</div>
                                                <div class="col-auto">
                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch2" checked=""> <label class="form-check-label" for="isearchswitch2"></label></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col">Internet resource</div>
                                                <div class="col-auto">
                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch3" checked=""> <label class="form-check-label" for="isearchswitch3"></label></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col">News and Blogs</div>
                                                <div class="col-auto">
                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch4"> <label class="form-check-label" for="isearchswitch4"></label></div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <div class="tab-pane fade" id="searchorders" role="tabpanel" aria-labelledby="searchorders-tab">
                                    <ul class="list-group adminuiux-list-group list-group-flush bg-none show">
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col">Show order ID</div>
                                                <div class="col-auto">
                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch5"> <label class="form-check-label" for="isearchswitch5"></label></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col">International Order</div>
                                                <div class="col-auto">
                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch6" checked=""> <label class="form-check-label" for="isearchswitch6"></label></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col">Taxable Product</div>
                                                <div class="col-auto">
                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch7" checked=""> <label class="form-check-label" for="isearchswitch7"></label></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col">Published Product</div>
                                                <div class="col-auto">
                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch8"> <label class="form-check-label" for="isearchswitch8"></label></div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <div class="tab-pane fade" id="searchcontacts" role="tabpanel" aria-labelledby="searchcontacts-tab">
                                    <ul class="list-group adminuiux-list-group list-group-flush bg-none show">
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col">Have email ID</div>
                                                <div class="col-auto">
                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch9"> <label class="form-check-label" for="isearchswitch9"></label></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col">Have phone number</div>
                                                <div class="col-auto">
                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch10" checked=""> <label class="form-check-label" for="isearchswitch10"></label></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col">Photo available</div>
                                                <div class="col-auto">
                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch11" checked=""> <label class="form-check-label" for="isearchswitch11"></label></div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col">Referral</div>
                                                <div class="col-auto">
                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch12"> <label class="form-check-label" for="isearchswitch12"></label></div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="">
                                <div class="row">
                                    <div class="col"><button class="btn btn-link">Reset</button></div>
                                    <div class="col-auto"><button class="btn btn-theme">Apply</button></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- products -->
                <div class="row gx-3 align-items-center mb-3">
                    <div class="col">
                        <h6 class="text-white">Results in Products (3)</h6>
                    </div>
                    <div class="col-auto">
                        <a href="ecommerce-products.php" class="btn btn-sm btn-link text-white">View All</a>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card adminuiux-card mb-3 mb-lg-4">
                            <a href="ecommerce-product-details.php" class="rounded coverimg height-150 mb-2 m-1">
                                <img src="assets/img/ecommerce/image-5.jpg" alt="">
                            </a>
                            <div class="card-body pt-1">
                                <a href="ecommerce-product-details.php" class="style-none">
                                    <h6 class="text-theme-1 text-truncated mb-2">Bracelet Woman Platinum</h6>
                                </a>
                                <div class="row gx-3 align-items-center mb-3">
                                    <div class="col">
                                        <p class="text-warning mb-0"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></p>
                                        <p class="small text-secondary">4.8 (15 reviews)</p>
                                    </div>
                                    <div class="col-auto">
                                        <h6 class="mb-0">$65.00</h6>
                                        <p class="small text-secondary">10% OFF</p>
                                    </div>
                                </div>

                                <div class="row gx-3 align-items-center">
                                    <div class="col">
                                        <p class="mb-0">6 Item in stock</p>
                                        <p class="small text-secondary">In 36 wishlist</p>
                                    </div>
                                    <div class="col-auto">
                                        <a href="ecommerce-product-details.php" class="btn btn-square btn-link"><i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card adminuiux-card mb-3 mb-lg-4">
                            <a href="ecommerce-product-details.php" class="rounded coverimg height-150 mb-2 m-1">
                                <img src="assets/img/ecommerce/image-6.jpg" alt="">
                            </a>
                            <div class="card-body pt-1">
                                <a href="ecommerce-product-details.php" class="style-none">
                                    <h6 class="text-theme-1 text-truncated mb-2">Sofa single coco color</h6>
                                </a>
                                <div class="row gx-3 align-items-center mb-3">
                                    <div class="col">
                                        <p class="text-warning mb-0"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></p>
                                        <p class="small text-secondary">4.5 (10 reviews)</p>
                                    </div>
                                    <div class="col-auto text-end">
                                        <h6 class="mb-0">$152.00</h6>
                                        <p class="small text-secondary">Bank Offer</p>
                                    </div>
                                </div>

                                <div class="row gx-3 align-items-center">
                                    <div class="col">
                                        <p class="mb-0">3 Item in stock</p>
                                        <p class="small text-secondary">In 2 wishlist</p>
                                    </div>
                                    <div class="col-auto">
                                        <a href="ecommerce-product-details.php" class="btn btn-square btn-link"><i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card adminuiux-card mb-3 mb-lg-4">
                            <a href="ecommerce-product-details.php" class="rounded coverimg height-150 mb-2 m-1">
                                <img src="assets/img/ecommerce/image-7.jpg" alt="">
                            </a>
                            <div class="card-body pt-1">
                                <a href="ecommerce-product-details.php" class="style-none">
                                    <h6 class="text-theme-1 text-truncated mb-2">Shine Nails Hiclon</h6>
                                </a>
                                <div class="row gx-3 align-items-center mb-3">
                                    <div class="col">
                                        <p class="text-warning mb-0"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></p>
                                        <p class="small text-secondary">4.3 (12 reviews)</p>
                                    </div>
                                    <div class="col-auto">
                                        <h6 class="mb-0">$8.00</h6>
                                        <p class="small text-secondary">10% OFF</p>
                                    </div>
                                </div>

                                <div class="row gx-3 align-items-center">
                                    <div class="col">
                                        <p class="mb-0">25 Item in stock</p>
                                        <p class="small text-secondary">In 21 wishlist</p>
                                    </div>
                                    <div class="col-auto">
                                        <a href="ecommerce-product-details.php" class="btn btn-square btn-link"><i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <button type="button" class="btn btn-link text-white" data-bs-dismiss="modal">Cancel Search</button>
                </div>
            </div>
        </div>
    </div>
</div>
                <div class="adminuiux-wrap">
                    <!-- Standard sidebar -->
                    <!-- Standard sidebar -->
<div class="adminuiux-sidebar">
    <div class="adminuiux-sidebar-inner">
        <div class="px-3 not-iconic mt-3">
            <h6 class="fw-medium small text-uppercase opacity-50">Main</h6>

        </div>
        <ul class="nav flex-column menu-active-line mt-3">
            <!-- ecommerce sidebar -->
            <li class="nav-item">
                <a href="ecommerce-dashboard.php" class="nav-link">
                    <i class="menu-icon bi bi-columns-gap"></i>
                    <span class="menu-name">Dashboard</span>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a href="javascrit:void(0)" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="menu-icon bi bi-bag-check"></i>
                    <span class="menu-name">Orders</span>
                </a>
                <div class="dropdown-menu">
                    <div class="nav-item">
                        <a href="ecommerce-orders.php" class="nav-link">
                            <i class="menu-icon bi bi-luggage"></i>
                            <span class="menu-name">All Orders</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="ecommerce-order-details.php" class="nav-link">
                            <i class="menu-icon bi bi-basket"></i>
                            <span class="menu-name">Order Details</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="ecommerce-order-completed.php" class="nav-link">
                            <i class="menu-icon bi bi-cart-check"></i>
                            <span class="menu-name">Completed Orders</span>
                        </a>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a href="ecommerce-customers.php" class="nav-link">
                    <i class="menu-icon bi bi-people"></i>
                    <span class="menu-name">Customers</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="ecommerce-products.php" class="nav-link">
                    <i class="menu-icon bi bi-boxes"></i>
                    <span class="menu-name">Products</span>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a href="javascrit:void(0)" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="menu-icon bi bi-cash-stack"></i>
                    <span class="menu-name">Finance</span>
                </a>
                <div class="dropdown-menu">
                    <div class="nav-item">
                        <a href="ecommerce-finance-billing.php" class="nav-link">
                            <i class="menu-icon bi bi-receipt-cutoff"></i>
                            <span class="menu-name">Billing</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="ecommerce-finance-invoices.php" class="nav-link">
                            <i class="menu-icon bi bi-receipt"></i>
                            <span class="menu-name">Invoices</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="ecommerce-finance-discounts.php" class="nav-link">
                            <i class="menu-icon bi bi-tags"></i>
                            <span class="menu-name">Discount</span>
                        </a>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a href="ecommerce-integration.php" class="nav-link">
                    <i class="menu-icon bi bi-gear-wide-connected"></i>
                    <span class="menu-name">Integrations</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="ecommerce-settings.php" class="nav-link">
                    <i class="menu-icon" data-feather="settings"></i>
                    <span class="menu-name">Settings</span>
                </a>
            </li>
        </ul>
        <div class="px-3 not-iconic">
            <h6 class="fw-medium small text-uppercase opacity-50">Other</h6>
        </div>
        <ul class="nav flex-column menu-active-line mt-3">

            <li class="nav-item">
                <a href="ecommerce-pages.php" class="nav-link">
                    <i class="menu-icon bi bi-layers"></i>
                    <span class="menu-name">Pages</span>
                    <span class="badge text-bg-primary mx-2">45+</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="ecommerce-personalization.php" class="nav-link">
                    <i class="menu-icon bi bi-palette h4"></i>
                    <span class="menu-name">Personalize <small class="fs-14 bi bi-heart-fill text-danger"></small></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="components.php">
                    <i class="menu-icon bi bi-cpu"></i>
                    <span class="menu-name">Components</span>
                </a>
            </li>
        </ul>
        <div class=" mt-auto "></div>
        <div class="px-3 not-iconic">
            <div class="card adminuiux-card bg-theme-l-gradient mb-3">
                <div class="card-body">
                    <div class="row gx-3 mb-2">
                        <div class="col">
                            <p class="mb-0"><i class="bi bi-basket me-1 "></i> Free Plan</p>
                        </div>
                        <div class="col-auto">
                            <p class="small opacity-75">4 days left</p>
                        </div>
                    </div>
                    <div class="progress height-dynamic bg-white-opacity mb-2" role="progressbar" aria-label="Basic example" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="--h-dynamic:5px">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" style="width: 45%"></div>
                    </div>
                    <a href="ecommerce-subscription-upgrade.php" class="btn btn-sm btn-accent">Upgrade <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="card adminuiux-card shadow-sm border-0">
                <div class="card-body p-2">
                    <div class="row gx-2">
                        <div class="col-12 d-flex justify-content-between">
                            <a href="ecommerce-product-add.php" class="btn btn-square btn-link">
                                <span class="position-relative">
                                    <i data-feather="package"></i>
                                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-warning rounded-circle"><span class="visually-hidden">New alerts</span> </span></span>
                            </a>
                            <a href="ecommerce-calendar.php" class="btn btn-square btn-link"><span class="position-relative">
                                    <i data-feather="calendar"></i>
                                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger rounded-circle"><span class="visually-hidden">New alerts</span> </span></span>
                            </a>
                            <a href="ecommerce-inbox.php" class="btn btn-square btn-link">
                                <i data-feather="inbox"></i>
                            </a>
                            <a href="ecommerce-help-center.php" class="btn btn-square btn-link">
                                <i data-feather="help-circle"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
                        <main class="adminuiux-content has-sidebar" onclick="contentClick()">
                            <!-- breadcrumb -->
                            <div class="container mt-3">
                                <div class="row gx-1 align-items-center">
                                    <div class="col col-sm mb-3 mb-md-0">
                                        <nav aria-label="breadcrumb" class="mb-1">
                                            <ol class="breadcrumb mb-0">
                                                <li class="breadcrumb-item active bi" aria-current="page"><i class="bi bi-house-door"></i> Home</li>
                                            </ol>
                                        </nav>
                                        <h4>Dashboard</h4>
                                    </div>
                                    <div class="col-auto mb-3 mb-md-0">
                                        <div class="input-group width-250">
                                            <input type="text" class="form-control bg-none text-center" id="daterangepickerranges">
                                            <span class="input-group-text bg-none" id="calendarpickerrange" onclick="jQuery(this).prev().click()">
                                                <i class="bi bi-calendar"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- content -->
                            <div class="container mt-3 mt-lg-4 mt-xl-5" id="main-content">
                                <!-- welcome -->
                                <div class="row align-items-center mb-xl-3">
                                    <!-- userphoto  -->
                                    <div class="col-auto mb-3 mb-lg-4">
                                        <figure class="avatar avatar-80 rounded coverimg align-middle">
                                            <img src="assets/img/modern-ai-image/user-1.jpg" alt="">
                                        </figure>
                                    </div>
                                    <!-- welcome section -->
<div class="col mb-3 mb-lg-4">
    <h3 class="text-theme-1 fw-normal mb-0">Welcome,</h3>
    <h1 class="fw-bold text-theme-accent-1 mb-0">
        <?= htmlspecialchars($_SESSION['user_name']) ?>  
    </h1>
</div>

                                    <!-- summary-->
                                    <div class="col-auto mb-3 mb-lg-4">
                                        <div class="row gx-3 align-items-center">
                                            <div class="col-auto">
                                                <div class="avatar avatar-80">
                                                    <div id="circleprogressblue1" class="lh-14"></div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <p class="text-secondary small mb-0">Orders </p>
                                                <h4 class="mb-0">162</h4>
                                                <span class="badge badge-sm badge-light text-bg-success"><i class="bi bi-caret-up-fill"></i> 8.01%</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto mb-3 mb-lg-4">
                                        <div class="row gx-3 align-items-center">
                                            <div class="col-auto">
                                                <div class="avatar avatar-80">
                                                    <div id="circleprogressgreen1" class="lh-14"></div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <p class="text-secondary small mb-0">Return </p>
                                                <h4 class="mb-0">6</h4>
                                                <span class="badge badge-sm badge-light text-bg-danger"><i class="bi bi-caret-up-fill"></i> 1.50%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row gx-3 gx-lg-4">
                                    <!-- summary and que balance -->
                                    <div class="col-12 col-md-6 col-xl-4">
                                        <div class="card border-0 position-relative overflow-hidden bg-theme-1 p-1 mb-3 mb-lg-4">
                                            <div class="coverimg top-0 start-0 h-100 w-100 position-absolute z-index-0 opacity-75">
                                                <img src="assets/img/ecommerce/image-4.jpg" alt="">
                                            </div>
                                            <div class="height-200 p-3 text-black z-index-1">
                                                <h1 class="mb-0">$2501.00</h1>
                                                <h6 class="mb-2">Open order amount</h6>
                                                <p class="small opacity-50">$1500.50 received - 65% prepaid orders</p>
                                            </div>
                                            <div class="card adminuiux-card bg-none blur-overlay overflow-hidden position-relative" style="--bs-border-radius: 1.15rem;">
                                                <div class="card-body z-index-1">
                                                    <div class="row gx-3 align-items-center mb-3">
                                                        <div class="col-auto">
                                                            <div class="avatar avatar-50 rounded border border-theme-1"><i class="bi bi-bar-chart"></i></div>
                                                        </div>
                                                        <div class="col">
                                                            <h6 class="mb-0">Summary</h6>
                                                            <p class="small opacity-50">Product Sales Growth <span class="badge badge-sm text-bg-success"><i class="bi bi-caret-up-fill"></i> 2.11%</span></p>
                                                        </div>
                                                    </div>
                                                    <div class="height-200">
                                                        <canvas id="summarychart"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-xl-8">
                                        <div class="row gx-3 gx-lg-4">
                                            <!-- total sales -->
                                            <div class="col-12 col-md-12 col-xl-6">
                                                <div class="card bg-none mb-3 mb-lg-4">
                                                    <div class="card-body">
                                                        <div class="row gx-3 align-items-center mb-3">
                                                            <div class="col-auto">
                                                                <div class="avatar avatar-50 rounded card"><i class="bi bi-bag-check"></i></div>
                                                            </div>
                                                            <div class="col">
                                                                <h6 class="mb-0">Order Summary</h6>
                                                                <p class="small text-secondary">Order Received <span class="text-success"><i class="bi bi-caret-up-fill"></i> 1.11%</span></p>
                                                            </div>
                                                            <div class="col-auto">
                                                                <div class="dropdown">
                                                                    <button class="btn btn-link btn-square dropdown-toggle no-caret" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="bi bi-three-dots-vertical"></i>
                                                                    </button>
                                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                                        <li><a class="dropdown-item" href="#">Option 1</a></li>
                                                                        <li><a class="dropdown-item" href="#">Option 2</a></li>
                                                                        <li><a class="dropdown-item" href="#">Option 3</a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <h3 class="mb-0">2501.00</h3>
                                                        <p class="small text-secondary">Total Order Completed</p>

                                                    </div>
                                                    <div class="height-160 mb-3">
                                                        <canvas id="saleschart"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- sales revenue -->
                                            <div class="col-12 col-md-12 col-xl-6">
                                                <div class="card bg-none mb-3 mb-lg-4">
                                                    <div class="card-body">
                                                        <div class="row gx-3 align-items-center mb-3">
                                                            <div class="col-auto">
                                                                <div class="avatar avatar-50 rounded card"><i class="bi bi-cash-stack"></i></div>
                                                            </div>
                                                            <div class="col">
                                                                <h6 class="mb-0">Revenue Generated</h6>
                                                                <p class="small text-secondary">Total decreased from previous <span class="text-danger"><i class="bi bi-caret-down-fill"></i> 0.86%</span></p>
                                                            </div>
                                                        </div>
                                                        <h3 class="mb-0">$12,501.00</h3>
                                                        <p class="small text-secondary">Total Order Completed</p>
                                                    </div>
                                                    <div class="height-160 mb-3">
                                                        <canvas id="revenuchart"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Session -->
                                            <div class="col-12 col-md-6 col-xl-3">
                                                <div class="card bg-none mb-3 mb-lg-4">
                                                    <div class="card-body z-index-1">
                                                        <div class="mb-3">
                                                            <h6 class="mb-0">All Session</h6>
                                                            <p class="small text-secondary">No Shop - 56.15%</p>
                                                        </div>
                                                        <h3 class="mb-1">245.15k</h3>
                                                        <p class="small text-success"><i class="bi bi-caret-up-fill"></i> 7.11%</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Views -->
                                            <div class="col-12 col-md-6 col-xl-3">
                                                <div class="card bg-none mb-3 mb-lg-4">
                                                    <div class="card-body z-index-1">
                                                        <div class="mb-3">
                                                            <h6 class="mb-0">Product Views</h6>
                                                            <p class="small text-secondary">No Shop - 26.22%</p>
                                                        </div>
                                                        <h3 class="mb-1">154.12k</h3>
                                                        <p class="small text-success"><i class="bi bi-caret-up-fill"></i> 2.11%</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- cart -->
                                            <div class="col-12 col-md-6 col-xl-3">
                                                <div class="card bg-none mb-3 mb-lg-4">
                                                    <div class="card-body z-index-1">
                                                        <div class="mb-3">
                                                            <h6 class="mb-0">In the Cart</h6>
                                                            <p class="small text-secondary">Wishlist - 50.15%</p>
                                                        </div>
                                                        <h3 class="mb-1">101.05k</h3>
                                                        <p class="small text-success"><i class="bi bi-caret-up-fill"></i> 1.11%</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- ordered -->
                                            <div class="col-12 col-md-6 col-xl-3">
                                                <div class="card bg-theme-1-subtle mb-3 mb-lg-4 theme-blue">
                                                    <div class="card-body z-index-1">
                                                        <div class="mb-3">
                                                            <h6 class="mb-0">Ordered</h6>
                                                            <p class="small text-secondary">Cancelled - 15.05%</p>
                                                        </div>
                                                        <h3 class="mb-1">95.34k</h3>
                                                        <p class="small text-danger"><i class="bi bi-caret-down-fill"></i> -0.11%</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row gx-3 gx-lg-4">
                                    <!-- top product sales -->
                                    <div class="col-12 col-md-12 col-xl-4">
                                        <div class="card bg-none mb-3 mb-lg-4">
                                            <div class="card-body z-index-1">
                                                <div class="row gx-3 align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <div class="avatar avatar-50 rounded card"><i class="bi bi-box-seam"></i></div>
                                                    </div>
                                                    <div class="col">
                                                        <h6 class="mb-0">Top selling products</h6>
                                                        <p class="small text-secondary">New product in top 5 list <span class="fw-bold">2 items</span></p>
                                                    </div>
                                                </div>
                                                <ul class="list-group adminuiux-list-group mb-3 mb-lg-4">
                                                    <li class="list-group-item px-2">
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-5.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col-6">
                                                                <p class="mb-0 text-truncated">Bracelet Platinum plated</p>
                                                                <p class="small text-secondary">ID: RT15246630</p>
                                                            </div>
                                                            <div class="col text-end">
                                                                <h6 class="mb-0">$ 65.00</h6>
                                                                <p class="small text-secondary">6 Orders</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item px-2">
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-6.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col-6">
                                                                <p class="mb-0 text-truncated">Sofa Single light coco creamy</p>
                                                                <p class="small text-secondary">ID: RT152466680</p>
                                                            </div>
                                                            <div class="col text-end">
                                                                <h6 class="mb-0">$ 50.00</h6>
                                                                <p class="small text-secondary">4 Orders</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item px-2">
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-10.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col-6">
                                                                <p class="mb-0 text-truncated">Sandals women low heel</p>
                                                                <p class="small text-secondary">ID: RT152461850</p>
                                                            </div>
                                                            <div class="col text-end">
                                                                <h6 class="mb-0">$ 55.00</h6>
                                                                <p class="small text-secondary">4 Orders</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item px-2">
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-8.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col-6">
                                                                <p class="mb-0 text-truncated">Light Bulb WiFi BT connect</p>
                                                                <p class="small text-secondary">ID: RT15249630</p>
                                                            </div>
                                                            <div class="col text-end">
                                                                <h6 class="mb-0">$ 48.00</h6>
                                                                <p class="small text-secondary">3 Orders</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item px-2">
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-9.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col-6">
                                                                <p class="mb-0 text-truncated">Sandals women High heel</p>
                                                                <p class="small text-secondary">ID: RT15246745</p>
                                                            </div>
                                                            <div class="col text-end">
                                                                <h6 class="mb-0">$ 63.00</h6>
                                                                <p class="small text-secondary">3 Orders</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                                <div class="row gx-3 align-items-center">
                                                    <div class="col-auto">
                                                        <div class="avatar avatar-60 rounded">
                                                            <div id="circleprogressblue"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <h3 class="mb-0">$3,201.00</h3>
                                                        <p class="small text-secondary">From total revenue made</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- product sales by categories -->
                                    <div class="col-12 col-md-12 col-xl-4">
                                        <div class="card bg-none mb-3 mb-lg-4">
                                            <div class="card-body z-index-1">
                                                <div class="row gx-3 align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <div class="avatar avatar-50 rounded card"><i class="bi bi-tag"></i></div>
                                                    </div>
                                                    <div class="col">
                                                        <h6 class="mb-0">Most Discounted </h6>
                                                        <p class="small text-secondary">Total decreased from previous <span class="text-danger"><i class="bi bi-caret-down-fill"></i> 0.86%</span></p>
                                                    </div>
                                                </div>
                                                <ul class="list-group adminuiux-list-group mb-3 mb-lg-4">
                                                    <li class="list-group-item px-2">
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-13.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col-6">
                                                                <p class="mb-0 text-truncated">Shoes High Heels Woman</p>
                                                                <p class="small text-secondary">ID: RT15246630</p>
                                                            </div>
                                                            <div class="col text-end">
                                                                <h6 class="mb-0">$ 65.00</h6>
                                                                <p class="small text-secondary">1 Orders</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item px-2">
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-12.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col-6">
                                                                <p class="mb-0 text-truncated">Chromiums Bagizard</p>
                                                                <p class="small text-secondary">ID: RT152466680</p>
                                                            </div>
                                                            <div class="col text-end">
                                                                <h6 class="mb-0">$ 50.00</h6>
                                                                <p class="small text-secondary">2 Orders</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item px-2">
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-11.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col-6">
                                                                <p class="mb-0 text-truncated">Rose Gold Ring women</p>
                                                                <p class="small text-secondary">ID: RT152461850</p>
                                                            </div>
                                                            <div class="col text-end">
                                                                <h6 class="mb-0">$ 55.00</h6>
                                                                <p class="small text-secondary">3 Orders</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item px-2">
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-7.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col-6">
                                                                <p class="mb-0 text-truncated">Lightup Nails Beauty</p>
                                                                <p class="small text-secondary">ID: RT15249630</p>
                                                            </div>
                                                            <div class="col text-end">
                                                                <h6 class="mb-0">$ 48.00</h6>
                                                                <p class="small text-secondary">3 Orders</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item px-2">
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-14.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col-6">
                                                                <p class="mb-0 text-truncated">Yellow Fruit Bottle</p>
                                                                <p class="small text-secondary">ID: RT15246745</p>
                                                            </div>
                                                            <div class="col text-end">
                                                                <h6 class="mb-0">$ 63.00</h6>
                                                                <p class="small text-secondary">1 Orders</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                                <div class="row gx-3 align-items-center">
                                                    <div class="col-auto">
                                                        <div class="avatar avatar-60 rounded">
                                                            <div id="circleprogressyellow"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <h3 class="mb-0">$1,256.65 </h3>
                                                        <p class="small text-secondary">From total revenue made</p>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- top loser in products -->
                                    <div class="col-12 col-md-12 col-xl-4">
                                        <div class="card bg-none mb-3 mb-lg-4">
                                            <div class="card-body z-index-1">
                                                <div class="row gx-3 align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <div class="avatar avatar-50 rounded card"><i class="bi bi-collection"></i></div>
                                                    </div>
                                                    <div class="col">
                                                        <h6 class="mb-0">Top Categories</h6>
                                                        <p class="small text-secondary">Top Categories earning increased <span class="text-success"><i class="bi bi-caret-up-fill"></i> 1.15%</span></p>
                                                    </div>
                                                </div>
                                                <div class="text-center mb-3 mb-md-4">
                                                    <canvas id="doughnutchart" class="avatar avatar-180 mx-auto"></canvas>
                                                </div>
                                                <div class="row gx-3 mb-2">
                                                    <div class="col-auto"><span class="avatar avatar-20 rounded" style="background-color:rgba(217, 240, 101, 1);"></span></div>
                                                    <div class="col">
                                                        <p>Electronics</p>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6>$3201.50</h6>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6>40%</h6>
                                                    </div>
                                                </div>
                                                <div class="row gx-3 mb-2">
                                                    <div class="col-auto"><span class="avatar avatar-20 rounded" style="background-color:rgb(197, 214, 184);"></span></div>
                                                    <div class="col">
                                                        <p>Fashion</p>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6>$1152.00</h6>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6>10%</h6>
                                                    </div>
                                                </div>
                                                <div class="row gx-3 mb-2">
                                                    <div class="col-auto"><span class="avatar avatar-20 rounded" style="background-color:rgb(166, 194, 148);"></span></div>
                                                    <div class="col">
                                                        <p>Gaming</p>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6>$1460.00</h6>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6>15%</h6>
                                                    </div>
                                                </div>
                                                <div class="row gx-3 mb-2">
                                                    <div class="col-auto"><span class="avatar avatar-20 rounded" style="background-color:rgb(130, 174, 118);"></span></div>
                                                    <div class="col">
                                                        <p>Groceries</p>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6>$2806.50</h6>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6>25%</h6>
                                                    </div>
                                                </div>
                                                <div class="row gx-3 mb-4">
                                                    <div class="col-auto"><span class="avatar avatar-20 rounded" style="background-color:rgba(100, 150, 86, 1);"></span></div>
                                                    <div class="col">
                                                        <p>Appliances</p>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6>$1150.65</h6>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6>10%</h6>
                                                    </div>
                                                </div>
                                                <h3 class="mb-0">$9,895.15</h3>
                                                <p class="small text-secondary">Top Categories Earning</p>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- product list -->
                                <div class="card bg-none mb-3 mb-lg-4">
                                    <div class="card-body">
                                        <div class="row gx-3 align-items-center mb-3">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 rounded card"><i class="bi bi-boxes"></i></div>
                                            </div>
                                            <div class="col">
                                                <h6 class="mb-0">Product Inventory</h6>
                                                <p class="small text-secondary">All top performing product <span class="fw-bold">65 items</span></p>
                                            </div>
                                            <div class="col-auto">
                                                <div class="input-group">
                                                    <span class="input-group-text bg-none"><i class="bi bi-search"></i></span>
                                                    <input class="form-control pe-0 bg-none" type="search" placeholder="Search product...">
                                                    <div class="input-group-text dropdown bg-none p-1">
                                                        <button class="dropdown-toggle btn btn-sm btn-link btn-square no-caret" type="button" id="searchfilter21" data-bs-toggle="dropdown" aria-expanded="false"><i data-feather="sliders"></i></button>
                                                        <div class="dropdown-menu dropdown-menu-end dropdown-dontclose width-300" aria-labelledby="searchfilter21">
                                                            <ul class="nav nav-pills" id="searchtab1" role="tablist">
                                                                <li class="nav-item" role="presentation"><button class="nav-link active" id="searchall-tab11" data-bs-toggle="tab" data-bs-target="#searchall11" type="button" role="tab" aria-controls="searchall11" aria-selected="true">All</button></li>
                                                                <li class="nav-item" role="presentation"><button class="nav-link" id="searchorders-tab11" data-bs-toggle="tab" data-bs-target="#searchorders11" type="button" role="tab" aria-controls="searchorders11" aria-selected="false" tabindex="-1">Orders</button></li>
                                                                <li class="nav-item" role="presentation"><button class="nav-link" id="searchcontacts-tab11" data-bs-toggle="tab" data-bs-target="#searchcontacts11" type="button" role="tab" aria-controls="searchcontacts11" aria-selected="false" tabindex="-1">Contacts</button></li>
                                                            </ul>
                                                            <div class="tab-content py-2" id="searchtabContent1">
                                                                <div class="tab-pane fade active show" id="searchall11" role="tabpanel" aria-labelledby="searchall-tab11">
                                                                    <ul class="list-group adminuiux-list-group list-group-flush bg-none show">
                                                                        <li class="list-group-item">
                                                                            <div class="row">
                                                                                <div class="col">Search apps</div>
                                                                                <div class="col-auto">
                                                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch1x"> <label class="form-check-label" for="isearchswitch1x"></label></div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li class="list-group-item">
                                                                            <div class="row">
                                                                                <div class="col">Include Pages</div>
                                                                                <div class="col-auto">
                                                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch2x" checked=""> <label class="form-check-label" for="isearchswitch2x"></label></div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li class="list-group-item">
                                                                            <div class="row">
                                                                                <div class="col">Internet resource</div>
                                                                                <div class="col-auto">
                                                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch3x" checked=""> <label class="form-check-label" for="isearchswitch3x"></label></div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li class="list-group-item">
                                                                            <div class="row">
                                                                                <div class="col">News and Blogs</div>
                                                                                <div class="col-auto">
                                                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch4x"> <label class="form-check-label" for="isearchswitch4x"></label></div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <div class="tab-pane fade" id="searchorders11" role="tabpanel" aria-labelledby="searchorders-tab11">
                                                                    <ul class="list-group adminuiux-list-group list-group-flush bg-none show">
                                                                        <li class="list-group-item">
                                                                            <div class="row">
                                                                                <div class="col">Show order ID</div>
                                                                                <div class="col-auto">
                                                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch5x"> <label class="form-check-label" for="isearchswitch5x"></label></div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li class="list-group-item">
                                                                            <div class="row">
                                                                                <div class="col">International Order</div>
                                                                                <div class="col-auto">
                                                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch6x" checked=""> <label class="form-check-label" for="isearchswitch6x"></label></div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li class="list-group-item">
                                                                            <div class="row">
                                                                                <div class="col">Taxable Product</div>
                                                                                <div class="col-auto">
                                                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch7x" checked=""> <label class="form-check-label" for="isearchswitch7x"></label></div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li class="list-group-item">
                                                                            <div class="row">
                                                                                <div class="col">Published Product</div>
                                                                                <div class="col-auto">
                                                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch8x"> <label class="form-check-label" for="isearchswitch8x"></label></div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <div class="tab-pane fade" id="searchcontacts11" role="tabpanel" aria-labelledby="searchcontacts-tab11">
                                                                    <ul class="list-group adminuiux-list-group list-group-flush bg-none show">
                                                                        <li class="list-group-item">
                                                                            <div class="row">
                                                                                <div class="col">Have email ID</div>
                                                                                <div class="col-auto">
                                                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch9x"> <label class="form-check-label" for="isearchswitch9x"></label></div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li class="list-group-item">
                                                                            <div class="row">
                                                                                <div class="col">Have phone number</div>
                                                                                <div class="col-auto">
                                                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch10x" checked=""> <label class="form-check-label" for="isearchswitch10x"></label></div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li class="list-group-item">
                                                                            <div class="row">
                                                                                <div class="col">Photo available</div>
                                                                                <div class="col-auto">
                                                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch11x" checked=""> <label class="form-check-label" for="isearchswitch11x"></label></div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li class="list-group-item">
                                                                            <div class="row">
                                                                                <div class="col">Referral</div>
                                                                                <div class="col-auto">
                                                                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="isearchswitch12x"> <label class="form-check-label" for="isearchswitch12x"></label></div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="mb-2">
                                                                <div class="row">
                                                                    <div class="col"><button class="btn btn-link">Reset</button></div>
                                                                    <div class="col-auto"><button class="btn btn-theme">Apply</button></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <table class="table" id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Category</th>
                                                    <th>Order/Stock</th>
                                                    <th>Price/Discount</th>
                                                    <th>Sales</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="row gx-3 align-items-center flex-nowrap">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-5.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col maxwidth-200">
                                                                <p class="mb-0 text-truncated">Bracelet Platinum plated</p>
                                                                <p class="small text-secondary">ID: RT15246630</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">Fashion</p>
                                                        <p class="small text-secondary">Woman</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">16</p>
                                                        <p class="small text-secondary">35</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">$ 65.00</p>
                                                        <p class="small text-secondary text-truncated">$ 10.00, <i class="bi bi-tag"></i> 8%</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">6410</p>
                                                        <p class="small text-secondary text-truncated">1 yr 2 mo</p>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-light text-bg-success">Active</span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-square btn-link" type="button" data-bs-toggle="offcanvas" data-bs-target="#view-product" aria-controls="view-product"><i class="bi bi-eye"></i></button>
                                                        <button class="btn btn-square btn-link theme-blue"><i class="bi bi-pencil"></i></button>
                                                        <button class="btn btn-square btn-link theme-red"><i class="bi bi-trash"></i></button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="row gx-3 align-items-center flex-nowrap">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-6.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col maxwidth-200">
                                                                <p class="mb-0 text-truncated">Sofa coco single one</p>
                                                                <p class="small text-secondary">ID: RT152466582</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">Household</p>
                                                        <p class="small text-secondary">-NA-</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">5</p>
                                                        <p class="small text-secondary">11</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">$ 49.00</p>
                                                        <p class="small text-secondary text-truncated">$ 15.00, <i class="bi bi-tag"></i> 15%</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">125</p>
                                                        <p class="small text-secondary text-truncated">1 yr 2 mo</p>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-light text-bg-success">Active</span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-square btn-link" type="button" data-bs-toggle="offcanvas" data-bs-target="#view-product" aria-controls="view-product"><i class="bi bi-eye"></i></button>
                                                        <button class="btn btn-square btn-link theme-blue"><i class="bi bi-pencil"></i></button>
                                                        <button class="btn btn-square btn-link theme-red"><i class="bi bi-trash"></i></button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="row gx-3 align-items-center flex-nowrap">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-7.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col maxwidth-200">
                                                                <p class="mb-0 text-truncated">Lightup Nails Beauty</p>
                                                                <p class="small text-secondary">ID: RT1526598</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">Electronics</p>
                                                        <p class="small text-secondary">-NA-</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">266</p>
                                                        <p class="small text-secondary">670</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">$ 25.00</p>
                                                        <p class="small text-secondary text-truncated">$ 8.00, <i class="bi bi-tag"></i> 10%</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">2525</p>
                                                        <p class="small text-secondary text-truncated">0 yr 8 mo</p>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-light text-bg-success">Active</span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-square btn-link" type="button" data-bs-toggle="offcanvas" data-bs-target="#view-product" aria-controls="view-product"><i class="bi bi-eye"></i></button>
                                                        <button class="btn btn-square btn-link theme-blue"><i class="bi bi-pencil"></i></button>
                                                        <button class="btn btn-square btn-link theme-red"><i class="bi bi-trash"></i></button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="row gx-3 align-items-center flex-nowrap">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-8.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col maxwidth-200">
                                                                <p class="mb-0 text-truncated">Light Bulb WiFi BT connect</p>
                                                                <p class="small text-secondary">ID: RT1526259</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">Electronics</p>
                                                        <p class="small text-secondary">-NA-</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">250</p>
                                                        <p class="small text-secondary">524</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">$ 12.00</p>
                                                        <p class="small text-secondary text-truncated">$ 3.00, <i class="bi bi-tag"></i> 20%</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">1453.01k</p>
                                                        <p class="small text-secondary text-truncated">3 yr 4 mo</p>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-light text-bg-danger">Inactive</span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-square btn-link" type="button" data-bs-toggle="offcanvas" data-bs-target="#view-product" aria-controls="view-product"><i class="bi bi-eye"></i></button>
                                                        <button class="btn btn-square btn-link theme-blue"><i class="bi bi-pencil"></i></button>
                                                        <button class="btn btn-square btn-link theme-red"><i class="bi bi-trash"></i></button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="row gx-3 align-items-center flex-nowrap">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-9.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col maxwidth-200">
                                                                <p class="mb-0 text-truncated">Sandals women High heel</p>
                                                                <p class="small text-secondary">ID: RT15246745</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">Fashion</p>
                                                        <p class="small text-secondary">Woman</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">15</p>
                                                        <p class="small text-secondary">30</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">$ 75.00</p>
                                                        <p class="small text-secondary text-truncated">$ 10.00, <i class="bi bi-tag"></i> 20%</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">6586</p>
                                                        <p class="small text-secondary text-truncated">1 yr 8 mo</p>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-light text-bg-success">Active</span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-square btn-link" type="button" data-bs-toggle="offcanvas" data-bs-target="#view-product" aria-controls="view-product"><i class="bi bi-eye"></i></button>
                                                        <button class="btn btn-square btn-link theme-blue"><i class="bi bi-pencil"></i></button>
                                                        <button class="btn btn-square btn-link theme-red"><i class="bi bi-trash"></i></button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="row gx-3 align-items-center flex-nowrap">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-10.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col maxwidth-200">
                                                                <p class="mb-0 text-truncated">Sandals women low heels</p>
                                                                <p class="small text-secondary">ID: RT15246630</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">Fashion</p>
                                                        <p class="small text-secondary">Woman</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">11</p>
                                                        <p class="small text-secondary">20</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">$ 26.00</p>
                                                        <p class="small text-secondary text-truncated">$ 4.00, <i class="bi bi-tag"></i> 4%</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">9856</p>
                                                        <p class="small text-secondary text-truncated">2 yr 4 mo</p>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-light text-bg-success">Active</span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-square btn-link" type="button" data-bs-toggle="offcanvas" data-bs-target="#view-product" aria-controls="view-product"><i class="bi bi-eye"></i></button>
                                                        <button class="btn btn-square btn-link theme-blue"><i class="bi bi-pencil"></i></button>
                                                        <button class="btn btn-square btn-link theme-red"><i class="bi bi-trash"></i></button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="row gx-3 align-items-center flex-nowrap">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-11.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col maxwidth-200">
                                                                <p class="mb-0 text-truncated">Rose Gold Ring women</p>
                                                                <p class="small text-secondary">ID: RT15246630</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">Fashion</p>
                                                        <p class="small text-secondary">Woman</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">16</p>
                                                        <p class="small text-danger">0 - empty</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">$ 65.00</p>
                                                        <p class="small text-secondary text-truncated">$ 10.00, <i class="bi bi-tag"></i> 15%</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">6410</p>
                                                        <p class="small text-secondary text-truncated">1 yr 2 mo</p>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-light text-bg-danger">Inactive</span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-square btn-link" type="button" data-bs-toggle="offcanvas" data-bs-target="#view-product" aria-controls="view-product"><i class="bi bi-eye"></i></button>
                                                        <button class="btn btn-square btn-link theme-blue"><i class="bi bi-pencil"></i></button>
                                                        <button class="btn btn-square btn-link theme-red"><i class="bi bi-trash"></i></button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="row gx-3 align-items-center flex-nowrap">
                                                            <div class="col-auto">
                                                                <figure class="avatar avatar-50 coverimg rounded">
                                                                    <img src="assets/img/ecommerce/image-12.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                            <div class="col maxwidth-200">
                                                                <p class="mb-0 text-truncated">Chromiums Bagizard</p>
                                                                <p class="small text-secondary">ID: RT15246246</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">Fashion</p>
                                                        <p class="small text-secondary">Woman</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">4</p>
                                                        <p class="small text-secondary">14</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">$ 68.00</p>
                                                        <p class="small text-secondary text-truncated">$ 10.00, <i class="bi bi-tag"></i> 8%</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-0 text-truncated">150</p>
                                                        <p class="small text-secondary text-truncated">1 yr 0 mo</p>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-light text-bg-success">Active</span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-square btn-link" type="button" data-bs-toggle="offcanvas" data-bs-target="#view-product" aria-controls="view-product"><i class="bi bi-eye"></i></button>
                                                        <button class="btn btn-square btn-link theme-blue"><i class="bi bi-pencil"></i></button>
                                                        <button class="btn btn-square btn-link theme-red"><i class="bi bi-trash"></i></button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </main>
                </div>
                <!-- View Product details -->
                <div class="offcanvas offcanvas-end shadow border-0 maxwidth-dynamic" tabindex="-1" id="view-product" data-bs-scroll="true" data-bs-backdrop="false" aria-labelledby="view-productlabel" style="--mw-dynamic:450px; --bs-offcanvas-width:450px">
                    <div class="offcanvas-header border-bottom">
                        <div>
                            <button class="btn btn-theme"><i class="bi bi-pencil"></i> Edit</button>
                            <button class="btn btn-link mx-1"><i class="bi bi-copy"></i> Duplicate</button>
                            <button class="btn btn-link mx-1"><i class="bi bi-printer"></i> Print</button>
                            <div class="d-inline-block">
                                <div class="dropdown">
                                    <button class="btn btn-link btn-square dropdown-toggle no-caret" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="#">Orders <span class="badge text-bg-theme-1">15</span></a></li>
                                        <li><a class="dropdown-item" href="#">Manufacture</a></li>
                                        <li><a class="dropdown-item theme-red" href="#">Delete</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <div class="row gx-3 align-items-center flex-nowrap offcanvas-title mb-3 mb-lg-4" id="view-productlabel">
                            <div class="col-auto">
                                <figure class="avatar avatar-100 coverimg rounded">
                                    <img src="assets/img/ecommerce/image-12.jpg" alt="">
                                </figure>
                            </div>
                            <div class="col">
                                <h5 class="mb-0 text-truncated">Chromiums Bagizard</h5>
                                <p class="text-secondary mb-2">ID: RT15246246</p>
                                <p><span class="badge badge-light text-bg-success">Active</span>
                                    <span class="badge badge-light text-bg-primary">15 Orders</span>
                                </p>
                            </div>
                        </div>

                        <h6 class="mb-3">Product Info</h6>

                        <dl class="row mb-2">
                            <dt class="col-sm-3 text-secondary fw-normal">Category</dt>
                            <dd class="col-sm-9">Fashion <i class="bi bi-arrow-right text-secondary"></i> Woman</dd>
                        </dl>
                        <dl class="row mb-2">
                            <dt class="col-sm-3 text-secondary fw-normal">ID/SKU</dt>
                            <dd class="col-sm-9">RT15246246 <i class="bi bi-copy"></i></dd>
                        </dl>
                        <dl class="row mb-2">
                            <dt class="col-sm-3 text-secondary fw-normal">Orders</dt>
                            <dd class="col-sm-9">5 / 11 In stock</dd>
                        </dl>
                        <dl class="row mb-2">
                            <dt class="col-sm-3 text-secondary fw-normal">Price</dt>
                            <dd class="col-sm-9">$ 49.00<br><small class="text-secondary">Discount $ 10.00 with Coupon <i class="bi bi-tag"></i> 15% </small></dd>
                        </dl>
                        <dl class="row mb-2">
                            <dt class="col-sm-3 text-secondary fw-normal">Total Sales</dt>
                            <dd class="col-sm-9">125</dd>
                        </dl>
                        <dl class="row mb-2">
                            <dt class="col-sm-3 text-secondary fw-normal">Status</dt>
                            <dd class="col-sm-9">
                                <div class="form-check form-switch d-inline-block mx-2">
                                    <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" checked>
                                    <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>
                                </div>
                            </dd>

                        </dl>

                    </div>
                </div>


                <!-- notification -->
                <div class="offcanvas offcanvas-end shadow border-0 maxwidth-300" tabindex="-1" id="view-notification" data-bs-scroll="true" data-bs-backdrop="false">
    <div class="offcanvas-header border-bottom">
        <div class="flex-grow-1">
            <h6 class="mb-0">Notifications</h6>
            <p class="text-secondary">6 new updates</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="small text-center p-3 bg-theme-1-subtle text-theme-1 theme-blue">
        <div class="input-group">
            <input type="text" class="form-control" id="daterangepicker">
            <span class="input-group-text text-secondary">
                <i class="bi bi-calendar-week"></i>
            </span>
        </div>
    </div>
    <div class="offcanvas-body">
        <div class="card bg-none mb-2">
            <div class="card-body">
                <div class="row gx-3">
                    <div class="col-auto">
                        <figure class="avatar avatar-30 coverimg rounded-circle">
                            <img src="assets/img/modern-ai-image/user-2.jpg" alt="">
                        </figure>
                    </div>
                    <div class="col">
                        <p class="small mb-2"><a href="ecommerce-profile.php">Alex Smith</a>, <a href="ecommerce-profile.php">John McMillan</a> and <span class="fw-medium">36 others</span> are also ordered from same website</p>

                        <div class="row gx-3 gx-lg-4 align-items-center">
                            <div class="col">
                                <p class="text-secondary small">2:14 pm</p>
                            </div>
                            <div class="col-auto">
                                <a href="javascript:void(0)" class="btn btn-sm btn-square btn-link theme-red"><i class="bi bi-trash"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card bg-none mb-2">
            <div class="card-body">
                <div class="row gx-3">
                    <div class="col-auto">
                        <figure class="avatar avatar-30 rounded-circle bg-theme-1 border border-theme-1">
                            <p class="h6 fw-medium">JM</p>
                        </figure>
                    </div>
                    <div class="col">
                        <p class="small mb-2"><a href="ecommerce-profile.php">Jack Mario</a> commented: "This one is most usable design with great user experience. w..."</p>

                        <div class="row gx-3 gx-lg-4 align-items-center">
                            <div class="col">
                                <p class="text-secondary small">2 days ago</p>
                            </div>
                            <div class="col-auto">
                                <a href="javascript:void(0)" class="btn btn-sm btn-square btn-link theme-red"><i class="bi bi-trash"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="alert alert-warning mb-2">
            <div class="row gx-3">
                <div class="col-auto">
                    <figure class="avatar avatar-30 rounded-circle bg-warning text-white">
                        <i class="bi bi-bell"></i>
                    </figure>
                </div>
                <div class="col">
                    <p class="small mb-2">Your subscription going to expire soon. Please <a href="ecommerce-subscription.php">upgrade</a> to get service interrupt free.</p>

                    <div class="row gx-3 gx-lg-4 align-items-center">
                        <div class="col">
                            <p class="text-secondary small">4 days ago</p>
                        </div>
                        <div class="col-auto">
                            <a href="javascript:void(0)" class="btn btn-sm btn-square btn-link theme-red"><i class="bi bi-trash"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card bg-none mb-2">
            <div class="card-body">
                <div class="row gx-3">
                    <div class="col-auto">
                        <figure class="avatar avatar-30 coverimg rounded-circle">
                            <img src="assets/img/modern-ai-image/user-4.jpg" alt="">
                        </figure>
                    </div>
                    <div class="col ps-0">
                        <p class="small mb-2"><a href="ecommerce-invoices.php">Roberto Carlos</a> has requested to send $120.00 money.</p>

                        <div class="row gx-3 gx-lg-4 align-items-center">
                            <div class="col">
                                <p class="text-secondary small">6 days ago</p>
                            </div>
                            <div class="col-auto">
                                <a href="javascript:void(0)" class="btn btn-sm btn-square btn-link theme-red"><i class="bi bi-trash"></i></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="card bg-none mb-2">
            <div class="card-body">
                <div class="row">
                    <div class="col-auto">
                        <figure class="avatar avatar-30 rounded-circle bg-theme-1-subtle text-theme-1 theme-orange">
                            <i class="bi bi-calendar-event"></i>
                        </figure>
                    </div>
                    <div class="col ps-0">
                        <h6 class="mb-1">Adminuiux: #1 HTML Templates</h6>
                        <p class="small mb-2">Learning for better user experience on Universal app. development</p>
                        <div class="avatar-group mb-2">
                            <figure class="avatar avatar-20 coverimg rounded-circle" data-bs-toggle="tooltip" title="Mickey">
                                <img src="assets/img/modern-ai-image/user-3.jpg" alt="" style="display: none;">
                            </figure>
                            <figure class="avatar avatar-20 coverimg rounded-circle" data-bs-toggle="tooltip" title="Jacky">
                                <img src="assets/img/modern-ai-image/user-4.jpg" alt="">
                            </figure>
                            <div class="avatar avatar-20 bg-theme-1 rounded-circle">
                                <small class="fs-10 vm">9+</small>
                            </div>
                            <span class="text-secondary small"> are attending</span>
                        </div>

                        <div class="row gx-3 gx-lg-4 align-items-center">
                            <div class="col">
                                <p class="text-secondary small">7 days ago</p>
                            </div>
                            <div class="col-auto">
                                <a href="javascript:void(0)" class="btn btn-sm btn-square btn-link theme-red"><i class="bi bi-trash"></i></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="card bg-none mb-2">
            <div class="card-body">
                <div class="row">
                    <div class="col-auto">
                        <figure class="avatar avatar-30 coverimg rounded-circle">
                            <img src="assets/img/modern-ai-image/user-3.jpg" alt="">
                        </figure>
                    </div>
                    <div class="col ps-0">
                        <p class="small mb-2"><a href="profile.php">The AdminUIUX</a> commented: "Thank you so much for this deep view at Adminuiux..."</p>

                        <div class="row gx-3 gx-lg-4 align-items-center">
                            <div class="col">
                                <p class="text-secondary small">1 year ago</p>
                            </div>
                            <div class="col-auto">
                                <a href="javascript:void(0)" class="btn btn-sm btn-square btn-link theme-red"><i class="bi bi-trash"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

                    <!-- footer -->
                    <!-- theming offcanvas-->
<div class="offcanvas offcanvas-end shadow border-0 maxwidth-300" tabindex="-1" id="theming" data-bs-scroll="true" data-bs-backdrop="false" aria-labelledby="theminglabel">
    <div class="offcanvas-header border-bottom">
        <div>
            <h5 class="offcanvas-title" id="theminglabel">Personalize</h5>
            <p class="text-secondary small">Make it more like your own</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <h6 class="offcanvas-title">Colors</h6>
        <p class="text-secondary small mb-4">Change colors of templates</p>
        <div class="row gx-3 mb-3 theme-select">
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-default">
                        <i class="bi bi-arrow-clockwise"></i>
                    </span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-blue">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-blue"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-indigo">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-indigo"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-purple">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-purple"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-pink">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-pink"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-red">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-red"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-orange">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-orange"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-yellow">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-yellow"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-green">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-green"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-teal">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-teal"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-pista">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-pista"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-cyan">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-cyan"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-grey">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-grey"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-brown">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-brown"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-chocolate">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-chocolate"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="theme-black">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-dark"></span>
                </div>
            </div>
        </div>
        <h6 class="offcanvas-title">Backgrounds</h6>
        <p class="text-secondary small mb-4">Change color for background</p>
        <div class="row gx-3 mb-3 theme-background">
            <div class="col-auto">
                <div class="gradient-box text-center mb-2" data-title="bg-default">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-default"><i class="bi bi-arrow-clockwise"></i></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="gradient-box text-center mb-2" data-title="bg-white">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-white"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="gradient-box text-center mb-2" data-title="bg-r-gradient">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-r-gradient"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="gradient-box text-center mb-2" data-title="bg-gradient-1">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-1"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="gradient-box text-center mb-2" data-title="bg-gradient-2">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-2"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="gradient-box text-center mb-2" data-title="bg-gradient-3">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-3"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="gradient-box text-center mb-2" data-title="bg-gradient-4">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-4"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="gradient-box text-center mb-2" data-title="bg-gradient-5">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-5"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="gradient-box text-center mb-2" data-title="bg-gradient-6">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-6"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="gradient-box text-center mb-2" data-title="bg-gradient-7">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-7"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="gradient-box text-center mb-2" data-title="bg-gradient-8">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-8"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="gradient-box text-center mb-2" data-title="bg-gradient-9">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-9"></span>
                </div>
            </div>
            <div class="col-auto">
                <div class="gradient-box text-center mb-2" data-title="bg-gradient-10">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-10"></span>
                </div>
            </div>
        </div>
        <h6 class="offcanvas-title">Sidebar Layout</h6>
        <p class="text-secondary small mb-4">Change sidebar layout style</p>
        <div class="row gx-3 mb-3 sidebar-layout">
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="adminuiux-sidebar-standard" data-bs-toggle="tooltip" title="None">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-default">
                        <i class="bi bi-arrow-clockwise"></i>
                    </span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="adminuiux-sidebar-iconic" data-bs-toggle="tooltip" title="Iconic">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-default">
                        <i class="bi bi-bezier h4"></i>
                    </span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="adminuiux-sidebar-boxed" data-bs-toggle="tooltip" title="Boxed">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-default">
                        <i class="bi bi-box h5"></i>
                    </span>
                </div>
            </div>
            <div class="col-auto">
                <div class="select-box text-center mb-2" data-title="adminuiux-sidebar-boxed adminuiux-sidebar-iconic" data-bs-toggle="tooltip" title="Iconic+Boxed">
                    <span class="avatar avatar-40 rounded-circle mb-2 bg-default">
                        <i class="bi bi-bounding-box h5"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="text-center mb-3">
            <a href="ecommerce-personalization.php" class="btn btn-sm btn-outline-theme">More options <i class="bi bi-arrow-right-short"></i></a>
        </div>
    </div>
</div>
                        <!-- standard footer -->
<footer class="adminuiux-footer has-adminuiux-sidebar mt-auto">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md col-lg py-2"><span class="small">Copyright @2024, Creatively designed by <a href="https://adminuiux.com/" target="_blank">eCommuiux - Adminuiux</a> on Earth ❤️</span></div>
            <div class="col-12 col-md-auto col-lg-auto align-self-center">
                <ul class="nav small">
                    <li class="nav-item"><a class="nav-link" href="help-center.php">Help</a></li>
                    <li class="nav-item">|</li>
                    <li class="nav-item"><a class="nav-link" href="terms-of-use.php">Terms of Use</a></li>
                    <li class="nav-item">|</li>
                    <li class="nav-item"><a class="nav-link" href="privacy-policy.php">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
<!-- theming action-->
<div class="position-fixed bottom-0 end-0 m-3 z-index-5" id="fixedbuttons">
    <button class="btn btn-square btn-theme shadow rounded-circle" type="button" data-bs-toggle="offcanvas" data-bs-target="#theming" aria-controls="theming"><i class="bi bi-palette"></i></button>
    <br>
    <button class="btn btn-theme btn-square shadow mt-2 d-none rounded-circle" id="backtotop"><i class="bi bi-arrow-up"></i></button>
</div>

                            <!-- Page Level js -->
                            <script src="assets/js/ecommerce/ecommerce-dashboard.js"></script>

    </body>


<!-- Mirrored from www.adminuiux.com/adminuiux/ecommerce-uiux/ecommerce-dashboard.php by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 05 Jan 2026 08:47:03 GMT -->
</html>