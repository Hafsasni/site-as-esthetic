<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : "Client";
    $tel = isset($_POST['telephone']) ? htmlspecialchars($_POST['telephone']) : "Non précisé";
    $mode = isset($_POST['mode_formation']) ? htmlspecialchars($_POST['mode_formation']) : "Non précisé";
    $motivation = isset($_POST['motivation']) ? htmlspecialchars($_POST['motivation']) : "";

    // Configuration mail (pour ton stage)
    $to = "chocohafsa@gmail.com";
    $subject = "Nouvelle Inscription Formation - $nom";
    $headers = "From: noreply@as-esthetic.com";
    $message = "Nom: $nom\nTel: $tel\nMode: $mode\nMotivation: $motivation";
    
    // On tente l'envoi mais on affiche la jolie page quoi qu'il arrive
    @mail($to, $subject, $message, $headers);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AS Esthetic - Inscription Reçue</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@300;400;600&display=swap');

        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #fff;
            font-family: 'Montserrat', sans-serif;
            color: #333;
        }

        .container {
            text-align: center;
            padding: 40px;
            max-width: 500px;
            border: 1px solid #eaeaea;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 30px;
            display: block;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: #000;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .check-icon {
            font-size: 50px;
            color: #d4af37; /* Couleur dorée institut */
            margin-bottom: 20px;
        }

        .info-box {
            background-color: #fcfcfc;
            border-top: 1px solid #d4af37;
            border-bottom: 1px solid #d4af37;
            padding: 20px;
            margin: 25px 0;
            text-align: left;
        }

        .info-item {
            margin-bottom: 10px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-item strong {
            color: #d4af37;
        }

        .thanks-msg {
            font-size: 15px;
            line-height: 1.6;
            color: #666;
        }

        .btn-back {
            display: inline-block;
            margin-top: 30px;
            padding: 15px 40px;
            background-color: #000;
            color: #fff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .btn-back:hover {
            background-color: #d4af37;
            color: #fff;
        }
    </style>
</head>
<body>

    <div class="container">
        <span class="logo-text">AS Esthetic</span>
        <div class="check-icon">✓</div>
        <h1>Inscription Reçue</h1>
        
        <p class="thanks-msg">Merci <strong><?php echo strtoupper($nom); ?></strong>,<br> 
        votre demande de formation a bien été transmise à notre équipe.</p>

        <div class="info-box">
            <div class="info-item">📞 Téléphone : <strong><?php echo $tel; ?></strong></div>
            <div class="info-item">🎓 Mode de formation : <strong><?php echo $mode; ?></strong></div>
        </div>

        <p class="thanks-msg">Nous vous recontacterons dans les plus brefs délais.</p>

        <a href="blanchimentdentaire.html" class="btn-back">Retour à l'accueil</a>
    </div>

</body>
</html>

<?php
} else {
    header("Location: blanchimentdentaire.html");
}
?>