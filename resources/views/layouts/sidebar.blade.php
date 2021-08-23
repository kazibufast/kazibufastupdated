<nav class="sidebar">
    <div class="logo d-flex justify-content-between">
        <a href="index.html"><img src="img/logo.png" alt=""></a>
        <div class="sidebar_close_icon d-lg-none">
            <i class="ti-close"></i>
        </div>
    </div>
    <ul id="sidebar_menu">
        <li class="mm-active">
          <a  href="{{ url('/') }}"  aria-expanded="false">
          <img src="{{ asset('img/1.svg') }}" alt="">
            <span>Dashboard</span>
          </a>

        </li>

        <li class="">
          <a href="{{ url('/') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Clients</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('/') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Subscriptions</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('/') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Plans</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('/') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Tickets</span>
          </a>
        </li>

        <hr>

        <li class="">
          <a href="javascript:void(0);" aria-expanded="false">
            <span>Finance</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('/') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Billing</span>
          </a>
        </li>
        <li class="">
          <a href="{{ url('/') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Cash Flow</span>
          </a>
        </li>

        <hr>
        
        <li class="">
          <a href="javascript:void(0);" aria-expanded="false">
            <span>System</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('/') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Users</span>
          </a>
        </li>
        <li class="">
          <a href="{{ url('/') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>System Settings</span>
          </a>
        </li>
      </ul>
</nav>