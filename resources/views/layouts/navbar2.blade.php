<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Navbar PO Dashboard</title>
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
    <div class="row">
        <!-- ========== RIGHT SECTION WITH NOTIFICATION & PROFILE ========== -->
        <div class="col" style="display: flex; justify-content: flex-end; align-items: center; padding-top: 40px; padding-right: 112px;">
            
            <!-- ========== NOTIFICATION SECTION ========== -->
            <div style="padding-right: 12px;">
                <!-- ========== NOTIFICATION DROPDOWN TRIGGER ========== -->
                <a class="nav-link" 
                   href="{{ route('notifikasi.index') }}" 
                   id="notifikasiDropdown" 
                   style="position: relative;">
                    
                    <!-- Notification Icon Container -->
                    <span style="border-radius: 50%; 
                                 display: inline-flex; 
                                 align-items: center; 
                                 justify-content: center; 
                                 width: 40px; 
                                 height: 40px; 
                                 border: 1px solid #ccc;">
                        
                        <!-- Bell Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" 
                             width="20" 
                             height="20" 
                             fill="currentColor" 
                             class="bi bi-bell" 
                             viewBox="0 0 16 16">
                            <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6"/>
                        </svg>
                    </span>
                    
                    <!-- Notification Badge Counter -->
                    <span id="notif-count" 
                          class="badge bg-danger" 
                          style="display: none; position: absolute; top: 0; right: 0;">
                    </span>
                </a>
                
                <script>
                    // Load notification count
                    function loadNotificationCount() {
                        fetch("{{ route('notifikasi.data') }}")
                            .then(response => response.json())
                            .then(data => {
                                const notifCount = document.getElementById('notif-count');
                                let unreadCount = 0;
                                
                                data.forEach(notif => {
                                    if (!notif.dibaca) unreadCount++;
                                });
                                
                                notifCount.textContent = unreadCount;
                                notifCount.style.display = unreadCount > 0 ? "inline-block" : "none";
                            })
                            .catch(error => {
                                console.error("Gagal memuat jumlah notifikasi:", error);
                            });
                    }
                    
                    // Load count on page load and refresh every 60 seconds
                    document.addEventListener("DOMContentLoaded", () => {
                        loadNotificationCount();
                        setInterval(loadNotificationCount, 60000);
                    });
                </script>

            </div>

            <!-- ========== PROFILE SECTION ========== -->
            <div style="display: flex; align-items: center;">
                
                <!-- ========== PROFILE AVATAR ========== -->
                <svg xmlns="http://www.w3.org/2000/svg" 
                     width="40" 
                     height="40" 
                     viewBox="0 0 40 40" 
                     fill="none" 
                     style="margin-right: 12px;">
                    <g clip-path="url(#clip0_2418_17712)">
                        <!-- Avatar Background Circle -->
                        <rect width="40" height="40" rx="20" fill="#FDF4EA"/>
                        <!-- Avatar Head -->
                        <rect x="12" y="6" width="16" height="16" rx="8" fill="#E89229"/>
                        <!-- Avatar Body -->
                        <rect x="-10" y="27" width="60" height="60" rx="30" fill="#E89229"/>
                    </g>
                    <!-- Avatar Border -->
                    <rect x="0.5" y="0.5" width="39" height="39" rx="19.5" stroke="#E89229"/>
                    <defs>
                        <clipPath id="clip0_2418_17712">
                            <rect width="40" height="40" rx="20" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
                
                <!-- ========== USERNAME DISPLAY ========== -->
                <span style="margin-right: 12px; font-size: 16px; font-weight: 600; color: #212529;">
                    {{ Auth::user()->name }}
                </span>
                
                <!-- ========== PROFILE DROPDOWN ========== -->
                <div class="dropdown">
                    <!-- ========== DROPDOWN TRIGGER BUTTON ========== -->
                    <a class="d-flex align-items-center" href="#" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" 
                       style="text-decoration: none; cursor: pointer; padding: 4px;">
                        
                        <!-- Dropdown Arrow Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M2.0575 5.80764C2.11556 5.74944 2.18453 5.70326 2.26046 5.67175C2.33639 5.64024 2.41779 5.62402 2.5 5.62402C2.58221 5.62402 2.66361 5.64024 2.73955 5.67175C2.81548 5.70326 2.88445 5.74944 2.9425 5.80764L10 12.8664L17.0575 5.80764C17.1156 5.74953 17.1846 5.70343 17.2605 5.67199C17.3364 5.64054 17.4178 5.62435 17.5 5.62435C17.5822 5.62435 17.6636 5.64054 17.7395 5.67199C17.8154 5.70343 17.8844 5.74953 17.9425 5.80764C18.0006 5.86575 18.0467 5.93474 18.0782 6.01066C18.1096 6.08659 18.1258 6.16796 18.1258 6.25014C18.1258 6.33232 18.1096 6.4137 18.0782 6.48962C18.0467 6.56554 18.0006 6.63453 17.9425 6.69264L10.4425 14.1926C10.3844 14.2508 10.3155 14.297 10.2395 14.3285C10.1636 14.36 10.0822 14.3763 10 14.3763C9.9178 14.3763 9.83639 14.36 9.76046 14.3285C9.68453 14.297 9.61556 14.2508 9.5575 14.1926L2.0575 6.69264C1.9993 6.63458 1.95312 6.56561 1.92161 6.48968C1.8901 6.41375 1.87389 6.33235 1.87389 6.25014C1.87389 6.16793 1.8901 6.08653 1.92161 6.0106C1.95312 5.93467 1.9993 5.8657 2.0575 5.80764Z" fill="#212529"/>
                        </svg>
                    </a>
                    
                    <!-- ========== PROFILE DROPDOWN MENU ========== -->
                    <div class="dropdown-menu dropdown-menu-end" 
                         style="width: 302px;
                                height: auto;
                                border-radius: 8px; 
                                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
                                border: none;
                                padding: 16px;">
                        
                        <!-- ========== DASHBOARD UTAMA MENU ITEM ========== -->
                        <a class="dropdown-item"
                           href="{{ route('dashboard') }}"
                           style="width: 270px; 
                                  height: 48px;
                                  margin: 0;
                                  padding: 0;
                                  border: none; 
                                  background: transparent; 
                                  cursor: pointer; 
                                  display: flex; 
                                  align-items: center; 
                                  justify-content: flex-start;
                                  font-size: 16px; 
                                  font-weight: 400;
                                  color: #1F1F1F; 
                                  text-decoration: none;
                                  border-radius: 8px;
                                  padding-left: 16px;
                                  transition: background-color 0.3s;"
                           onmouseover="this.style.backgroundColor='#E7EDF4'"
                           onmouseout="this.style.backgroundColor='transparent'">
                            
                            <!-- Dashboard Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                 width="16" 
                                 height="16" 
                                 viewBox="0 0 16 16" 
                                 fill="none"
                                 style="margin-right: 8px;">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.00002 13.4999V6.99994H3.00002V13.4999C3.00002 13.6325 3.0527 13.7597 3.14647 13.8535C3.24024 13.9473 3.36741 13.9999 3.50002 13.9999H12.5C12.6326 13.9999 12.7598 13.9473 12.8536 13.8535C12.9473 13.7597 13 13.6325 13 13.4999V6.99994H14V13.4999C14 13.8978 13.842 14.2793 13.5607 14.5606C13.2794 14.8419 12.8978 14.9999 12.5 14.9999H3.50002C3.1022 14.9999 2.72067 14.8419 2.43936 14.5606C2.15806 14.2793 2.00002 13.8978 2.00002 13.4999ZM13 2.49994V5.99994L11 3.99994V2.49994C11 2.36733 11.0527 2.24015 11.1465 2.14639C11.2402 2.05262 11.3674 1.99994 11.5 1.99994H12.5C12.6326 1.99994 12.7598 2.05262 12.8536 2.14639C12.9473 2.24015 13 2.36733 13 2.49994Z" fill="#0D4690"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.29302 1.49994C7.48055 1.31247 7.73486 1.20715 8.00002 1.20715C8.26519 1.20715 8.51949 1.31247 8.70702 1.49994L15.354 8.14594C15.4479 8.23983 15.5007 8.36716 15.5007 8.49994C15.5007 8.63272 15.4479 8.76005 15.354 8.85394C15.2601 8.94783 15.1328 9.00057 15 9.00057C14.8672 9.00057 14.7399 8.94783 14.646 8.85394L8.00002 2.20694L1.35402 8.85394C1.26013 8.94783 1.1328 9.00057 1.00002 9.00057C0.867245 9.00057 0.739908 8.94783 0.646021 8.85394C0.552135 8.76005 0.49939 8.63272 0.49939 8.49994C0.49939 8.36716 0.552135 8.23983 0.646021 8.14594L7.29302 1.49994Z" fill="#0D4690"/>
                            </svg>
                            
                            <!-- Dashboard Text -->
                            Dashboard Utama
                        </a>
                        
                        <!-- ========== GAP BETWEEN BUTTONS ========== -->
                        <div style="height: 8px;"></div>
                        
                        <!-- ========== LOGOUT FORM ========== -->
                        <form action="{{ route('logout') }}" 
                              method="POST" 
                              style="margin: 0;">
                            @csrf
                            
                            <!-- ========== LOGOUT BUTTON ========== -->
                            <button type="submit" 
                                    class="dropdown-item"
                                    style="width: 270px; 
                                           height: 48px;
                                           margin: 0;
                                           padding: 0;
                                           border: none; 
                                           background: transparent; 
                                           cursor: pointer; 
                                           display: flex; 
                                           align-items: center; 
                                           justify-content: flex-start;
                                           font-size: 16px;
                                           font-weight: 400; 
                                           color: #212529; 
                                           border-radius: 8px;
                                           padding-left: 16px;
                                           transition: background-color 0.3s;"
                                    onmouseover="this.style.backgroundColor='#E7EDF4'"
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
        </div>
    </div>    
</body>
</html>