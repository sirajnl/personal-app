    <!-- Sidebar Navigation -->
    <nav class="sidebar">
      <div class="sidebar-content">
        <ul class="nav flex-column">

          <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
              <i class="bi bi-speedometer2 me-2"></i>
              Dashboard
            </a>
          </li>

          <li class="nav-item">
            <a href="customers.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : '' ?>">
              <i class="bi bi-people me-2"></i>
              Customers
            </a>
          </li>

          <li class="nav-item">
            <a href="tasks.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'tasks.php' ? 'active' : '' ?>">
              <i class="bi bi-check2-square me-2"></i>
              Tasks / Follow-ups
            </a>
          </li>

          <li class="nav-item">
            <a href="notes.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'notes.php' ? 'active' : '' ?>">
              <i class="bi bi-journal-text me-2"></i>
              Notes / Activities
            </a>
          </li>

          <!-- Financial Products Section -->
          <li class="nav-item">
            <div class="sidebar-heading">
              <i class="bi bi-bank me-1"></i>
              Financial Products
            </div>
          </li>

          <li class="nav-item">
            <a href="products.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : '' ?>">
              <i class="bi bi-box me-2"></i>
              Products
            </a>
          </li>

          <li class="nav-item">
            <a href="customer_products.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'customer_products.php' ? 'active' : '' ?>">
              <i class="bi bi-file-earmark-text me-2"></i>
              Applications
            </a>
          </li>

          <li class="nav-item">
            <a href="staff_performance.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'staff_performance.php' ? 'active' : '' ?>">
              <i class="bi bi-graph-up me-2"></i>
              Staff Performance
            </a>
          </li>

          <!-- System Section -->
          <li class="nav-item">
            <div class="sidebar-heading">
              <i class="bi bi-gear me-1"></i>
              System
            </div>
          </li>

          <li class="nav-item">
            <a href="staff.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'staff.php' ? 'active' : '' ?>">
              <i class="bi bi-person-badge me-2"></i>
              Staff Management
            </a>
          </li>

          <li class="nav-item">
            <a href="change_password.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'change_password.php' ? 'active' : '' ?>">
              <i class="bi bi-key me-2"></i>
              Change Password
            </a>
          </li>

          <li class="nav-item">
            <a href="index.php?a=logout" class="nav-link text-danger">
              <i class="bi bi-box-arrow-right me-2"></i>
              Logout
            </a>
          </li>

        </ul>
      </div>
    </nav>
