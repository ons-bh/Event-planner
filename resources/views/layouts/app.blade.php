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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f0f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-container {
            display: flex;
            max-width: 1200px;
            width: 100%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            min-height: 600px;
        }

        .auth-image {
    flex: 1;
    background-size: cover;
    background-position: center;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.auth-image::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.85) 0%, rgba(118, 75, 162, 0.85) 100%);
}

/* Pour la page Sign Up */
.auth-image.signup-bg {
    background-image: url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&q=80');
}

/* Pour la page Sign In */
.auth-image.signin-bg {
    background-image: url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800&q=80');
}
        .overlay {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
            padding: 40px;
        }

        .overlay h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .overlay p {
            font-size: 16px;
            margin-bottom: 30px;
            opacity: 0.9;
            max-width: 300px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-transparent {
            display: inline-block;
            padding: 12px 50px;
            border: 2px solid white;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .btn-transparent:hover {
            background: white;
            color: #667eea;
        }

        .auth-form {
            flex: 1;
            padding: 60px 80px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 40px;
        }

        .brand {
            font-size: 14px;
            font-weight: 500;
            color: #333;
            display: block;
            margin-bottom: 10px;
        }

        .brand-highlight {
            color: #7c3aed;
        }

        .form-header h2 {
            font-size: 28px;
            font-weight: 600;
            color: #1a1a1a;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #666;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        .form-control:focus {
            outline: none;
            border-color: #7c3aed;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
        }

        .form-control.is-invalid {
            border-color: #ef4444;
        }

        .invalid-feedback {
            color: #ef4444;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }

        .form-group-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .form-check {
            display: flex;
            align-items: center;
        }

        .form-check-input {
            margin-right: 8px;
            cursor: pointer;
        }

        .form-check-label {
            font-size: 13px;
            color: #666;
            cursor: pointer;
        }

        .forgot-password {
            font-size: 13px;
            color: #7c3aed;
            text-decoration: none;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .btn-primary {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(124, 58, 237, 0.3);
        }

        @media (max-width: 968px) {
            .auth-container {
                flex-direction: column;
            }

            .auth-image {
                min-height: 300px;
            }

            .auth-form {
                padding: 40px 30px;
            }

            .overlay h1 {
                font-size: 36px;
            }
        }

        @media (max-width: 568px) {
            .auth-form {
                padding: 30px 20px;
            }

            .form-header h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>