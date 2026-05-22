<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Jimma University | ICT-PMS</title>
    <style>
        body { margin: 0; font-family: sans-serif; background: #f4f4f4; color: #333; }
        .header-top { background: #0067B8; color: white; text-align: center; padding: 5px; font-size: 12px; font-weight: bold; }
        nav { background: #fff; padding: 15px 50px; display: flex; justify-content: space-between; border-bottom: 1px solid #ddd; }
        .hero { display: flex; align-items: center; padding: 50px; max-width: 1200px; margin: 0 auto; }
        .hero-text { flex: 1; }
        .hero-img { flex: 1; text-align: right; }
        .hero-img img { max-width: 100%; border-radius: 8px; }
        .footer { background: #0067B8; color: white; padding: 50px; margin-top: 50px; }
        .footer-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; max-width: 1200px; margin: 0 auto; }
        .footer-grid h4 { border-bottom: 1px solid rgba(255,255,255,0.3); padding-bottom: 10px; text-transform: uppercase; }
        .footer-grid ul { list-style: none; padding: 0; font-size: 14px; line-height: 2; }
    </style>
</head>
<body>
    <div class="header-top">JIMMA UNIVERSITY • WE ARE IN THE COMMUNITY!</div>
    
    <nav>
        <div style="font-weight: bold; font-size: 24px; color: #0067B8;">ICT-PMS</div>
        <div><a href="{{ route('login') }}" style="text-decoration: none; font-weight: bold; color: #333;">LOGIN</a></div>
    </nav>

    <div class="hero">
        <div class="hero-text">
            <h1 style="font-size: 40px;">ICT Directorate <span style="color: #0067B8;">Portal</span></h1>
            <p>Streamlining Jimma University's digital infrastructure management.</p>
            <a href="{{ route('login') }}" style="background: #0067B8; color: white; padding: 12px 25px; text-decoration: none; border-radius: 4px; display: inline-block; margin-top: 20px;">Enter Staff Portal</a>
        </div>
        <div class="hero-img">
            <img src="https://ju.edu.et/wp-content/uploads/2021/05/ICT-Infrastructure.jpg" alt="JU ICT">
        </div>
    </div>

    <footer class="footer">
        <div class="footer-grid">
            <div>
                <h4>Contact</h4>
                <ul>
                    <li>Email: ero@ju.edu.et</li>
                    <li>Website: www.ju.edu.et</li>
                    <li>Tel: +251-(0)47-111-2202</li>
                </ul>
            </div>
            <div>
                <h4>Important Links</h4>
                <ul>
                    <li>Tuition fee</li>
                    <li>Application form</li>
                    <li>Admission</li>
                </ul>
            </div>
            <div>
                <h4>Colleges</h4>
                <ul>
                    <li>Institute of Technology</li>
                    <li>Natural Science</li>
                    <li>Health Institutes</li>
                </ul>
            </div>
            <div>
                <h4>Featured</h4>
                <ul>
                    <li>Academic Calendar</li>
                    <li>ICT Development Office</li>
                    <li>Jimma Medical Center</li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>