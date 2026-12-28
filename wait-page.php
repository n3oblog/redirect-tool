<?php
if (!defined('ABSPATH')) {
    exit;
}

$escaped_url = esc_url($target_url);
$js_url      = wp_json_encode($target_url);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Переход по ссылке...</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            background-color: #f3f4f6;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #1f2937;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 60px 20px;
        }
        .card {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            border: 1px solid #e5e7eb;
            padding: 36px 48px;
            max-width: 720px;
            width: 100%;
            text-align: center;
        }
        .message {
            font-size: 20px;
            font-weight: 700;
            line-height: 1.45;
            color: #1f2937;
            margin-bottom: 24px;
        }
        .counter {
            display: inline-block;
            min-width: 18px;
            color: #0274be;
        }
        .btn {
            display: inline-block;
            background-color: #32373c;
            color: #ffffff;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 6px;
            transition: background-color 0.15s ease;
        }
        .btn:hover {
            background-color: #1f2326;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="message">
            Перенаправление через <span id="timer" class="counter">5</span> сек.
        </div>
        <a href="<?php echo $escaped_url; ?>" rel="nofollow noopener noreferrer" class="btn">Перейти по ссылке</a>
    </div>

    <script>
        (function() {
            var seconds = 5;
            var timerEl = document.getElementById('timer');
            var targetUrl = <?php echo $js_url; ?>;

            var interval = setInterval(function() {
                seconds--;
                if (seconds >= 0) {
                    timerEl.textContent = seconds;
                }
                if (seconds <= 0) {
                    clearInterval(interval);
                    window.location.replace(targetUrl);
                }
            }, 1000);
        })();
    </script>
</body>
</html>
