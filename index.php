<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WS101_Paraan, Dino Joshua S._CASE STUDY 2</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 450px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            background: #e9f5ff;
            border: 1px solid #b3d7ff;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Student Grading System(URL Input)</h2>

    <?php
    if (isset($_GET['name']) && isset($_GET['score'])) {
        $name = htmlspecialchars($_GET['name']);
        $score = (int)$_GET['score'];

        $grade = "";
        $remark = "";

        if ($score >= 95 && $score <= 100) {
            $grade = "A (Excellent)";
            $remark = "Outstanding Performance!";
        } elseif ($score >= 90) {
            $grade = "B (Very Good)";
            $remark = "Great Job!";
        } elseif ($score >= 85) {
            $grade = "C (Good)";
            $remark = "Good effort, keep it up!";
        } elseif ($score >= 75) {
            $grade = "D (Needs Improvement)";
            $remark = "Work harder next time.";
        } else {
            $grade = "F (Failed)";
            $remark = "You need to improve.";
        }

        echo "<div class='result'>
                <h3>Result</h3>
                <p><strong>Name:</strong> $name</p>
                <p><strong>Score:</strong> $score</p>
                <p><strong>Grade:</strong> $grade</p>
                <p><strong>Remarks:</strong> $remark</p>
              </div>";
    } else {
        echo "<p>Please provide input in the URL. Example:</p>";
        echo "<code>?name=Juan&score=92</code>";
    }
    ?>
</div>
</body>
</html>
