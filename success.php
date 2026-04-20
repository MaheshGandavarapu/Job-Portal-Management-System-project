<?php
include("../config/db.php");

$recommendedJobs = $conn->query("SELECT * FROM jobs ORDER BY id DESC LIMIT 4");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Application Submitted</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *{
            box-sizing: border-box;
        }

        body{
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg,#10203a,#1f4b99);
            color: white;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .page-wrapper{
            width: 100%;
            min-height: 100vh;
            padding: 40px 20px 60px;
            animation: fadeInPage 0.8s ease;
        }

        .success-card{
            max-width: 850px;
            margin: 0 auto 40px;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(14px);
            border-radius: 28px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.18);
            animation: slideUp 0.9s ease;
        }

        .tick-circle{
            width: 110px;
            height: 110px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0,255,157,0.12);
            border: 2px solid rgba(0,255,157,0.28);
            animation: popIn 0.8s ease;
        }

        .tick-circle i{
            font-size: 58px;
            color: #12f0a3;
        }

        .success-card h1{
            margin: 10px 0 12px;
            font-size: 40px;
            font-weight: 700;
        }

        .success-card p{
            margin: 10px auto;
            max-width: 650px;
            font-size: 18px;
            line-height: 1.8;
            color: rgba(255,255,255,0.92);
        }

        .action-row{
            margin-top: 28px;
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn{
            display: inline-block;
            padding: 12px 24px;
            border-radius: 28px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            transition: 0.35s;
            border: none;
            cursor: pointer;
            background: linear-gradient(45deg,#ff6a00,#ee0979);
            box-shadow: 0 8px 18px rgba(0,0,0,0.18);
        }

        .btn:hover{
            transform: translateY(-3px) scale(1.03);
        }

        .btn.secondary{
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.18);
        }

        .search-box{
            max-width: 850px;
            margin: 0 auto 35px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
            animation: fadeInPage 1.2s ease;
        }

        .search-box input{
            flex: 1;
            min-width: 240px;
            max-width: 500px;
            padding: 14px 18px;
            border-radius: 30px;
            border: none;
            outline: none;
            font-size: 15px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.12);
        }

        .section-title{
            max-width: 1200px;
            margin: 0 auto 18px;
            font-size: 28px;
            font-weight: 700;
            padding-left: 6px;
            animation: fadeInPage 1.1s ease;
        }

        .job-grid{
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 22px;
        }

        .job-card{
            background: rgba(255,255,255,0.11);
            backdrop-filter: blur(10px);
            border-radius: 22px;
            padding: 24px 22px;
            transition: 0.4s ease;
            box-shadow: 0 15px 35px rgba(0,0,0,0.16);
            position: relative;
            overflow: hidden;
            animation: slideUp 1s ease;
        }

        .job-card::before{
            content: "";
            position: absolute;
            top: -40px;
            right: -40px;
            width: 110px;
            height: 110px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }

        .job-card:hover{
            transform: translateY(-8px) scale(1.02);
            background: rgba(255,255,255,0.16);
        }

        .job-top{
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }

        .job-icon{
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(45deg,#ff6a00,#ee0979);
            font-size: 24px;
            flex-shrink: 0;
        }

        .job-card h3{
            margin: 0;
            font-size: 22px;
            font-weight: 600;
        }

        .job-card p{
            margin: 8px 0;
            color: rgba(255,255,255,0.92);
            line-height: 1.7;
        }

        .job-meta{
            margin: 14px 0 18px;
            font-size: 15px;
        }

        .tag{
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 16px;
            background: rgba(0,255,157,0.14);
            color: #bafbe4;
            margin-bottom: 12px;
        }

        .job-actions{
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .small-btn{
            display: inline-block;
            padding: 10px 16px;
            border-radius: 22px;
            text-decoration: none;
            color: white;
            font-size: 14px;
            font-weight: 600;
            background: linear-gradient(45deg,#ff6a00,#ee0979);
            transition: 0.3s;
        }

        .small-btn:hover{
            transform: scale(1.04);
        }

        .small-btn.ghost{
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.18);
        }

        @keyframes fadeInPage{
            from{
                opacity: 0;
            }
            to{
                opacity: 1;
            }
        }

        @keyframes slideUp{
            from{
                opacity: 0;
                transform: translateY(30px);
            }
            to{
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes popIn{
            0%{
                transform: scale(0.6);
                opacity: 0;
            }
            100%{
                transform: scale(1);
                opacity: 1;
            }
        }

        @media (max-width: 768px){
            .success-card h1{
                font-size: 30px;
            }

            .success-card p{
                font-size: 16px;
            }

            .section-title{
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<div class="page-wrapper">

    <div class="success-card">
        <div class="tick-circle">
            <i class="fa-solid fa-check"></i>
        </div>

        <h1>Application Submitted Successfully!</h1>

        <p>
            Thank you for applying. Our recruitment team will review your application carefully.
            If your profile matches the role requirements, we will reach out to you soon.
        </p>

        <div class="action-row">
            <a href="dashboard.php" class="btn">Back to Jobs</a>
            <a href="my_applications.php" class="btn secondary">View My Applications</a>
        </div>
    </div>

    <div class="search-box">
        <input type="text" id="jobSearch" placeholder="Search more jobs like Frontend Developer, Java Developer...">
        <button class="btn" onclick="goSearch()">Search More Jobs</button>
    </div>

    <div class="section-title">Recommended jobs for you</div>

    <div class="job-grid">
        <?php while($job = $recommendedJobs->fetch_assoc()){ ?>
            <div class="job-card">
                <span class="tag">Recommended</span>

                <div class="job-top">
                    <div class="job-icon">
                        <?php
                        $title = strtolower($job['title']);

                        if(strpos($title, 'frontend') !== false){
                            echo "<i class='fa-solid fa-laptop-code'></i>";
                        } elseif(strpos($title, 'backend') !== false){
                            echo "<i class='fa-solid fa-server'></i>";
                        } elseif(strpos($title, 'full stack') !== false){
                            echo "<i class='fa-solid fa-layer-group'></i>";
                        } elseif(strpos($title, 'java') !== false){
                            echo "<i class='fa-brands fa-java'></i>";
                        } elseif(strpos($title, 'python') !== false){
                            echo "<i class='fa-brands fa-python'></i>";
                        } elseif(strpos($title, 'data') !== false){
                            echo "<i class='fa-solid fa-chart-line'></i>";
                        } else {
                            echo "<i class='fa-solid fa-briefcase'></i>";
                        }
                        ?>
                    </div>

                    <div>
                        <h3><?= htmlspecialchars($job['title']) ?></h3>
                    </div>
                </div>

                <p><?= htmlspecialchars($job['description']) ?></p>

                <div class="job-meta">
                    <p><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($job['location']) ?></p>
                </div>

                <div class="job-actions">
                    <a href="apply_job.php?id=<?= $job['id'] ?>" class="small-btn">Apply Now</a>
                    <a href="dashboard.php" class="small-btn ghost">View More</a>
                </div>
            </div>
        <?php } ?>
    </div>

</div>

<script>
function goSearch(){
    let keyword = document.getElementById("jobSearch").value.trim();
    if(keyword === ""){
        window.location = "dashboard.php";
    } else {
        window.location = "dashboard.php?search=" + encodeURIComponent(keyword);
    }
}
</script>

</body>
</html>