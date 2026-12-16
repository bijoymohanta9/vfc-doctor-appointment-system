<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($docName); ?> | Medical Portfolio</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="apple-touch-icon" href="favicon.png">

    <!-- Google Fonts & Font Awesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #0A2540;
            --primary-light: #13385c;
            --accent: #0284C7;
            --accent-hover: #0369A1;
            --gold: #F59E0B;
            --gold-hover: #D97706;
            --bg-light: #F8FAFC;
            --bg-alt: #F1F5F9;
            --text-dark: #0F172A;
            --text-muted: #475569;
            --border-color: #E2E8F0;
            --shadow-sm: 0 4px 6px -1px rgba(10, 37, 64, 0.05);
            --shadow-md: 0 12px 28px -4px rgba(10, 37, 64, 0.08);
            --shadow-lg: 0 20px 45px -8px rgba(10, 37, 64, 0.14);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--text-dark);
            background-color: #FFFFFF;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            line-height: 1.25;
        }

        /* --- Sticky Navigation --- */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(10, 37, 64, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 14px 24px;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-brand {
            color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 1.15rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-brand i {
            color: var(--gold);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            color: #CBD5E1;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            color: #FFFFFF;
        }

        .nav-cta {
            background: var(--gold);
            color: var(--primary) !important;
            padding: 9px 20px;
            border-radius: 50px;
            font-weight: 700 !important;
            font-size: 0.88rem !important;
            transition: transform 0.2s ease, background 0.2s ease !important;
        }

        .nav-cta:hover {
            background: var(--gold-hover);
            transform: translateY(-1px);
        }

        /* --- Hero / Header Section --- */
        header {
            background: radial-gradient(circle at top right, #163d66 0%, var(--primary) 65%);
            padding: 75px 20px 115px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-inner {
            max-width: 820px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .profile-ring {
            display: inline-block;
            padding: 6px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold), rgba(245, 158, 11, 0.25));
            margin-bottom: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        }

        .profile-img {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            background: #FFFFFF;
        }

        .profile-placeholder {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .specialty-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #E2E8F0;
            padding: 6px 18px;
            border-radius: 50px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 14px;
            letter-spacing: 0.4px;
        }

        header h1 {
            color: #FFFFFF;
            font-size: clamp(2.1rem, 4.5vw, 3.1rem);
            font-weight: 800;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .degree {
            color: var(--gold);
            font-size: 1.08rem;
            font-weight: 600;
            letter-spacing: 0.8px;
            max-width: 680px;
            margin: 0 auto 28px;
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn-gold {
            background: var(--gold);
            color: var(--primary);
            padding: 15px 36px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
            transition: all 0.25s ease;
        }

        .btn-gold:hover {
            background: var(--gold-hover);
            transform: translateY(-2px);
        }

        .btn-outline-light {
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
            border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 14px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
            transition: all 0.25s ease;
        }

        .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.16);
            transform: translateY(-2px);
        }

        /* --- Floating Stats Bar --- */
        .stats-wrapper {
            padding: 0 20px;
            margin-top: -58px;
            position: relative;
            z-index: 10;
        }

        .stats-container {
            max-width: 960px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            background: #FFFFFF;
            border-radius: 18px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            padding: 28px 20px;
            text-align: center;
        }

        .stat-item {
            padding: 6px 15px;
            position: relative;
        }

        .stat-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 15%;
            height: 70%;
            width: 1px;
            background: var(--border-color);
        }

        .stat-item b {
            display: block;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 2.1rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 4px;
        }

        .stat-item span {
            color: var(--text-muted);
            font-size: 0.92rem;
            font-weight: 500;
        }

        /* --- Section Layout --- */
        .section {
            padding: 85px 20px;
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }

        .section-full {
            width: 100%;
            padding: 85px 20px;
        }

        .section-inner {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }

        .section-subtitle {
            color: var(--accent);
            font-weight: 700;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
            display: block;
        }

        .section-title {
            font-size: clamp(1.85rem, 3.2vw, 2.4rem);
            color: var(--primary);
            font-weight: 800;
            margin-bottom: 14px;
        }

        .section-desc {
            color: var(--text-muted);
            max-width: 620px;
            margin: 0 auto 48px;
            font-size: 1.02rem;
        }

        /* --- Treatment Cards --- */
        .treatments-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 28px;
            text-align: left;
        }

        .treatment-card {
            background: #FFFFFF;
            padding: 36px 30px;
            border-radius: 18px;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .treatment-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--accent), var(--primary));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .treatment-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
            border-color: #CBD5E1;
        }

        .treatment-card:hover::before {
            opacity: 1;
        }

        .icon-box {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            background: #E0F2FE;
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 22px;
        }

        .treatment-card h3 {
            font-size: 1.25rem;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .treatment-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* --- Chamber & Timing Card --- */
        .chamber-section {
            background: var(--bg-alt);
        }

        .chamber-card {
            max-width: 680px;
            margin: 0 auto;
            background: #FFFFFF;
            border-radius: 20px;
            padding: 40px;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-md);
            text-align: left;
        }

        .chamber-header {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 24px;
        }

        .chamber-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: var(--primary);
            color: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .chamber-header h3 {
            font-size: 1.35rem;
            color: var(--primary);
            margin-bottom: 6px;
        }

        .chamber-header p {
            color: var(--text-muted);
            font-size: 0.96rem;
        }

        .chamber-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .meta-box {
            background: var(--bg-light);
            padding: 16px 20px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .meta-box small {
            display: block;
            color: var(--text-muted);
            font-size: 0.82rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .meta-box strong {
            color: var(--primary);
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* --- Map Section --- */
        .map-wrapper {
            width: 100%;
            height: 420px;
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .map-wrapper iframe {
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
        }

        /* --- Gallery Section --- */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            height: 260px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.07);
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 24px 18px 16px;
            background: linear-gradient(transparent, rgba(10, 37, 64, 0.88));
            color: #FFFFFF;
            text-align: left;
            font-weight: 600;
            font-size: 0.98rem;
        }

        /* --- Registration Form --- */
        .register-section {
            background: var(--bg-light);
            border-top: 1px solid var(--border-color);
        }

        .form-container {
            max-width: 720px;
            margin: 0 auto;
            background: #FFFFFF;
            padding: 44px;
            border-radius: 22px;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-md);
            text-align: left;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 0.92rem;
            color: var(--primary);
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="number"],
        input[type="tel"],
        select,
        textarea {
            width: 100%;
            padding: 13px 16px;
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.98rem;
            color: var(--text-dark);
            background: #FFFFFF;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12);
        }

        /* --- Signature Pad --- */
        .signature-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .signature-hint {
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        .signature-wrapper {
            border: 1.5px dashed #94A3B8;
            background: #F8FAFC;
            width: 100%;
            height: 190px;
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            transition: border-color 0.2s ease;
        }

        .signature-wrapper:hover {
            border-color: var(--accent);
        }

        #signature-pad {
            width: 100%;
            height: 100%;
            cursor: crosshair;
            display: block;
            touch-action: none;
        }

        .clear-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            background: #FEE2E2;
            color: #B91C1C;
            border: 1px solid #FECACA;
            padding: 7px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .clear-btn:hover {
            background: #FECACA;
        }

        .submit-btn {
            width: 100%;
            margin-top: 24px;
            padding: 16px 32px;
            background: var(--primary);
            color: #FFFFFF;
            border: none;
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 8px 20px rgba(10, 37, 64, 0.2);
            transition: all 0.25s ease;
        }

        .submit-btn:hover {
            background: var(--accent);
            transform: translateY(-2px);
        }

        /* --- Contact Section --- */
        .contact-section {
            background: linear-gradient(135deg, var(--primary) 0%, #12365b 100%);
            color: #FFFFFF;
        }

        .contact-section .section-title {
            color: #FFFFFF;
        }

        .contact-cards {
            display: flex;
            justify-content: center;
            gap: 24px;
            flex-wrap: wrap;
            margin: 32px auto;
            max-width: 760px;
        }

        .contact-pill {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 18px 28px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 1.1rem;
            font-weight: 500;
        }

        .contact-pill i {
            color: var(--gold);
            font-size: 1.25rem;
        }

        .btn-whatsapp {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #25D366;
            color: #FFFFFF;
            padding: 15px 36px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            font-size: 1.02rem;
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3);
            transition: all 0.25s ease;
        }

        .btn-whatsapp:hover {
            background: #1EBE5D;
            transform: translateY(-2px);
        }

        /* --- Footer --- */
        footer {
            background: #06182B;
            color: #CBD5E1;
            padding: 45px 20px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
        }

        footer p {
            font-size: 0.92rem;
            margin-bottom: 8px;
        }

        .agency-credit {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 0.88rem;
            color: #94A3B8;
        }

        .agency-credit a {
            color: var(--gold);
            text-decoration: none;
            font-weight: 600;
        }

        .agency-credit a:hover {
            text-decoration: underline;
        }

        /* --- Sticky Mobile Call Bar --- */
        .call-now {
            display: none;
        }

        /* --- Responsive Breakpoints --- */
        @media (max-width: 768px) {
            .nav-links a:not(.nav-cta) {
                display: none;
            }

            header {
                padding: 55px 20px 95px;
            }

            .profile-img, .profile-placeholder {
                width: 165px;
                height: 165px;
            }

            .stats-container {
                grid-template-columns: 1fr;
                gap: 16px;
                padding: 22px;
            }

            .stat-item:not(:last-child)::after {
                display: none;
            }

            .stat-item:not(:last-child) {
                border-bottom: 1px solid var(--border-color);
                padding-bottom: 16px;
            }

            .form-container {
                padding: 28px 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .chamber-card {
                padding: 26px 20px;
            }

            body {
                padding-bottom: 64px;
            }

            .call-now {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                background: #DC2626;
                color: #FFFFFF;
                text-align: center;
                padding: 16px;
                font-weight: 700;
                text-decoration: none;
                font-size: 1.05rem;
                z-index: 2000;
                box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.2);
            }
        }
    </style>
</head>
<body>

<!-- Top Navigation -->
<nav class="navbar">
    <div class="nav-container">
        <a href="#" class="nav-brand">
            <i class="fas fa-stethoscope"></i>
            <span><?php echo htmlspecialchars($docName); ?></span>
        </a>
        <div class="nav-links">
            <a href="#treatments">Treatments</a>
            <a href="#chamber">Chamber</a>
            <a href="#gallery">Facility</a>
            <a href="#contact">Contact</a>
            <a href="#register" class="nav-cta">Book Appointment</a>
        </div>
    </div>
</nav>

<!-- Hero / Bio Header -->
<header>
    <div class="hero-inner">
        <div class="profile-ring">
            <?php if(!empty($docPhoto) && file_exists($docPhoto)): ?>
                <img src="<?php echo htmlspecialchars($docPhoto); ?>" alt="<?php echo htmlspecialchars($docName); ?>" class="profile-img">
            <?php else: ?>
                <div class="profile-placeholder">
                    <i class="fas fa-user-md fa-5x" style="color: var(--primary);"></i>
                </div>
            <?php endif; ?>
        </div>

        <div>
            <span class="specialty-badge"><?php echo htmlspecialchars($specialty); ?></span>
        </div>
        <h1><?php echo htmlspecialchars($docName); ?></h1>
        <p class="degree"><?php echo htmlspecialchars($degrees); ?></p>

        <div class="hero-actions">
            <a href="#register" class="btn-gold">
                <i class="far fa-calendar-check"></i> Book Appointment
            </a>
            <a href="#chamber" class="btn-outline-light">
                <i class="fas fa-map-marker-alt"></i> Chamber & Timing
            </a>
        </div>
    </div>
</header>

<!-- Stats Bar -->
<div class="stats-wrapper">
    <div class="stats-container">
        <div class="stat-item">
            <b>15+</b>
            <span>Years of Experience</span>
        </div>
        <div class="stat-item">
            <b>10k+</b>
            <span>Satisfied Patients</span>
        </div>
        <div class="stat-item">
            <b>12+</b>
            <span>Medical Awards</span>
        </div>
    </div>
</div>

<!-- Treatments Section -->
<section class="section" id="treatments">
    <span class="section-subtitle">Clinical Expertise</span>
    <h2 class="section-title">Specialized Treatments</h2>
    <p class="section-desc">Evidence-based medical care tailored to accurate diagnosis, preventive wellness, and long-term patient recovery.</p>

    <div class="treatments-grid">
        <div class="treatment-card">
            <div class="icon-box">
                <i class="fas fa-heartbeat"></i>
            </div>
            <h3>Cardiology</h3>
            <p>Complete heart health diagnostics, including ECG evaluation, blood pressure optimization, and advanced cardiac consultations.</p>
        </div>
        <div class="treatment-card">
            <div class="icon-box">
                <i class="fas fa-stethoscope"></i>
            </div>
            <h3>Internal Medicine</h3>
            <p>Comprehensive management of complex and chronic conditions including Diabetes, Hypertension, and metabolic disorders.</p>
        </div>
        <div class="treatment-card">
            <div class="icon-box">
                <i class="fas fa-vials"></i>
            </div>
            <h3>Health Screening</h3>
            <p>Structured preventive health checkup packages designed for individuals, families, and corporate wellness programs.</p>
        </div>
    </div>
</section>

<!-- Chamber & Timing -->
<section class="section-full chamber-section" id="chamber">
    <div class="section-inner">
        <span class="section-subtitle">Consultation Schedule</span>
        <h2 class="section-title">Chamber Information</h2>
        <p class="section-desc">Visit during regular consultation hours or pre-register online to minimize waiting time.</p>

        <div class="chamber-card">
            <div class="chamber-header">
                <div class="chamber-icon">
                    <i class="fas fa-hospital"></i>
                </div>
                <div>
                    <h3><?php echo htmlspecialchars($chamberName); ?></h3>
                    <p><?php echo htmlspecialchars($chamberAddress); ?></p>
                </div>
            </div>

            <div class="chamber-meta">
                <div class="meta-box">
                    <small>Visiting Hours</small>
                    <strong><i class="far fa-clock" style="color: var(--accent);"></i> <?php echo htmlspecialchars($visitTime); ?></strong>
                </div>
                <div class="meta-box">
                    <small>Weekly Off Day</small>
                    <strong><i class="fas fa-calendar-times" style="color: #DC2626;"></i> <?php echo htmlspecialchars($offDay); ?></strong>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Map -->
<section id="location">
    <div class="map-wrapper">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14607.659196549423!2d90.34998735541991!3d23.750417499999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755bf4e2ca4b7f7%3A0x4e88a81868ac0b3c!2sCity%20General%20Hospital%20And%20Diagnostic%20Center!5e0!3m2!1sen!2sbd!4v1777511307002!5m2!1sen!2sbd"
            allowfullscreen="" loading="lazy">
        </iframe>
    </div>
</section>

<!-- Chamber Gallery Section -->
<section class="section" id="gallery">
    <span class="section-subtitle">Environment & Care</span>
    <h2 class="section-title">Our Facility</h2>
    <p class="section-desc">A glimpse into our modern medical environment designed for hygiene, privacy, and patient comfort.</p>
    
    <div class="gallery-grid">
        <?php 
        $captions = ["Consultation Room", "Patient Waiting Area", "Modern Diagnostics"];
        if (!empty($galleryImages) && is_array($galleryImages)):
            foreach ($galleryImages as $index => $img): 
                if(file_exists($img)): 
        ?>
            <div class="gallery-item">
                <img src="<?php echo htmlspecialchars($img); ?>" alt="Chamber Photo">
                <div class="gallery-overlay">
                    <?php echo htmlspecialchars($captions[$index] ?? "Chamber View"); ?>
                </div>
            </div>
        <?php 
                endif;
            endforeach; 
        endif;
        ?>
    </div>
</section>

<!-- Patient Registration Form -->
<section class="section-full register-section" id="register">
    <div class="section-inner">
        <span class="section-subtitle">Online Appointment</span>
        <h2 class="section-title">Patient Registration</h2>
        <p class="section-desc">Pre-register online to reserve your serial and save time during your chamber visit.</p>
        
        <div class="form-container">
            <form action="process_registration.php" method="POST">
                <div class="form-group">
                    <label for="patient_name">Patient Full Name</label>
                    <input type="text" id="patient_name" name="patient_name" placeholder="Enter patient's full name" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="age">Age</label>
                        <input type="number" id="age" name="age" min="0" max="130" placeholder="e.g. 35" required>
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="017XXXXXXXX" required>
                </div>

                <div class="form-group">
                    <label for="message">Reason for Visit / Symptoms</label>
                    <textarea id="message" name="message" rows="4" placeholder="Briefly describe your symptoms or purpose of consultation..."></textarea>
                </div>

                <div class="form-group">
                    <div class="signature-header">
                        <label for="signature-pad" style="margin-bottom: 0;">Patient Digital Signature</label>
                        <span class="signature-hint">Sign inside the box below</span>
                    </div>

                    <div class="signature-wrapper">
                        <canvas id="signature-pad"></canvas>
                    </div>

                    <button type="button" class="clear-btn" id="clear">
                        <i class="fas fa-eraser"></i> Clear Signature
                    </button>

                    <input type="hidden" name="signature_data" id="signature-data">
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-check-circle"></i> Submit Registration
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Contact Info -->
<section class="section-full contact-section" id="contact">
    <div class="section-inner">
        <span class="section-subtitle" style="color: var(--gold);">Direct Assistance</span>
        <h2 class="section-title">Contact Assistant</h2>
        <p class="section-desc" style="color: #CBD5E1; margin-bottom: 24px;">For emergency serials, report inquiries, or schedule confirmation, reach out directly.</p>

        <div class="contact-cards">
            <div class="contact-pill">
                <i class="fas fa-phone-alt"></i>
                <span><?php echo htmlspecialchars($phone); ?></span>
            </div>
            <div class="contact-pill">
                <i class="fas fa-envelope"></i>
                <span><?php echo htmlspecialchars($email); ?></span>
            </div>
        </div>

        <a href="https://wa.me/<?php echo htmlspecialchars(ltrim($whatsapp, '+/')); ?>" target="_blank" rel="noopener" class="btn-whatsapp">
            <i class="fab fa-whatsapp fa-lg"></i> Chat on WhatsApp
        </a>
    </div>
</section>

<!-- Footer -->
<footer>
    <p>© <?php echo date("Y"); ?> <?php echo htmlspecialchars($docName); ?> | All Rights Reserved.</p>
    <p style="opacity: 0.65; font-size: 0.85rem;">Designed by VFC Technologies</p>
    <div class="agency-credit">
        Need a professional medical site like this? 
        <a href="https://vfctechbd.com" target="_blank" rel="noopener">Get Started with VFC Technologies</a>
    </div>
</footer>

<!-- Sticky Call Now for Mobile -->
<a href="tel:<?php echo htmlspecialchars($phone); ?>" class="call-now">
    <i class="fas fa-phone-alt"></i> CALL FOR APPOINTMENT
</a>

<!-- Signature Pad Library & Custom Logic -->
<script src="signature_pad.js"></script>
<script>
    function initSignaturePad() {
        if (typeof SignaturePad === 'undefined') {
            setTimeout(initSignaturePad, 100);
            return;
        }

        const canvas = document.getElementById('signature-pad');
        const signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(248, 250, 252)',
            penColor: 'rgb(15, 23, 42)'
        });
        
        const signatureDataInput = document.getElementById('signature-data');
        const clearButton = document.getElementById('clear');
        let lastWidth = 0;

        function resizeCanvas() {
            // Avoid clearing signature on mobile vertical scroll when URL bar hides/shows
            if (canvas.offsetWidth === lastWidth) return;
            lastWidth = canvas.offsetWidth;

            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear();
        }

        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();

        clearButton.addEventListener('click', function(e) {
            e.preventDefault();
            signaturePad.clear();
            signatureDataInput.value = "";
        });

        document.querySelector('form').onsubmit = function() {
            if (signaturePad.isEmpty()) {
                alert("Please provide a signature before submitting.");
                return false;
            }
            signatureDataInput.value = signaturePad.toDataURL();
            return true;
        };
    }

    initSignaturePad();
</script>
</body>
</html>