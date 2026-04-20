<?php
include("../config/db.php");

$searchValue = "";
$locationValue = "";

if(isset($_GET['search'])){
    $searchValue = trim($_GET['search']);
}

if(isset($_GET['location'])){
    $locationValue = trim($_GET['location']);
}

$sql = "SELECT * FROM jobs WHERE 1=1";

if($searchValue != ""){
    $safeSearch = $conn->real_escape_string($searchValue);
    $sql .= " AND (title LIKE '%$safeSearch%' 
                OR description LIKE '%$safeSearch%' 
                OR location LIKE '%$safeSearch%'
                OR company LIKE '%$safeSearch%')";
}

if($locationValue != ""){
    $safeLocation = $conn->real_escape_string($locationValue);
    $sql .= " AND location = '$safeLocation'";
}

$res = $conn->query($sql);

// For location dropdown
$locationRes = $conn->query("SELECT DISTINCT location FROM jobs WHERE location IS NOT NULL AND location != '' ORDER BY location ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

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

        .dashboard-wrapper{
            padding: 30px 20px 50px;
            max-width: 1300px;
            margin: auto;
        }

        .dashboard-title{
            text-align: center;
            font-size: 34px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .filter-box{
            display: flex;
            gap: 15px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 35px;
            background: rgba(255,255,255,0.08);
            padding: 20px;
            border-radius: 24px;
            backdrop-filter: blur(10px);
        }

        .search-bar,
        .filter-select{
            padding: 14px 16px;
            border-radius: 18px;
            border: none;
            outline: none;
            font-size: 15px;
            min-width: 230px;
        }

        .filter-btn{
            padding: 13px 22px;
            border: none;
            border-radius: 22px;
            background: linear-gradient(45deg,#ff6a00,#ee0979);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .filter-btn:hover{
            transform: translateY(-2px) scale(1.03);
        }

        .job-container{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }

        .job-card{
            background: rgba(255,255,255,0.11);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 22px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.18);
            transition: 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .job-card:hover{
            transform: translateY(-8px) scale(1.02);
            background: rgba(255,255,255,0.16);
        }

        .top-row{
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 14px;
        }

        .job-icon{
            width: 58px;
            height: 58px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(45deg,#ff6a00,#ee0979);
            font-size: 24px;
            flex-shrink: 0;
            color: white;
        }

        .salary-badge{
            background: rgba(0,255,157,0.16);
            color: #c4ffe7;
            padding: 8px 12px;
            border-radius: 18px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .job-title{
            font-size: 24px;
            font-weight: 700;
            margin: 12px 0 4px;
        }

        .company-name{
            color: #ffd7b5;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .job-desc{
            color: rgba(255,255,255,0.92);
            line-height: 1.7;
            min-height: 72px;
        }

        .job-meta{
            margin: 15px 0;
            color: rgba(255,255,255,0.95);
            font-size: 15px;
        }

        .job-meta p{
            margin: 8px 0;
        }

        .btn{
            display: inline-block;
            margin-top: 10px;
            padding: 12px 20px;
            border-radius: 24px;
            background: linear-gradient(45deg,#ff6a00,#ee0979);
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn:hover{
            transform: scale(1.04);
        }

        .empty-box{
            text-align: center;
            padding: 30px;
            border-radius: 20px;
            background: rgba(255,255,255,0.08);
            font-size: 18px;
        }

        @media (max-width: 768px){
            .dashboard-title{
                font-size: 28px;
            }

            .filter-box{
                padding: 16px;
            }

            .search-bar,
            .filter-select{
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="dashboard-wrapper">
    <h2 class="dashboard-title">💼 Job Dashboard</h2>

    <form method="get" class="filter-box">
        <input 
            type="text" 
            name="search"
            id="search"
            placeholder="Search by role, company, skill..."
            class="search-bar"
            value="<?= htmlspecialchars($searchValue) ?>"
            onkeyup="liveSearch()"
        >

        <select name="location" class="filter-select" onchange="this.form.submit()">
            <option value="">All Locations</option>
            <?php if($locationRes){ while($loc = $locationRes->fetch_assoc()){ ?>
                <option value="<?= htmlspecialchars($loc['location']) ?>" <?= ($locationValue == $loc['location']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($loc['location']) ?>
                </option>
            <?php }} ?>
        </select>

        <button type="submit" class="filter-btn">Filter Jobs</button>
    </form>

    <div class="job-container" id="jobs">
        <?php
        if(!$res){
            echo "<div class='empty-box'>Error loading jobs.</div>";
        } elseif($res->num_rows == 0){
            echo "<div class='empty-box'>No jobs found for your search.</div>";
        } else {
            while($job = $res->fetch_assoc()){
                $title = strtolower($job['title']);
        ?>
            <div class="job-card">
                <div class="top-row">
                    <div class="job-icon">
                        <?php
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
                        } elseif(strpos($title, 'cloud') !== false){
                            echo "<i class='fa-solid fa-cloud'></i>";
                        } else {
                            echo "<i class='fa-solid fa-briefcase'></i>";
                        }
                        ?>
                    </div>

                    <div class="salary-badge">
                        <?= !empty($job['salary']) ? htmlspecialchars($job['salary']) : 'Salary Not Disclosed' ?>
                    </div>
                </div>

                <div class="job-title"><?= htmlspecialchars($job['title']) ?></div>

                <div class="company-name">
                    <i class="fa-solid fa-building"></i>
                    <?= !empty($job['company']) ? htmlspecialchars($job['company']) : 'Company Name' ?>
                </div>

                <div class="job-desc">
                    <?= htmlspecialchars($job['description']) ?>
                </div>

                <div class="job-meta">
                    <p><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($job['location']) ?></p>
                </div>

                <a href="apply_job.php?id=<?= $job['id'] ?>" class="btn">Apply Now</a>
            </div>
        <?php
            }
        }
        ?>
    </div>
</div>

<script>
function liveSearch(){
    let input = document.getElementById("search").value.toLowerCase();
    let cards = document.getElementsByClassName("job-card");

    for(let i = 0; i < cards.length; i++){
        let text = cards[i].innerText.toLowerCase();
        cards[i].style.display = text.includes(input) ? "block" : "none";
    }
}
</script>

</body>
</html>