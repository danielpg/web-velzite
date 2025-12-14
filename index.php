<?php 
include  'defs.php';

//var_dump($seaces);

?><!DOCTYPE html>
<html lang="en" data-layout="horizontal" data-topbar="dark" data-sidebar-size="lg" data-sidebar="light" data-sidebar-image="none" data-preloader="disable" data-bs-theme="light" data-layout-width="fluid" data-layout-position="fixed" data-layout-style="default" data-sidebar-visibility="show"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Projects | Velzon - Admin &amp; Dashboard Template</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="assets/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="assets/icons.min.css" rel="stylesheet" type="text/css">
    <link href="assets/app.min.css" rel="stylesheet" type="text/css">
    <link href="assets/custom.min.css" rel="stylesheet" type="text/css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>

    <!-- Begin page  https://themesbrand.com/velzon/html/saas/apps-invoices-list.html   -->
    <div id="layout-wrapper">

    <header id="page-topbar" class="">
    <div class="layout-width">
        <div class="navbar-header">
            <div class="d-flex">
                <!-- LOGO -->
                <div class="navbar-brand-box horizontal-logo">
                    <a href="" class="logo logo-dark">
                        <span class="logo-sm">
                            <img src="assets/logo-sm.png" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="assets/logo-dark.png" alt="" height="17"> 
                        </span>
                    </a>

                    <a href="" class="logo logo-light">
                        <span class="logo-sm">
                            <img src="assets/logo-sm.png" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="assets/logo-light2.png" alt="" >
                        </span>
						    <span style="color:white;font-size:30px;margin-left:10px;padding-top:15px">
                            - EXTRACCION SEACE
                        </span>
                    </a>
                </div>

                <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger" id="topnav-hamburger-icon">
                    <span class="hamburger-icon">
                        <span></span>                        <span></span>                        <span></span>
                    </span>
                </button>

            </div>

            <div class="d-flex align-items-center">


                <div class="ms-1 header-item d-none d-sm-flex">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode">
                        <i class="fa fa-moon-o fa-2x"></i>
                    </button>
                </div>


                <div class="dropdown ms-sm-3 header-item topbar-user">
                    <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                            <i class="fa fa-user-circle-o fa-2x  btn-lg" style="    color: white;"></i>
                            <span class="text-start ms-xl-2">
                                <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">Admin</span>
                            </span>
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <h6 class="dropdown-header">Welcome Anna!</h6>
                        <a class="dropdown-item" href="https://themesbrand.com/velzon/html/saas/pages-profile.html"><i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Profile</span></a>
                        <a class="dropdown-item" href="https://themesbrand.com/velzon/html/saas/apps-chat.html"><i class="mdi mdi-message-text-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Messages</span></a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="https://themesbrand.com/velzon/html/saas/pages-profile.html"><i class="mdi mdi-wallet text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Balance : <b>$5971.67</b></span></a>
                        <a class="dropdown-item" href="https://themesbrand.com/velzon/html/saas/pages-profile-settings.html"><span class="badge bg-success-subtle text-success mt-1 float-end">New</span><i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Settings</span></a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">

            <div id="scrollbar">
                <div class="container-fluid">

                    <ul class="navbar-nav" id="navbar-nav">
					
                        <li class="menu-title"><span data-key="t-menu">Menu</span> </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link collapsed active" href="" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="sidebarDashboards">
                                <i class="fa fa-database"></i>   <span data-key="t-dashboards">Licitaciones</span>
                            </a>
                            <div class="collapse menu-dropdown show" id="sidebarDashboards">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item"><a href="" class="nav-link" data-key="t-analytics">Analytics</a></li>
                                  </ul>
                            </div>
                        </li> 

                        <li class="nav-item">
                            <a class="nav-link menu-link collapsed" href="" data-bs-toggle="collapse" role="button" aria-expanded="false" >
                                <i class="fa fa-calendar"></i>   <span data-key="t-dashboards">Convocatorias</span>
                            </a>
                        </li> 

                        <li class="nav-item">
                            <a class="nav-link menu-link collapsed" href="" data-bs-toggle="collapse" role="button" aria-expanded="false" >
                                <i class="fa fa-folder-open"></i>   <span data-key="t-dashboards">Reportes</span>
                            </a>
                        </li> 
                        
                        <li class="nav-item">
                            <a class="nav-link menu-link collapsed" href="" data-bs-toggle="collapse" role="button" aria-expanded="false" >
                                <i class="fa fa-search"></i>   <span data-key="t-dashboards">Busqueda</span>
                            </a>
                        </li> 
                        
                        <li class="nav-item">
                            <a class="nav-link menu-link collapsed" href="" data-bs-toggle="collapse" role="button" aria-expanded="false" >
                                <i class="fa fa-cogs"></i>   <span data-key="t-dashboards">Sistema</span>
                            </a>
                        </li>                         

                        <!--li class="nav-item">
                            <a class="nav-link menu-link collapsed" href="" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLayouts">
                                <i class="fa fa-flag"></i> <span data-key="t-layouts">Layouts</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarLayouts">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item"><a href="" target="_blank" class="nav-link" data-key="t-vertical">Vertical</a></li>
                                 </ul>
                            </div>
                        </li> 

						<li class="nav-item">						
							<a class="nav-link collapsed" href="" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarMore">							
								<i class="fa fa-folder"></i> <span data-key="t-more">More</span>						
							</a>						
							<div class="collapse menu-dropdown" id="sidebarMore">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a class="nav-link menu-link collapsed" href="" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarAdvanceUI">
                                            <i class="bx bx-briefcase-alt"></i> <span data-key="t-advance-ui">Advance UI</span>
                                        </a>
                                        <div class="collapse menu-dropdown" id="sidebarAdvanceUI">
                                            <ul class="nav nav-sm flex-column">
                                                <li class="nav-item"><a href="" class="nav-link" data-key="t-sweet-alerts">Sweet Alerts</a></li>
                                            </ul>
                                        </div>
                                     </li>
      					        </ul>
                            </div>
                        </li--> 

                    </ul>
                </div>
                <!-- Sidebar -->
            </div>

            <div class="sidebar-background"></div>
        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0"> </h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="">Sistema</a></li>
                                        <li class="breadcrumb-item active">General</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row project-wrapper">
                        <div class="col-xxl-8">
                            <div class="row">
                                <div class="col-xl-4">
                                    <div class="card card-animate">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span class="avatar-title bg-primary-subtle text-primary rounded-2 fs-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-briefcase text-primary"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1 overflow-hidden ms-3">
                                                    <p class="text-uppercase fw-medium text-muted text-truncate mb-3">
                                                        Licitaciones </p>
                                                    <div class="d-flex align-items-center mb-3">
                                                        <h4 class="fs-4 flex-grow-1 mb-0"><span class="counter-value" data-target="825">825</span></h4>
                                                        <!--span class="badge bg-danger-subtle text-danger fs-12"><i class="ri-arrow-down-s-line fs-13 align-middle me-1"></i>5.02        %</span-->
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!-- end card body -->
                                    </div>
                                </div><!-- end col -->

                                <div class="col-xl-4">
                                    <div class="card card-animate">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span class="avatar-title bg-warning-subtle text-warning rounded-2 fs-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-award text-warning"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <p class="text-uppercase fw-medium text-muted mb-3">Favoritos</p>
                                                    <div class="d-flex align-items-center mb-3">
                                                        <h4 class="fs-4 flex-grow-1 mb-0"><span class="counter-value" data-target="7522">15</span></h4>
                                                        <!--span class="badge bg-success-subtle text-success fs-12"><i class="ri-arrow-up-s-line fs-13 align-middle me-1"></i>3.58       %</span-->
                                                    </div>
                                                    <!--p class="text-muted mb-0">Leads this month</p-->
                                                </div>
                                            </div>
                                        </div><!-- end card body -->
                                    </div>
                                </div><!-- end col -->

                                <div class="col-xl-4">
                                    <div class="card card-animate">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span class="avatar-title bg-info-subtle text-info rounded-2 fs-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-clock text-info"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1 overflow-hidden ms-3">
                                                    <p class="text-uppercase fw-medium text-muted text-truncate mb-3">
                                                        Convocatorias Exp.</p>
                                                    <div class="d-flex align-items-center mb-3">
                                                        <h4 class="fs-4 flex-grow-1 mb-0"><span class="counter-value" data-target="168">20</span></h4>
                                                        <!--span class="badge bg-danger-subtle text-danger fs-12"><i class="ri-arrow-down-s-line fs-13 align-middle me-1"></i>10.35       %</span-->
                                                    </div>
                                               
                                                </div>
                                            </div>
                                        </div><!-- end card body -->
                                    </div>
                                </div><!-- end col -->
                            </div><!-- end row -->

                            <!-- end row -->
                        </div><!-- end col  GGGGGGGGGGGGGGGGGGGGG-->


						
						
						
						
                    </div><!-- end row -->

                    <div class="row">
					
					
					
					
					
					
		                        <div class="col-xxl-4">
                          <div class="card">
                            <div class="card-header border-0">
                              <h4 class="card-title mb-0">Calendario Convocatorias</h4>
                            </div>
                            <!-- end cardheader -->
                            <div class="card-body pt-0">
                              <div class="upcoming-scheduled">
                                <input type="text" class="form-control flatpickr-input" data-provider="flatpickr" data-date-format="d M, Y" data-deafult-date="today" data-inline-date="true" readonly="readonly">
                                <div class="flatpickr-calendar animate inline" tabindex="-1">
                                  <div class="flatpickr-months">
                                    <span class="flatpickr-prev-month">
                                      <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 17 17">
                                        <g></g>
                                        <path d="M5.207 8.471l7.146 7.147-0.707 0.707-7.853-7.854 7.854-7.853 0.707 0.707-7.147 7.146z"></path>
                                      </svg>
                                    </span>
                                    <div class="flatpickr-month">
                                      <div class="flatpickr-current-month">
                                        <select class="flatpickr-monthDropdown-months" aria-label="Month" tabindex="-1">
                                          <option class="flatpickr-monthDropdown-month" value="0" tabindex="-1">Enero</option>
                                          <option class="flatpickr-monthDropdown-month" value="1" tabindex="-1">February</option>
                                          <option class="flatpickr-monthDropdown-month" value="2" tabindex="-1">March</option>
                                          <option class="flatpickr-monthDropdown-month" value="3" tabindex="-1">April</option>
                                          <option class="flatpickr-monthDropdown-month" value="4" tabindex="-1">May</option>
                                          <option class="flatpickr-monthDropdown-month" value="5" tabindex="-1">June</option>
                                          <option class="flatpickr-monthDropdown-month" value="6" tabindex="-1">Julio</option>
                                          <option class="flatpickr-monthDropdown-month" value="7" tabindex="-1">August</option>
                                          <option class="flatpickr-monthDropdown-month" value="8" tabindex="-1">September</option>
                                          <option class="flatpickr-monthDropdown-month" value="9" tabindex="-1">October</option>
                                          <option class="flatpickr-monthDropdown-month" value="10" tabindex="-1">November</option>
                                          <option class="flatpickr-monthDropdown-month" value="11" tabindex="-1">December</option>
                                        </select>
                                        <div class="numInputWrapper">
                                          <input class="numInput cur-year" type="number" tabindex="-1" aria-label="Year">
                                          <span class="arrowUp"></span>
                                          <span class="arrowDown"></span>
                                        </div>
                                      </div>
                                    </div>
                                    <span class="flatpickr-next-month">
                                      <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 17 17">
                                        <g></g>
                                        <path d="M13.207 8.472l-7.854 7.854-0.707-0.707 7.146-7.146-7.146-7.148 0.707-0.707 7.854 7.854z"></path>
                                      </svg>
                                    </span>
                                  </div>
                                  <div class="flatpickr-innerContainer">
                                    <div class="flatpickr-rContainer">
                                      <div class="flatpickr-weekdays">
                                        <div class="flatpickr-weekdaycontainer">
                                          <span class="flatpickr-weekday"> Dom</span>
                                          <span class="flatpickr-weekday">Lun</span>
                                          <span class="flatpickr-weekday">Mar</span>
                                          <span class="flatpickr-weekday">Mie</span>
                                          <span class="flatpickr-weekday">Jue</span>
                                          <span class="flatpickr-weekday">Vie</span>
                                          <span class="flatpickr-weekday">Sab </span>
                                        </div>
                                      </div>
                                      <div class="flatpickr-days" tabindex="-1">
                                        <div class="dayContainer">
                                          <span class="flatpickr-day prevMonthDay" aria-label="July 27, 2025" tabindex="-1">27</span>
                                          <span class="flatpickr-day prevMonthDay" aria-label="July 28, 2025" tabindex="-1">28</span>
                                          <span class="flatpickr-day prevMonthDay" aria-label="July 29, 2025" tabindex="-1">29</span>
                                          <span class="flatpickr-day prevMonthDay" aria-label="July 30, 2025" tabindex="-1">30</span>
                                          <span class="flatpickr-day prevMonthDay" aria-label="July 31, 2025" tabindex="-1">31</span>
                                          <span class="flatpickr-day" aria-label="August 1, 2025" tabindex="-1">1</span>
                                          <span class="flatpickr-day" aria-label="August 2, 2025" tabindex="-1">2</span>
                                          <span class="flatpickr-day" aria-label="August 3, 2025" tabindex="-1">3</span>
                                          <span class="flatpickr-day" aria-label="August 4, 2025" tabindex="-1">4</span>
                                          <span class="flatpickr-day" aria-label="August 5, 2025" tabindex="-1">5</span>
                                          <span class="flatpickr-day" aria-label="August 6, 2025" tabindex="-1">6</span>
                                          <span class="flatpickr-day today selected" aria-label="August 7, 2025" aria-current="date" tabindex="-1">7</span>
                                          <span class="flatpickr-day" aria-label="August 8, 2025" tabindex="-1">8</span>
                                          <span class="flatpickr-day" aria-label="August 9, 2025" tabindex="-1">9</span>
                                          <span class="flatpickr-day" aria-label="August 10, 2025" tabindex="-1">10</span>
                                          <span class="flatpickr-day" aria-label="August 11, 2025" tabindex="-1">11</span>
                                          <span class="flatpickr-day" aria-label="August 12, 2025" tabindex="-1">12</span>
                                          <span class="flatpickr-day" aria-label="August 13, 2025" tabindex="-1">13</span>
                                          <span class="flatpickr-day" aria-label="August 14, 2025" tabindex="-1">14</span>
                                          <span class="flatpickr-day" aria-label="August 15, 2025" tabindex="-1">15</span>
                                          <span class="flatpickr-day" aria-label="August 16, 2025" tabindex="-1">16</span>
                                          <span class="flatpickr-day" aria-label="August 17, 2025" tabindex="-1">17</span>
                                          <span class="flatpickr-day" aria-label="August 18, 2025" tabindex="-1">18</span>
                                          <span class="flatpickr-day" aria-label="August 19, 2025" tabindex="-1">19</span>
                                          <span class="flatpickr-day" aria-label="August 20, 2025" tabindex="-1">20</span>
                                          <span class="flatpickr-day" aria-label="August 21, 2025" tabindex="-1">21</span>
                                          <span class="flatpickr-day" aria-label="August 22, 2025" tabindex="-1">22</span>
                                          <span class="flatpickr-day" aria-label="August 23, 2025" tabindex="-1">23</span>
                                          <span class="flatpickr-day" aria-label="August 24, 2025" tabindex="-1">24</span>
                                          <span class="flatpickr-day" aria-label="August 25, 2025" tabindex="-1">25</span>
                                          <span class="flatpickr-day" aria-label="August 26, 2025" tabindex="-1">26</span>
                                          <span class="flatpickr-day" aria-label="August 27, 2025" tabindex="-1">27</span>
                                          <span class="flatpickr-day" aria-label="August 28, 2025" tabindex="-1">28</span>
                                          <span class="flatpickr-day" aria-label="August 29, 2025" tabindex="-1">29</span>
                                          <span class="flatpickr-day" aria-label="August 30, 2025" tabindex="-1">30</span>
                                          <span class="flatpickr-day" aria-label="August 31, 2025" tabindex="-1">31</span>
                                          <span class="flatpickr-day nextMonthDay" aria-label="September 1, 2025" tabindex="-1">1</span>
                                          <span class="flatpickr-day nextMonthDay" aria-label="September 2, 2025" tabindex="-1">2</span>
                                          <span class="flatpickr-day nextMonthDay" aria-label="September 3, 2025" tabindex="-1">3</span>
                                          <span class="flatpickr-day nextMonthDay" aria-label="September 4, 2025" tabindex="-1">4</span>
                                          <span class="flatpickr-day nextMonthDay" aria-label="September 5, 2025" tabindex="-1">5</span>
                                          <span class="flatpickr-day nextMonthDay" aria-label="September 6, 2025" tabindex="-1">6</span>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <!-- end -->
                              <!-- end -->
                              <!-- end -->
                              <!-- end -->
                            </div>
                            <!-- end cardbody -->
                          </div>
                          <!-- end card -->
                        </div>
									
					
					
					
					
					
					
					
					
					
					
					
					
					
                        <div class="col-xl-8">
                            <div class="card card-height-100">
                                <div class="card-header d-flex align-items-center">
                                    <h4 class="card-title flex-grow-1 mb-0">Licitaciones</h4>
                                    <div class="flex-shrink-0">
                                        <a href="javascript:void(0);" class="btn btn-soft-info btn-sm">Exportar</a>
                                    </div>
                                </div><!-- end cardheader -->
                                <div class="card-body">
                                    <div class="table-responsive table-card">
                                        <table class="table table-centered align-middle">
                                            <thead class="bg-light text-muted">
                                                <tr>
                                                    <th scope="col">Descripcion</th>
                                                    <th scope="col">Entidad</th>
                                                    <th scope="col">Tipo</th>
                                                    <th scope="col">Valor</th>
                                                    <th scope="col">Convocatoria</th>
                                                    <th scope="col" style="width: 10%;">Acciones</th>


                                                </tr><!-- end tr -->
                                            </thead><!-- thead -->
                                            <tbody>
                                                <!--tr>
                                                    <td class="fw-medium">Multipurpose Landing Template</td>
                                                    <td>
                                                        <a href="" class="text-reset">Boonie      Hoynas</a>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="flex-shrink-0 text-muted me-1">100%</div>
                                                            <div class="progress progress-sm flex-grow-1" style="width: 68%;">
                                                                <div class="progress-bar bg-primary rounded" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>

                                                    </td>
                                                    <td><span class="badge bg-success-subtle text-success">Completed</span></td>
                                                    <td class="text-muted">26 Nov 2021</td>
                                                </tr--><!-- end tr -->

