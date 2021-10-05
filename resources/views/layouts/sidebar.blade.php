<nav class="sidebar">
    <div class="logo d-flex justify-content-between">
        <a href="{{ url('/') }}"><img src="{{ asset('img/logo.png') }}" alt=""></a>
        <div class="sidebar_close_icon d-lg-none">
            <i class="ti-close"></i>
        </div>
    </div>
    <ul id="sidebar_menu">
        <li class="">
          <a  href="{{ url('/') }}"  aria-expanded="false">
          <img src="{{ asset('img/1.svg') }}" alt="">
            <span>Dashboard</span>
          </a>

        </li>

        <li class="">
          <a href="{{ url('clients') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Clients</span>
          </a>
        </li>
        
        @if(\Auth::user()->user_type == 'admin')
        <li class="">
          <a href="{{ url('plans') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Plans</span>
          </a>
        </li>
        @endif

        <li class="">
          <a href="{{ url('subscriptions') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Subscriptions</span>
          </a>
        </li>
  
        @if(\Auth::user()->user_type == 'admin')
        <li class="">
          <a href="{{ url('job-orders') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Job Orders</span>
          </a>
        </li>

        <!-- <li class="">
          <a href="{{ url('/') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Tickets</span>
          </a>
        </li> -->

        <hr>

        <li class="">
          <a href="javascript:void(0);" aria-expanded="false">
            <span>Finance</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('billing') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Billing</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('billing/monthly-dues') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Monthly Dues</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('billing/on-dues') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>On Dues</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('billing/past-dues') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Past Dues</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('commissions') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Commission</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('cashflow') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Cash Flow</span>
          </a>
        </li>

        <hr>
        @endif

        @if(\Auth::user()->user_type == 'admin')
        <li class="">
          <a href="javascript:void(0);" aria-expanded="false">
            <span>System</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('tickets') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Tickets <span class="badge badge-pill badge-danger">{{ \App\Models\Ticket::where('is_read_by_staff', 0)->count() }}</span></span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('announcements') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Announcements</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('users') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>Users</span>
          </a>
        </li>

        <li class="">
          <a href="{{ url('system-settings') }}" aria-expanded="false">
            <img src="{{ asset('img/2.svg') }}" alt="">
            <span>System Settings</span>
          </a>
        </li>
        @endif
      </ul>
</nav>