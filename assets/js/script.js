// Sidebar Toggle for Mobile
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('active');
}

// Search Table Functionality
function searchTable() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const tables = document.querySelectorAll('table tbody');

    tables.forEach(tbody => {
        const rows = tbody.getElementsByTagName('tr');

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const cells = row.getElementsByTagName('td');
            let found = false;

            // Search through all cells in the row
            for (let j = 0; j < cells.length; j++) {
                const cell = cells[j];
                if (cell) {
                    const textValue = cell.textContent || cell.innerText;
                    if (textValue.toLowerCase().indexOf(filter) > -1) {
                        found = true;
                        break;
                    }
                }
            }

            // Show or hide row based on search
            row.style.display = found ? '' : 'none';
        }
    });

    // Reset status pills to "All" if searching
    if (filter !== "") {
        const allPill = document.querySelector('.filter-pill.status-all');
        if (allPill && !allPill.classList.contains('active')) {
            updatePillStats('all');
        }
    }
}

// Filter Table by Status (Client Side)
function filterByStatus(status, element, event) {
    // Prevent default anchor behavior
    if (event) event.preventDefault();

    if (element) {
        // Toggle active class on pills
        const pills = document.querySelectorAll('.filter-pill');
        pills.forEach(p => p.classList.remove('active'));
        element.classList.add('active');
    }

    const tables = document.querySelectorAll('table tbody');
    tables.forEach(tbody => {
        const rows = tbody.getElementsByTagName('tr');

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];

            if (status === 'all') {
                row.style.display = '';
                continue;
            }

            // Look for badge with class badge-[status]
            const badge = row.querySelector('.badge');
            let match = false;

            if (badge) {
                // Check if the badge has the class badge-[status]
                if (badge.classList.contains('badge-' + status.toLowerCase())) {
                    match = true;
                }
            }

            row.style.display = match ? '' : 'none';
        }
    });

    // Clear search input if filtering by specific status to avoid confusion
    if (status !== 'all') {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) searchInput.value = '';
    }

    return false;
}

// Custom Confirmation Dialog using SweetAlert2 (Premium Overhaul)
function swalConfirm(title, text, icon, confirmText, callback) {
    Swal.fire({
        title: title,
        text: text,
        icon: icon,
        showCancelButton: true,
        confirmButtonText: confirmText || 'Ya, Lanjutkan!',
        cancelButtonText: 'Batal',
        customClass: {
            popup: 'premium-swal animate__animated animate__fadeInUp',
            confirmButton: 'premium-confirm',
            cancelButton: 'premium-cancel'
        },
        buttonsStyling: false,
        showClass: {
            popup: 'animate__animated animate__fadeInUp animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutDown animate__faster'
        }
    }).then((result) => {
        if (result.isConfirmed && typeof callback === 'function') {
            callback();
        }
    });
}

// Enhanced SweetAlert2 Toast for Notifications
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    customClass: {
        popup: 'premium-swal-toast'
    },
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});

// Handle Flash Messages from PHP
document.addEventListener('DOMContentLoaded', function () {
    // This will be handled inside PHP files directly for now to avoid complexity 
    // but the library is ready.
});

function updatePillStats(activeStatus) {
    const pills = document.querySelectorAll('.filter-pill');
    pills.forEach(p => {
        if (p.classList.contains('status-' + activeStatus)) {
            p.classList.add('active');
        } else {
            p.classList.remove('active');
        }
    });
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function (event) {
    const sidebar = document.getElementById('sidebar');
    const hamburger = document.querySelector('.hamburger');

    if (sidebar && hamburger) {
        const isClickInside = sidebar.contains(event.target) || hamburger.contains(event.target);

        if (!isClickInside && window.innerWidth <= 992) {
            sidebar.classList.remove('active');
        }
    }
});

// Auto-focus search on Ctrl/Cmd + K
document.addEventListener('keydown', function (event) {
    if ((event.ctrlKey || event.metaKey) && event.key === 'k') {
        event.preventDefault();
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.focus();
        }
    }
});