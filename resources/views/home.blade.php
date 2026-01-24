@extends('layouts.main')

@section('content')
<div class="homepage">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-overlay">
            <h1 class="hero-title">MADE FOR THOSE<br>WHO DO</h1>
            <p class="hero-subtitle">The Home of Good Vibes</p>
            <button class="btn-explore" onclick="document.getElementById('events-section').scrollIntoView({behavior: 'smooth'})">
                Explore Events
            </button>
        </div>
        <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=1200&q=80" alt="Event" class="hero-image">
    </section>

    <!-- Upcoming Events Section -->
    <section class="upcoming-events" id="events-section">
        <h2 class="section-title">Upcoming <span class="highlight">Events</span></h2>
        
        <div class="events-grid">
            @forelse($events ?? [] as $event)
            <div class="event-card">
                <div class="event-image-wrapper">
                    <img src="{{ $event->image ?? 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=400&q=80' }}" 
                         alt="{{ $event->title }}" class="event-image">
                    <div class="event-overlay">
                        <a href="{{ route('events.show', $event->id) }}" class="btn-view">View Details</a>
                    </div>
                </div>
                <div class="event-info">
                    <h3 class="event-title">{{ $event->title }}</h3>
                    <p class="event-date">
                        <i class="icon-calendar"></i>
                        {{ $event->date ? \Carbon\Carbon::parse($event->date)->format('M d, Y') : 'Date TBA' }}
                    </p>
                    <p class="event-location">
                        <i class="icon-location"></i>
                        {{ $event->location ?? 'Location TBA' }}
                    </p>
                </div>
            </div>
            @empty
            <!-- Sample Events if no data -->
            <div class="event-card">
                <div class="event-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=400&q=80" alt="Event" class="event-image">
                    <div class="event-overlay">
                        <a href="#" class="btn-view">View Details</a>
                    </div>
                </div>
                <div class="event-info">
                    <h3 class="event-title">Summer Music Festival</h3>
                    <p class="event-date"><i class="icon-calendar"></i> Jun 15, 2026</p>
                    <p class="event-location"><i class="icon-location"></i> Central Park, NY</p>
                </div>
            </div>

            <div class="event-card">
                <div class="event-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=400&q=80" alt="Event" class="event-image">
                    <div class="event-overlay">
                        <a href="#" class="btn-view">View Details</a>
                    </div>
                </div>
                <div class="event-info">
                    <h3 class="event-title">Tech Conference 2026</h3>
                    <p class="event-date"><i class="icon-calendar"></i> Jul 20, 2026</p>
                    <p class="event-location"><i class="icon-location"></i> Convention Center</p>
                </div>
            </div>

            <div class="event-card">
                <div class="event-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=400&q=80" alt="Event" class="event-image">
                    <div class="event-overlay">
                        <a href="#" class="btn-view">View Details</a>
                    </div>
                </div>
                <div class="event-info">
                    <h3 class="event-title">Food & Wine Expo</h3>
                    <p class="event-date"><i class="icon-calendar"></i> Aug 10, 2026</p>
                    <p class="event-location"><i class="icon-location"></i> Downtown Square</p>
                </div>
            </div>

            <div class="event-card">
                <div class="event-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400&q=80" alt="Event" class="event-image">
                    <div class="event-overlay">
                        <a href="#" class="btn-view">View Details</a>
                    </div>
                </div>
                <div class="event-info">
                    <h3 class="event-title">Jazz Night Live</h3>
                    <p class="event-date"><i class="icon-calendar"></i> Sep 05, 2026</p>
                    <p class="event-location"><i class="icon-location"></i> Blue Note Club</p>
                </div>
            </div>

            <div class="event-card">
                <div class="event-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?w=400&q=80" alt="Event" class="event-image">
                    <div class="event-overlay">
                        <a href="#" class="btn-view">View Details</a>
                    </div>
                </div>
                <div class="event-info">
                    <h3 class="event-title">Art Gallery Opening</h3>
                    <p class="event-date"><i class="icon-calendar"></i> Oct 12, 2026</p>
                    <p class="event-location"><i class="icon-location"></i> Modern Art Museum</p>
                </div>
            </div>

            <div class="event-card">
                <div class="event-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=400&q=80" alt="Event" class="event-image">
                    <div class="event-overlay">
                        <a href="#" class="btn-view">View Details</a>
                    </div>
                </div>
                <div class="event-info">
                    <h3 class="event-title">Comedy Night Special</h3>
                    <p class="event-date"><i class="icon-calendar"></i> Nov 18, 2026</p>
                    <p class="event-location"><i class="icon-location"></i> Laugh Factory</p>
                </div>
            </div>
            @endforelse
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-content">
            <h2 class="cta-title">Event <span class="highlight">List</span></h2>
            <p class="cta-text">Lorem ipsum dolor sit amet, consectetur</p>
            <div class="cta-buttons">
                <a href="{{ route('events.index') }}" class="btn-cta-primary">Event</a>
                <a href="{{ route('register') }}" class="btn-cta-secondary">Login</a>
            </div>
        </div>
    </section>
</div>
@endsection