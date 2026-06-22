<?php
$formSuccess = false;
$formErrors = [];
$first = $last = $email = $phone = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first   = trim($_POST['first_name'] ?? '');
    $last    = trim($_POST['last_name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($first === '' || $last === '') {
        $formErrors[] = 'Please enter your first and last name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formErrors[] = 'Please enter a valid email address.';
    }
    if ($message === '') {
        $formErrors[] = 'Please enter a message.';
    }

    if (empty($formErrors)) {
        $to      = 'admin@thedeanery.org';
        $subject = 'Deanery Contact Form: ' . preg_replace('/[\r\n]+/', ' ', "$first $last");
        $body    = "Name: $first $last\nEmail: $email\nPhone: $phone\n\nMessage:\n$message";
        $headers = "From: website@thedeanery.org\r\n" .
                   'Reply-To: ' . preg_replace('/[\r\n]+/', ' ', $email);

        if (mail($to, $subject, $body, $headers)) {
            $formSuccess = true;
            $first = $last = $email = $phone = $message = '';
        } else {
            $formErrors[] = 'Sorry, something went wrong sending your message. Please email us directly instead.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Contact Us | The Deanery School of Music</title>
    <link href="styles.css" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact The Deanery School of Music in Davenport, Iowa.">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>

<body>
    <div class="container">

        <header class="header">
            <?php include('includes/nav.html'); ?>
        </header>

        <main>

            <div class="page-content">
                <h1>Contact Us</h1>

                <p>
                    We'd love to hear from you!
                </p>

                <h2>Get in Touch</h2>
                <p> <strong>Address:</strong><br>
                    The Deanery School of Music
                    1103 Main St.
                    Davenport, IA 52803
                    <br>
                    <br>
                    <strong>Email:</strong> admin@thedeanery.org
                    <br>
                    <strong>Phone:</strong> Tel: (563) 726-4656
                </p>

                <h2 id="contact-form">Send Us a Message</h2>
                <?php if ($formSuccess): ?>
                    <div class="form-success">Thank you! Your message has been sent — we'll be in touch soon.</div>
                <?php endif; ?>
                <?php if (!empty($formErrors)): ?>
                    <div class="form-errors">
                        <ul>
                            <?php foreach ($formErrors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form class="contact-form" method="POST" action="Contact.php#contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($first); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($last); ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="6" placeholder="Type your message here..." required><?php echo htmlspecialchars($message); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

                <h2>Follow Us</h2>
                <p>
                    Stay connected with The Deanery School of Music on social media for news,
                    event announcements, and community updates.
                </p>
                <p>
                    <a href="https://www.facebook.com/thedeaneryschool/" target="_blank" rel="noopener">Facebook</a>
                    &nbsp;&nbsp;|&nbsp;&nbsp;
                    <a href="https://www.instagram.com/thedeaneryschool/" target="_blank" rel="noopener">Instagram</a>
                </p>

                <div style="
                    background: #f4f4f8;
                    border-left: 4px solid #1e2d5a;
                    padding: 24px 28px;
                    margin-top: 40px;
                    font-size: 15px;
                    line-height: 1.8;
                    color: #333;
                ">
                    <strong>Office Hours:</strong><br>
                    Monday &ndash; Thursday: 10:00 AM &ndash; 8:00 PM<br>
                    Friday: 10:00 AM &ndash; 6:00 PM<br>
                    Saturday: 9:00 AM &ndash; 5:00 PM<br>
                    Sunday: Closed
                </div>

            </div>

        </main>

        <footer class="footer">
            <?php include('includes/footer.html'); ?>
        </footer>

    </div><!-- end container -->
</body>
</html>
