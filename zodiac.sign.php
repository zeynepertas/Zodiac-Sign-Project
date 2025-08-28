<?php
// Read name and surname from USER.TXT
$name = file_exists("USER.TXT") ? trim(file_get_contents("USER.TXT")) : "";

// Current date and time
$now = date("d.m.Y H:i");

// Definitions
$zodiac = "";
$zodiacInfo = "";
$imagePath = "";
$birthdate = "";
$daysLived = "";

// Function to calculate zodiac sign (based on day and month)
function getZodiacSign($day, $month) {
    $zodiacs = [
        ['Capricorn', 1, 19], ['Aquarius', 1, 20], ['Pisces', 2, 19],
        ['Aries', 3, 21], ['Taurus', 4, 20], ['Gemini', 5, 21],
        ['Cancer', 6, 21], ['Leo', 7, 23], ['Virgo', 8, 23],
        ['Libra', 9, 23], ['Scorpio', 10, 23], ['Sagittarius', 11, 22],
        ['Capricorn', 12, 22]
    ];
    foreach ($zodiacs as $i => $z) {
        if (($month == $z[1] && $day >= $z[2]) || 
            ($month == $zodiacs[$i + 1][1] && $day < $zodiacs[$i + 1][2])) {
            return $z[0];
        }
    }
    return "";
}

// If form is submitted, process the inputs
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // If Clear button is pressed, reset all data
    if (isset($_POST['clear'])) {
        $zodiac = $zodiacInfo = $imagePath = $birthdate = $daysLived = "";
    } else {
        // Get birthdate values
        $day = $_POST['day'];
        $month = $_POST['month'];
        $year = $_POST['year'];
        $birthdate = "$year-$month-$day";

        // Calculate zodiac sign
        $zodiac = getZodiacSign((int)$day, (int)$month);

        // Set zodiac image path (use lowercase zodiac name in the image folder)
        $imagePath = "Pictures_JPG/" . strtolower($zodiac) . ".jpg";

        // Read zodiac info from science_point.TXT
        $file = file("science_point.TXT");
        foreach ($file as $line) {
            if (stripos($line, $zodiac . ":") === 0) {
                $zodiacInfo = trim(substr($line, strlen($zodiac) + 1));
                break;
            }
        }

        // Calculate how many days the user has lived
        $daysLived = floor((time() - strtotime($birthdate)) / (60 * 60 * 24));

        // Separate first and last name from USER.TXT
        $parts = explode(" ", $name);
        $firstName = $parts[0];
        $lastName = $parts[1] ?? "";

        // Write information to About_U.txt
        $content = "First name: $firstName\nLast name: $lastName\nDate of birth: $birthdate\n";
        $content .= "Zodiac sign: $zodiac\nCurrent date and time: $now\n";
        $content .= "Zodiac info: $zodiacInfo\nDays lived: $daysLived";
        file_put_contents("About_U.txt", $content);
    }
}
?>


<!-- HTML Section -->
<!DOCTYPE html>
<html>
<head>
    <title>Final Project</title>
    <style>
        body {
            background-color: white;
            font-family: Arial, sans-serif;
        }
        .container {
            width: 360px;
            background-color: #7aa7d9;
            padding: 15px;
            margin: 30px auto;
            border-radius: 8px;
        }
        label {
            font-weight: bold;
        }
        input[type="text"], select, textarea {
            width: 95%;
            margin: 5px 0;
            padding: 6px;
            border-radius: 4px;
        }
        .datetime-box {
            background-color: #b3cde0;
            padding: 10px;
            text-align: center;
            margin-bottom: 10px;
            font-size: 14px;
        }
        img {
            width: 150px;
            height: 150px;
            display: block;
            margin: 10px auto;
            object-fit: contain;
        }
        textarea {
            height: 100px;
        }
        .btn {
            padding: 8px 16px;
            margin: 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .submit { background-color: #4CAF50; color: white; }
        .clear { background-color: #f44336; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <form method="post">
            <!-- Show name and surname -->
            <label>My name is:</label><br>
            <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" readonly><br>

            <!-- Birthday selection -->
            <label>My birthday is:</label><br>
            <select name="year">
                <?php for ($y = 1970; $y <= 2023; $y++): ?>
                    <option value="<?= $y ?>" <?= (isset($_POST['year']) && $_POST['year'] == $y) ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
            <select name="month">
                <?php for ($m = 1; $m <= 12; $m++): 
                    $mStr = str_pad($m, 2, '0', STR_PAD_LEFT); ?>
                    <option value="<?= $mStr ?>" <?= (isset($_POST['month']) && $_POST['month'] == $mStr) ? 'selected' : '' ?>><?= $mStr ?></option>
                <?php endfor; ?>
            </select>
            <select name="day">
                <?php for ($d = 1; $d <= 31; $d++): 
                    $dStr = str_pad($d, 2, '0', STR_PAD_LEFT); ?>
                    <option value="<?= $dStr ?>" <?= (isset($_POST['day']) && $_POST['day'] == $dStr) ? 'selected' : '' ?>><?= $dStr ?></option>
                <?php endfor; ?>
            </select><br>

            <!-- Zodiac sign -->
            <label>My Zodiac sign is:</label><br>
            <input type="text" value="<?= $zodiac ?>" readonly><br>

            <!-- Current date and time -->
            <div class="datetime-box">
                <strong>Now is:</strong><br><?= $now ?>
            </div>

            <!-- Zodiac image -->
            <?php if ($imagePath && file_exists($imagePath)): ?>
                <img src="<?= $imagePath ?>" alt="<?= $zodiac ?>">
            <?php endif; ?>

            <!-- Zodiac description -->
            <textarea readonly><?= $zodiacInfo ?></textarea><br>

            <!-- Buttons -->
            <button class="btn clear" name="clear">Clear</button>
            <button class="btn submit" name="submit">Submit</button>
        </form>
    </div>
</body>
</html>
