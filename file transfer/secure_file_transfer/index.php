<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure File Transfer</title>
    <!-- External Stylesheets and Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #FFFFFF;
            color: #2B2B2B;
        }

        .navbar-dark {
            background-color: #2B2B2B;
        }

        .navbar-brand {
            color: #FFFFFF;
        }

        .nav-link {
            color: #D4D4D4;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #FFFFFF;
        }

        .nav-link.active {
            color: #FFFFFF;
        }

        header {
            background-color: #B3B3B3;
            padding: 60px 0;
        }

        header h1 {
            color: #FFFFFF;
            font-size: 2.5rem;
            animation: fadeInDown 1s;
        }

        header p {
            color: #D4D4D4;
            animation: fadeInUp 1s;
        }

        .btn-light {
            background-color: #FFFFFF;
            color: #2B2B2B;
            border: 1px solid #D4D4D4;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn-light:hover {
            background-color: #D4D4D4;
            color: #2B2B2B;
            transform: scale(1.05);
        }

        .feature-box {
            background-color: #FFFFFF;
            border: 1px solid #D4D4D4;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .feature-box h3 {
            color: #2B2B2B;
        }

        .feature-box p {
            color: #4F4F4F;
        }

        footer {
            background-color: #2B2B2B;
            color: #FFFFFF;
        }

        footer a {
            color: #D4D4D4;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        footer a:hover {
            color: #FFFFFF;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark py-3">
        <div class="container">
            <a class="navbar-brand animate__animated animate__fadeInLeft" href="#">Secure File Transfer</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <header class="text-center py-5">
        <div class="container">
            <h1 class="display-4">Securely Transfer Your Files</h1>
            <p class="lead">Your files are safe with us! Encrypt and share with ease.</p>
            <a href="upload.php" class="btn btn-lg btn-light mt-4 animate__animated animate__pulse animate__infinite">Get Started</a>
        </div>
    </header>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="feature-box animate__animated animate__fadeInUp">
                        <i class="bi bi-shield-lock display-4" style="color: #2B2B2B;"></i>
                        <h3 class="mt-3">Top-notch Security</h3>
                        <p>Your files are encrypted with the latest algorithms for complete safety.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box animate__animated animate__fadeInUp animate__delay-1s">
                        <i class="bi bi-cloud-arrow-up display-4" style="color: #2B2B2B;"></i>
                        <h3 class="mt-3">Easy Upload</h3>
                        <p>Quickly upload and share files with anyone, anywhere.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box animate__animated animate__fadeInUp animate__delay-2s">
                        <i class="bi bi-person-plus display-4" style="color: #2B2B2B;"></i>
                        <h3 class="mt-3">User-Friendly</h3>
                        <p>An intuitive interface designed for a seamless experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center py-4">
        <div class="container">
            <p>&copy; 2025 Secure File Transfer. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
