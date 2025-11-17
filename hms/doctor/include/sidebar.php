<!-- Modern Sidebar -->
<div class="sidebar modern-sidebar" id="sidebar">
  <div class="sidebar-container perfect-scrollbar">
    <nav>
      <!-- Sidebar Title -->
      <div class="sidebar-title">
        <span>Main Navigation</span>
      </div>

      <!-- Navigation Menu -->
      <ul class="menu-list">
        
        <li>
          <a href="dashboard.php">
            <i class="ti-home icon"></i>
            <span>Dashboard</span>
          </a>
        </li>

        <li>
          <a href="appointment-history.php">
            <i class="ti-list icon"></i>
            <span>Appointment History</span>
          </a>
        </li>

        <li class="has-submenu">
          <a href="javascript:void(0);" class="submenu-toggle">
            <i class="ti-user icon"></i>
            <span>Patients</span>
            <i class="ti-angle-right arrow"></i>
          </a>

          <ul class="submenu">
            <li><a href="add-patient.php">Add Patient</a></li>
            <li><a href="manage-patient.php">Manage Patient</a></li>
          </ul>
        </li>

        <li>
          <a href="search.php">
            <i class="ti-search icon"></i>
            <span>Search</span>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</div>

<!-- Modern Sidebar Styles -->
<style>
 /* Doctor Sidebar Styled Same as Admin Sidebar (Clip-Two Theme) */

.modern-sidebar {
    width: 240px;
    background: #2e3e4e; /* ClipTwo dark theme */
    height: 100vh;
    color: #cfd7e3;
    position: fixed;
    top: 0;
    left: 0;
    box-shadow: 2px 0 6px rgba(0,0,0,0.2);
    z-index: 999;
    overflow-y: auto;
}

/* Sidebar Title */
.sidebar-title {
    padding: 18px 20px;
    font-size: 12px;
    text-transform: uppercase;
    color: #aebecd;
    letter-spacing: 1px;
    font-weight: 600;
}

/* Menu UL */
.menu-list {
    list-style: none;
    margin: 0;
    padding: 0;
}

/* Menu Items */
.menu-list li {
    border-bottom: 1px solid rgba(255,255,255,0.03);
}

.menu-list li a {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    font-size: 15px;
    color: #cfd7e3;
    text-decoration: none !important;
    transition: 0.3s;
    font-weight: 400;
}

/* Hover & Active */
.menu-list li a:hover,
.menu-list li.active > a {
    background: #1f2937;
    color: #fff;
}

/* Icons */
.icon {
    font-size: 18px;
    width: 30px;
    text-align: center;
    margin-right: 10px;
    color: #cfd7e3;
}

/* Submenu Arrow */
.arrow {
    margin-left: auto;
    font-size: 12px;
    transition: transform 0.3s ease;
}

/* Submenu Closed */
.submenu {
    display: none;
    background: #243442;
}

/* Submenu Items */
.submenu li a {
    padding: 10px 40px;
    font-size: 14px;
    color: #d2dce6;
}

.submenu li a:hover {
    background: #18232f;
    color: #fff;
}

/* Submenu Open */
.has-submenu.open > .submenu {
    display: block;
}

.has-submenu.open .arrow {
    transform: rotate(90deg);
}

</style>

<!-- Submenu Toggle Script -->
<script>
  document.querySelectorAll(".submenu-toggle").forEach(item => {
    item.addEventListener("click", () => {
      const parent = item.parentElement;
      parent.classList.toggle("open");
    });
  });
</script>
