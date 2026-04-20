<?php
include("../config/db.php");
session_start();

if(!isset($_SESSION['user']['id'])){
    echo "Please login first.";
    exit();
}

$user_id = $_SESSION['user']['id'];

$sql = "SELECT applications.*, jobs.title AS job_title, jobs.location AS job_location, jobs.company AS company_name
        FROM applications
        JOIN jobs ON jobs.id = applications.job_id
        WHERE applications.user_id = '$user_id'
        ORDER BY applications.id DESC";

$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Applications</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body{
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg,#10203a,#1f4b99);
            color: white;
        }

        .page-wrapper{
            max-width: 1250px;
            margin: auto;
            padding: 35px 20px 50px;
        }

        .page-title{
            text-align: center;
            font-size: 34px;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .top-actions{
            text-align: center;
            margin-bottom: 30px;
        }

        .top-btn{
            display: inline-block;
            margin: 6px;
            padding: 12px 20px;
            border-radius: 24px;
            text-decoration: none;
            background: linear-gradient(45deg,#ff6a00,#ee0979);
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }

        .top-btn:hover{
            transform: translateY(-2px) scale(1.03);
        }

        .applications-grid{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 24px;
        }

        .application-card{
            background: rgba(255,255,255,0.11);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.18);
            transition: 0.35s ease;
        }

        .application-card:hover{
            transform: translateY(-8px);
            background: rgba(255,255,255,0.16);
        }

        .card-header{
            display: flex;
            justify-content: space-between;
            align-items: start;
            gap: 10px;
            margin-bottom: 16px;
        }

        .job-title{
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .company-name{
            font-size: 15px;
            color: #ffd6b1;
            margin: 0;
        }

        .status-badge{
            padding: 8px 14px;
            border-radius: 18px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-applied{
            background: rgba(255, 193, 7, 0.18);
            color: #ffe08a;
        }

        .status-shortlisted{
            background: rgba(40, 167, 69, 0.18);
            color: #a7ffba;
        }

        .status-rejected{
            background: rgba(220, 53, 69, 0.18);
            color: #ffb3bc;
        }

        .detail-row{
            margin: 10px 0;
            line-height: 1.7;
            color: rgba(255,255,255,0.95);
            font-size: 15px;
        }

        .detail-row i{
            width: 22px;
        }

        .section-label{
            margin-top: 18px;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 700;
            color: #ffd6b1;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .cover-box{
            background: rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 14px;
            line-height: 1.7;
            color: rgba(255,255,255,0.92);
        }

        .resume-link{
            display: inline-block;
            margin-top: 10px;
            padding: 10px 16px;
            border-radius: 20px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            background: linear-gradient(45deg,#ff6a00,#ee0979);
            transition: 0.3s;
        }

        .resume-link:hover{
            transform: scale(1.03);
        }

        .empty-box{
            text-align: center;
            background: rgba(255,255,255,0.09);
            border-radius: 22px;
            padding: 40px 20px;
            font-size: 18px;
        }

        @media (max-width: 768px){
            .page-title{
                font-size: 28px;
            }

            .card-header{
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

<div class="page-wrapper">
    <h2 class="page-title">📄 My Applications</h2>

    <div class="top-actions">
        <a href="dashboard.php" class="top-btn">Back to Jobs</a>
    </div>

    <?php if(!$res){ ?>
        <div class="empty-box">Error loading your applications.</div>
    <?php } elseif($res->num_rows == 0){ ?>
        <div class="empty-box">
            You have not applied for any jobs yet.
        </div>
    <?php } else { ?>
        <div class="applications-grid">
            <?php while($row = $res->fetch_assoc()){ 
                $statusClass = "status-applied";
                if(strtolower($row['status']) == "shortlisted"){
                    $statusClass = "status-shortlisted";
                } elseif(strtolower($row['status']) == "rejected"){
                    $statusClass = "status-rejected";
                }
            ?>
                <div class="application-card">
                    <div class="card-header">
                        <div>
                            <h3 class="job-title"><?= htmlspecialchars($row['job_title']) ?></h3>
                            <p class="company-name">
                                <i class="fa-solid fa-building"></i>
                                <?= !empty($row['company_name']) ? htmlspecialchars($row['company_name']) : 'Company Name' ?>
                            </p>
                        </div>

                        <div class="status-badge <?= $statusClass ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </div>
                    </div>

                    <div class="detail-row">
                        <i class="fa-solid fa-user"></i>
                        <strong>Name:</strong> <?= htmlspecialchars($row['name']) ?>
                    </div>

                    <div class="detail-row">
                        <i class="fa-solid fa-envelope"></i>
                        <strong>Email:</strong> <?= htmlspecialchars($row['email']) ?>
                    </div>

                    <div class="detail-row">
                        <i class="fa-solid fa-phone"></i>
                        <strong>Phone:</strong> <?= htmlspecialchars($row['phone']) ?>
                    </div>

                    <div class="detail-row">
                        <i class="fa-solid fa-location-dot"></i>
                        <strong>Job Location:</strong> <?= htmlspecialchars($row['job_location']) ?>
                    </div>

                    <div class="detail-row">
                        <i class="fa-solid fa-code"></i>
                        <strong>Skills:</strong> <?= htmlspecialchars($row['skills']) ?>
                    </div>

                    <div class="detail-row">
                        <i class="fa-solid fa-briefcase"></i>
                        <strong>Experience:</strong> <?= htmlspecialchars($row['experience']) ?> Years
                    </div>

                    <div class="detail-row">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <strong>Education:</strong> <?= htmlspecialchars($row['education']) ?>
                    </div>

                    <div class="detail-row">
                        <i class="fa-solid fa-house"></i>
                        <strong>Address:</strong> <?= htmlspecialchars($row['address']) ?>
                    </div>

                    <?php if(!empty($row['cover'])){ ?>
                        <div class="section-label">Cover Letter</div>
                        <div class="cover-box">
                            <?= nl2br(htmlspecialchars($row['cover'])) ?>
                        </div>
                    <?php } ?>

                    <?php if(!empty($row['resume'])){ ?>
                        <div class="section-label">Resume</div>
                        <a class="resume-link" href="../assets/uploads/<?= rawurlencode($row['resume']) ?>"
                            <i class="fa-solid fa-file-arrow-down"></i> View Resume
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</div>

</body>
</html>