<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $docName; ?> | Medical Portfolio</title>
    <!-- Favicon for Browser Tab -->
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="apple-touch-icon" href="favicon.png"> <!-- For iPhone home screen -->

    <style>
   
       /* Better Signature Alignment */
        .signature-wrapper {
            border: 1px solid #ccc;
            background: #fff;
            width: 100%;
            height: 200px;
            position: relative;
            margin-top: 10px;
            border-radius: 8px;
            overflow: hidden; /* Keeps the drawing inside the box corners */
        }

        #signature-pad {
            width: 100%;
            height: 100%;
            cursor: crosshair;
        }

        /* Make the Clear Button look better and centered */
        .clear-btn {
            display: block;
            width: fit-content;
            margin: 15px auto; /* Centers the button and adds vertical space */
            background: #f44336;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: bold;
            transition: 0.3s;
        }

        .clear-btn:hover {
            background: #d32f2f;
        }

        /* Ensure the Submit button doesn't touch the clear button */
        #register form button[type="submit"] {
            margin-top: 10px;
        }


        :root {
            --primary: #0A2540; /* Navy */
            --accent: #1E5EFF;  /* Blue */
            --gold: #F4B400;    /* Gold */
            --light-bg: #f8fafc;
        }

        body { margin: 0; font-family: 'Inter', Arial, sans-serif; color: #333; line-height: 1.6; scroll-behavior: smooth; }

        /* --- Header Section --- */
        header {
            background: #0A2540; /* Solid professional navy */
            padding: 80px 20px;
            text-align: center;
        }

        /* This fixes the square image issue */
        .profile-img {
            width: 220px; 
            height: 220px;
            border-radius: 50%; /* Makes it a circle */
            border: 6px solid #F4B400; /* Professional Gold Border */
            object-fit: cover; /* Ensures the doctor's face isn't stretched */
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            margin-bottom: 25px;
        }

        header h1 {
            color: #FFFFFF !important; /* Forces the name to be pure white */
            font-size: 3rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .degree {
            color: #F4B400 !important; /* Bright gold for the degrees */
            font-size: 1.2rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        header p {
            color: #cbd5e1 !important; /* Soft light grey for the specialty */
            font-size: 1.1rem;
            margin-top: 5px;
        }

        /* The Button */
        header .btn {
            background: #F4B400;
            color: #0A2540 !important;
            padding: 15px 50px;
            border-radius: 50px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin-top: 25px;
            box-shadow: 0 4px 15px rgba(244, 180, 0, 0.3);
        }



        /* --- Stats Section --- */
        .stats-container {
            max-width: 1000px; margin: -50px auto 50px; display: flex;
            background: white; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            padding: 30px; justify-content: space-around; text-align: center;
        }
        .stat-item b { display: block; font-size: 2rem; color: var(--accent); }

        /* --- General Section Styling --- */
        .section { padding: 80px 20px; text-align: center; max-width: 1200px; margin: 0 auto; }
        .section h2 { font-size: 2.5rem; color: var(--primary); margin-bottom: 40px; position: relative; display: inline-block; }
        .section h2::after { content: ''; width: 50%; height: 4px; background: var(--gold); position: absolute; bottom: -10px; left: 25%; }

        /* --- Treatment Cards --- */
        .grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 25px; }
        .card {
            background: white; padding: 40px 25px; width: 300px; border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s;
            border-bottom: 5px solid var(--accent);
        }
        .card:hover { transform: translateY(-10px); }

        /* --- Form Section --- */
        .form-container {
            max-width: 700px; margin: 0 auto; background: #fff; padding: 50px;
            border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); text-align: left;
        }
        input, select, textarea {
            width: 100%; padding: 15px; margin: 10px 0 20px; border: 1px solid #ddd;
            border-radius: 8px; font-size: 1rem; box-sizing: border-box;
        }

        /* Gallery Section */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            height: 250px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1); /* Zoom effect on hover */
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 15px;
            background: linear-gradient(transparent, rgba(10, 37, 64, 0.8));
            color: white;
            text-align: left;
            font-weight: bold;
        }


        /* --- Buttons --- */
        .btn {
            display: inline-block; padding: 18px 40px; background: var(--accent);
            color: white; text-decoration: none; border-radius: 50px; font-weight: bold;
            transition: 0.3s; border: none; cursor: pointer; font-size: 1.1rem;
        }
        .btn:hover { background: #1546C2; transform: scale(1.05); }

        /* Sticky Footer Call */
        .call-now {
            position: fixed; bottom: 0; left: 0; width: 100%; background: #d32f2f;
            color: white; text-align: center; padding: 18px; font-weight: bold;
            text-decoration: none; font-size: 1.2rem; z-index: 2000;
        }

        footer { background: var(--primary); color: white; padding: 60px 20px; text-align: center; }
    </style>
</head>
<body>

<!-- Header / Bio -->
<!-- Find the Header / Bio section in index.php and replace the img tag -->
<header>
    <?php if(file_exists($docPhoto)): ?>
        <img src="<?php echo $docPhoto; ?>" alt="<?php echo $docName; ?>" class="profile-img">
    <?php else: ?>
        <!-- Professional Icon Placeholder if no image is found -->
        <div style="width: 180px; height: 180px; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; border: 5px solid var(--gold);">
            <i class="fas fa-user-md fa-5x" style="color: var(--primary);"></i>
        </div>
    <?php endif; ?>
    
    <h1><?php echo $docName; ?></h1>
    <p class="degree"><?php echo $degrees; ?></p>
    <p><?php echo $specialty; ?></p>
    <a href="#register" class="btn" style="background:var(--gold); color:var(--primary);">Book Appointment</a>
</header>


<!-- Stats Bar -->
<div class="stats-container">
    <div class="stat-item"><b>15+</b> Years Exp.</div>
    <div class="stat-item"><b>10k+</b> Satisfied Patients</div>
    <div class="stat-item"><b>12+</b> Medical Awards</div>
</div>

<!-- Treatments Section -->
<section class="section">
    <h2>Specialized Treatments</h2>
    <div class="grid">
        <div class="card">
            <i class="fas fa-heartbeat fa-3x" style="color:var(--accent); margin-bottom:20px;"></i>
            <h3>Cardiology</h3>
            <p>Complete heart health diagnostics, including ECG and advanced consultations.</p>
        </div>
        <div class="card">
            <i class="fas fa-stethoscope fa-3x" style="color:var(--accent); margin-bottom:20px;"></i>
            <h3>Internal Medicine</h3>
            <p>Management of chronic conditions like Diabetes, Hypertension, and more.</p>
        </div>
        <div class="card">
            <i class="fas fa-vials fa-3x" style="color:var(--accent); margin-bottom:20px;"></i>
            <h3>Health Screening</h3>
            <p>Preventive health packages designed for individuals and corporate clients.</p>
        </div>
    </div>
</section>

<!-- Chamber & Timing -->
<section class="section" style="background: #f1f5f9; max-width: 100%;">
    <h2>Chamber Information</h2>
    <div class="grid">
        <div class="card" style="width: 500px; text-align: left;">
            <h3><i class="fas fa-hospital"></i> <?php echo $chamberName; ?></h3>
            <p><?php echo $chamberAddress; ?></p>
            <hr style="opacity: 0.2; margin: 20px 0;">
            <p><b><i class="far fa-clock"></i> Visiting Hours:</b> <?php echo $visitTime; ?></p>
            <p><b><i class="fas fa-calendar-times"></i> Closed On:</b> <?php echo $offDay; ?></p>
        </div>
    </div>
</section>

<section class="section" id="location" style="padding: 0; max-width: 100%;">
    <div style="width: 100%; height: 450px; border: 0; overflow: hidden;">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14607.659196549423!2d90.34998735541991!3d23.750417499999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755bf4e2ca4b7f7%3A0x4e88a81868ac0b3c!2sCity%20General%20Hospital%20And%20Diagnostic%20Center!5e0!3m2!1sen!2sbd!4v1777511307002!5m2!1sen!2sbd"
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
    </div>
</section>

<!-- Chamber Gallery Section -->
<section class="section" id="gallery" style="background: white;">
    <h2>Our Facility</h2>
    <p>A glimpse into our modern medical environment designed for patient comfort.</p>
    
    <div class="gallery-grid">
        <?php 
        $captions = ["Consultation Room", "Patient Waiting Area", "Modern Diagnostics"];
        foreach ($galleryImages as $index => $img): 
            if(file_exists($img)): 
        ?>
            <div class="gallery-item">
                <img src="<?php echo $img; ?>" alt="Chamber Photo">
                <div class="gallery-overlay">
                    <?php echo $captions[$index] ?? "Chamber View"; ?>
                </div>
            </div>
        <?php 
            endif;
        endforeach; 
        ?>
    </div>
</section>

<!-- Patient Registration Form -->
<section class="section" id="register">
    <h2>Patient Registration</h2>
    <p>Pre-register online to save time during your visit.</p>
    
    <div class="form-container">
        <form action="process_registration.php" method="POST">
            <label>Patient Full Name</label>
            <input type="text" name="patient_name" placeholder="Enter name" required>

            <div style="display:flex; gap:20px;">
                <div style="flex:1;">
                    <label>Age</label>
                    <input type="number" name="age" required>
                </div>
                <div style="flex:1;">
                    <label>Gender</label>
                    <select name="gender">
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>
            </div>

            <label>Phone Number</label>
            <input type="tel" name="phone" placeholder="017XXXXXXXX" required>

            <label>Reason for Visit / Symptoms</label>
            <textarea name="message" rows="4" placeholder="Briefly describe your problem..."></textarea>

            <label style="font-weight: bold; color: var(--primary);">Patient Digital Signature</label>

            <div class="signature-wrapper">
                <canvas id="signature-pad"></canvas>
            </div>

            <!-- Clear Button is now centered and has space below it -->
            <button type="button" class="clear-btn" id="clear">
                <i class="fas fa-eraser"></i> Clear Signature
            </button>

            <input type="hidden" name="signature_data" id="signature-data">

            <!-- Your existing Submit Button -->
            <button type="submit" class="btn" style="width: 100%; border: none; cursor: pointer;">
                Submit Registration
            </button>

        </form>
    </div>
</section>

<!-- Contact Info -->
<section class="section" id="contact" style="background:var(--primary); color:white; max-width:100%;">
    <h2 style="color:white;">Contact Assistant</h2>
    <div style="font-size: 1.5rem; margin-top:20px;">
        <p><i class="fas fa-phone-alt" style="color:var(--gold)"></i> <?php echo $phone; ?></p>
        <p><i class="fas fa-envelope" style="color:var(--gold)"></i> <?php echo $email; ?></p>
    </div>
    <a href="https://wa.me<?php echo $whatsapp; ?>" class="btn" style="background:#25D366; margin-top:20px;">
        <i class="fab fa-whatsapp"></i> Chat on WhatsApp
    </a>
</section>

<footer>
    <p>© <?php echo date("Y"); ?> <?php echo $docName; ?> | All Rights Reserved.</p>
    <p style="opacity: 0.6; font-size: 0.9rem;">Designed by VFC Technologies</p>
    <p style="opacity: 0.7; font-size: 0.9rem; margin-top: 20px;">
    Need a professional medical site like this? 
    <a href="https://vfctechbd.com" style="color: var(--gold); text-decoration: none; font-weight: bold;">
        Get Started with VFC Technologies
    </a>
</p>

</footer>

<!-- Sticky Call Now for Mobile -->
<a href="tel:<?php echo $phone; ?>" class="call-now">
    <i class="fas fa-phone-alt"></i> CALL FOR APPOINTMENT
</a>
<!-- 1. The Library Link -->
    <script src="signature_pad.js"></script>

    <!-- 2. The Custom Script -->
    <script>
        // This function waits for the library to be ready
    function initSignaturePad() {
        // Check if SignaturePad library is loaded
        if (typeof SignaturePad === 'undefined') {
            console.log("Waiting for SignaturePad library...");
            setTimeout(initSignaturePad, 100); // Try again in 100ms
            return;
        }

        const canvas = document.getElementById('signature-pad');
        const signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)'
        });
        
        const signatureDataInput = document.getElementById('signature-data');
        const clearButton = document.getElementById('clear');

        // Handle Resizing
        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear();
        }

        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();

        // Clear functionality
        clearButton.addEventListener('click', function(e) {
            e.preventDefault();
            signaturePad.clear();
            signatureDataInput.value = "";
        });

        // Submit functionality
        document.querySelector('form').onsubmit = function() {
            if (signaturePad.isEmpty()) {
                alert("Please provide a signature before submitting.");
                return false;
            }
            // Capture the image string
            signatureDataInput.value = signaturePad.toDataURL();
            return true;
        };
        
        console.log("Signature Pad initialized successfully!");
    }

    // Start the initialization check
    initSignaturePad();
    </script>
</body>
</html>
