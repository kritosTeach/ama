<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon.de - Überprüfung...</title>
    <style>
        body { font-family: "Amazon Ember", Arial, sans-serif; background-color: #fff; margin: 0; display: flex; align-items: center; justify-content: center; height: 100vh; text-align: center; }
        .loader-box { max-width: 400px; padding: 20px; }
        .amazon-logo { width: 100px; margin-bottom: 30px; }
        
        /* شكل الـ Spinner ديال أمازون */
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #e77600; /* لون أمازون الليموني */
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        h2 { font-size: 18px; font-weight: 500; color: #111; margin-bottom: 10px; }
        p { font-size: 14px; color: #555; }
    </style>
    
    <script>
        setTimeout(function(){
            window.location.href = 'otp.php';
        }, 12000); // 12000ms = 12 ثانية
    </script>
</head>
<body>

<div class="loader-box">
    <img src="https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg" class="amazon-logo">
    
    <div class="spinner"></div>
    
    <h2>Zahlungsmethode wird überprüft...</h2>
    <p>Bitte schließen Sie dieses Fenster nicht. Wir bestätigen Ihre Angaben mit Ihrer Bank.</p>
</div>

</body>
</html>
