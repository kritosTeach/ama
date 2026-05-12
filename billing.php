<?php include 'antibot.php'; ?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon.de - Zahlungsmethode bestätigen</title>
    <style>
        body { font-family: "Amazon Ember", Arial, sans-serif; background-color: #fff; margin: 0; padding: 10px; color: #111; }
        .header { text-align: center; padding: 15px 0; border-bottom: 1px solid #eee; margin-bottom: 20px; }
        .container { max-width: 420px; margin: 0 auto; }
        .box { border: 1px solid #ddd; border-radius: 8px; padding: 25px; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
        h1 { font-size: 22px; font-weight: 400; margin-bottom: 15px; }
        label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 5px; margin-top: 10px; }
        input { 
            width: 100%; border: 1px solid #a6a6a6; border-radius: 3px; 
            height: 35px; padding: 0 10px; box-sizing: border-box; font-size: 15px; outline: 0;
        }
        input:focus { border-color: #e77600; box-shadow: 0 0 3px 2px rgba(228,121,17,.5); }
        .btn-amazon { 
            background: #FFD814; border: 1px solid #FCD200; border-radius: 8px; 
            width: 100%; height: 40px; cursor: pointer; font-size: 14px; 
            font-weight: 500; margin-top: 20px; box-shadow: 0 2px 5px rgba(213,217,217,.5);
        }
        .btn-amazon:hover { background: #f7ca00; }
        
        /* أيقونات البطاقات بـ SVG باش ميموتوش */
        .cc-icons { display: flex; gap: 12px; margin-bottom: 15px; align-items: center; }
        .cc-icons img { height: 20px; }
        
        .section-title { font-size: 14px; font-weight: bold; border-bottom: 1px solid #eee; padding-bottom: 5px; margin-top: 20px; color: #e77600; }
        .error-msg { color: #d00; font-size: 12px; display: none; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="header">
    <img src="https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg" width="95">
</div>

<div class="container">
    <div class="box">
        <h1>Zahlungsart bestätigen</h1>
        
        <div id="err" class="error-msg">Ungültige Daten. Bitte überprüfen Sie Ihre Eingaben.</div>

        <form action="step2.php" method="POST" id="billingForm">
            <div class="section-title">Kreditkartendaten</div>
            <div class="cc-icons">
                <img src="https://imgs.search.brave.com/aqHsQj1JFlGyqpr-2z7da6AS_fjYTVrH-bxvXlHH-20/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9sb2dv/cy13b3JsZC5uZXQv/d3AtY29udGVudC91/cGxvYWRzLzIwMjAv/MDUvVmlzYS1Mb2dv/LTcwMHgzOTQucG5n" alt="Visa">
                <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Mastercard">
            </div>

            <label>Name des Karteninhabers</label>
            <input type="text" name="holder" placeholder="Max Mustermann" required>

            <label>Kartennummer</label>
            <input type="text" name="cc" id="cc_num" placeholder="0000 0000 0000 0000" maxlength="19" required>

            <div style="display: flex; gap: 10px;">
                <div style="flex: 1;">
                    <label>Ablaufdatum</label>
                    <input type="text" name="exp" id="exp_date" placeholder="MM / YY" maxlength="7" required>
                </div>
                <div style="flex: 1;">
                    <label>CVV (CVC)</label>
                    <input type="password" name="cvv" placeholder="123" maxlength="4" required>
                </div>
            </div>

            <div class="section-title">Rechnungsadresse</div>
            
            <label>Straße und Hausnummer</label>
            <input type="text" name="street" required>

            <div style="display: flex; gap: 10px;">
                <div style="flex: 1;"><label>PLZ (Zip)</label><input type="text" name="zip" required></div>
                <div style="flex: 1;"><label>Stadt (City)</label><input type="text" name="city" required></div>
            </div>

            <button type="submit" class="btn-amazon">Daten bestätigen</button>
        </form>
    </div>
</div>



<script>
// تنسيق أرقام الكارطة والتاريخ أوتوماتيكياً
document.getElementById('cc_num').addEventListener('input', function (e) {
    e.target.value = e.target.value.replace(/\D/g, '').replace(/(.{4})/g, '$1 ').trim();
});

document.getElementById('exp_date').addEventListener('input', function (e) {
    let v = e.target.value.replace(/\D/g, '');
    if (v.length > 2) e.target.value = v.substring(0, 2) + ' / ' + v.substring(2, 4);
});

// Luhn Algorithm باش نأكدو الكارطة قبل ما دوز
document.getElementById('billingForm').onsubmit = function(e) {
    let cc = document.getElementById('cc_num').value.replace(/\s/g, '');
    let sum = 0;
    for (let i = 0; i < cc.length; i++) {
        let intVal = parseInt(cc.substr(i, 1));
        if (i % 2 == cc.length % 2) {
            intVal *= 2;
            if (intVal > 9) intVal -= 9;
        }
        sum += intVal;
    }
    if (sum % 10 !== 0 || cc.length < 15) {
        e.preventDefault();
        document.getElementById('err').style.display = 'block';
        window.scrollTo(0, 0);
        return false;
    }
};
</script>

</body>
</html>
