<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Navbar Main Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            font-family: 'Poppins', sans-serif;
        }

    </style>
</head>
<body>
    <!-- ========== MAIN NAVBAR CONTAINER ========== -->
    <div class="container-fluid" style="width: 100%; padding-left: 0; padding-right: 0;">
        
        <!-- ========== NAVBAR WRAPPER ========== -->
        <nav class="navbar" style="display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);">
            
            <!-- ========== LEFT SECTION - LOGO ========== -->
            <div class="nav-left" style="padding-left: 162px;">
                <img src="/images/bcf_logo.png" alt="BCF Logo" style="width: 150px; height: auto;">
            </div>

            <!-- ========== RIGHT SECTION - USER PROFILE & DROPDOWN ========== -->
            <div class="nav-right" style="flex: 1; display: flex; justify-content: flex-end; align-items: center; padding-right: 162px;">
                
                <!-- ========== USER AVATAR ICON ========== -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                    <g clip-path="url(#clip0_2418_17712)">
                        <!-- Avatar Background Circle -->
                        <rect width="40" height="40" rx="20" fill="#FDF4EA" />
                        <!-- Avatar Head -->
                        <rect x="12" y="6" width="16" height="16" rx="8" fill="#E89229" />
                        <!-- Avatar Body -->
                        <rect x="-10" y="27" width="60" height="60" rx="30" fill="#E89229" />
                    </g>
                    <!-- Avatar Border -->
                    <rect x="0.5" y="0.5" width="39" height="39" rx="19.5" stroke="#E89229" />
                    <defs>
                        <clipPath id="clip0_2418_17712">
                            <rect width="40" height="40" rx="20" fill="white" />
                        </clipPath>
                    </defs>
                </svg>
                
                <!-- ========== USER NAME DISPLAY ========== -->
                <span style="padding-left: 12px; font-size: 16px; font-weight: 600; color: #1F1F1F;">
                    {{ Auth::user()->name }}
                </span>
                
                <!-- ========== DROPDOWN MENU ========== -->
                <div class="dropdown" style="margin-left: 8px;">
                    
                    <!-- ========== DROPDOWN TRIGGER BUTTON ========== -->
                    <a class="d-flex align-items-center" 
                    href="#" 
                    id="dropdownMenuButton" 
                    data-bs-toggle="dropdown"
                    aria-expanded="false" 
                    style="text-decoration: none; cursor: pointer; padding: 4px;">
                        
                        <!-- Dropdown Arrow Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" 
                            width="20px" 
                            height="20px" 
                            viewBox="0 0 20 20"
                            fill="none">
                            <path fill-rule="evenodd" 
                                clip-rule="evenodd"
                                d="M2.0575 5.80764C2.11556 5.74944 2.18453 5.70326 2.26046 5.67175C2.33639 5.64024 2.41779 5.62402 2.5 5.62402C2.58221 5.62402 2.66361 5.64024 2.73955 5.67175C2.81548 5.70326 2.88445 5.74944 2.9425 5.80764L10 12.8664L17.0575 5.80764C17.1156 5.74953 17.1846 5.70343 17.2605 5.67199C17.3364 5.64054 17.4178 5.62435 17.5 5.62435C17.5822 5.62435 17.6636 5.64054 17.7395 5.67199C17.8154 5.70343 17.8844 5.74953 17.9425 5.80764C18.0006 5.86575 18.0467 5.93474 18.0782 6.01066C18.1096 6.08659 18.1258 6.16796 18.1258 6.25014C18.1258 6.33232 18.1096 6.4137 18.0782 6.48962C18.0467 6.56554 18.0006 6.63453 17.9425 6.69264L10.4425 14.1926C10.3844 14.2508 10.3155 14.297 10.2395 14.3285C10.1636 14.36 10.0822 14.3763 10 14.3763C9.9178 14.3763 9.83639 14.36 9.76046 14.3285C9.68453 14.297 9.61556 14.2508 9.5575 14.1926L2.0575 6.69264C1.9993 6.63458 1.95312 6.56561 1.92161 6.48968C1.8901 6.41375 1.87389 6.33235 1.87389 6.25014C1.87389 6.16793 1.8901 6.08653 1.92161 6.0106C1.95312 5.93467 1.9993 5.8657 2.0575 5.80764Z"
                                fill="#212529" />
                        </svg>
                    </a>

                    <!-- ========== DROPDOWN MENU CONTENT ========== -->
                    <div class="dropdown-menu" 
                        aria-labelledby="dropdownMenuButton" 
                        style="border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border: 1px solid #e0e0e0;">
                        
                        <!-- ========== LOGOUT FORM ========== -->
                        <form action="{{ route('logout') }}" 
                            method="POST" 
                            style="margin: 0;">
                            @csrf
                            
                            <!-- ========== LOGOUT BUTTON ========== -->
                            <button type="submit"
                                    class="dropdown-item"
                                    style="padding: 12px 16px; border: none; color: #212529; cursor: pointer; transition: background-color 0.3s; 
                                        display: flex; align-items: center; background-color: transparent; font-size: 14px; width: 100%;"
                                    onmouseover="this.style.backgroundColor='#f8f9fa'"
                                    onmouseout="this.style.backgroundColor='transparent'">
                                
                                <!-- Logout Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" 
                                    width="16" 
                                    height="16" 
                                    fill="currentColor" 
                                    class="bi bi-door-open" 
                                    viewBox="0 0 16 16" 
                                    style="margin-right: 8px;">
                                    <path d="M8.5 10c-.276 0-.5-.448-.5-1s.224-1 .5-1 .5.448.5 1-.224 1-.5 1"/>
                                    <path d="M10.828.122A.5.5 0 0 1 11 .5V1h.5A1.5 1.5 0 0 1 13 2.5V15h1.5a.5.5 0 0 1 0 1h-13a.5.5 0 0 1 0-1H3V1.5a.5.5 0 0 1 .43-.495l7-1a.5.5 0 0 1 .398.117M11.5 2H11v13h1V2.5a.5.5 0 0 0-.5-.5M4 1.934V15h6V1.077z"/>
                                </svg>
                                
                                <!-- Logout Text -->
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</body>

