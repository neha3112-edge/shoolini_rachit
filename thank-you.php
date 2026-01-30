<?php
$course = strtolower($_GET['course'] ?? '');

$brochures = [
    "mba" => "https://shoolini.onlinedegreecourses.co.in/assets/brochures/Shoolini_MBA.pdf",
    "ma" => "https://shoolini.onlinedegreecourses.co.in/assets/brochures/Shoolini_MA.pdf",
    "mca" => "https://shoolini.onlinedegreecourses.co.in/assets/brochures/Shoolini_MCA.pdf",
   
   
    "bba" => "https://shoolini.onlinedegreecourses.co.in/assets/brochures/Shoolini_BBA.pdf",
    "bca" => "https://shoolini.onlinedegreecourses.co.in/assets/brochures/Shoolini_BCA.pdf",
    "bcom" => "https://shoolini.onlinedegreecourses.co.in/assets/brochures/Shoolini_University.pdf"
];

$redirect_url = $brochures[$course] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <?php include "header.php"; ?>
    <title>Shoolini Online</title>
    <meta name="description" content="">
    <style>
        .thanku { background-color: #fdfdfd; }
        .thanku h1, .thanku h4 { color: #000; }
    </style>

<!-- Event snippet for Shoolini ODC conversion page -->
<script>
  gtag('event', 'conversion', {'send_to': 'AW-10832995328/hB-qCPnx-PQaEIDIya0o'});
</script>
    <?php if ($redirect_url): ?>
        <!-- Auto Redirect to Brochure PDF after 2 sec -->
        <meta http-equiv="refresh" content="2;URL=<?php echo htmlspecialchars($redirect_url); ?>">
    <?php endif; ?>
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="thanku">
        <br>
        <div class="container">
            <div class="header">
                <br><br><br>
                <center>
                  <img src="assets/img/submission-confirm.gif" class="img-responsive">
                    <h1><strong>THANK YOU!</strong></h1>
                    <h4><strong>Your Submission has been received</strong></h4>
                    <?php if ($redirect_url): ?>
                        <p>You’ll be redirected to your brochure shortly...</p>
                        <!--<p><a href="<?php echo $redirect_url; ?>" target="_blank" style="font-size:14px;">Click here if not redirected</a></p>-->
                    <?php endif; ?>
                </center>
                <br>
                <div class="button">
                    <a href="https://shoolini.onlinedegreecourses.co.in/">
                        <center>
                            <button type="button" style="padding: 10px; border: 1px solid black; background-color:#002B5C; color: #fff;">
                                For More Information kindly Visit Us
                            </button>
                        </center>
                    </a>
                    <br>
                </div>
            </div>
            <br>
        </div>
    </div>

    <?php include "footer.php"; ?>
</body>
</html>