<?php foreach ($seaces as $item): ?>
<tr>
    <td  style="width: 30%;"><?= htmlspecialchars($item['Descripcion']) ?></td>
    <td style="width: 30%;"><?= htmlspecialchars($item['Entidad']) ?></td>
    <td ><?= htmlspecialchars($item['Tipo']) ?></td>
    <td >S/&nbsp;<?= htmlspecialchars($item['ValorRef']) ?></td>
    <td ><?= htmlspecialchars($item['Convocatoria']) ?></td>
        <td > <i class="fa  fa-search"></i></td>
</tr>
<?php endforeach; ?>



                                            </tbody><!-- end tbody -->
											
                                        </table><!-- end table -->
                                    </div>

                                    <div class="align-items-center mt-xl-3 mt-4 justify-content-between d-flex">
                                        <div class="flex-shrink-0">
                                            <div class="text-muted">Showing <span class="fw-semibold">5</span> of <span class="fw-semibold">25</span> Results
                                            </div>
                                        </div>
                                        <ul class="pagination pagination-separated pagination-sm mb-0">
                                            <li class="page-item disabled">
                                                <a href="https://themesbrand.com/velzon/html/saas/dashboard-projects.html#" class="page-link">←</a>
                                            </li>
                                            <li class="page-item">
                                                <a href="https://themesbrand.com/velzon/html/saas/dashboard-projects.html#" class="page-link">1</a>
                                            </li>
                                        </ul>
                                    </div>

                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->

                        <div class="col-xl-5">
                            <div class="card card-height-100">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0 flex-grow-1 py-1">My Tasks</h4>
                                    <div class="flex-shrink-0">
                                        <div class="dropdown card-header-dropdown">
                                            <a class="text-reset dropdown-btn" href="https://themesbrand.com/velzon/html/saas/dashboard-projects.html#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <span class="text-muted">All Tasks <i class="fa  fa-chevron-down"></i></span>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item" href="https://themesbrand.com/velzon/html/saas/dashboard-projects.html#">All Tasks</a>
                                                <a class="dropdown-item" href="https://themesbrand.com/velzon/html/saas/dashboard-projects.html#">Completed </a>
                                                <a class="dropdown-item" href="https://themesbrand.com/velzon/html/saas/dashboard-projects.html#">Inprogress</a>
                                                <a class="dropdown-item" href="https://themesbrand.com/velzon/html/saas/dashboard-projects.html#">Pending</a>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end card header -->
                                <div class="card-body">
                                    <div class="table-responsive table-card">
                                        <table class="table table-borderless table-nowrap table-centered align-middle mb-0">
                                            <thead class="table-light text-muted">
                                                <tr>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Dedline</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Assignee</th>
                                                </tr>
                                            </thead><!-- end thead -->
                                            <tbody>

                                                <tr>
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input fs-15" type="checkbox" value="" id="checkTask5">
                                                            <label class="form-check-label ms-1" for="checkTask5">
                                                                UI/UX Design
                                                            </label>
                                                        </div>
                                                    </td>
                                                    <td class="text-muted">22 Dec 2021</td>
                                                    <td><span class="badge bg-warning-subtle text-warning">Progress</span></td>
                                                    <td>
                                                        <a href="javascript: void(0);" class="d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Stine Nielsen">
                                                            <img src="assets/avatar-1.jpg" alt="" class="rounded-circle avatar-xxs">
                                                        </a>
                                                    </td>
                                                </tr><!-- end -->


												
												
                                            </tbody><!-- end tbody -->
                                        </table><!-- end table -->
                                    </div>

                                </div><!-- end cardbody -->
                            </div><!-- end card -->
                        </div><!-- end col -->
                    </div><!-- end row -->

                    <div class="row">
                        <!-- end col -->

                        <!-- end col -->

                        <div class="col-xxl-4 col-lg-6">
                            <div class="card card-height-100">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0 flex-grow-1">Projects Status</h4>
                                    <div class="flex-shrink-0">
                                        <div class="dropdown card-header-dropdown">
                                            <a class="dropdown-btn text-muted" href="https://themesbrand.com/velzon/html/saas/dashboard-projects.html#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                All Time <i class="fa fa-chevron-down"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item" href="https://themesbrand.com/velzon/html/saas/dashboard-projects.html#">All Time</a>
                                                <a class="dropdown-item" href="https://themesbrand.com/velzon/html/saas/dashboard-projects.html#">Last 7 Days</a>
                                                <a class="dropdown-item" href="https://themesbrand.com/velzon/html/saas/dashboard-projects.html#">Last 30 Days</a>
                                                <a class="dropdown-item" href="https://themesbrand.com/velzon/html/saas/dashboard-projects.html#">Last 90 Days</a>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end card header -->

                                <div class="card-body">
                                  
                                    <div class="mt-3">
                                        <div class="d-flex justify-content-between border-bottom border-bottom-dashed py-2">
                                            <p class="fw-medium mb-0"><i class="fa  fa-circle align-middle text-warning"></i>
                                                Yet to Start</p>
                                            <div>
                                                <span class="text-muted pe-5">58 Projects</span>
                                                <span class="text-success fw-medium fs-12">~2050hrs</span>
                                            </div>
                                        </div><!-- end -->
                                        <div class="d-flex justify-content-between py-2">
                                            <p class="fw-medium mb-0"><i class="fa  fa-circle  text-danger align-middle "></i>
                                                Cancelled</p>
                                            <div>
                                                <span class="text-muted pe-5">89 Projects</span>
                                                <span class="text-success fw-medium fs-12">~900hrs</span>
                                            </div>
                                        </div><!-- end -->
                                    </div>
                                </div><!-- end cardbody -->
                            </div><!-- end card -->
                        </div><!-- end col -->
                    </div><!-- end row -->

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>document.write(new Date().getFullYear())</script>2025 © Velzon.
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Design &amp; Develop by Themesbrand
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->



    <!--start back-to-top-->
    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top" style="display: none;">
        <i class="ri-arrow-up-line"></i>
    </button>
    <!--end back-to-top-->

    <!--preloader-->
    <div id="preloader">
        <div id="status">
            <div class="spinner-border text-primary avatar-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>


    <!-- JAVASCRIPT -->
    <script src="assets/bootstrap.bundle.min.js.download"></script>
    <script src="assets/simplebar.min.js.download"></script>
    <script src="assets/waves.min.js.download"></script>
    <script src="assets/feather.min.js.download"></script>
    <script src="assets/lord-icon-2.1.0.js.download"></script>
<script type="text/javascript" src="assets/choices.min.js.download"></script>
<!--script type="text/javascript" src="assets/flatpickr.min.js.download"></script-->


</body></html>