@extends('layouts.app')

@section('content')
<div class="event-show-container">
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-content">
            <div class="logo">
                <h1>Event <span class="text-purple">Planner</span></h1>
            </div>
            <div class="nav-right">
                @auth
                    <div class="user-menu">
                        <button class="user-btn" onclick="toggleDropdown()">
                            <span class="user-icon">👤</span>
                            <span class="user-name">{{ Auth::user()->name }}</span>
                            <svg width="12" height="8" viewBox="0 0 12 8" fill="none">
                                <path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <div class="dropdown-menu" id="dropdownMenu">
                            <a href="{{ route('profile.index') }}" class="dropdown-item">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M13.3333 14V12.6667C13.3333 11.9594 13.0524 11.2811 12.5523 10.781C12.0522 10.281 11.3739 10 10.6667 10H5.33333C4.62609 10 3.94781 10.281 3.44772 10.781C2.94762 11.2811 2.66667 11.9594 2.66667 12.6667V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8 7.33333C9.47276 7.33333 10.6667 6.13943 10.6667 4.66667C10.6667 3.19391 9.47276 2 8 2C6.52724 2 5.33333 3.19391 5.33333 4.66667C5.33333 6.13943 6.52724 7.33333 8 7.33333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Profile
                            </a>
                            <a href="{{ route('events.index') }}" class="dropdown-item">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M12.6667 2.66667H3.33333C2.59695 2.66667 2 3.26362 2 4V13.3333C2 14.0697 2.59695 14.6667 3.33333 14.6667H12.6667C13.403 14.6667 14 14.0697 14 13.3333V4C14 3.26362 13.403 2.66667 12.6667 2.66667Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10.6667 1.33333V4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.33333 1.33333V4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2 6.66667H14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                My Events
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" class="dropdown-form">
                                @csrf
                                <button type="submit" class="dropdown-item logout-btn">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M6 14H3.33333C2.97971 14 2.64057 13.8595 2.39052 13.6095C2.14048 13.3594 2 13.0203 2 12.6667V3.33333C2 2.97971 2.14048 2.64057 2.39052 2.39052C2.64057 2.14048 2.97971 2 3.33333 2H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10.6667 11.3333L14 8L10.6667 4.66667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M14 8H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section with Event Image -->
    <section class="event-hero">
        <div class="hero-overlay"></div>
        <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="hero-image">
        <div class="hero-content">
            <span class="event-badge">Event</span>
            <h1 class="event-title">{{ $event->title }}</h1>
            <button class="btn-book">Book Now</button>
        </div>
    </section>

    <!-- Event Details Section -->
    <section class="event-details-section">
        <div class="details-container">
            <div class="details-grid">
                <!-- Description -->
                <div class="detail-card">
                    <h2 class="detail-title">Description</h2>
                    <p class="detail-text">{{ $event->description ?? 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.' }}</p>
                </div>

                <!-- Hours -->
                <div class="detail-card">
                    <h2 class="detail-title">Hours</h2>
                    <div class="hours-info">
                        <div class="hour-row">
                            <span class="hour-label">Start</span>
                            <span class="hour-value">{{ $event->start_time ?? '19h - 00h00' }}</span>
                        </div>
                        <div class="hour-row">
                            <span class="hour-label">End</span>
                            <span class="hour-value">{{ $event->end_time ?? '23h - 00h00' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Capacity -->
                <div class="detail-card">
                    <h2 class="detail-title">Capacity</h2>
                    <div class="capacity-info">
                        <div class="capacity-row">
                            <span class="capacity-label">Total places</span>
                            <span class="capacity-value">{{ $event->max_participants ?? 'Max personnes' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Other Events Section -->
    <section class="other-events-section">
        <div class="other-events-container">
            <h2 class="section-title">Other events you may like</h2>
            
            <div class="events-grid">
                @foreach($relatedEvents ?? [] as $relatedEvent)
                    <a href="{{ route('events.show', $relatedEvent->id) }}" class="event-card">
                        <div class="event-image">
                            <img src="{{ $relatedEvent->image_url }}" alt="{{ $relatedEvent->title }}">
                            <span class="event-badge-small">Event</span>
                        </div>
                        <div class="event-card-content">
                            <h3 class="event-card-title">{{ $relatedEvent->title }}</h3>
                            <div class="event-card-info">
                                <span class="event-date">{{ $relatedEvent->date ? $relatedEvent->date->format('d.m.Y') : 'Date TBA' }}</span>
                                <span class="event-location-small">{{ $relatedEvent->location ?? 'Location' }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">
                <h2>Event <span class="text-purple">Planner</span></h2>
                <p class="footer-tagline">Plan your perfect event</p>
            </div>
            <div class="footer-links">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('events.index') }}">Events</a>
                <a href="#">Sign In</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>Axel Dalencour © 2025 Event Planner</p>
        </div>
    </footer>
</div>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.event-show-container {
    min-height: 100vh;
    background-color: #f9f9f9;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
}

/* Navbar - Same as home */
.navbar {
    background-color: white;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 100;
}

.navbar-content {
    max-width: 1400px;
    margin: 0 auto;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo h1 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #000;
}

.text-purple {
    color: #7c3aed;
}

.user-menu {
    position: relative;
}

.user-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background-color: #f5f5f5;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
}

.user-btn:hover {
    background-color: #e5e5e5;
}

.user-icon {
    font-size: 1.25rem;
}

.user-name {
    font-size: 0.875rem;
    font-weight: 500;
    color: #000;
}

.dropdown-menu {
    position: absolute;
    top: calc(100% + 0.5rem);
    right: 0;
    background-color: white;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    min-width: 200px;
    display: none;
}

.dropdown-menu.active {
    display: block;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    color: #333;
    text-decoration: none;
    transition: background-color 0.2s;
    font-size: 0.875rem;
}

.dropdown-item:hover {
    background-color: #f5f5f5;
}

.dropdown-divider {
    height: 1px;
    background-color: #e5e5e5;
    margin: 0.5rem 0;
}

.dropdown-form {
    margin: 0;
}

.logout-btn {
    width: 100%;
    text-align: left;
    background: none;
    border: none;
    cursor: pointer;
}

/* Hero Section */
.event-hero {
    position: relative;
    height: 500px;
    overflow: hidden;
}

.hero-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.7));
    z-index: 1;
}

.hero-content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 3rem 2rem;
    z-index: 2;
    max-width: 1400px;
    margin: 0 auto;
}

