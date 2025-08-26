let currentPage = 1;
let currentSearch = '';
let currentSort = 'spent';
let currentDir = 'DESC';

document.addEventListener('DOMContentLoaded', function() {
    initializeEventListeners();
    loadCustomers();
});

function initializeEventListeners() {
    document.getElementById('searchForm').addEventListener('submit', function(e) {
        e.preventDefault();
        handleFormSubmit();
    });

    let searchTimeout;
    document.getElementById('search').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentPage = 1;
            currentSearch = this.value.trim();
            
            // Basic validation
            if (currentSearch.length > 100) {
                showError('Search term is too long. Maximum 100 characters allowed.');
                return;
            }
            
            loadCustomers();
        }, 500);
    });

    document.getElementById('sort').addEventListener('change', function() {
        currentPage = 1;
        currentSort = this.value;
        loadCustomers();
    });

    document.getElementById('dir').addEventListener('change', function() {
        currentPage = 1;
        currentDir = this.value;
        loadCustomers();
    });
}

function handleFormSubmit() {
    currentPage = 1;
    currentSearch = document.getElementById('search').value.trim();
    currentSort = document.getElementById('sort').value;
    currentDir = document.getElementById('dir').value;
    
    // Basic validation
    if (currentSearch.length > 100) {
        showError('Search term is too long. Maximum 100 characters allowed.');
        return;
    }
    
    loadCustomers();
}

function loadCustomers() {
    showLoading();
    
    const params = new URLSearchParams({
        q: currentSearch,
        sort: currentSort,
        dir: currentDir,
        page: currentPage
    });

    fetch(`api/customers.php?${params}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            hideLoading();
            if (data.success) {
                renderCustomers(data.data.customers);
                renderPagination(data.data.pagination);
            } else {
                showError('Error loading data: ' + data.error);
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            showError('Network error: ' + error.message);
        });
}

function renderCustomers(customers) {
    const tbody = document.getElementById('customersTableBody');
    
    if (customers.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" style="text-align: center; padding: 50px; color: #666;">
                    <h3>No customers found</h3>
                    <p>Try adjusting your search criteria.</p>
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = customers.map(customer => `
        <tr>
            <td><strong>${escapeHtml(customer.name)}</strong></td>
            <td>${escapeHtml(customer.email)}</td>
            <td><span class="badge bg-info">${customer.orders_count}</span></td>
            <td><span class="text-success">$${formatNumber(customer.total_spent)}</span></td>
            <td>$${formatNumber(customer.avg_order_value)}</td>
            <td>${formatDate(customer.last_order_date)}</td>
            <td>
                <a href="orders.php?customer_id=${customer.id}" class="btn btn-outline-primary">View Orders</a>
            </td>
        </tr>
    `).join('');
}

function renderPagination(pagination) {
    const container = document.getElementById('paginationContainer');
    let html = '';

    if (pagination.has_prev) {
        html += `
            <li class="page-item">
                <a class="page-link" href="#" onclick="goToPage(1)">First</a>
            </li>
            <li class="page-item">
                <a class="page-link" href="#" onclick="goToPage(${pagination.prev_page})">Previous</a>
            </li>
        `;
    }

    html += `
        <li class="page-item active">
            <span class="page-link">
                Page ${pagination.current_page} of ${pagination.total_pages}
            </span>
        </li>
    `;

    if (pagination.has_next) {
        html += `
            <li class="page-item">
                <a class="page-link" href="#" onclick="goToPage(${pagination.next_page})">Next</a>
            </li>
            <li class="page-item">
                <a class="page-link" href="#" onclick="goToPage(${pagination.total_pages})">Last</a>
            </li>
        `;
    }

    container.innerHTML = html;
}

function goToPage(page) {
    currentPage = page;
    loadCustomers();
}

function showLoading() {
    document.getElementById('loadingIndicator').style.display = 'block';
    document.querySelector('.search-form').classList.add('loading');
}

function hideLoading() {
    document.getElementById('loadingIndicator').style.display = 'none';
    document.querySelector('.search-form').classList.remove('loading');
}

function showError(message) {
    const tbody = document.getElementById('customersTableBody');
    tbody.innerHTML = `
        <tr>
            <td colspan="7" style="text-align: center; padding: 50px; color: #d32f2f;">
                <h3>Error</h3>
                <p>${escapeHtml(message)}</p>
                <button onclick="loadCustomers()" class="btn btn-primary" style="margin-top: 10px;">
                    Try Again
                </button>
            </td>
        </tr>
    `;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatNumber(num) {
    return parseFloat(num).toFixed(2);
}

function formatDate(dateString) {
    if (!dateString) return 'N/A';
    
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

function resetSearch() {
    currentSearch = '';
    currentSort = 'spent';
    currentDir = 'DESC';
    currentPage = 1;
    
    document.getElementById('search').value = '';
    document.getElementById('sort').value = 'spent';
    document.getElementById('dir').value = 'DESC';
    
    loadCustomers();
}

function exportResults() {
    console.log('Export functionality not yet implemented');
    alert('Export functionality will be available soon!');
}