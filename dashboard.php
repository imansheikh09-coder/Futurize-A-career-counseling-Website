<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: loginpage.html");
    exit();
}

$username = $_SESSION['username'];
// Username is "First Last"; greet with the first name only
$firstName = explode(' ', trim($username))[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Futurize</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.html" class="logo">
            <svg width="28" height="28" viewBox="0 0 32 32" aria-hidden="true">
                <circle cx="16" cy="16" r="15" fill="#FF6B4A"/>
                <path d="M9 21 L15 13 L19 17 L24 10" stroke="#fff" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Futurize</span>
        </a>
        <ul class="nav-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="quiz.php">Quiz</a></li>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="logout.php" class="logout-btn">Log out</a></li>
        </ul>
    </nav>

    <main class="wrap">
        <header class="greeting">
            <p class="hello" id="hello">Hello,</p>
            <h1><?php echo htmlspecialchars($firstName); ?></h1>
        </header>

        <div class="grid">
            <section class="quiz-card">
                <h2>Take the career quiz</h2>
                <p>14 questions about what you enjoy and what you're good at. At the end you'll see your best-fit field and a score for all seven.</p>
                <ul class="facts">
                    <li><strong>14</strong> questions</li>
                    <li><strong>~3</strong> minutes</li>
                    <li><strong>7</strong> fields scored</li>
                </ul>
                <a href="quiz.php" class="btn">Start the quiz</a>
            </section>

            <section class="tips">
                <h2>Before you start</h2>
                <ol>
                    <li>Answer for what you <em>enjoy</em>, not what others expect.</li>
                    <li>There are no right or wrong answers.</li>
                    <li>Not sure? Skip and come back. You can also retake the quiz.</li>
                </ol>
            </section>
        </div>

        <section class="fields">
            <h2>The 7 career fields</h2>
            <div class="field-list">
                <div><h3>Technology and engineering</h3><p>Software developer, web designer, data analyst</p></div>
                <div><h3>Business and management</h3><p>Manager, marketer, entrepreneur</p></div>
                <div><h3>Creative and media</h3><p>Graphic designer, writer, video editor</p></div>
                <div><h3>Healthcare and science</h3><p>Doctor, lab technician, pharmacist</p></div>
                <div><h3>Education and social work</h3><p>Teacher, counselor, social worker</p></div>
                <div><h3>Law and government</h3><p>Lawyer, PSI, civil service officer</p></div>
                <div><h3>Trades and practical careers</h3><p>Mechanic, chef, electrician</p></div>
            </div>
        </section>
    </main>

    <script>
        // Greeting based on the time on the user's own device
        const h = new Date().getHours();
        document.getElementById('hello').textContent =
            h < 12 ? 'Good morning,' : h < 17 ? 'Good afternoon,' : 'Good evening,';
    </script>
</body>
</html>
