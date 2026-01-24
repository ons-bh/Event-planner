<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Event Planner') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff;
            color: #333;
            line-height: 1.6;
        }

        /* Navbar */
        .navbar {
            background: white;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            text-decoration: none;
        }

        .brand-highlight {
            color: #7c3aed;
        }

        .navbar-menu {
            display: flex;
            list-style: none;
            gap: 30px;
            align-items: center;
        }

        .navbar-menu a {
            color: #666;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .navbar-menu a:hover {
            color: #7c3aed;
        }

        .btn-nav {
            padding: 10px 25px;
            background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.3s;
        }

        .btn-nav:hover {
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            height: 600px;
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
            background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(124,58,237,0.5) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }

        .hero-title {
            font-size: 72px;
            font-weight: 900;
            margin-bottom: 20px;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .hero-subtitle {
            font-size: 24px;
            margin-bottom: 40px;
            font-weight: 300;
        }

        .btn-explore {
            padding: 15px 40px;
            background: #f59e0b;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-explore:hover {
            background: #d97706;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(245,158,11,0.3);
        }

        /* Upcoming Events */
        .upcoming-events {
            padding: 80px 50px;
        }

        .section-title {
            text-align: center;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 60px;
            color: #1a1a1a;
        }

        .highlight {
            color: #7c3aed;
        }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .event-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .event-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .event-image-wrapper {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .event-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .event-card:hover .event-image {
            transform: scale(1.1);
        }

        .event-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(124,58,237,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .event-card:hover .event-overlay {
            opacity: 1;
        }

        .btn-view {
            padding: 12px 30px;
            background: white;
            color: #7c3aed;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: transform 0.3s;
        }

        .btn-view:hover {
            transform: scale(1.05);
        }

        .event-info {
            padding: 20px;
        }

        .event-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #1a1a1a;
        }

        .event-date, .event-location {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }

        .icon-calendar, .icon-location {
            margin-right: 5px;
        }

        .icon-calendar::before {
            content: "📅 ";
        }

        .icon-location::before {
            content: "📍 ";
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 100%);
            padding: 80px 50px;
            text-align: center;
            color: white;
        }

        .cta-title {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .cta-text {
            font-size: 18px;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }

        .btn-cta-primary, .btn-cta-secondary {
            padding: 15px 50px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.3s;
            font-size: 16px;
        }

        .btn-cta-primary {
            background: white;
            color: #1e3a8a;
        }

        .btn-cta-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-cta-primary:hover, .btn-cta-secondary:hover {
            transform: translateY(-3px);
        }

        /* Event Detail Page */
        .event-header {
            position: relative;
            height: 500px;
            overflow: hidden;
        }

        .event-header-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .event-header-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.6) 0%, rgba(124,58,237,0.4) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .event-header-content {
            text-align: center;
            color: white;
            max-width: 800px;
            padding: 0 20px;
        }

        .event-detail-title {
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .event-detail-subtitle {
            font-size: 20px;
            font-weight: 300;
        }

        .event-details-section {
            padding: 80px 50px;
            background: #f9fafb;
        }

        .event-details-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 50px;
        }

        .section-heading {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1a1a1a;
        }

        .description-text {
            font-size: 16px;
            line-height: 1.8;
            color: #555;
            margin-bottom: 40px;
        }

        .event-info-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .info-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .info-card-title {
            font-size: 14px;
            font-weight: 600;
            color: #7c3aed;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .info-card-value {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 5px;
        }

        .info-card-time {
            font-size: 14px;
            color: #666;
        }

        .booking-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            position: sticky;
            top: 100px;
        }

        .booking-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 30px;
            color: #1a1a1a;
        }

        .booking-form .form-group {
            margin-bottom: 20px;
        }

        .booking-form label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .form-input:focus {
            outline: none;
            border-color: #7c3aed;
        }

        .btn-book {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .btn-book:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(124,58,237,0.3);
        }

        /* Other Events */
        .other-events-section {
            padding: 80px 50px;
            background: white;
        }

        .other-events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .other-event-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }

        .other-event-card:hover {
            transform: translateY(-5px);
        }

        .other-event-image-wrapper {
            height: 200px;
            overflow: hidden;
        }

        .other-event-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .other-event-info {
            padding: 15px;
        }

        .other-event-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1a1a1a;
        }

        .other-event-date, .other-event-location {
            font-size: 13px;
            color: #666;
            margin-bottom: 4px;
        }

        /* Footer CTA */
        .event-footer-cta {
            background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 100%);
            padding: 60px 50px;
            text-align: center;
            color: white;
        }

        .footer-cta-title {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .footer-cta-text {
            font-size: 16px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .footer-cta-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn-footer-primary, .btn-footer-secondary {
            padding: 12px 40px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.3s;
        }

        .btn-footer-primary {
            background: white;
            color: #1e3a8a;
        }

        .btn-footer-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.6);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            padding: 25px 30px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 30px;
            cursor: pointer;
            color: #666;
        }

        .modal-body {
            padding: 30px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .event-details-container {
                grid-template-columns: 1fr;
            }

            .events-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }

            .navbar-menu {
                display: none;
            }

            .hero-title {
                font-size: 48px;
            }

            .section-title {
                font-size: 32px;
            }

            .events-grid {
                grid-template-columns: 1fr;
            }

            .upcoming-events, .other-events-section {
                padding: 50px 20px;
            }

            .event-details-section {
                padding: 50px 20px;
            }

            .event-info-cards {
                grid-template-columns: 1fr;
            }

            .cta-buttons, .footer-cta-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <a href="{{ route('home') }}" class="navbar-brand">
            Event <span class="brand-highlight">Planner</span>
        </a>
        <ul class="navbar-menu">
           
            @auth
                <li><a href="#">Dashboard</a></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-nav">Logout</button>
                    </form>
                </li>
            @else
                <li><a href="{{ route('login') }}" class="btn-nav">Login</a></li>
                <li><a href="{{ route('register') }}" class="btn-nav">Sign Up</a></li>
            @endauth
        </ul>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer style="background: #1a1a1a; color: white; padding: 40px 50px; text-align: center;">
        <p>&copy; 2026 Event Planner. All rights reserved.</p>
    </footer>
</body>
</html>