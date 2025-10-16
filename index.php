<?php
declare(strict_types=1);


define('MAX_FILE_SIZE', 20 * 1024 * 1024); // 20MB
define('ALLOWED_TYPES', ['image/png', 'image/jpeg', 'image/gif', 'image/webp']);

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $error = null;

    try {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Upload fehlgeschlagen mit Fehlercode: ' . $_FILES['image']['error']);
        }

        if ($_FILES['image']['size'] > MAX_FILE_SIZE) {
            throw new Exception('Dateigröße überschreitet das Maximum von ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB');
        }

        $mimeType = mime_content_type($_FILES['image']['tmp_name']);
        if (!in_array($mimeType, ALLOWED_TYPES)) {
            throw new Exception('Ungültiger Dateityp. Nur Bilder sind erlaubt.');
        }

        $originalName = basename($_FILES['image']['name']);
        $outputFile = tempnam(sys_get_temp_dir(), 'img_out_') . '.jpg';

        $command = sprintf(
            'convert %s -resize 480x640^ -gravity center -extent 480x640 -strip -quality 85 -define jpeg:extent=400KB %s 2>&1',
            escapeshellarg($_FILES['image']['tmp_name']),
            escapeshellarg($outputFile)
        );

        exec($command, $output, $returnCode);
        if ($returnCode !== 0) {
            throw new Exception('Bildkonvertierung fehlgeschlagen: ' . implode("\n", $output));
        }

        if (!file_exists($outputFile) || filesize($outputFile) === 0) {
            throw new Exception('Fehler: Ausgabedatei wurde nicht erzeugt.');
        }

          $outputFilename = pathinfo($originalName, PATHINFO_FILENAME) . '_neu.jpg';

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $outputFilename . '"');
        header('Content-Length: ' . filesize($outputFile));
        header('Cache-Control: no-cache, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        readfile($outputFile);
        unlink($outputFile);
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Passfoto Anpassung für Mauretanisches Visa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="favicon.png" >
    <style>
        body {
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            background-color: #f9fafb;
            color: #1f2937;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #15803d;
            color: white;
            padding: 1.5rem;
            font-size: 1.6rem;
            font-weight: bold;
        } 
        main {
            margin: 3rem auto;
            max-width: 600px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 2rem;
        }
        input[type="file"] {
            display: block;
            margin: 1rem auto;
        }
        button {
            background-color: #15803d;
            color: white;
            border: none;
            padding: 0.8rem 1.6rem;
            font-size: 1rem;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background-color: #136f36;
        }
        footer {
            text-align:center;
            color:#666;
            font-size:0.9rem;
            margin-top:4rem;
            padding:1rem 0;
            border-top:1px solid #eee;
        }
        a.button {
            display: inline-block;
            margin: 0.5rem;
            padding: 0.7rem 1.5rem;
            background-color: #15803d;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
        a.button:hover {
            background-color: #136f36;
        }
        .error {
            color: #b91c1c;
            margin-top: 1rem;
            font-weight: bold;
        }
        
    </style>
</head>
<body>
    <header>visa-photo.africa</header>
    <main>
       <div style="text-align:center; margin-top:40px;">
	  <a href="passport.php"
	     style="display:inline-block; background-color:#0f5132; color:#fff; text-decoration:none; 
		    padding:10px 22px; border-radius:8px; font-weight:500; box-shadow:0 3px 6px rgba(0,0,0,0.1);">
	    Zum Reisepass-Konverter →
	  </a>
	</div>
        <h1>Passfoto Anpassung für Mauretanisches Visa</h1>
        

        <?php if (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <input type="file" name="image" accept="image/*" required>
            <button type="submit">Bild anpassen</button>
        </form>
        <p>Lade dein Bild hoch. Es wird automatisch auf <strong>480×640 Pixel</strong> skaliert und ist maximal <strong>400 KiB</strong> groß.</p>
        <section class="example-passport-photo" style="text-align:center; margin: 40px auto; max-width: 700px; color:#0f5132;">
	  <h2 style="font-size:1.4em; margin-bottom:20px;">Beispiel Passfoto</h2>
	  <img src="Erika_Mustermann_2010.jpg" alt="Beispiel Passfoto Erika Mustermann" width="420" height="540"
	       style="border:2px solid #0f5132; border-radius:12px; max-width:100%; height:auto; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
	  <p style="margin-top:15px; font-size:1em;">
	    Das Passfoto sollte diesen Anforderungen entsprechen.
	  </p>
	  <p style="font-size:0.85em; color:#0f5132; opacity:0.8; margin-top:8px;">
  	     Bild Quelle: Bundesrepublik Deutschland, Bundesministerium des Innern 
          </p>

	  <div style="background:#e8f5e9; border:1px solid #b7e1cd; border-radius:12px; padding:20px; text-align:left; margin-top:25px;">
	    <h3 style="margin-top:0; color:#0f5132;">Voraussetzungen für das Passfoto (E-Visa Antrag)</h3>
	    <ul style="line-height:1.6; margin:10px 0 0 20px;">
	      <li>Das Foto muss farbig sein und darf keine Filter enthalten.</li>
	      <li>Das Foto muss innerhalb der letzten 6 Monate aufgenommen worden sein.</li>
	      <li>Der Hintergrund muss einfarbig weiß oder hell sein.</li>
	      <li>Ein neutraler Gesichtsausdruck mit offenen Augen ist erforderlich.</li>
	      <li>Der Kopf muss zentriert und direkt zur Kamera gerichtet sein.</li>
	      <li>Brillen sind nur aus medizinischen Gründen erlaubt; Gestelle dürfen die Augen nicht verdecken, und es darf keine Reflexion oder Schatten geben.</li>
	      <li>Hörgeräte oder ähnliche Hilfsmittel sind erlaubt, wenn sie normalerweise getragen werden.</li>
	      <li>Das Foto muss klar, scharf und von hoher Qualität sein.</li>
	      <li>Fotos dürfen nicht digital verändert oder retuschiert werden.</li>
	      <li>Fotos aus Dokumenten, Zeitschriften, von schwachen Geräten oder gescannte Bilder werden nicht akzeptiert.</li>
	    </ul>
	  </div>
	  <div style="text-align:center; margin-top:40px;">
	  <a href="passport.php"
	     style="display:inline-block; background-color:#0f5132; color:#fff; text-decoration:none; 
		    padding:10px 22px; border-radius:8px; font-weight:500; box-shadow:0 3px 6px rgba(0,0,0,0.1);">
	    Zum Reisepass-Konverter →
	  </a>
	</div>
	</section>

    </main>
    <footer>
        <a href="datenschutz.html" class="button">Datenschutzerklärung</a>
        <a href="impressum.html" class="button">Impressum</a>
        <br>
        &copy; 2025 visa-photo.africa – Christian Ehehalt
    </footer>
</body>
</html>
