<!DOCTYPE html>
<html lang="en">
<!-- dir="rtl"-->

<!-- Mirrored from www.adminuiux.com/adminuiux/ecommerce-uiux/ecommerce-customer-details.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 05 Jan 2026 08:48:05 GMT -->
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
            <a class="navbar-brand" href="ecommerce-dashboard.html">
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
                            <div><a class="dropdown-item" href="ecommerce-profile.html"><i data-feather="user" class="avatar avatar-18 me-1"></i> My
                                    Profile</a>
                            </div>
                            <div>
                                <a class="dropdown-item" href="ecommerce-dashboard.html">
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
                                <a class="dropdown-item" href="ecommerce-finance-billing.html">
                                    <i data-feather="dollar-sign" class="avatar avatar-18 me-1"></i> Earning
                                </a>
                            </div>
                            <div>
                                <a class="dropdown-item" href="ecommerce-mysubscription.html">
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
                                <a class="dropdown-item" href="ecommerce-settings.html">
                                    <i data-feather="settings" class="avatar avatar-18 me-1"></i> Account Setting
                                </a>
                            </div>
                            <div>
                                <a class="dropdown-item theme-red" href="ecommerce-login.html">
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
                        <a href="ecommerce-products.html" class="btn btn-sm btn-link text-white">View All</a>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card adminuiux-card mb-3 mb-lg-4">
                            <a href="ecommerce-product-details.html" class="rounded coverimg height-150 mb-2 m-1">
                                <img src="assets/img/ecommerce/image-5.jpg" alt="">
                            </a>
                            <div class="card-body pt-1">
                                <a href="ecommerce-product-details.html" class="style-none">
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
                                        <a href="ecommerce-product-details.html" class="btn btn-square btn-link"><i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card adminuiux-card mb-3 mb-lg-4">
                            <a href="ecommerce-product-details.html" class="rounded coverimg height-150 mb-2 m-1">
                                <img src="assets/img/ecommerce/image-6.jpg" alt="">
                            </a>
                            <div class="card-body pt-1">
                                <a href="ecommerce-product-details.html" class="style-none">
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
                                        <a href="ecommerce-product-details.html" class="btn btn-square btn-link"><i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card adminuiux-card mb-3 mb-lg-4">
                            <a href="ecommerce-product-details.html" class="rounded coverimg height-150 mb-2 m-1">
                                <img src="assets/img/ecommerce/image-7.jpg" alt="">
                            </a>
                            <div class="card-body pt-1">
                                <a href="ecommerce-product-details.html" class="style-none">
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
                                        <a href="ecommerce-product-details.html" class="btn btn-square btn-link"><i class="bi bi-arrow-right"></i></a>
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
                <a href="ecommerce-dashboard.html" class="nav-link">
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
                        <a href="ecommerce-orders.html" class="nav-link">
                            <i class="menu-icon bi bi-luggage"></i>
                            <span class="menu-name">All Orders</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="ecommerce-order-details.html" class="nav-link">
                            <i class="menu-icon bi bi-basket"></i>
                            <span class="menu-name">Order Details</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="ecommerce-order-completed.html" class="nav-link">
                            <i class="menu-icon bi bi-cart-check"></i>
                            <span class="menu-name">Completed Orders</span>
                        </a>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a href="ecommerce-customers.html" class="nav-link">
                    <i class="menu-icon bi bi-people"></i>
                    <span class="menu-name">Customers</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="ecommerce-products.html" class="nav-link">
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
                        <a href="ecommerce-finance-billing.html" class="nav-link">
                            <i class="menu-icon bi bi-receipt-cutoff"></i>
                            <span class="menu-name">Billing</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="ecommerce-finance-invoices.html" class="nav-link">
                            <i class="menu-icon bi bi-receipt"></i>
                            <span class="menu-name">Invoices</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="ecommerce-finance-discounts.html" class="nav-link">
                            <i class="menu-icon bi bi-tags"></i>
                            <span class="menu-name">Discount</span>
                        </a>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a href="ecommerce-integration.html" class="nav-link">
                    <i class="menu-icon bi bi-gear-wide-connected"></i>
                    <span class="menu-name">Integrations</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="ecommerce-settings.html" class="nav-link">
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
                <a href="ecommerce-pages.html" class="nav-link">
                    <i class="menu-icon bi bi-layers"></i>
                    <span class="menu-name">Pages</span>
                    <span class="badge text-bg-primary mx-2">45+</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="ecommerce-personalization.html" class="nav-link">
                    <i class="menu-icon bi bi-palette h4"></i>
                    <span class="menu-name">Personalize <small class="fs-14 bi bi-heart-fill text-danger"></small></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="components.html">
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
                    <a href="ecommerce-subscription-upgrade.html" class="btn btn-sm btn-accent">Upgrade <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="card adminuiux-card shadow-sm border-0">
                <div class="card-body p-2">
                    <div class="row gx-2">
                        <div class="col-12 d-flex justify-content-between">
                            <a href="ecommerce-product-add.html" class="btn btn-square btn-link">
                                <span class="position-relative">
                                    <i data-feather="package"></i>
                                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-warning rounded-circle"><span class="visually-hidden">New alerts</span> </span></span>
                            </a>
                            <a href="ecommerce-calendar.html" class="btn btn-square btn-link"><span class="position-relative">
                                    <i data-feather="calendar"></i>
                                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger rounded-circle"><span class="visually-hidden">New alerts</span> </span></span>
                            </a>
                            <a href="ecommerce-inbox.html" class="btn btn-square btn-link">
                                <i data-feather="inbox"></i>
                            </a>
                            <a href="ecommerce-help-center.html" class="btn btn-square btn-link">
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
                                                <li class="breadcrumb-item bi"><a href="ecommerce-dashboard.html"><i class="bi bi-house-door"></i> Dashboard</a></li>
                                                <li class="breadcrumb-item bi"><a href="ecommerce-customers.html">Customers</a></li>
                                                <li class="breadcrumb-item active bi" aria-current="page">Customer Details</li>
                                            </ol>
                                        </nav>
                                        <h4>Customer Details</h4>
                                    </div>
                                    <div class="col-auto mb-3 mb-md-0">
                                        <a href="ecommerce-customer-edit.html" class="btn btn-square btn-theme"><i class="bi bi-pencil"></i> Edit</a>
                                    </div>
                                </div>
                            </div>

                            <!-- content -->
                            <div class="container mt-3 mt-lg-4 mt-xl-5" id="main-content">
                                <!-- summary -->
                                <div class="row gx-3 gx-lg-4">
                                    <!-- purchase made -->
                                    <div class="col-12 col-md-6 col-xl-3">
                                        <div class="card bg-none mb-3 mb-lg-4">
                                            <div class="card-body">
                                                <div class="row gx-3 align-items-center">
                                                    <div class="col-auto">
                                                        <div class="avatar avatar-50 rounded card">
                                                            <i class="bi bi-bar-chart h5"></i>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <h4 class="fw-medium mb-0">$ 1648.00</h4>
                                                        <p class="small text-secondary">Purchase made</p>
                                                    </div>
                                                    <div class="col-auto">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- wishlist -->
                                    <div class="col-12 col-sm-6 col-xl-3">
                                        <div class="card bg-none mb-3 mb-lg-4">
                                            <div class="card-body">
                                                <div class="row gx-3 align-items-center">
                                                    <div class="col-auto">
                                                        <div class="avatar avatar-50 rounded card">
                                                            <i class="bi bi-heart h5"></i>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <h4 class="fw-medium mb-0">13</h4>
                                                        <p class="small text-secondary">Wishlist Products</p>
                                                    </div>
                                                    <div class="col-auto">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- savings -->
                                    <div class="col-12 col-sm-6 col-xl-3">
                                        <div class="card bg-none mb-3 mb-lg-4">
                                            <div class="card-body">
                                                <div class="row gx-3 align-items-center">
                                                    <div class="col-auto">
                                                        <div class="avatar avatar-50 rounded card">
                                                            <i class="bi bi-tags h5"></i>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <h4 class="fw-medium mb-0">$ 234.00</h4>
                                                        <p class="small text-secondary">Discount saving</p>
                                                    </div>
                                                    <div class="col-auto">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- prime membership -->
                                    <div class="col-12 col-sm-6 col-xl-3">
                                        <div class="card bg-theme-1-subtle theme-yellow mb-3 mb-lg-4">
                                            <div class="card-body">
                                                <div class="row gx-3 align-items-center">
                                                    <div class="col-auto">
                                                        <div class="avatar avatar-50 rounded card bg-theme-1">
                                                            <i class="bi bi-star h5"></i>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <h4 class="fw-medium mb-0">Prime VIP</h4>
                                                        <p class="small opacity-75">Expiry: 26/08/2025</p>
                                                    </div>
                                                    <div class="col-auto">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row gx-3 gx-lg-4">
                                    <!-- customer info-->
                                    <div class="col-12 col-md-5 col-xl-5 col-xxl-3">
                                        <div class=" position-sticky" style="top: 5.5rem;">
                                            <div class="card bg-none position-relative overflow-hidden blur-overlay mb-3 mb-lg-4">
                                                <figure class="coverimg mx-auto mb-3 position-absolute z-index-0 top-0 start-0 h-100 w-100 opacity-25">
                                                    <img src="assets/img/modern-ai-image/user-1.jpg" alt="">
                                                </figure>
                                                <div class="card-body text-center z-index-1">
                                                    <figure class="avatar avatar-120 coverimg rounded-circle mx-auto mb-3">
                                                        <img src="assets/img/modern-ai-image/user-1.jpg" alt="">
                                                    </figure>
                                                    <h5>John Doe</h5>
                                                    <p class="text-theme-1 theme-yellow mb-3 mb-lg-4"><i class="bi bi-star-fill"></i> Prime VIP</p>
                                                    <button class="btn btn-square btn-theme theme-blue mx-1" data-bs-toggle="collapse" data-bs-target="#chatexample" aria-expanded="false" aria-controls="chatexample"><i class="bi bi-chat-dots"></i></button>
                                                    <button class="btn btn-square btn-theme mx-1"><i class="bi bi-telephone"></i></button>
                                                    <button class="btn btn-square btn-theme mx-1"><i class="bi bi-envelope"></i></button>
                                                    <button class="btn btn-square btn-theme mx-1"><i class="bi bi-whatsapp"></i></button>
                                                </div>
                                            </div>
                                            <div class="card bg-none mb-3 mb-lg-4">
                                                <div class="card-body pb-0">
                                                    <h6 class="mb-3">Customer Details</h6>
                                                    <p class="">I love shopping for me and my family.</p>
                                                    <div class="row gx-3 align-items-center mb-3">
                                                        <div class="col-auto">
                                                            <i class="bi bi-cake avatar avatar-50 align-middle rounded card"></i>
                                                        </div>
                                                        <div class="col">
                                                            <p class="small text-secondary mb-0">Birthdate</p>
                                                            <p>28 Jan 2001, 24 years</p>
                                                        </div>
                                                    </div>
                                                    <div class="row gx-3 align-items-center mb-3">
                                                        <div class="col-auto">
                                                            <i class="bi bi-gender-male avatar avatar-50 align-middle rounded card"></i>
                                                        </div>
                                                        <div class="col">
                                                            <p class="small text-secondary mb-0">Gender</p>
                                                            <p>Male</p>
                                                        </div>
                                                    </div>
                                                    <div class="row gx-3 align-items-center mb-3">
                                                        <div class="col-auto">
                                                            <i class="bi bi-envelope avatar avatar-50 align-middle rounded card"></i>
                                                        </div>
                                                        <div class="col">
                                                            <p class="small text-secondary mb-0">Email</p>
                                                            <p>roy@testgmail.com</p>
                                                        </div>
                                                    </div>
                                                    <div class="row gx-3 align-items-center mb-3">
                                                        <div class="col-auto">
                                                            <i class="bi bi-whatsapp avatar avatar-50 align-middle rounded card"></i>
                                                        </div>
                                                        <div class="col">
                                                            <p class="small text-secondary mb-0">Phone</p>
                                                            <p>+820 58023O554A1</p>
                                                        </div>
                                                    </div>
                                                    <div class="row gx-3 align-items-center mb-3">
                                                        <div class="col-auto">
                                                            <i class="bi bi-bag-check avatar avatar-50 align-middle rounded card"></i>
                                                        </div>
                                                        <div class="col">
                                                            <p class="small text-secondary mb-0">Last Order</p>
                                                            <p>$ 250.00 - 4 Items</p>
                                                        </div>
                                                    </div>
                                                    <div class="row gx-3 align-items-center mb-3">
                                                        <div class="col-auto">
                                                            <i class="bi bi-clock avatar avatar-50 align-middle rounded card"></i>
                                                        </div>
                                                        <div class="col">
                                                            <p class="small text-secondary mb-0">Last Visit</p>
                                                            <p>26 Feb 2025 9:00:15 am</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-7 col-xl-7 col-xxl-9 mt-3 mt-lg-0">
                                        <ul class="nav nav-pills justify-content-center mb-3" id="pills-tab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Overview</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Wishlist</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Transactions</button>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="pills-tabContent">
                                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                                                <!-- recently viewed-->
                                                <h6 class="mb-3">Top Viewed</h6>
                                                <div class="swiper swipernav mb-3 mb-lg-4">
                                                    <div class="swiper-wrapper">
                                                        <div class="swiper-slide maxwidth-240">
                                                            <div class="card bg-none">
                                                                <div class="card-body p-3">
                                                                    <div class="row gx-3 mb-3">
                                                                        <div class="col">
                                                                            <span class="badge badge-light text-bg-theme-1 theme-blue"><i class="bi bi-eye"></i> 15 Views</span>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                        </div>
                                                                    </div>
                                                                    <figure class="coverimg height-140 w-100 rounded mb-3">
                                                                        <img src="assets/img/ecommerce/image-6.jpg" alt="">
                                                                    </figure>
                                                                    <p class="small text-secondary mb-2">Households > Furniture</p>
                                                                    <h6 class="text-truncated mb-2">Sofa Coco Single designer</h6>
                                                                    <h4>$ 120.00</h4>

                                                                    <div class="row gx-3 align-items-center">
                                                                        <div class="col"><span class="small text-secondary"><i class="bi bi-tag"></i> 8% OFF</span></div>
                                                                        <div class="col-auto">
                                                                            <p class="text-theme-1 theme-green"><i class="bi bi-bag-check"></i> Purchased</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="swiper-slide maxwidth-240">
                                                            <div class="card bg-none">
                                                                <div class="card-body p-3">
                                                                    <div class="row gx-3 mb-3">
                                                                        <div class="col">
                                                                            <span class="badge badge-light text-bg-theme-1 theme-blue"><i class="bi bi-eye"></i> 3 Views</span>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <i class="bi bi-heart-fill text-danger" data-bs-toggle="tooltip" title="Added to Wishlist"></i>
                                                                        </div>
                                                                    </div>
                                                                    <figure class="coverimg height-140 w-100 rounded mb-3">
                                                                        <img src="assets/img/ecommerce/image-9.jpg" alt="">
                                                                    </figure>
                                                                    <p class="small text-secondary mb-2">Fashion > Footwear > Woman</p>
                                                                    <h6 class="text-truncated mb-2">Sandal HighHeels Woman darkblue</h6>
                                                                    <h4>$ 32.00</h4>

                                                                    <div class="row gx-3 align-items-center">
                                                                        <div class="col"><span class="small text-secondary"><i class="bi bi-tag"></i> $5.00 OFF</span></div>
                                                                        <div class="col-auto">
                                                                            <button class="btn btn-sm btn-theme"><i class="bi bi-send"></i> Reminder</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="swiper-slide maxwidth-240">
                                                            <div class="card bg-none">
                                                                <div class="card-body p-3">
                                                                    <div class="row gx-3 mb-3">
                                                                        <div class="col">
                                                                            <span class="badge badge-light text-bg-theme-1 theme-blue" data-bs-toggle="tooltip" title="Customer Views"><i class="bi bi-eye"></i> 18 </span>
                                                                            <span class="badge badge-light text-bg-theme-1 theme-green"><i class="bi bi-bag"></i> In Cart</span>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <i class="bi bi-heart-fill text-danger" data-bs-toggle="tooltip" title="Added to Wishlist"></i>
                                                                        </div>
                                                                    </div>
                                                                    <figure class="coverimg height-140 w-100 rounded mb-3">
                                                                        <img src="assets/img/ecommerce/image-10.jpg" alt="">
                                                                    </figure>
                                                                    <p class="small text-secondary mb-2">Fashion > Footwear > Woman</p>
                                                                    <h6 class="text-truncated mb-2">Sandal Double Belt Woman darkblue</h6>
                                                                    <h4>$ 23.00 <small class="fs-12 lh-14 fw-normal text-theme-1 theme-red">2 Items in Stock</small></h4>

                                                                    <div class="row gx-3 align-items-center">
                                                                        <div class="col"><span class="small text-secondary"><i class="bi bi-tag"></i> 10% OFF</span></div>
                                                                        <div class="col-auto">
                                                                            <button class="btn btn-sm btn-theme"><i class="bi bi-bag-check"></i> Reminder</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="swiper-slide maxwidth-240">
                                                            <div class="card bg-none">
                                                                <div class="card-body p-3">
                                                                    <div class="row gx-3 mb-3">
                                                                        <div class="col">
                                                                            <span class="badge badge-light text-bg-theme-1 theme-blue"><i class="bi bi-eye"></i> 3 Views</span>
                                                                        </div>
                                                                        <div class="col-auto">
                                                                            <!-- <i class="bi bi-heart-fill text-danger" data-bs-toggle="tooltip" title="Added to Wishlist"></i> -->
                                                                        </div>
                                                                    </div>
                                                                    <figure class="coverimg height-140 w-100 rounded mb-3">
                                                                        <img src="assets/img/ecommerce/image-5.jpg" alt="">
                                                                    </figure>
                                                                    <p class="small text-secondary mb-2">Fashion > Jewelry > Woman</p>
                                                                    <h6 class="text-truncated mb-2">Bracelet Platinum Woman Stylish</h6>
                                                                    <h4>$ 65.00</h4>

                                                                    <div class="row gx-3 align-items-center">
                                                                        <div class="col"><span class="small text-secondary"><i class="bi bi-tag"></i> 10% OFF</span></div>
                                                                        <div class="col-auto">
                                                                            <button class="btn btn-sm btn-theme"><i class="bi bi-send"></i> Reminder</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- order items-->
                                                <h6 class="mb-3">Orders (2 Items)</h6>
                                                <div class="list-group bg-none mb-3 mb-lg-4">
                                                    <a href="ecommerce-order-details.html" class="list-group-item list-group-action py-lg-3">
                                                        <!-- order status -->
                                                        <div class="row gx-3 align-items-center mb-3">
                                                            <div class="col">
                                                                <span class="badge badge-light text-bg-theme-1 theme-green">Accepted</span>
                                                            </div>
                                                            <div class="col-auto">
                                                                <div class="btn btn-sm btn-link"><span>View</span> <i class="bi bi-arrow-right align-middle"></i></div>
                                                            </div>
                                                        </div>
                                                        <ul class="progress-stepbar mb-3 mb-lg-4">
                                                            <li class="completed"><span>Ordered</span></li>
                                                            <li class="stop"><span>Accepted</span></li>
                                                            <li class=""><span>Ready</span></li>
                                                            <li class=" "><span>Shipped</span></li>
                                                            <li><span>Delivered</span></li>
                                                        </ul>
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-6 col-lg mb-3 mb-lg-0">
                                                                <h6 class="mb-0">$ 265.00</h6>
                                                                <p class="small text-secondary">#OR55213453</p>
                                                            </div>
                                                            <div class="col-6 col-lg mb-3 mb-lg-0">
                                                                <p class="mb-0">26 Jan 2025</p>
                                                                <p class="small text-secondary">5 Items</p>
                                                            </div>
                                                            <div class="col-6 col-lg mb-3 mb-lg-0">
                                                                <p class="mb-0">30 Jan 2025</p>
                                                                <p class="small text-secondary">Expected Delivery</p>
                                                            </div>
                                                            <div class="col-auto col-lg-3 mb-3 mb-lg-0 text-end avatar-group">
                                                                <figure class="avatar avatar-40 coverimg rounded" data-bs-toggle="tooltip" title="Bracelet women Platinum">
                                                                    <img src="assets/img/ecommerce/image-5.jpg" alt="">
                                                                </figure>
                                                                <figure class="avatar avatar-40 coverimg rounded" data-bs-toggle="tooltip" title="Sendal women Platinum">
                                                                    <img src="assets/img/ecommerce/image-10.jpg" alt="">
                                                                </figure>
                                                                <div class="avatar avatar-40 bg-theme-accent-1 rounded" data-bs-toggle="tooltip" data-bs-html="true" title="Lightbulb WiFi connect<br>Lipsticks<br>Bag Vincent Toil">
                                                                    <p>+3</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <a href="ecommerce-order-completed.html" class="list-group-item py-lg-3">
                                                        <div class="row gx-3 align-items-center mb-3">
                                                            <div class="col">
                                                                <span class="badge badge-light text-bg-theme-1 theme-grey">Completed</span>
                                                            </div>
                                                            <div class="col-auto">
                                                                <div class="btn btn-sm btn-link"><span>View</span> <i class="bi bi-arrow-right align-middle"></i></div>
                                                            </div>
                                                        </div>
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-6 col-lg mb-3 mb-lg-0">
                                                                <h6 class="mb-0">$ 134.00</h6>
                                                                <p class="small text-secondary">#OR55213453</p>
                                                            </div>
                                                            <div class="col-6 col-lg mb-3 mb-lg-0">
                                                                <p class="mb-0">30 Feb 2025</p>
                                                                <p class="small text-secondary">2 Items</p>
                                                            </div>
                                                            <div class="col-6 col-lg mb-3 mb-lg-0">
                                                                <p class="mb-0">5 Mar 2025</p>
                                                                <p class="small text-secondary">Expected Delivery</p>
                                                            </div>
                                                            <div class="col-auto mb-3 mb-lg-0 col-lg-3 text-end avatar-group">
                                                                <figure class="avatar avatar-40 coverimg rounded" data-bs-toggle="tooltip" title="Sofa Single Coco">
                                                                    <img src="assets/img/ecommerce/image-6.jpg" alt="">
                                                                </figure>
                                                                <figure class="avatar avatar-40 coverimg rounded" data-bs-toggle="tooltip" title="High Heels Footwear">
                                                                    <img src="assets/img/ecommerce/image-9.jpg" alt="">
                                                                </figure>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>

                                                <!-- address -->
                                                <h6 class="mb-3">Customer Address</h6>
                                                <div class="row gx-3 gx-lg-4">
                                                    <div class="col-12 col-lg">
                                                        <div class="card bg-none mb-3 mb-lg-4">
                                                            <div class="card-body">
                                                                <p class="mb-3 fw-medium"><i class="bi bi-house-door me-1"></i> Home</p>
                                                                <p class="text-secondary">Test data 103909 Witamer CR, Niagara Falls, NY 14305,<br>United States</p>
                                                                <button class="btn btn-sm btn-link">Locate <i class="bi bi-arrow-right"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-lg">
                                                        <div class="card bg-none mb-3 mb-lg-4">
                                                            <div class="card-body">
                                                                <p class="mb-3 fw-medium"><i class="bi bi-buildings me-1"></i> Office</p>
                                                                <p class="text-secondary">Test data 103909 Witamer CR, Niagara Falls, NY 14305,<br>United States</p>
                                                                <button class="btn btn-sm btn-link">Locate <i class="bi bi-arrow-right"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- payment -->
                                                <h6 class="mb-3">Payment Method</h6>
                                                <div class="row gx-3 gx-lg-4">
                                                    <div class="col-12 col-lg-6 mb-3 mb-lg-4">
                                                        <div class="card bg-none mb-2">
                                                            <div class="card-body">
                                                                <p class="mb-3 fw-medium"><i class="bi bi-globe me-1"></i> Net Banking</p>
                                                                <p class="text-secondary mb-1">AmericaSpice Bank</p>
                                                                <p class="text-secondary mb-1">A/C: 200525XXXXXX5524</p>
                                                                <p class="text-secondary">16 Transactions</p>
                                                            </div>
                                                        </div>
                                                        <p class="small text-secondary text-truncated text-center">Last Transaction: $ 265.00 <i class="bi bi-check-all text-theme-1 theme-green"></i></p>
                                                    </div>
                                                    <div class="col-12 col-lg-6 mb-3 mb-lg-4">
                                                        <div class="swiper swipernav">
                                                            <div class="swiper-wrapper">
                                                                <div class="swiper-slide maxwidth-240">
                                                                    <div class="card position-relative blur-overlay overflow-hidden w-100 mb-2">
                                                                        <div class="coverimg top-0 start-0 h-100 w-100 position-absolute z-index-0 opacity-75">
                                                                            <img src="assets/img/ecommerce/image-4.jpg" alt="">
                                                                        </div>
                                                                        <div class="card-body text-dark z-index-1 p-3">
                                                                            <div class="row align-items-center mb-3">
                                                                                <div class="col-auto align-self-center"><i class="bi bi-credit-card fs-5"></i></div>
                                                                                <div class="col text-end">
                                                                                    <p class="lh-14"><span class="fs-12 opacity-50">City Bank</span><br><small>Credit Card</small></p>
                                                                                </div>
                                                                            </div>
                                                                            <p class="h6 my-3">000 0000 0001 54659</p>
                                                                            <div class="row">
                                                                                <div class="col-auto">
                                                                                    <p class="lh-20"><span class="fs-12 opacity-50">Expiry</span><br><span>09/023</span></p>
                                                                                </div>
                                                                                <div class="col text-end">
                                                                                    <p class="lh-20"><span class="fs-12 opacity-50">Card Holder</span><br><span>adminuiux</span></p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <p class="small text-secondary text-truncated text-center">Last Transaction: $ 36.00 <i class="bi bi-check-all text-theme-1 theme-green"></i></p>
                                                                </div>
                                                                <div class="swiper-slide maxwidth-240">
                                                                    <div class="card adminuiux-card bg-theme-1 theme-blue overflow-hidden w-100 mb-2">
                                                                        <div class="card-body p-3">
                                                                            <div class="row align-items-center mb-3">
                                                                                <div class="col-auto align-self-center"><i class="bi bi-credit-card fs-5"></i></div>
                                                                                <div class="col text-end">
                                                                                    <p class="lh-14"><span class="fs-12 opacity-50">City Bank</span><br><small>Credit Card</small></p>
                                                                                </div>
                                                                            </div>
                                                                            <p class="h6 my-3">000 0000 0001 546598</p>
                                                                            <div class="row">
                                                                                <div class="col-auto">
                                                                                    <p class="lh-20"><span class="fs-12 opacity-50">Expiry</span><br><span>09/023</span></p>
                                                                                </div>
                                                                                <div class="col text-end">
                                                                                    <p class="lh-20"><span class="fs-12 opacity-50">Card Holder</span><br><span>adminuiux</span></p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <p class="small text-secondary text-truncated text-center">Last Transaction: $ 54.00 <i class="bi bi-x-circle text-theme-1 theme-red"></i></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">

                                                <div class="row gx-3 gx-lg-4">
                                                    <div class="col-12 col-md-6 col-xxl-4">
                                                        <div class="card bg-none mb-3 mb-lg-4">
                                                            <div class="card-body p-3">
                                                                <div class="row gx-3 mb-3">
                                                                    <div class="col">
                                                                        <span class="badge badge-light text-bg-theme-1 theme-blue"><i class="bi bi-eye"></i> 15 Views</span>
                                                                    </div>
                                                                    <div class="col-auto">
                                                                        <i class="bi bi-heart-fill text-danger" data-bs-toggle="tooltip" title="Added to Wishlist"></i>
                                                                    </div>
                                                                </div>
                                                                <figure class="coverimg height-140 w-100 rounded mb-3">
                                                                    <img src="assets/img/ecommerce/image-6.jpg" alt="">
                                                                </figure>
                                                                <p class="small text-secondary text-truncated mb-2">Households > Furniture</p>
                                                                <h6 class="text-truncated mb-2">Sofa Coco Single designer</h6>
                                                                <h4>$ 120.00</h4>

                                                                <div class="row gx-3 align-items-center">
                                                                    <div class="col"><span class="small text-secondary"><i class="bi bi-tag"></i> 8% OFF</span></div>
                                                                    <div class="col-auto">
                                                                        <p class="text-theme-1 theme-green"><i class="bi bi-bag-check"></i> Purchased</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6 col-xxl-4">
                                                        <div class="card bg-none mb-3 mb-lg-4">
                                                            <div class="card-body p-3">
                                                                <div class="row gx-3 mb-3">
                                                                    <div class="col">
                                                                        <span class="badge badge-light text-bg-theme-1 theme-blue"><i class="bi bi-eye"></i> 3 Views</span>
                                                                    </div>
                                                                    <div class="col-auto">
                                                                        <i class="bi bi-heart-fill text-danger" data-bs-toggle="tooltip" title="Added to Wishlist"></i>
                                                                    </div>
                                                                </div>
                                                                <figure class="coverimg height-140 w-100 rounded mb-3">
                                                                    <img src="assets/img/ecommerce/image-9.jpg" alt="">
                                                                </figure>
                                                                <p class="small text-secondary text-truncated mb-2">Fashion > Footwear > Woman</p>
                                                                <h6 class="text-truncated mb-2">Sandal HighHeels Woman darkblue</h6>
                                                                <h4>$ 32.00</h4>

                                                                <div class="row gx-3 align-items-center">
                                                                    <div class="col"><span class="small text-secondary"><i class="bi bi-tag"></i> $5.00 OFF</span></div>
                                                                    <div class="col-auto">
                                                                        <button class="btn btn-sm btn-theme"><i class="bi bi-send"></i> Reminder</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6 col-xxl-4">
                                                        <div class="card bg-none mb-3 mb-lg-4">
                                                            <div class="card-body p-3">
                                                                <div class="row gx-3 mb-3">
                                                                    <div class="col">
                                                                        <span class="badge badge-light text-bg-theme-1 theme-blue" data-bs-toggle="tooltip" title="Customer Views"><i class="bi bi-eye"></i> 18 </span>
                                                                        <span class="badge badge-light text-bg-theme-1 theme-green"><i class="bi bi-bag"></i> In Cart</span>
                                                                    </div>
                                                                    <div class="col-auto">
                                                                        <i class="bi bi-heart-fill text-danger" data-bs-toggle="tooltip" title="Added to Wishlist"></i>
                                                                    </div>
                                                                </div>
                                                                <figure class="coverimg height-140 w-100 rounded mb-3">
                                                                    <img src="assets/img/ecommerce/image-10.jpg" alt="">
                                                                </figure>
                                                                <p class="small text-secondary text-truncated mb-2">Fashion > Footwear > Woman</p>
                                                                <h6 class="text-truncated mb-2">Sandal Double Belt Woman darkblue</h6>
                                                                <h4>$ 23.00 <small class="fs-12 lh-14 fw-normal text-theme-1 theme-red">2 Items in Stock</small></h4>

                                                                <div class="row gx-3 align-items-center">
                                                                    <div class="col"><span class="small text-secondary"><i class="bi bi-tag"></i> 10% OFF</span></div>
                                                                    <div class="col-auto">
                                                                        <button class="btn btn-sm btn-theme"><i class="bi bi-bag-check"></i> Reminder</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6 col-xxl-4">
                                                        <div class="card bg-none mb-3 mb-lg-4">
                                                            <div class="card-body p-3">
                                                                <div class="row gx-3 mb-3">
                                                                    <div class="col">
                                                                        <span class="badge badge-light text-bg-theme-1 theme-blue"><i class="bi bi-eye"></i> 3 Views</span>
                                                                    </div>
                                                                    <div class="col-auto">
                                                                        <i class="bi bi-heart-fill text-danger" data-bs-toggle="tooltip" title="Added to Wishlist"></i>
                                                                    </div>
                                                                </div>
                                                                <figure class="coverimg height-140 w-100 rounded mb-3">
                                                                    <img src="assets/img/ecommerce/image-5.jpg" alt="">
                                                                </figure>
                                                                <p class="small text-secondary text-truncated mb-2">Fashion > Jewelry > Woman</p>
                                                                <h6 class="text-truncated mb-2">Bracelet Platinum Woman Stylish</h6>
                                                                <h4>$ 65.00</h4>

                                                                <div class="row gx-3 align-items-center">
                                                                    <div class="col"><span class="small text-secondary"><i class="bi bi-tag"></i> 10% OFF</span></div>
                                                                    <div class="col-auto">
                                                                        <button class="btn btn-sm btn-theme"><i class="bi bi-send"></i> Reminder</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab" tabindex="0">
                                                <div class="card bg-none mb-3 mb-lg-4">
                                                    <div class="card-body p-3">
                                                        <div class="row gx-3 align-items-center">
                                                            <div class="col-auto mb-3 mb-lg-2">
                                                                <div class="avatar avatar-50 rounded card"><i class="bi bi-bank"></i></div>
                                                            </div>
                                                            <div class="col-7 col-xl-4 mb-3 mb-lg-2">
                                                                <h6 class="mb-0">All Transactions</h6>
                                                                <p class="small text-secondary">Failed <span class="fw-bold">2</span> transactions</p>
                                                            </div>
                                                            <div class="col"></div>
                                                            <div class="col-6 col-lg-6 col-xl-auto mb-3 mb-lg-2">
                                                                <div class="input-group">
                                                                    <span class="input-group-text bg-none"><i class="bi bi-search"></i></span>
                                                                    <input class="form-control pe-0 bg-none" type="search" placeholder="Search order...">
                                                                </div>
                                                            </div>
                                                            <div class="col-6 col-lg-6 col-xl-auto mb-3 mb-lg-2">
                                                                <select class="form-select bg-none">
                                                                    <option>All</option>
                                                                    <option>New orders</option>
                                                                    <option>Processed</option>
                                                                    <option>Delivered</option>
                                                                    <option>Return</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <table class="table" id="dataTable">
                                                            <thead>
                                                                <tr>
                                                                    <th>Transaction ID</th>
                                                                    <th>Product(s)</th>
                                                                    <th>Type</th>
                                                                    <th>Price/Discount</th>
                                                                    <th>Date-Time</th>
                                                                    <th>Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">TRF5552665366</p>
                                                                        <p class="small text-secondary">#ODR115234</p>
                                                                    </td>
                                                                    <td class="avatar-group">
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bracelet Platinum Woman">
                                                                            <img src="assets/img/ecommerce/image-5.jpg" alt="">
                                                                        </div>
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bulb WiFi Connect">
                                                                            <img src="assets/img/ecommerce/image-8.jpg" alt="">
                                                                        </div>
                                                                        <div class="avatar avatar-50 rounded bg-theme-1" data-bs-toggle="tooltip" data-bs-title="Sofa coco color single<br>Table Wooden 4 Chair" data-bs-html="true">
                                                                            <p class="fw-normal">+2</p>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">Canada</p>
                                                                        <p class="small text-secondary">Shipping</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">$ 65.00 </p>
                                                                        <p class="small text-secondary text-truncated">$ 10.00, <i class="bi bi-tag"></i> 8%</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">25 March 2025</p>
                                                                        <p class="small text-secondary text-truncated">12:13:00 PM</p>
                                                                    </td>
                                                                    <td><span class="badge badge-light text-bg-success">Success</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">TRF555266585</p>
                                                                        <p class="small text-secondary">#ODR1151231</p>
                                                                    </td>
                                                                    <td class="avatar-group">
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bracelet Platinum Woman">
                                                                            <img src="assets/img/ecommerce/image-14.jpg" alt="">
                                                                        </div>
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bulb WiFi Connect">
                                                                            <img src="assets/img/ecommerce/image-13.jpg" alt="">
                                                                        </div>
                                                                        <div class="avatar avatar-50 rounded bg-theme-1" data-bs-toggle="tooltip" data-bs-title="Sofa coco color single<br>Table Wooden 4 Chair" data-bs-html="true">
                                                                            <p class="fw-normal">+1</p>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">Brazil</p>
                                                                        <p class="small text-secondary">Shipping</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">$ 65.00</p>
                                                                        <p class="small text-secondary text-truncated">$ 10.00, <i class="bi bi-tag"></i> 8%</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">15 March 2025</p>
                                                                        <p class="small text-secondary text-truncated">06:15:00 AM</p>
                                                                    </td>
                                                                    <td><span class="badge badge-light text-bg-success">Success</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">TRF685261256</p>
                                                                        <p class="small text-secondary"><a href="ecommerce-order-completed.html" class="style-none theme-grey" data-bs-toggle="tooltip" title="Order Completed">
                                                                                <span class="p-1 bg-theme-1 rounded-circle align-middle d-inline-block"></span> #ODR1156436
                                                                            </a></p>
                                                                    </td>
                                                                    <td class="avatar-group">
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bracelet Platinum Woman">
                                                                            <img src="assets/img/ecommerce/image-6.jpg" alt="">
                                                                        </div>
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bulb WiFi Connect">
                                                                            <img src="assets/img/ecommerce/image-9.jpg" alt="">
                                                                        </div>
                                                                        <div class="avatar avatar-50 rounded bg-theme-1" data-bs-toggle="tooltip" data-bs-title="Sofa coco color single<br>Table Wooden 4 Chair" data-bs-html="true">
                                                                            <p class="fw-normal">+2</p>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">France</p>
                                                                        <p class="small text-secondary">Shipping</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">$ 65.00</p>
                                                                        <p class="small text-secondary text-truncated">$ 12.00, <i class="bi bi-tag"></i> 10%</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">14 March 2025</p>
                                                                        <p class="small text-secondary text-truncated">12:13:00 PM</p>
                                                                    </td>
                                                                    <td><span class="badge badge-light text-bg-success">Success</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">TRF55526672</p>
                                                                        <p class="small text-secondary">#ODR111524</p>
                                                                    </td>
                                                                    <td class="avatar-group">
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bracelet Platinum Woman">
                                                                            <img src="assets/img/ecommerce/image-8.jpg" alt="">
                                                                        </div>
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bulb WiFi Connect">
                                                                            <img src="assets/img/ecommerce/image-7.jpg" alt="">
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">Spain</p>
                                                                        <p class="small text-secondary">Shipping</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">$ 65.00</p>
                                                                        <p class="small text-secondary text-truncated">$ 10.00, <i class="bi bi-tag"></i> 8%</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">6 March 2025</p>
                                                                        <p class="small text-secondary text-truncated">1:13:00 AM</p>
                                                                    </td>
                                                                    <td><span class="badge badge-light text-bg-success">Success</span>
                                                                    </td>
                                                                </tr>
                                                                <tr class="theme-red">
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">TRF55526864</p>
                                                                        <p class="small text-secondary">#ODR11958</p>
                                                                    </td>
                                                                    <td class="avatar-group">
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bracelet Platinum Woman">
                                                                            <img src="assets/img/ecommerce/image-10.jpg" alt="">
                                                                        </div>
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bulb WiFi Connect">
                                                                            <img src="assets/img/ecommerce/image-12.jpg" alt="">
                                                                        </div>
                                                                        <div class="avatar avatar-50 rounded bg-theme-1" data-bs-toggle="tooltip" data-bs-title="Sofa coco color single<br>Table Wooden 4 Chair" data-bs-html="true">
                                                                            <p class="fw-normal">+1</p>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">Austria</p>
                                                                        <p class="small text-secondary">Shipping</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">$ 65.00</p>
                                                                        <p class="small text-secondary text-truncated">$ 11.00, <i class="bi bi-tag"></i> 9%</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">4 March 2025</p>
                                                                        <p class="small text-secondary text-truncated">06:13:00 PM</p>
                                                                    </td>
                                                                    <td><span class="badge badge-light text-bg-theme-1 theme-red">Failed</span>
                                                                    </td>
                                                                </tr>
                                                                <tr class="theme-red">
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">TRF55526569</p>
                                                                        <p class="small text-secondary">#ODR115756</p>
                                                                    </td>
                                                                    <td class="avatar-group">
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bracelet Platinum Woman">
                                                                            <img src="assets/img/ecommerce/image-7.jpg" alt="">
                                                                        </div>
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bulb WiFi Connect">
                                                                            <img src="assets/img/ecommerce/image-9.jpg" alt="">
                                                                        </div>
                                                                        <div class="avatar avatar-50 rounded bg-theme-1" data-bs-toggle="tooltip" data-bs-title="Sofa coco color single<br>Table Wooden 4 Chair" data-bs-html="true">
                                                                            <p class="fw-normal">+3</p>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">Canada</p>
                                                                        <p class="small text-secondary">Shipping</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">$ 65.00 </p>
                                                                        <p class="small text-secondary text-truncated">$ 8.00, <i class="bi bi-tag"></i> 6%</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">2 March 2025</p>
                                                                        <p class="small text-secondary text-truncated">04:13:00 PM</p>
                                                                    </td>
                                                                    <td>
                                                                        <span class="badge badge-light text-bg-danger">Failed</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">TRF755524215</p>
                                                                        <p class="small text-secondary"><a href="ecommerce-order-details.html" class="style-none theme-blue" data-bs-toggle="tooltip" title="Order Details">
                                                                                <span class="p-1 bg-theme-1 rounded-circle align-middle d-inline-block"></span> #ODR114258</a></p>
                                                                    </td>
                                                                    <td class="avatar-group">
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bracelet Platinum Woman">
                                                                            <img src="assets/img/ecommerce/image-7.jpg" alt="">
                                                                        </div>
                                                                        <div class="avatar avatar-50 rounded coverimg" data-bs-toggle="tooltip" title="Bulb WiFi Connect">
                                                                            <img src="assets/img/ecommerce/image-2.jpg" alt="">
                                                                        </div>
                                                                        <div class="avatar avatar-50 rounded bg-theme-1" data-bs-toggle="tooltip" data-bs-title="Sofa coco color single<br>Table Wooden 4 Chair" data-bs-html="true">
                                                                            <p class="fw-normal">+1</p>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">USA</p>
                                                                        <p class="small text-secondary">Shipping</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">$ 65.00</p>
                                                                        <p class="small text-secondary text-truncated">$ 7.00, <i class="bi bi-tag"></i> 5%</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="mb-0 text-truncated">8 Feb 2025</p>
                                                                        <p class="small text-secondary text-truncated">11:13:00 PM</p>
                                                                    </td>
                                                                    <td>
                                                                        <span class="badge badge-light text-bg-success">Success</span>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </main>
                </div>
                <div class="position-fixed bottom-0 end-0 mx-5 z-index-9">
                    <div class="maxwidth-300 collapse me-4" id="chatexample">
                        <div class="card adminuiux-card shadow overflow-hidden mb-3">
                            <div class="card-header py-2">
                                <div class="row gx-3 align-items-center">
                                    <div class="col">
                                        <h6>Chat with Joh Doe</h6>
                                    </div>
                                    <div class="col-auto">
                                        <button class="btn btn-sm btn-square btn-link theme-grey" data-bs-toggle="collapse" data-bs-target="#chatexample" aria-expanded="false" aria-controls="chatexample"><i class="bi bi-x-lg"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body overflow-auto height-dynamic" style="--h-dynamic: 400px">
                                <div class="chat-list small">
                                    <div class="collapse" id="searchchat">
                                        <div class="mb-3">
                                            <div class="input-group"><input type="search" class="form-control" placeholder="Search in chat... " value=""> <button class="btn btn-square btn-theme theme-red" data-bs-toggle="collapse" data-bs-target="#searchchat"><i class="bi bi-x"></i></button></div>
                                        </div>
                                    </div>
                                    <div class="row no-margin left-chat">
                                        <div class="col-12">
                                            <div class="chat-block">
                                                <div class="row gx-3">
                                                    <div class="col">
                                                        <p class="small mb-2"><a href="#" class="style-none">Alex Smith</a></p>
                                                        <p>Hi!</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <p class="text-secondary small time"><i class="bi bi-check"></i> 9:00 pm</p>
                                        </div>
                                    </div>
                                    <div class="row no-margin right-chat">
                                        <div class="col-12">
                                            <div class="chat-block">
                                                <div class="row gx-3">
                                                    <div class="col">Hi!<br>Yes please tell us your query.</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 text-end">
                                            <p class="text-secondary small time"><i class="bi bi-check"></i> 9:10 pm</p>
                                        </div>
                                    </div>
                                    <div class="row justify-content-center text-center">
                                        <div class="col-auto text-center">
                                            <div class="alert alert-light small mx-auto py-1 mb-3">26 November 2024</div>
                                        </div>
                                    </div>
                                    <div class="row no-margin left-chat">
                                        <div class="col-12">
                                            <div class="chat-block">
                                                <div class="row gx-3">
                                                    <div class="col">
                                                        <p class="small mb-2"><a href="#" class="style-none">John Doe</a></p>Adminuiux is amazing and we thank you. How can we buy?
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <p class="text-secondary small time"><i class="bi bi-check-all text-primary"></i> 8:00 pm</p>
                                        </div>
                                    </div>
                                    <div class="row no-margin right-chat first">
                                        <div class="col-12">
                                            <div class="chat-block">
                                                <div class="row gx-3">
                                                    <div class="col">
                                                        <div class="position-relative mb-2 figure">
                                                            <div class="position-absolute end-0 top-0">
                                                                <button class="btn btn-square btn-theme m-2"><i class="bi bi-download"></i></button>
                                                            </div>
                                                            <img src="assets/img/ecommerce/image-1.jpg" alt="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row no-margin right-chat">
                                        <div class="col-12">
                                            <div class="chat-block">
                                                <div class="row gx-3">
                                                    <div class="col">Thank you too. You can buy it from preview page and click on buy now.</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 text-end">
                                            <p class="text-secondary small time"><i class="bi bi-check-all text-primary"></i> 8:00 pm</p>
                                        </div>
                                    </div>
                                    <div class="row justify-content-center text-center">
                                        <div class="col-auto text-center">
                                            <div class="alert alert-light small mx-auto py-1 mb-3">27 November 2024</div>
                                        </div>
                                    </div>
                                    <div class="row no-margin left-chat first">
                                        <div class="col-12">
                                            <div class="chat-block">
                                                <div class="row gx-3">
                                                    <div class="col">
                                                        <p class="small mb-2"><a href="#" class="style-none">Ms. Jully CTO</a></p>
                                                        <div class="position-relative figure">
                                                            <video src="https://adminuiux.com/adminuiux/adminuiux.mp4" controls="" preload="none" class="mb-0"></video>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row no-margin left-chat">
                                        <div class="col-12">
                                            <div class="chat-block">
                                                <div class="row gx-3">
                                                    <div class="col">We also love this small presentation.</div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <p class="text-secondary small time"><i class="bi bi-check-all text-primary"></i> 8:00 pm</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row no-margin right-chat">
                                        <div class="col-12">
                                            <div class="chat-block">
                                                <div class="row gx-3">
                                                    <div class="col">
                                                        <p>Ohh... Thats great. Adminuiux is HTML template can be used in various business domains like SAAS, CRM, Content Management, Manufacturing, inventory, IT, administration etc.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 text-end">
                                            <p class="text-secondary small time"><i class="bi bi-check-all text-primary"></i> 8:00 pm</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-none">
                                <div class="input-group">
                                    <button class="btn btn-square btn-link rounded-circle"><i class="bi bi-paperclip"></i></button>
                                    <input class="form-control rounded mx-2" placeholder="Type your message... " value="">
                                    <button class="btn btn-square btn-link rounded-circle" type="button"><i class="bi bi-send"></i></button>
                                </div>
                            </div>
                        </div>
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
                        <p class="small mb-2"><a href="ecommerce-profile.html">Alex Smith</a>, <a href="ecommerce-profile.html">John McMillan</a> and <span class="fw-medium">36 others</span> are also ordered from same website</p>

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
                        <p class="small mb-2"><a href="ecommerce-profile.html">Jack Mario</a> commented: "This one is most usable design with great user experience. w..."</p>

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
                    <p class="small mb-2">Your subscription going to expire soon. Please <a href="ecommerce-subscription.html">upgrade</a> to get service interrupt free.</p>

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
                        <p class="small mb-2"><a href="ecommerce-invoices.html">Roberto Carlos</a> has requested to send $120.00 money.</p>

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
                        <p class="small mb-2"><a href="profile.html">The AdminUIUX</a> commented: "Thank you so much for this deep view at Adminuiux..."</p>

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
            <a href="ecommerce-personalization.html" class="btn btn-sm btn-outline-theme">More options <i class="bi bi-arrow-right-short"></i></a>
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
                    <li class="nav-item"><a class="nav-link" href="help-center.html">Help</a></li>
                    <li class="nav-item">|</li>
                    <li class="nav-item"><a class="nav-link" href="terms-of-use.html">Terms of Use</a></li>
                    <li class="nav-item">|</li>
                    <li class="nav-item"><a class="nav-link" href="privacy-policy.html">Privacy Policy</a></li>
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

    </body>


<!-- Mirrored from www.adminuiux.com/adminuiux/ecommerce-uiux/ecommerce-customer-details.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 05 Jan 2026 08:48:06 GMT -->
</html>