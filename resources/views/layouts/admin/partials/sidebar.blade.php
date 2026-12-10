<header class="main-nav">
    <div class="sidebar-user text-center">
        {{-- <a class="setting-primary" href="javascript:void(0)"><i data-feather="settings"></i></a> --}}
        <img class="img-50 rounded-circle" src="{{asset('assets/images/dashboard/1.png')}}" alt="" />
        <a href="{{ Route('home') }}"> <h6 class="mt-3 f-14 f-w-600">{{ucfirst(Auth::user()->first_name)}}</h6></a>
        <!-- <p class="mb-0 font-roboto">{{ucfirst(Auth::user()->role)}} ({{Auth::user()->branch_id}})</p> -->
        <!-- <p class="mb-0 font-roboto"> {{Auth::user()->branch_id}}</p> -->
        <p class="mb-0 font-roboto"><small>Mwalimu Comercial Bank</small></p>
        <!-- <p class="mb-0 font-roboto"><small>{{substr(strtoupper(Auth::user()->company->name), 0, 34)}}</small></p> -->
    </div>
    <nav>
        <div class="main-navbar">
            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
            <div id="mainnav">
                <ul class="nav-menu custom-scrollbar">
                    <li class="back-btn">
                        <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i></div>
                    </li>
                    <li class="dropdown">
                        <a class="nav-link menu-title {{(request()->is('v1/dashboard') || request()->is('v1/summary')) ? 'active' : ''}}" href="javascript:void(0)"><i data-feather="bar-chart"></i><span>Summary</span></a>
                        <ul class="nav-submenu menu-content" style="display: {{ (request()->is('v1/dashboard') || request()->is('v1/summary')) ? 'block' : '' }};">
                            <li><a href="{{route('home')}}" class="{{routeActive('home')}}"> - Dashboard</a></li>
                          </ul>
                    </li>
                    @if(Auth::user()->role == 'ADMIN')
                    <li class="dropdown">
                        <a class="nav-link menu-title {{(request()->is('v1/products/*')) ? 'active' : ''}}" href="javascript:void(0)"><i data-feather="grid"></i><span>Products</span></a>
                        <ul class="nav-submenu menu-content" style="display: {{ (request()->is('v1/products/*')) ? 'block' : '' }};">
                            <li><a href="{{route('products-registration')}}" class="{{routeActive('products-registration')}}"> - Products</a></li>
                        </ul>
                    </li>
                    @endif
                    @if(Auth::user()->role == 'ADMIN' || Auth::user()->role == 'Credit Officer' || Auth::user()->role == 'Credit Admin' || Auth::user()->role == 'Credit Operation' || Auth::user()->role == 'Reports' || Auth::user()->role == 'Branch Operations')
                    <li class="dropdown">
                        <a class="nav-link menu-title {{(request()->is('v1/intermediary/*')) ? 'active' : ''}}" href="javascript:void(0)"><i data-feather="link"></i><span>New Loan</span></a>
                        <ul class="nav-submenu menu-content" style="display: {{ (request()->is('v1/intermediary/*')) ? 'block' : '' }};">
                            <li><a href="{{route('loans-pending')}}" class="{{routeActive('loans-pending')}}">  - Waiting CO </a></li>
                            <li><a href="{{route('loans-accepted')}}" class="{{routeActive('loans-accepted')}}"> - Accepted By Bank</a></li> 
                            <li><a href="{{route('loans-approved-ca')}}" class="{{routeActive('loans-approved-ca')}}"> - Waiting CA </a></li>
                            @php $copCounts = \App\Support\CopQueue::counts(); @endphp
                            <li><a href="{{route('loans-approved-cm')}}" class="{{routeActive('loans-approved-cm')}}"> - Waiting COP <span style="opacity:.7">({{ $copCounts['waiting'] }})</span></a></li>
                            <li><a href="{{route('loans-cop-review')}}" class="{{routeActive('loans-cop-review')}}"> - COP Review <span style="opacity:.7">({{ $copCounts['rejected'] + $copCounts['onhold'] }})</span></a></li>
                            <li><a href="{{route('loans-approved')}}" class="{{routeActive('loans-approved')}}"> - All Approved </a></li>
                            <li><a href="{{route('loans-disbursed')}}" class="{{routeActive('loans-disbursed')}}"> - Disbursed</a></li>
                            <li><a href="{{route('posted-cbs')}}" class="{{routeActive('posted-cbs')}}"> - Posted CBS</a></li>
                            <li><a href="{{route('loans-applications')}}" class="{{routeActive('loans-applications')}}"> - All Loans</a></li>
                            <li><a href="{{route('loans-rejected')}}" class="{{routeActive('loans-rejected')}}"> - Rejeted</a></li>
                            <li><a href="{{route('loans-cancelled')}}" class="{{routeActive('loans-cancelled')}}"> - Cancelled</a></li>
                            
                            <!-- <li><a href="{{route('loans-applications-topup')}}" class="{{routeActive('loans-applications-topup')}}"> - TopUp Applications</a></li> -->
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a class="nav-link menu-title {{(request()->is('v1/loans/restructur*')) ? 'active' : ''}}" href="javascript:void(0)"><i data-feather="repeat"></i><span>Restructuring</span></a>
                        <ul class="nav-submenu menu-content" style="display: {{ (request()->is('v1/loans/restructur*')) ? 'block' : '' }};">
                            <li><a href="{{route('loans-restructuring', ['stage' => 'pending'])}}" class="{{ request('stage') == 'pending' ? 'active' : '' }}"> - Waiting CO</a></li>
                            <li><a href="{{route('loans-restructuring', ['stage' => 'accepted'])}}" class="{{ request('stage') == 'accepted' ? 'active' : '' }}"> - Accepted By Bank</a></li>
                            <li><a href="{{route('loans-restructuring', ['stage' => 'approved'])}}" class="{{ request('stage') == 'approved' ? 'active' : '' }}"> - Approved By Employer</a></li>
                            <li><a href="{{route('loans-restructuring', ['stage' => 'completed'])}}" class="{{ request('stage') == 'completed' ? 'active' : '' }}"> - Completed</a></li>
                            <li><a href="{{route('loans-restructuring', ['stage' => 'rejected'])}}" class="{{ request('stage') == 'rejected' ? 'active' : '' }}"> - Rejected / Cancelled</a></li>
                            <li><a href="{{route('loans-restructuring', ['stage' => 'all'])}}" class="{{ request('stage') == 'all' ? 'active' : '' }}"> - All Restructures</a></li>
                            <li><a href="{{route('loans-restructured')}}" class="{{routeActive('loans-restructured')}}"> - Original Loans Restructured</a></li>
                        </ul>
                    </li>
                    @php
                        $takeoverOpen = request()->is('v1/outstanding/*') || request()->is('v1/incoming/*') || request()->is('v1/outgoing/*');
                        $takeoverPending = \App\Models\INCOMMINGPAYMENT::pendingCount();
                    @endphp
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ $takeoverOpen ? 'active' : '' }}" href="javascript:void(0)"><i data-feather="shuffle"></i><span>Take Over Loans @if($takeoverPending > 0)<span class="badge rounded-pill" style="background:#f28c28;color:#fff;font-size:10px;margin-left:4px">{{ $takeoverPending }}</span>@endif</span></a>
                        <ul class="nav-submenu menu-content" style="display: {{ $takeoverOpen ? 'block' : '' }};">
                            <li><a href="{{route('outstanding-balance-requests')}}" class="{{routeActive('outstanding-balance-requests')}}"> - Payoff Quotes (our loans)</a></li>
                            <li><a href="{{route('incoming-payment-request')}}" class="{{routeActive('incoming-payment-request')}}"> - Incoming Payments (our loans) @if($takeoverPending > 0)<span style="opacity:.7">({{ $takeoverPending }})</span>@endif</a></li>
                            <li><a href="{{route('outgoing-payment-request')}}" class="{{routeActive('outgoing-payment-request')}}"> - Outgoing Payments (we take over)</a></li>
                        </ul>
                    </li>
                    @if(\App\Models\LoanDeduction::tableReady())
                    @php $stoppedPending = \App\Models\LoanDeduction::pendingReviewCount(Auth::user()); @endphp
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ request()->is('v1/loans/deductions*') ? 'active' : '' }}" href="javascript:void(0)"><i data-feather="alert-octagon"></i><span>Deductions @if($stoppedPending > 0)<span class="badge rounded-pill" style="background:#dc2626;color:#fff;font-size:10px;margin-left:4px">{{ $stoppedPending }}</span>@endif</span></a>
                        <ul class="nav-submenu menu-content" style="display: {{ request()->is('v1/loans/deductions*') ? 'block' : '' }};">
                            @php $stopCounts = \App\Models\LoanDeduction::counts(Auth::user()); $stopFilter = request()->routeIs('deductions-stopped') ? request('filter', 'pending') : null; @endphp
                            @if(\App\Models\PayrollDeduction::tableReady())
                            <li><a href="{{ route('deductions-payroll') }}" class="{{ routeActive('deductions-payroll') }}"> - Payroll Deductions</a></li>
                            @endif
                            @foreach(\App\Models\LoanDeduction::FILTERS as $key => $label)
                            <li><a href="{{ route('deductions-stopped', ['filter' => $key]) }}" class="{{ $stopFilter === $key ? 'active' : '' }}"> - {{ $label }} <span style="opacity:.7">({{ $stopCounts[$key] }})</span></a></li>
                            @endforeach
                        </ul>
                    </li>
                    @endif
                    @php $reportsOpen = request()->is('v1/loans/reports/*') || request()->routeIs('loans-applications'); @endphp
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ $reportsOpen ? 'active' : '' }}" href="javascript:void(0)"><i data-feather="bar-chart-2"></i><span>Reports</span></a>
                        <ul class="nav-submenu menu-content" style="display: {{ $reportsOpen ? 'block' : '' }};">
                            <li><a href="{{route('loans-applications')}}" class="{{routeActive('loans-applications')}}"> - Customise Report</a></li>
                            <li><a href="{{route('loans-report', 'new')}}" class="{{ request()->is('v1/loans/reports/new') ? 'active' : '' }}"> - New Loans Report</a></li>
                            <li><a href="{{route('loans-report', 'restructuring')}}" class="{{ request()->is('v1/loans/reports/restructuring') ? 'active' : '' }}"> - Restructuring Report</a></li>
                            <li><a href="{{route('loans-report', 'takeover')}}" class="{{ request()->is('v1/loans/reports/takeover') ? 'active' : '' }}"> - Takeover Report</a></li>
                            <li><a href="{{route('loans-report', 'topup')}}" class="{{ request()->is('v1/loans/reports/topup') ? 'active' : '' }}"> - Top-up Report</a></li>
                        </ul>
                    </li>
                     @endif
                    <li class="dropdown">
                        <a class="nav-link menu-title {{(request()->is('v1/security/*')) ? 'active' : ''}}" href="javascript:void(0)"><i data-feather="settings"></i><span>Security & Settings</span></a>
                        <ul class="nav-submenu menu-content" style="display: {{ (request()->is('v1/security/*')) ? 'block' : '' }};">
                            <li><a href="{{route('security-user-profile')}}" class="{{routeActive('security-user-profile')}}"> - Your Profile</a></li>
                            @if(Auth::user()->role == 'ADMIN' || Auth::user()->email == 'cmselewa@azaniabank.co.tz'  )
                                <li><a href="{{route('portal-users')}}" class="{{routeActive('portal-users')}}"> - System Users</a></li>
                                <li><a href="{{route('branches-list')}}" class="{{routeActive('branches-list')}}"> - Branches </a></li>
                                @if(Auth::user()->role == 'ADMIN') 
                                    <li><a href="{{route('security-system-configurations')}}" class="{{routeActive('security-system-configurations')}}"> - Configurations</a></li>
                                    <li><a href="{{route('security-system-audit-trail')}}" class="{{routeActive('security-system-audit-trail')}}"> - Audit Trail</a></li>
                                @endif
                            @endif
                        </ul>
                    </li>   
                </ul>
            </div>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </div>  
    </nav>
</header>
