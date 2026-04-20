<?php include("config/db.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="topbar">
    <div class="container nav-wrap">
        <div class="brand">
            <span class="brand-dot">❤</span>
            <span>JobGuru</span>
        </div>

        <nav class="nav-menu">
            <a href="#" class="active">Home</a>
            <a href="#">Jobboard</a>
            <a href="#">About</a>
            <a href="#">Pages</a>
            <a href="#">Contact</a>
        </nav>

        <div class="nav-actions">
            <a href="user/login.php" class="nav-link-btn">Login</a>
            <a href="user/register.php" class="post-btn">Post a Job</a>
        </div>
    </div>
</header>

<section class="hero-section">
    <div class="container hero-grid">

        <div class="hero-left">
            <div class="hero-image-card">
                <img src="assets/images/hero-person.jpg" alt="Job search">

                <div class="floating-card top-card">
                    <div class="icon-circle green">✓</div>
                    <div>
                        <h4>45,000+</h4>
                        <p>Open Job Positions</p>
                    </div>
                </div>

                <div class="floating-card bottom-card">
                    <div class="mini-users">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <div>
                        <h4>1,234+</h4>
                        <p>Happy Candidates</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-right">
            <p class="hero-tag">Find your future with us</p>
            <h1>
                Find the <span>Job</span> You've <br>
                Been Dreaming Of!
            </h1>
            <p class="hero-desc">
                Browse our job listings to find opportunities just for you.
                Start your journey today and make your dream job a reality.
            </p>

            <div class="hero-search">
                <input type="text" id="jobSearch" placeholder="Job title or keyword">
                <input type="text" id="locationSearch" placeholder="Location">
                <button onclick="goSearch()">Search Job</button>
            </div>

            <div class="popular-tags">
                <strong>Popular:</strong>
                <span>UI Designer, Marketing, Software Engineer, Data Entry</span>
            </div>
        </div>

    </div>
</section>

<section class="featured-section">
    <div class="container">
        <div class="section-head">
            <h2>Featured Jobs</h2>
            <a href="user/dashboard.php">View All</a>
        </div>

        <div class="job-grid">
            <?php
            $res = $conn->query("SELECT * FROM jobs LIMIT 6");
            if($res && $res->num_rows > 0){
                while($job = $res->fetch_assoc()){
            ?>
                <div class="job-card">
                    <div class="job-badge">Full Time</div>
                    <h3><?= htmlspecialchars($job['title']) ?></h3>
                    <p class="job-company">
                        <?= !empty($job['company']) ? htmlspecialchars($job['company']) : 'Top Company' ?>
                    </p>
                    <p class="job-location">📍 <?= htmlspecialchars($job['location']) ?></p>
                    <p class="job-desc"><?= htmlspecialchars($job['description']) ?></p>
                    <a href="user/login.php" class="apply-btn">Apply Now</a>
                </div>
            <?php
                }
            } else {
                echo "<p>No jobs found.</p>";
            }
            ?>
        </div>
    </div>
</section>

<script>
function goSearch(){
    let job = document.getElementById("jobSearch").value.trim();
    let location = document.getElementById("locationSearch").value.trim();
    let search = (job + " " + location).trim();

    if(search === ""){
        window.location = "user/dashboard.php";
    } else {
        window.location = "user/dashboard.php?search=" + encodeURIComponent(search);
    }
}
</script>

</body>
</html>