.event-badge {
    display: inline-block;
    padding: 0.5rem 1rem;
    background-color: rgba(124, 58, 237, 0.9);
    color: white;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.event-title {
    font-size: 3rem;
    font-weight: 700;
    color: white;
    margin-bottom: 0.5rem;
    line-height: 1.2;
}

.event-location {
    font-size: 1.125rem;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 2rem;
}

.btn-book {
    padding: 0.875rem 2.5rem;
    background-color: #7c3aed;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-book:hover {
    background-color: #6d28d9;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.4);
}

/* Event Details Section */
.event-details-section {
    background-color: white;
    padding: 3rem 0;
}

.details-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
}

.details-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 2rem;
}

.detail-card {
    background-color: #f9f9f9;
    padding: 2rem;
    border-radius: 12px;
}

.detail-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #000;
    margin-bottom: 1rem;
}

.detail-text {
    font-size: 0.9375rem;
    color: #666;
    line-height: 1.7;
}

.hours-info, .capacity-info {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.hour-row, .capacity-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.hour-label, .capacity-label {
    font-size: 0.875rem;
    color: #666;
}

.hour-value, .capacity-value {
    font-size: 0.9375rem;
    font-weight: 600;
    color: #7c3aed;
}

/* Other Events Section */
.other-events-section {
    background-color: #f9f9f9;
    padding: 3rem 0;
}

.other-events-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
}

.section-title {
    font-size: 1.75rem;
    font-weight: 600;
    margin-bottom: 2rem;
    color: #000;
}

.events-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
}

.event-card {
    background-color: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    transition: all 0.3s;
    text-decoration: none;
    color: inherit;
}

.event-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
}

.event-image {
    position: relative;
    width: 100%;
    height: 180px;
    overflow: hidden;
}

.event-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.event-badge-small {
    position: absolute;
    top: 0.75rem;
    left: 0.75rem;
    padding: 0.25rem 0.625rem;
    background-color: rgba(124, 58, 237, 0.9);
    color: white;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
}

.event-card-content {
    padding: 1.25rem;
}

.event-card-title {
    font-size: 1rem;
    font-weight: 600;
    color: #000;
    margin-bottom: 0.75rem;
    line-height: 1.4;
}

.event-card-info {
    display: flex;
    flex-direction: column;
    gap: 0.375rem;
}

.event-date, .event-location-small {
    font-size: 0.8125rem;
    color: #666;
}

/* Footer */
.footer {
    background-color: #1e1b4b;
    color: white;
    padding: 3rem 0 1.5rem;
}

.footer-content {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.footer-logo h2 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.footer-tagline {
    font-size: 0.875rem;
    color: rgba(255, 255, 255, 0.7);
}

.footer-links {
    display: flex;
    gap: 2rem;
}

.footer-links a {
    color: white;
    text-decoration: none;
    font-size: 0.9375rem;
    transition: color 0.3s;
}

.footer-links a:hover {
    color: #7c3aed;
}

.footer-bottom {
    max-width: 1400px;
    margin: 0 auto;
    padding: 1.5rem 2rem 0;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    text-align: center;
}

.footer-bottom p {
    font-size: 0.875rem;
    color: rgba(255, 255, 255, 0.6);
}

/* Responsive */
@media (max-width: 1024px) {
    .details-grid {
        grid-template-columns: 1fr;
    }
    
    .event-title {
        font-size: 2rem;
    }
}

@media (max-width: 768px) {
    .navbar-content {
        padding: 1rem;
    }

    .user-name {
        display: none;
    }

    .event-hero {
        height: 400px;
    }

    .hero-content {
        padding: 2rem 1rem;
    }

    .event-title {
        font-size: 1.75rem;
    }

    .events-grid {
        grid-template-columns: 1fr;
    }

    .footer-content {
        flex-direction: column;
        gap: 2rem;
        text-align: center;
    }

    .footer-links {
        flex-direction: column;
        gap: 1rem;
    }
}
</style>

<script>
function toggleDropdown() {
    const dropdown = document.getElementById('dropdownMenu');
    dropdown.classList.toggle('active');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const userMenu = document.querySelector('.user-menu');
    const dropdown = document.getElementById('dropdownMenu');
    
    if (userMenu && !userMenu.contains(event.target)) {
        dropdown.classList.remove('active');
    }
});
</script>
@endsection