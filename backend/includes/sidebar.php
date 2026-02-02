<!-- Sidebar -->
    <ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/admin/dashboard">
        <div class="sidebar-brand-icon">
          <img src="/backend/assets/img/logo/logo2.png">
        </div>
        <div class="sidebar-brand-text mx-3">DreamMarket Admin</div>
      </a>
      <hr class="sidebar-divider my-0">
      <li class="nav-item active">
        <a class="nav-link" href="/admin/dashboard">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Dashboard</span></a>
      </li>
      <hr class="sidebar-divider">
      <div class="sidebar-heading">
        Features
      </div>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMembers" aria-expanded="true"
          aria-controls="collapseForm">
          <i class="fab fa-fw fa-wpforms"></i>
          <span>Members</span>
        </a>
        <div id="collapseMembers" class="collapse" aria-labelledby="headingForm" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Forms</h6>
            <a class="collapse-item" href="/admin/members/create">Add Members</a>
            <a class="collapse-item" href="/admin/members">All Members</a>
            <a class="collapse-item" href="/admin/members/vdp">VDP Members</a>
            <a class="collapse-item" href="/admin/members/anser">Anser Members</a>
            <a class="collapse-item" href="/admin/members/undefined">Undefine Members</a>
          </div>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseForm" aria-expanded="true"
          aria-controls="collapseForm">
          <i class="fab fa-fw fa-wpforms"></i>
          <span>Users</span>
        </a>
        <div id="collapseForm" class="collapse" aria-labelledby="headingForm" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Forms</h6>
            <a class="collapse-item" href="form_basics.html">All User</a>
            <a class="collapse-item" href="form_basics.html">Admins</a>
          </div>
        </div>
      </li>

      <hr class="sidebar-divider">
      <div class="sidebar-heading">
        Examples
      </div>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsegroup" aria-expanded="true"
          aria-controls="collapsegroup">
          <i class="fas fa-fw fa-columns"></i>
          <span>Group or CC</span>
        </a>
        <div id="collapsegroup" class="collapse" aria-labelledby="headingPage" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Groups or CC</h6>
            <a class="collapse-item" href="/admin/groups/create">Create Groups</a>
            <a class="collapse-item" href="/admin/groups">Group list</a>
          </div>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBilk" aria-expanded="true"
          aria-controls="collapseBilk">
          <i class="fas fa-fw fa-columns"></i>
          <span>Bulk members upload</span>
        </a>
        <div id="collapseBilk" class="collapse" aria-labelledby="headingPage" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Bulk Upload</h6>
            <a class="collapse-item" href="/admin/bulk/upload">Upload Members in Bulk</a>
            <a class="collapse-item" href="/admin/bulk/list">Bulk uploaded members</a>
          </div>
        </div>
      </li>

      <hr class="sidebar-divider">
      <div class="version" id="version-ruangadmin">1.0.1</div>
    </ul>
    <!-- Sidebar -->