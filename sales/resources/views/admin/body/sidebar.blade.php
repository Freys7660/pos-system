<nav class="sidebar bg-dark text-white" id="sidebar" style="width: 250px; height: 100vh; overflow-y: auto;">
  <div class="p-3">
    <h5 class="text-white" id="sidebarTitle">Modules</h5>

    <!-- Search Box -->
    <div class="search-container mb-3 position-relative">
      <input type="text" class="form-control" id="searchInput" placeholder="Search module...">
      <i class="bi bi-search position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
    </div>

    <!-- Sidebar Menu -->
    <ul class="nav flex-column" id="moduleList">
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('task') }}"><i class="bi bi-list-task me-2"></i> Tasks</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('meeting') }}"><i class="bi bi-calendar-event me-2"></i> Meetings</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('cells') }}"><i class="bi bi-telephone me-2"></i> Calls</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('products') }}"><i class="bi bi-box me-2"></i> Products</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('quotes') }}"><i class="bi bi-file-earmark-text me-2"></i> Quotes</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('salesorder') }}"><i class="bi bi-bag-check me-2"></i> Sales Orders</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('purchaseorder') }}"><i class="bi bi-cart4 me-2"></i> Purchase Orders</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('invoice') }}"><i class="bi bi-receipt me-2"></i> Invoices</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('salesinbox') }}"><i class="bi bi-envelope me-2"></i> SalesInbox</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('compaign') }}"><i class="bi bi-bullhorn me-2"></i> Campaigns</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('vendors') }}"><i class="bi bi-truck me-2"></i> Vendors</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('pricebook') }}"><i class="bi bi-journal-text me-2"></i> Price Books</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('case') }}"><i class="bi bi-briefcase me-2"></i> Cases</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('solutions') }}"><i class="bi bi-lightbulb me-2"></i> Solutions</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('documents') }}"><i class="bi bi-file-earmark me-2"></i> Documents</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('forecast') }}"><i class="bi bi-graph-up me-2"></i> Forecasts</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('visits') }}"><i class="bi bi-person-walking me-2"></i> Visits</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('social') }}"><i class="bi bi-share-fill me-2"></i> Social</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('services') }}"><i class="bi bi-tools me-2"></i> Services</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="{{ route('projects') }}"><i class="bi bi-kanban me-2"></i> Projects</a></li>
    </ul>
  </div>
</nav>

<!-- JS to enable filtering -->
<script>
  document.getElementById('searchInput').addEventListener('keyup', function () {
    const searchValue = this.value.toLowerCase();
    const items = document.querySelectorAll('#moduleList li');
    items.forEach(item => {
      const text = item.textContent.toLowerCase();
      item.style.display = text.includes(searchValue) ? '' : 'none';
    });
  });
</script>
