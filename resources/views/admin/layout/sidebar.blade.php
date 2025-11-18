      <aside id="layout-menu" class="layout-menu menu-vertical menu">
  <div class="app-brand demo">
    <a href="#" class="app-brand-link">
      <span class="app-brand-logo demo">
        <span class="text-primary">
          <img src="{{ asset('admin/img/logo/light-logo.png') }}">
        </span>
      </span>
      <span class="app-brand-text demo menu-text fw-bold ms-3">
        RED Hospitality & Leisure
      </span>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <!-- Dashboards -->
    @php
      $dashboardActive = request()->routeIs('dashboard') || request()->routeIs('report.create') || request()->routeIs('report-logs') || request()->routeIs('summary');
    @endphp

    <!-- <li class="menu-item {{ $dashboardActive ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon icon-base ti tabler-smart-home"></i>
        <div data-i18n="Dashboards">Dashboards</div>
       </a>

      <ul class="menu-sub">
       
      </ul>
    </li> -->
 <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
  
          <a href="{{ route('dashboard') }}" class="menu-link">
              <i class="menu-icon icon-base ti tabler-smart-home"></i>
            <div>Overview</div>
          </a>
        </li>

        <li class="menu-item {{ request()->routeIs('report.create') ? 'active' : '' }}">
          <a href="{{ route('report.create') }}" class="menu-link">
              <i class="menu-icon icon-base ti tabler-file-description"></i>
            <div>Generate Report</div>
          </a>
        </li>

        <li class="menu-item {{ request()->routeIs('report-logs') || request()->routeIs('summary')  ? 'active' : '' }} ">
          
          <a href="{{ route('report-logs') }}" class="menu-link">
              <i class="menu-icon icon-base ti tabler-history"></i>
            <div>Upload Logs</div>
          </a>
        </li>
    <!-- Apps & Pages -->
    <li class="menu-header small">
      <span class="menu-header-text" data-i18n="Apps & Pages">Apps &amp; Pages</span>
    </li>

    <li class="menu-item">
      <a href="javascript:void(0);" class="menu-link" onclick="logoutConfirm()">
        <i class="icon-base ti tabler-logout tabler-file-description"></i>
        <div>Logout</div>
      </a>
    </li>
  </ul>
</aside>

