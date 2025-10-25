<?php
$page_title = 'Products - ShopMaster';
ob_start();
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="display-4 fw-bold mb-4">Our Products</h1>
            <p class="lead text-muted mb-5">Discover our wide range of quality products</p>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="row g-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" id="search-input" placeholder="Search products...">
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="category-filter">
                        <option value="">All Categories</option>
                        <!-- Categories will be loaded here -->
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="sort-select">
                        <option value="name">Sort by Name</option>
                        <option value="price">Sort by Price</option>
                        <option value="created_at">Sort by Date</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="col-lg-4 text-end">
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-secondary active" id="grid-view">
                    <i class="fas fa-th"></i>
                </button>
                <button type="button" class="btn btn-outline-secondary" id="list-view">
                    <i class="fas fa-list"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="row" id="products-container">
        <!-- Products will be loaded here -->
    </div>

    <!-- Pagination -->
    <nav aria-label="Products pagination" class="mt-5">
        <ul class="pagination justify-content-center" id="pagination">
            <!-- Pagination will be loaded here -->
        </ul>
    </nav>
</div>

<script>
let currentPage = 1;
let currentSearch = '';
let currentCategory = '';
let currentSort = 'name';
let currentOrder = 'ASC';

document.addEventListener('DOMContentLoaded', function() {
    loadCategories();
    loadProducts();
    setupEventListeners();
});

function setupEventListeners() {
    // Search input
    document.getElementById('search-input').addEventListener('input', debounce(function(e) {
        currentSearch = e.target.value;
        currentPage = 1;
        loadProducts();
    }, 500));

    // Category filter
    document.getElementById('category-filter').addEventListener('change', function(e) {
        currentCategory = e.target.value;
        currentPage = 1;
        loadProducts();
    });

    // Sort select
    document.getElementById('sort-select').addEventListener('change', function(e) {
        currentSort = e.target.value;
        currentPage = 1;
        loadProducts();
    });

    // View toggle
    document.getElementById('grid-view').addEventListener('click', function() {
        this.classList.add('active');
        document.getElementById('list-view').classList.remove('active');
        document.getElementById('products-container').className = 'row';
    });

    document.getElementById('list-view').addEventListener('click', function() {
        this.classList.add('active');
        document.getElementById('grid-view').classList.remove('active');
        document.getElementById('products-container').className = 'row list-view';
    });
}

async function loadCategories() {
    try {
        const response = await fetch('api/categories');
        const categories = await response.json();
        
        const select = document.getElementById('category-filter');
        select.innerHTML = '<option value="">All Categories</option>' +
            categories.map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');
    } catch (error) {
        console.error('Error loading categories:', error);
    }
}

async function loadProducts() {
    try {
        const params = new URLSearchParams({
            page: currentPage,
            search: currentSearch,
            category: currentCategory,
            sort: currentSort,
            order: currentOrder
        });

        const response = await fetch(`api/products?${params}`);
        const data = await response.json();
        
        renderProducts(data.products);
        renderPagination(data.pagination);
    } catch (error) {
        console.error('Error loading products:', error);
    }
}

function renderProducts(products) {
    const container = document.getElementById('products-container');
    
    if (products.length === 0) {
        container.innerHTML = `
            <div class="col-12 text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No products found</h4>
                <p class="text-muted">Try adjusting your search criteria</p>
            </div>
        `;
        return;
    }

    container.innerHTML = products.map(product => `
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card product-card h-100">
                <img src="assets/images/Big_phone_with_cart.jpg" class="card-img-top" alt="${product.name}">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">${product.name}</h5>
                    <p class="card-text text-muted">${product.description ? product.description.substring(0, 100) + '...' : ''}</p>
                    <div class="mt-auto">
                        <div class="product-price mb-3">$${parseFloat(product.price).toFixed(2)}</div>
                        <div class="d-flex gap-2">
                            <a href="?page=product&id=${product.id}" class="btn btn-outline-primary flex-fill">
                                <i class="fas fa-eye me-1"></i>View
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

function renderPagination(pagination) {
    const container = document.getElementById('pagination');
    
    if (pagination.total_pages <= 1) {
        container.innerHTML = '';
        return;
    }

    let paginationHTML = '';
    
    // Previous button
    paginationHTML += `
        <li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="changePage(${pagination.current_page - 1})">Previous</a>
        </li>
    `;

    // Page numbers
    for (let i = 1; i <= pagination.total_pages; i++) {
        if (i === 1 || i === pagination.total_pages || (i >= pagination.current_page - 2 && i <= pagination.current_page + 2)) {
            paginationHTML += `
                <li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="changePage(${i})">${i}</a>
                </li>
            `;
        } else if (i === pagination.current_page - 3 || i === pagination.current_page + 3) {
            paginationHTML += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }

    // Next button
    paginationHTML += `
        <li class="page-item ${pagination.current_page === pagination.total_pages ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="changePage(${pagination.current_page + 1})">Next</a>
        </li>
    `;

    container.innerHTML = paginationHTML;
}

function changePage(page) {
    if (page < 1) return;
    currentPage = page;
    loadProducts();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}
</script>

<style>
.list-view .col-lg-4 {
    flex: 0 0 100%;
    max-width: 100%;
}

.list-view .product-card {
    flex-direction: row;
}

.list-view .product-card .card-img-top {
    width: 200px;
    height: 150px;
    object-fit: cover;
}

.list-view .product-card .card-body {
    flex: 1;
}
</style>

<?php
$content = ob_get_clean();
include 'includes/layout.php';
?>

