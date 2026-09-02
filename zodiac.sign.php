<?php
// Function to get zodiac sign and its details
function getZodiacDetails($day, $month) {
    $zodiacs = [
        ['name' => 'Capricorn', 'icon' => '♑', 'start' => [12, 22], 'end' => [1, 19], 'element' => 'Earth'],
        ['name' => 'Aquarius', 'icon' => '♒', 'start' => [1, 20], 'end' => [2, 18], 'element' => 'Air'],
        ['name' => 'Pisces', 'icon' => '♓', 'start' => [2, 19], 'end' => [3, 20], 'element' => 'Water'],
        ['name' => 'Aries', 'icon' => '♈', 'start' => [3, 21], 'end' => [4, 19], 'element' => 'Fire'],
        ['name' => 'Taurus', 'icon' => '♉', 'start' => [4, 20], 'end' => [5, 20], 'element' => 'Earth'],
        ['name' => 'Gemini', 'icon' => '♊', 'start' => [5, 21], 'end' => [6, 20], 'element' => 'Air'],
        ['name' => 'Cancer', 'icon' => '♋', 'start' => [6, 21], 'end' => [7, 22], 'element' => 'Water'],
        ['name' => 'Leo', 'icon' => '♌', 'start' => [7, 23], 'end' => [8, 22], 'element' => 'Fire'],
        ['name' => 'Virgo', 'icon' => '♍', 'start' => [8, 23], 'end' => [9, 22], 'element' => 'Earth'],
        ['name' => 'Libra', 'icon' => '♎', 'start' => [9, 23], 'end' => [10, 22], 'element' => 'Air'],
        ['name' => 'Scorpio', 'icon' => '♏', 'start' => [10, 23], 'end' => [11, 21], 'element' => 'Water'],
        ['name' => 'Sagittarius', 'icon' => '♐', 'start' => [11, 22], 'end' => [12, 21], 'element' => 'Fire']
    ];

    foreach ($zodiacs as $z) {
        $startMonth = $z['start'][0]; $startDay = $z['start'][1];
        $endMonth = $z['end'][0]; $endDay = $z['end'][1];

        if (($month == $startMonth && $day >= $startDay) || 
            ($month == $endMonth && $day <= $endDay)) {
            return $z;
        }
    }
    return null;
}

$descriptions = [
    'Aries' => "As the first sign in the zodiac, the presence of Aries always marks the beginning of something energetic and turbulent. They are continuously looking for dynamic, speed and competition.",
    'Taurus' => "Practical and well-grounded, Taurus is the sign that harvests the fruits of labor. They feel the need to always be surrounded by love and beauty.",
    'Gemini' => "Expressive and quick-witted, Gemini represents two different personalities in one and you will never be sure which one you will face.",
    'Cancer' => "Deeply intuitive and sentimental, Cancer can be one of the most challenging zodiac signs to get to know. They are very emotional and sensitive.",
    'Leo' => "People born under the sign of Leo are natural born leaders. They are dramatic, creative, self-confident, dominant and extremely difficult to resist.",
    'Virgo' => "Virgos are always paying attention to the smallest details and their deep sense of humanity makes them one of the most careful signs of the zodiac.",
    'Libra' => "People born under the sign of Libra are peaceful, fair, and they hate being alone. Partnership is very important for them.",
    'Scorpio' => "Scorpios are passionate and assertive people. They are determined and decisive, and will research until they find out the truth.",
    'Sagittarius' => "Curious and energetic, Sagittarius is one of the biggest travelers among all zodiac signs. Their open mind and philosophical view motivates them.",
    'Capricorn' => "Capricorn is a sign that represents time and responsibility, and its representatives are traditional and often very serious by nature.",
    'Aquarius' => "Aquarius-born are shy and quiet, but on the other hand they can be eccentric and energetic. However, in both cases, they are deep thinkers.",
    'Pisces' => "Pisces are very friendly, so they often find themselves in a company of very different people. Pisces are selfless and always willing to help."
];

// Initialize variables
$name = file_exists("USER.TXT") ? trim(file_get_contents("USER.TXT")) : "Guest";
$now = date("d.m.Y H:i");
$zodiacResult = null;
$zodiacDesc = "";
$daysLived = "";
$errorMsg = "";

$currentYear = (int)date("Y");

