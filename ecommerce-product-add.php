<?php

require_once 'db_conn.php'; // your database connection

$message = '';

if(isset($_POST['add_product'])){

    // Get values directly from POST
    $category     = $_POST['category'];
    $sub_category = $_POST['sub_category'];
    $name         = $_POST['name'];
    $stock        = (int)$_POST['stock'];
    $orders       = (int)$_POST['orders'];
    $sales        = (int)$_POST['sales'];
    $price        = (float)$_POST['price'];
    $discount     = (float)$_POST['discount'];
    $status       = $_POST['status'];
    $description  = $_POST['description'];

    // Handle file upload
    $image_name = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $target_dir = "uploads/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $image_name = time().'_'.basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir.$image_name);
    }

    // Insert into DB
    $sql = "INSERT INTO products 
    (category, sub_category, name, stock, orders, sales, price, discount, status, image, description) 
    VALUES 
    ('$category', '$sub_category', '$name', $stock, $orders, $sales, $price, $discount, '$status', '$image_name', '$description')";

    if(mysqli_query($conn, $sql)){
        $message = "Product added successfully!";
    } else {
        $message = "Error: ".mysqli_error($conn);
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<!-- dir="rtl"-->

<!-- Mirrored from www.adminuiux.com/adminuiux/ecommerce-uiux/ecommerce-product-add.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 05 Jan 2026 08:47:59 GMT -->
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
                                                <li class="breadcrumb-item bi"><a href="ecommerce-products.html"> Products</a></li>
                                                <li class="breadcrumb-item active bi" aria-current="page">Add-Edit Product</li>
                                            </ol>
                                        </nav>
                                  <form method="POST" enctype="multipart/form-data">

    <div class="row align-items-center mb-3">
        <div class="col">
            <h4>Add Product</h4>
        </div>
        <div class="col-auto mb-3 mb-md-0">
            <button class="btn btn-theme" name="submit">
                <i class="bi bi-floppy"></i> Update
            </button>
        </div>
    </div>

    <div class="container mt-3 mt-lg-4 mt-xl-5" id="main-content">

        <!-- Category -->
        <div class="card bg-none mb-3 mb-lg-4">
            <div class="card-body pb-0">
                <div class="row gx-3 gx-lg-4">
                    <div class="col-12"><h6 class="mb-3">Category</h6></div>
                    <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                        <div class="form-floating mb-3">
                            <input class="form-control" name="category" placeholder="Category">
                            <label>Category</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                        <div class="form-floating mb-3">
                            <input class="form-control" name="sub_category" placeholder="Sub Category">
                            <label>Sub-Category</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- About Product -->
        <div class="card bg-none mb-3 mb-lg-4">
            <div class="card-body pb-0">
                <div class="row gx-3 gx-lg-4">
                    <div class="col-12"><h6 class="mb-3">About Product</h6></div>
                    <div class="col-12">
                        <div class="form-floating mb-3">
                            <input class="form-control" name="name" placeholder="Product Name">
                            <label>Product Name</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" name="stock">
                            <label>Stock</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" name="orders">
                            <label>Orders</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" name="sales">
                            <label>Sales</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="form-floating mb-3">
                            <input type="number" step="0.01" class="form-control" name="price">
                            <label>Price</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="form-floating mb-3">
                            <input type="number" step="0.01" class="form-control" name="discount">
                            <label>Discount</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="status">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                            <label>Status</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb-3">
                            <label>Product Image</label>
                            <input type="file" class="form-control" name="image">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="card bg-none mb-3 mb-lg-4">
            <div class="card-body pb-0">
                <div class="row gx-3 gx-lg-4">
                    <div class="col-12 mb-3">
                        <h6>Description</h6>
                    </div>
                    <div class="col-12">
                        <textarea class="form-control" name="description" rows="4"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- SUBMIT BUTTON -->
        <div class="row gx-3 gx-lg-4 mt-3">
            <div class="col-12">
                <button type="submit" name="add_product" class="btn btn-theme w-100">Add Product</button>
            </div>
        </div>

    </div>
</form>

                        <!-- standard footer -->

<!-- theming action-->

                            <!-- Page Level js -->
                            <script src="../../../unpkg.com/dropzone%405.9.3/dist/min/dropzone.min.js"></script>

    </body>


<!-- Mirrored from www.adminuiux.com/adminuiux/ecommerce-uiux/ecommerce-product-add.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 05 Jan 2026 08:48:00 GMT -->
</html>
<?php
include("db_conn.php");

if (isset($_POST['submit'])) {

    $category = $_POST['category'];
    $sub_category = $_POST['sub_category'];
    $name = $_POST['name'];
    $stock = $_POST['stock'];
    $orders = $_POST['orders'];
    $price = $_POST['price'];
    $discount = $_POST['discount'];
    $sales = $_POST['sales'];
    $status = $_POST['status'];
    $description = $_POST['description'];

    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $image = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$image);
    }

    $sql = "INSERT INTO products
        (name, category, sub_category, stock, orders, price, discount, sales, status, image)
        VALUES
        ('$name','$category','$sub_category','$stock','$orders','$price','$discount','$sales','$status','$image')";

    mysqli_query($conn, $sql);
}
?>
