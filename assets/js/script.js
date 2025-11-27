// Donation Tracking CMS - JavaScript Functions

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Mobile sidebar toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    }

    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Confirm delete actions
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const itemName = this.getAttribute('data-item') || 'this item';
            if (confirm(`Are you sure you want to delete ${itemName}? This action cannot be undone.`)) {
                window.location.href = this.href;
            }
        });
    });

    // Form validation
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                const searchForm = document.getElementById('searchForm');
                if (searchForm) {
                    searchForm.submit();
                }
            }, 500);
        });
    }

    // Date range picker initialization
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(function(input) {
        // Set max date to today for past dates
        if (input.classList.contains('past-date-only')) {
            input.max = new Date().toISOString().split('T')[0];
        }
    });

    // Currency formatting
    const currencyInputs = document.querySelectorAll('.currency-input');
    currencyInputs.forEach(function(input) {
        input.addEventListener('blur', function() {
            const value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2);
            }
        });
    });

    // Phone number formatting
    const phoneInputs = document.querySelectorAll('.phone-input');
    phoneInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.length >= 6) {
                value = value.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
            } else if (value.length >= 3) {
                value = value.replace(/(\d{3})(\d{3})/, '($1) $2');
            }
            this.value = value;
        });
    });

    // Dynamic donor search for donation form
    const donorSearch = document.getElementById('donorSearch');
    if (donorSearch) {
        let searchTimeout;
        donorSearch.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length >= 2) {
                searchTimeout = setTimeout(function() {
                    searchDonors(query);
                }, 300);
            } else {
                hideDonorResults();
            }
        });
    }

    // Chart initialization (if Chart.js is loaded)
    if (typeof Chart !== 'undefined') {
        initializeCharts();
    }
});

// Donor search function
function searchDonors(query) {
    fetch(`/admin/ajax/search_donors.php?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            displayDonorResults(data);
        })
        .catch(error => {
            console.error('Error searching donors:', error);
        });
}

// Display donor search results
function displayDonorResults(donors) {
    const resultsContainer = document.getElementById('donorResults');
    if (!resultsContainer) return;

    if (donors.length === 0) {
        resultsContainer.innerHTML = '<div class="list-group-item">No donors found</div>';
    } else {
        let html = '';
        donors.forEach(function(donor) {
            html += `
                <div class="list-group-item list-group-item-action donor-result" 
                     data-donor-id="${donor.id}" 
                     data-donor-name="${donor.first_name} ${donor.last_name}">
                    <strong>${donor.first_name} ${donor.last_name}</strong>
                    ${donor.email ? `<br><small class="text-muted">${donor.email}</small>` : ''}
                </div>
            `;
        });
        resultsContainer.innerHTML = html;

        // Add click handlers
        const donorResults = resultsContainer.querySelectorAll('.donor-result');
        donorResults.forEach(function(result) {
            result.addEventListener('click', function() {
                selectDonor(this.dataset.donorId, this.dataset.donorName);
            });
        });
    }

    resultsContainer.style.display = 'block';
}

// Select donor from search results
function selectDonor(donorId, donorName) {
    const donorIdInput = document.getElementById('donor_id');
    const donorSearch = document.getElementById('donorSearch');
    
    if (donorIdInput && donorSearch) {
        donorIdInput.value = donorId;
        donorSearch.value = donorName;
        hideDonorResults();
    }
}

// Hide donor search results
function hideDonorResults() {
    const resultsContainer = document.getElementById('donorResults');
    if (resultsContainer) {
        resultsContainer.style.display = 'none';
    }
}

// Initialize charts
function initializeCharts() {
    // Monthly donations chart
    const monthlyChart = document.getElementById('monthlyDonationsChart');
    if (monthlyChart && monthlyDonationsData) {
        new Chart(monthlyChart, {
            type: 'line',
            data: {
                labels: monthlyDonationsData.labels,
                datasets: [{
                    label: 'Monthly Donations',
                    data: monthlyDonationsData.amounts,
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }

    // Payment methods chart
    const paymentChart = document.getElementById('paymentMethodsChart');
    if (paymentChart && paymentMethodsData) {
        new Chart(paymentChart, {
            type: 'doughnut',
            data: {
                labels: paymentMethodsData.labels,
                datasets: [{
                    data: paymentMethodsData.amounts,
                    backgroundColor: [
                        '#3498db',
                        '#27ae60',
                        '#f39c12',
                        '#e74c3c',
                        '#9b59b6',
                        '#34495e'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
}

// Utility functions
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// Export functions for global use
window.DonationCMS = {
    searchDonors: searchDonors,
    selectDonor: selectDonor,
    formatCurrency: formatCurrency,
    formatDate: formatDate
};