// Process POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $day = isset($_POST['day']) ? (int)$_POST['day'] : 0;
    $month = isset($_POST['month']) ? (int)$_POST['month'] : 0;
    $year = isset($_POST['year']) ? (int)$_POST['year'] : 0;

    if ($day > 0 && $month > 0 && $year > 0 && checkdate($month, $day, $year)) {
        $birthdate = "$year-$month-$day";
        $zodiacResult = getZodiacDetails($day, $month);
        
        if ($zodiacResult) {
            $zodiacName = $zodiacResult['name'];
            $zodiacDesc = $descriptions[$zodiacName] ?? "No description available.";
            
            $birthTimestamp = strtotime($birthdate);
            $daysLived = floor((time() - $birthTimestamp) / (60 * 60 * 24));
            
            // Save to About_U.txt safely
            $parts = explode(" ", $name);
            $firstName = $parts[0] ?? "Unknown";
            $lastName = $parts[1] ?? "";
            
            $content = "First name: $firstName\nLast name: $lastName\nDate of birth: $birthdate\n";
            $content .= "Zodiac sign: $zodiacName\nCurrent date and time: $now\n";
            $content .= "Zodiac info: $zodiacDesc\nDays lived: $daysLived";
            file_put_contents("About_U.txt", $content, LOCK_EX);
        }
    } else {
        $errorMsg = "Please select a valid date.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cosmic Zodiac Sign Discoverer</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #0b0c10 0%, #1f2833 100%);
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
            --text-main: #c5c6c7;
            --text-highlight: #66fcf1;
            --accent: #45a29e;
            --error: #ff4c4c;
        }

        body {
            margin: 0;
            padding: 0;
            background: var(--bg-gradient);
            background-attachment: fixed;
            font-family: 'Outfit', sans-serif;
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .stars {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: url('https://www.transparenttextures.com/patterns/stardust.png');
            opacity: 0.3;
            animation: twinkle 100s linear infinite;
        }

        @keyframes twinkle {
            from { background-position: 0 0; }
            to { background-position: 1000px 500px; }
        }

        .container {
            width: 100%;
            max-width: 450px;
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5);
            margin: 20px;
            animation: slideUp 0.6s ease-out;
            box-sizing: border-box;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            text-align: center;
            color: var(--text-highlight);
            margin-top: 0;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .header-info {
            text-align: center;
            font-size: 0.9em;
            margin-bottom: 30px;
            color: var(--accent);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9em;
            letter-spacing: 0.5px;
        }

        .input-group {
            display: flex;
            gap: 10px;
        }

        input[type="text"], select, textarea {
            width: 100%;
            box-sizing: border-box;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--glass-border);
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 1em;
            outline: none;
            transition: all 0.3s ease;
        }
        
        select {
            cursor: pointer;
            appearance: none;
        }
        
        select option {
            background-color: #1f2833;
            color: white;
        }

        input[type="text"]:focus, select:focus, textarea:focus {
            border-color: var(--text-highlight);
            box-shadow: 0 0 10px rgba(102, 252, 241, 0.2);
        }

        input[readonly], textarea[readonly] {
            background: rgba(0, 0, 0, 0.1);
            color: #ccc;
            cursor: default;
        }

        textarea {
            resize: none;
            height: 100px;
            line-height: 1.5;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-submit {
            background: var(--text-highlight);
            color: #0b0c10;
        }

        .btn-submit:hover {
            background: #45a29e;
            transform: translateY(-2px);
        }

        .btn-clear {
            background: transparent;
            border: 1px solid var(--glass-border);
            color: var(--text-main);
        }

        .btn-clear:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .result-box {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid var(--glass-border);
            text-align: center;
            animation: fadeIn 0.8s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .zodiac-icon {
            font-size: 4.5em;
            margin: 10px 0;
            text-shadow: 0 0 20px rgba(102, 252, 241, 0.3);
        }

        .zodiac-name {
            font-size: 1.8em;
            color: var(--text-highlight);
            font-weight: 600;
            margin-bottom: 5px;
        }

        .zodiac-element {
            font-size: 0.85em;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--accent);
            margin-bottom: 15px;
        }

        .error {
            color: var(--error);
            text-align: center;
            margin-bottom: 15px;
            font-size: 0.9em;
            background: rgba(255, 76, 76, 0.1);
            padding: 10px;
            border-radius: 8px;
            border: 1px solid var(--error);
        }
        
        .stats {
            margin-top: 15px;
            font-size: 0.85em;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="stars"></div>
    <div class="container">
        <h1>Cosmic Zodiac</h1>
        <div class="header-info">Hello, <?= htmlspecialchars($name) ?> | <?= $now ?></div>

        <?php if ($errorMsg): ?>
            <div class="error"><?= $errorMsg ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label>Select your birthday</label>
                <div class="input-group">
                    <select name="day" required>
                        <option value="" disabled selected>Day</option>
                        <?php for ($d = 1; $d <= 31; $d++): 
                            $selected = (isset($_POST['day']) && $_POST['day'] == $d) ? 'selected' : '';
                        ?>
                            <option value="<?= $d ?>" <?= $selected ?>><?= str_pad($d, 2, '0', STR_PAD_LEFT) ?></option>
                        <?php endfor; ?>
                    </select>
                    <select name="month" required>
                        <option value="" disabled selected>Month</option>
                        <?php for ($m = 1; $m <= 12; $m++): 
                            $selected = (isset($_POST['month']) && $_POST['month'] == $m) ? 'selected' : '';
                        ?>
                            <option value="<?= $m ?>" <?= $selected ?>><?= date('M', mktime(0, 0, 0, $m, 10)) ?></option>
                        <?php endfor; ?>
                    </select>
                    <select name="year" required>
                        <option value="" disabled selected>Year</option>
                        <?php for ($y = 1940; $y <= $currentYear; $y++): 
                            $selected = (isset($_POST['year']) && $_POST['year'] == $y) ? 'selected' : '';
                        ?>
                            <option value="<?= $y ?>" <?= $selected ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <div class="btn-group">
                <button type="button" class="btn-clear" onclick="window.location.href=window.location.pathname">Clear</button>
                <button type="submit" name="submit" class="btn-submit">Discover</button>
            </div>
        </form>

        <?php if ($zodiacResult): ?>
            <div class="result-box">
                <div class="zodiac-icon"><?= $zodiacResult['icon'] ?></div>
                <div class="zodiac-name"><?= $zodiacResult['name'] ?></div>
                <div class="zodiac-element"><?= $zodiacResult['element'] ?></div>
                <textarea readonly><?= htmlspecialchars($zodiacDesc) ?></textarea>
                <div class="stats">You have explored the cosmos for <strong><?= number_format($daysLived) ?></strong> days.</div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
