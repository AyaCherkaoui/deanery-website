<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Programs | The Deanery School of Music</title>
    <link href="styles.css" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Music programs at The Deanery including chamber music, private lessons, and group classes.">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>

<body>
    <div class="container">

        <header class="header">
            <?php include('includes/nav.html'); ?>
        </header>

        <main>

            <section class="programs-section" id="programs" aria-label="Programs" style="padding-top: 24px;">
                <div class="section-header">
                    <h2> Programs</h2>
                </div>

                <p class="intro-text">
                    Thank you for your interest in The Deanery School of Music! We're so glad you're here!
                    We offer a wide variety of programs including private lessons, chamber music groups, workshops,
                    and group classes.  To register for any of these programs, please fill out the form below with
                    your contact information.  We will reach out to you shortly.
                </p>

                <div class="programs-grid">

                    <div class="program-card" id="chamber">
                        <img
                            src="img/chamber-music.jpg"
                            alt="Chamber music ensemble at The Deanery"
                            onerror="this.outerHTML='<div class=\'program-card-img-placeholder\'>Chamber Music Photo</div>'"
                        >
                        <div class="program-card-body">
                            <h3>Chamber Music</h3>
                            <p>
                                Small chamber groups of 3&ndash;5 people that teach musicians how to be
                                musical leaders as well as musical collaborators. We are currently the
                                only organization in the Quad Cities offering chamber music opportunities
                                during the school year.
                            </p>
                        </div>
                    </div>

                    <div class="program-card" id="lessons">
                        <img
                            src="img/private-lessons.jpg"
                            alt="Private lesson at The Deanery"
                            onerror="this.outerHTML='<div class=\'program-card-img-placeholder\'>Private Lessons Photo</div>'"
                        >
                        <div class="program-card-body">
                            <h3>Private Lessons</h3>
                            <p>
                                One on one lessons between a student and teacher, giving the student
                                the individualized care needed to succeed in their instrument.
                            </p>
                        </div>
                    </div>

                    <div class="program-card" id="group">
                        <img
                            src="img/group-classes.jpg"
                            alt="Group music class at The Deanery"
                            onerror="this.outerHTML='<div class=\'program-card-img-placeholder\'>Group Classes Photo</div>'"
                        >
                        <div class="program-card-body">
                            <h3>Group Classes</h3>
                            <p>
                                Classes in music theory, composition, songwriting, music production,
                                Alexander technique, audition technique, and even baroque dance!
                                These are subjects which students normally do not have the opportunity
                                to study until their collegiate years.
                            </p>
                        </div>
                    </div>

                </div>

                <div class="page-content" style="text-align: center; padding-top: 28px;">
                    <p>
                        It is the policy of The Deanery School of Music not to discriminate on the basis of race, 
                        religion, age, marital status, gender, sexual orientation, citizenship status, creed, color, 
                        ethnic or national origin, military status or disability in its employment practices or in 
                        the administration of its educational policies, admission policies, scholarship programs or 
                        other school-administered programs or activities. The Deanery School of Music is an Equal 
                        Opportunity Employer.
                    </p>
                    <a href="Support.php#register" class="btn btn-primary" style="display: inline-block; margin-top: 16px;">
                        Register Now
                    </a>
                </div>
            </section>
            <section class="scholarships-section" id="scholarships" aria-label="Scholarships" style="padding-top: 24px;">
                <div class="section-header">
                    <h2>Scholarships</h2>
                </div>

                <img
                    src="img/Scholarship.jpeg"
                    alt="Student performing at The Deanery"
                    style="width: 100%; max-height: 280px; object-fit: cover; margin-bottom: 28px;"
                    onerror="this.outerHTML='<div style=\'width: 100%; height: 280px; background: #f4f4f8; display: flex; align-items: center; justify-content: center; color: #333;\'>Scholarships Photo</div>'"
                >

                <p class="intro-text">
                    The Deanery School of Music is committed to the notion that anyone who wants to learn
                    music should be able to.  In that spirit, we offer a limited number of need-based scholarships.
                </p>
                <p class="intro-text">
                    To apply for a scholarship, please fill out the application below.
                    These scholarships can be used for many of our programs;  please indicate the programs
                    for which you would like to be considered.
                </p>
                <button class="btn btn-primary" style="display: block; margin: 28px auto 48px;" onclick="window.location.href='https://docs.google.com/forms/d/e/1FAIpQLScL4m7uV-7OMIXYA3DJFlGFOjQtiyDH1qFVg9G3NSeX6NuM-g/viewform'">
                    Scholarship Application
                </button>
            </section>
        </main>

        <footer class="footer">
            <?php include('includes/footer.html'); ?>
        </footer>

    </div><!-- end container -->
</body>
</html>
