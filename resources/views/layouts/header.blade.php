<div class="container-fluid no-gutters">
    <div class="row">
        <div class="col-lg-12 p-0">
            <div class="header_iner d-flex justify-content-between align-items-center">
                <div class="sidebar_icon d-lg-none">
                    <i class="ti-menu"></i>
                </div>
                <div class="serach_field-area">
                        
                </div>
                <div class="header_right d-flex justify-content-between align-items-center">
                    <div class="header_notification_warp d-flex align-items-center">
                        <!-- <li>
                            <a href="#"> <img src="{{asset('img/bell.svg') }}" alt=""> </a>
                        </li> -->
                        <!-- <li>
                            <a href="#"> <img src="{{ asset('img/msg.svg') }}" alt=""> </a>
                        </li> -->
                    </div>
                    <div class="profile_info">
                        <img src="{{ asset('img/client_img.png') }}" style="height: 50px; width: 50px;" alt="#">
                        <div class="profile_info_iner">
                            <p>Welcome {{ ucfirst(\Auth::user()->user_type) }}</p>
                            <h5>{{ ucwords(\Auth::user()->name) }}</h5>
                            <div class="profile_info_details">
                                <a href="{{ url('profile') }}">My Profile <i class="ti-user"></i></a>
                                <a href="{{ url('profile/settings') }}">Settings <i class="ti-settings"></i></a>
                                <a href="#" id="logout">Log Out <i class="ti-shift-left"></i></a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>