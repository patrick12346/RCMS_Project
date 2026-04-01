const API_BASE = '';

function initApp() {
    loadDashboard();
}

function setupLogout() {
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async function(e) {
            e.preventDefault();
            try {
                await fetch('/api/logout.php', { method: 'POST' });
                window.location.href = '/login.php';
            } catch (err) {
                window.location.href = '/login.php';
            }
        });
    }
}

async function loadDashboard() {
    const statsContainer = document.getElementById('dashboardStats');
    const announcementsContainer = document.getElementById('latestAnnouncements');
    const tasksContainer = document.getElementById('myTasks');
    
    if (!statsContainer) return;
    
    const user = currentUser;
    let stats = [];
    
    try {
        const [usersRes, roomsRes, bookingsRes, maintenanceRes] = await Promise.all([
            fetch('/api/users.php').then(r => r.json()).catch(() => ({ users: [] })),
            fetch('/api/rooms.php').then(r => r.json()).catch(() => ({ rooms: [] })),
            fetch('/api/bookings.php?status=pending').then(r => r.json()).catch(() => ({ bookings: [] })),
            fetch('/api/maintenance.php?status=pending').then(r => r.json()).catch(() => ({ requests: [] }))
        ]);
        
        if (user.role === 'admin' || user.role === 'staff') {
            stats = [
                { title: 'Total Users', value: usersRes.users?.length || 0, icon: 'bi-people', color: 'primary' },
                { title: 'Total Rooms', value: roomsRes.rooms?.length || 0, icon: 'bi-door-open', color: 'success' },
                { title: 'Pending Bookings', value: bookingsRes.bookings?.length || 0, icon: 'bi-calendar-check', color: 'warning' },
                { title: 'Pending Maintenance', value: maintenanceRes.requests?.length || 0, icon: 'bi-tools', color: 'danger' },
            ];
        } else if (user.role === 'maintenance') {
            stats = [
                { title: 'Pending Requests', value: maintenanceRes.requests?.length || 0, icon: 'bi-tools', color: 'warning' },
            ];
        } else if (user.role === 'student') {
            const myBookings = await fetch('/api/bookings.php?action=my').then(r => r.json()).catch(() => ({ bookings: [] }));
            const myRequests = await fetch('/api/maintenance.php?action=my').then(r => r.json()).catch(() => ({ requests: [] }));
            
            stats = [
                { title: 'My Bookings', value: myBookings.bookings?.length || 0, icon: 'bi-calendar-check', color: 'primary' },
                { title: 'My Requests', value: myRequests.requests?.length || 0, icon: 'bi-tools', color: 'warning' },
            ];
        }
        
        statsContainer.innerHTML = stats.map(s => `
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">${s.title}</h6>
                                <h2 class="mb-0">${s.value}</h2>
                            </div>
                            <div class="fs-1 text-${s.color}">
                                <i class="${s.icon}"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
        
    } catch (err) {
        statsContainer.innerHTML = '<p class="text-muted">Failed to load</p>';
    }
    
    if (announcementsContainer) {
        try {
            const res = await fetch('/api/announcements.php');
            const data = await res.json();
            
            if (data.announcements && data.announcements.length > 0) {
                announcementsContainer.innerHTML = data.announcements.slice(0, 3).map(a => `
                    <div class="mb-3">
                        <h6>${a.title}</h6>
                        <p class="text-muted small mb-1">${a.content.substring(0, 80)}...</p>
                        <small class="text-muted">${a.created_at}</small>
                    </div>
                `).join('');
            } else {
                announcementsContainer.innerHTML = '<p class="text-muted">No announcements</p>';
            }
        } catch (err) {
            announcementsContainer.innerHTML = '<p class="text-muted">Failed to load</p>';
        }
    }
    
    if (tasksContainer) {
        try {
            if (user.role === 'student') {
                const [bookingsRes, requestsRes] = await Promise.all([
                    fetch('/api/bookings.php?action=my').then(r => r.json()),
                    fetch('/api/maintenance.php?action=my').then(r => r.json())
                ]);
                
                const pendingBookings = bookingsRes.bookings?.filter(b => b.status === 'pending') || [];
                const pendingRequests = requestsRes.requests?.filter(r => r.status === 'pending') || [];
                
                let html = '';
                if (pendingBookings.length > 0) {
                    html += `<p><strong>Pending Bookings:</strong> ${pendingBookings.length} items</p>`;
                }
                if (pendingRequests.length > 0) {
                    html += `<p><strong>Processing Maintenance:</strong> ${pendingRequests.length} items</p>`;
                }
                if (!html) html = '<p class="text-muted">No pending tasks</p>';
                
                tasksContainer.innerHTML = html;
            } else if (user.role === 'maintenance') {
                const res = await fetch('/api/maintenance.php');
                const data = await res.json();
                const pending = data.requests?.filter(r => r.status === 'pending') || [];
                tasksContainer.innerHTML = pending.length > 0 
                    ? `<p><strong>Pending Requests:</strong> ${pending.length} items</p>`
                    : '<p class="text-muted">No pending tasks</p>';
            } else {
                tasksContainer.innerHTML = '<p class="text-muted">No pending tasks</p>';
            }
        } catch (err) {
            tasksContainer.innerHTML = '<p class="text-muted">Failed to load</p>';
        }
    }
}

function showAlert(message, type = 'danger') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.role = 'alert';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container-fluid');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
        setTimeout(() => alertDiv.remove(), 5000);
    }
}

async function apiRequest(url, options = {}) {
    try {
        const response = await fetch(url, {
            ...options,
            headers: {
                'Content-Type': 'application/json',
                ...options.headers,
            },
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'Request failed');
        }
        
        return data;
    } catch (err) {
        showAlert(err.message);
        throw err;
    }
}

setupLogout();