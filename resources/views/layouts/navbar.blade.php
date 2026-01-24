<div class="page-header">
    <div class="logo">
        <h1>Event <span class="text-purple">Planner</span></h1>
    </div>
    <div class="header-nav">
        <a href="{{ route('admin.categories.index') }}" class="nav-link {{ Request::is('categories*') ? 'active' : '' }}">
            Categories
        </a>
        <a href="{{ route('events.index') }}" class="nav-link {{ Request::is('events*') ? 'active' : '' }}">
            Events
        </a>
    </div>
    <div class="header-actions">
        <div class="user-info">
            <div class="user-avatar">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'Admin' }}&background=7c3aed&color=fff" alt="User">
            </div>
            <div class="user-details">
                <span class="user-name">{{ Auth::user()->name ?? 'Admin' }}</span>
                <span class="user-email">{{ Auth::user()->email ?? 'admin@example.com' }}</span>
            </div>
        </div>
    </div>
</div>

<style>
.page-header {
    background-color: white;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.logo h1 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #000;
}

.text-purple {
    color: #7c3aed;
}

.header-nav {
    display: flex;
    gap: 2rem;
}

.nav-link {
    text-decoration: none;
    color: #666;
    font-weight: 500;
    padding: 0.5rem 0;
    border-bottom: 2px solid transparent;
    transition: all 0.3s;
}

.nav-link:hover {
    color: #7c3aed;
}

.nav-link.active {
    color: #7c3aed;
    border-bottom-color: #7c3aed;
}

.header-actions {
    display: flex;
    align-items: center;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    overflow: hidden;
}

.user-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.user-details {
    display: flex;
    flex-direction: column;
}

.user-name {
    font-weight: 600;
    font-size: 0.875rem;
    color: #000;
}

.user-email {
    font-size: 0.75rem;
    color: #666;
}

@media (max-width: 768px) {
    .header-nav {
        display: none;
    }
    
    .user-details {
        display: none;
    }
    
    .page-header {
        padding: 1rem;
    }
}
</style>