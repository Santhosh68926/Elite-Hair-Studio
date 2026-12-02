<?php
// Front-end only PHP page. No database or backend processing is required.

$systems = [

    [
        "name" => "MONO BASE",
        "price" => "LKR 40,000",
        "image" => "mono-base.jpg",
        "duration" => "Lasts 1.5 – 2 Years"
    ],

    [
        "name" => "FRONT LACE",
        "price" => "LKR 70,000",
        "image" => "front-lace.jpg",
        "duration" => "Lasts 1 Year"
    ],

    [
        "name" => "FULL LACE",
        "price" => "LKR 100,000",
        "image" => "full-lace.jpg",
        "duration" => "Lasts 1 Year"
    ],

    // ADDITIONAL SYSTEMS

    [
        "name" => "SKIN BASE",
        "price" => "LKR 40 000",
        "image" => "skin-base.jpg",
        "duration" => "Enquire for Details"
    ],

    [
        "name" => "FRENCH LACE",
        "price" => "LKR 50 000",
        "image" => "french-lace.jpg",
        "duration" => "Enquire for Details"
    ],

    [
        "name" => "HYBRID BASE",
        "price" => "LKR 80 000",
        "image" => "hybrid-base.jpg",
        "duration" => "Enquire for Details"
    ]

];

$services = [
    ["name" => "HairReplacement", "image" => "service-replacement.jpg", "icon" => "fa-user"],
    ["name" => "HairCuts", "image" => "service-cut.jpg", "icon" => "fa-scissors"],
    ["name" => "HairSetting", "image" => "service-setting.jpg", "icon" => "fa-water"],
    ["name" => "Grooming", "image" => "service-grooming.jpg", "icon" => "fa-beard"],
    ["name" => "PersonalConsultation", "image" => "service-consultation.jpg", "icon" => "fa-comments"],
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO -->
    <title>Elite Hair Studio | Premium Hair Replacement in Rajagiriya</title>

    <meta name="description" content="Discover premium men's hair replacement systems and professional grooming services at Elite Hair Studio, Rajagiriya, Sri Lanka. Book your personal consultation today.">

    <!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:title" content="Elite Hair Studio | Premium Hair Replacement in Rajagiriya">
<meta property="og:description" content="Discover premium men's hair replacement systems and professional grooming services at Elite Hair Studio, Rajagiriya, Sri Lanka.">
<meta property="og:image" content="https://elitehairstudio.rf.gd/assets/images/logo-crop-1.png">
<meta property="og:url" content="https://elitehairstudio.rf.gd/">
<meta property="og:site_name" content="Elite Hair Studio">

    <meta name="robots" content="index, follow">

    <meta name="author" content="Elite Hair Studio">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/favicon.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <meta name="google-site-verification" content="BERvTjoTLT3qfFF9J7_ajHECvbJrXgzRxxYXysnIqdk" />

</head>

<body>

    <!-- HEADER -->
    <header class="SiteHeader">

    <a class="Brand" href="#home" aria-label="Elite Hair Studio home">
    <img src="assets/images/logo-crop.jpg" alt="Elite Hair Studio logo">
</a>

    <button
        class="MenuToggle"
        aria-label="Toggle navigation"
        aria-expanded="false"
        aria-controls="MainNav"
    >
        <i class="fa-solid fa-bars"></i>
    </button>

    <nav class="MainNav" id="MainNav">

        <a class="Active" href="#home">Home</a>

        <a href="#about">About</a>

        <!-- HAIR REPLACEMENT DROPDOWN -->

        <div class="NavDropdownWrap">

            <button class="NavDropdownToggle" type="button" aria-expanded="false">
                Hair Replacement
                <i class="fa-solid fa-chevron-down"></i>
            </button>

            <div class="NavDropdown">

                <a href="#system-mono-base">Mono Base</a>
                <a href="#system-front-lace">Front Lace</a>
                <a href="#system-full-lace">Full Lace</a>

            </div>

        </div>

        <!-- SERVICES DROPDOWN -->

        <div class="NavDropdownWrap">

            <button class="NavDropdownToggle" type="button" aria-expanded="false">
                Services
                <i class="fa-solid fa-chevron-down"></i>
            </button>

            <div class="NavDropdown">

                <a href="#service-hair-replacement">Hair Replacement</a>
                <a href="#service-hair-cuts">Hair Cuts</a>
                <a href="#service-hair-setting">Hair Setting</a>
                <a href="#service-grooming">Grooming</a>
                <a href="#service-personal-consultation">Personal Consultation</a>

            </div>

        </div>

        <a href="#contact">Contact</a>

    </nav>

    <a class="HeaderCta" href="#contact">
        <i class="fa-regular fa-calendar-days"></i>
        Book a Consultation
    </a>

</header> 

    <main>

        <!-- HERO SECTION -->

<section class="Hero" id="home">

    <div class="HeroPhoto"></div>
    <div class="HeroShade"></div>

    <div class="HeroContent">

        <p class="Eyebrow">
            PREMIUM MEN'S HAIR RESTORATION
            <span>•</span> RAJAGIRIYA
        </p>

        <h1>
            Get Your<br>
            <em>Confidence Back.</em>
        </h1>

        <p class="HeroCopy">
            Natural-looking hair replacement systems,<br class="DesktopBreak">
            expertly fitted and styled around you.
        </p>

        <div class="HeroActions">

            <a class="Button ButtonGold" href="#contact">
                <i class="fa-regular fa-calendar-days"></i>
                BOOK A PRIVATE CONSULTATION
                <i class="fa-solid fa-arrow-right"></i>
            </a>

            <a class="Button ButtonOutline" href="#systems">
                EXPLORE HAIR SYSTEMS
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

        <div class="HeroBenefits">

            <div>
                <i class="fa-regular fa-leaf"></i>
                <span>Natural-looking<br>Results</span>
            </div>

            <div>
                <i class="fa-solid fa-scissors"></i>
                <span>Professional<br>Fitting</span>
            </div>

            <div>
                <i class="fa-solid fa-shield-halved"></i>
                <span>Private<br>Consultation</span>
            </div>

        </div>

    </div>

    <div class="BeforeAfter">
        <img src="assets/images/before-after.jpg" alt="Before and after hair restoration">
    </div>

</section>

<!-- SYSTEMS SECTION -->

<section class="Systems Section" id="systems">

    <!-- SECTION HEADING -->

    <div class="SectionHeading">

        <p class="SectionKicker">
            <span></span> OUR SPECIALITY <span></span>
        </p>

        <h2>Hair Replacement Systems</h2>

        <p>
            Discover premium hair replacement systems designed to give you
            a natural appearance and renewed confidence. Our carefully selected
            hair systems offer quality, comfort and personalized fitting to suit
            your individual style and preferences.
        </p>

    </div>


    <!-- SYSTEM FEATURES -->

    <div class="SystemFeatures">

        <div class="FeatureItem">

            <i class="fa-solid fa-leaf"></i>

            <h3>Natural Appearance</h3>

            <p>
                Designed for a natural-looking finish.
            </p>

        </div>


        <div class="FeatureItem">

            <i class="fa-solid fa-shield-halved"></i>

            <h3>Quality Materials</h3>

            <p>
                Made with quality materials for lasting use.
            </p>

        </div>


        <div class="FeatureItem">

            <i class="fa-solid fa-user"></i>

            <h3>Personalized Fit</h3>

            <p>
                Selected to suit individual needs and preferences.
            </p>

        </div>


        <div class="FeatureItem">
            <i class="fa-solid fa-scissors"></i>
            <h3>Professional Styling</h3>

            <p>
                Professionally fitted and styled for your look.
            </p>

        </div>

    </div>


    <!-- SYSTEM CARDS -->
         <h2 class="SystemCardTitle">Explore Hair Systems</h2>
    <div class="SystemGrid">

    <?php foreach ($systems as $index => $system): ?>

        <article
            class="SystemCard <?= $index >= 3 ? 'ExtraSystemCard' : '' ?>"
            id="system-<?= htmlspecialchars(strtolower(str_replace(' ', '-', $system['name']))) ?>"
            <?= $index >= 3 ? 'hidden' : '' ?>
        >

            <img
                class="SystemImage"
                src="assets/images/<?= htmlspecialchars($system['image']) ?>"
                alt="<?= htmlspecialchars($system['name']) ?> hair system"
            >

            <div class="SystemInfo">

                <h3>
                    <?= htmlspecialchars($system['name']) ?>
                </h3>

                <strong class="Price">
                    <?= htmlspecialchars($system['price']) ?>
                </strong>

                <ul>
                    <?php if ($index < 3): ?>

                        <li>100% Natural Hair</li>
                        <li>Lifetime Warranty</li>
                        <li><?= htmlspecialchars($system['duration']) ?></li>
                        <li>Tape / Clipping</li>
                        <li>Made in Bangladesh</li>

                    <?php else: ?>

                        <li>Natural-looking Finish</li>
                        <li>Comfort-focused Design</li>
                        <li><?= htmlspecialchars($system['duration']) ?></li>
                        <li>Personalized Fit</li>
                        <li>Contact for Details</li>

                    <?php endif; ?>
                </ul>

            </div>

            <button class="CardLink ViewDetailsBtn" type="button">
    View Details
    <i class="fa-solid fa-arrow-right"></i>
</button>

        </article>

    <?php endforeach; ?>

</div>

    <!-- VIEW ALL SYSTEMS -->

    <button class="AllSystems" id="toggleSystems" type="button">

    <span>View All Hair Replacement Systems</span>

    <i class="fa-solid fa-arrow-down"></i>

</button>

<!-- SYSTEM DETAILS MODAL -->

<div class="SystemModal" id="systemModal" aria-hidden="true">

    <div class="ModalOverlay"></div>

    <div class="ModalContent">

        <button class="ModalClose" type="button" aria-label="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <img class="ModalImage" src="" alt="">

        <div class="ModalInfo">

            <h2 class="ModalTitle"></h2>

            <strong class="ModalPrice"></strong>

            <ul class="ModalFeatures"></ul>

            <a href="#contact" class="ModalBookBtn">
                Book Consultation
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    </div>

</div>

</section>

<!-- SERVICES SECTION -->

<section class="Services Section" id="services">

    <div class="SectionHeading">

        <p class="SectionKicker">
            <span></span> OUR SERVICES <span></span>
        </p>

        <h2>More Than Hair Replacement</h2>

        <p>
            Complete grooming and styling services to help you look, feel and live better.
        </p>

    </div>

    <?php
    $serviceIds = [
        "HairReplacement" => "service-hair-replacement",
        "HairCuts" => "service-hair-cuts",
        "HairSetting" => "service-hair-setting",
        "Grooming" => "service-grooming",
        "PersonalConsultation" => "service-personal-consultation"
    ];
    ?>

    <div class="ServiceGrid">

        <?php foreach ($services as $service): ?>

            <a
                class="ServiceCard"
                id="<?= htmlspecialchars($serviceIds[$service['name']] ?? '') ?>"
                href="#contact"
            >

                <img
                    src="assets/images/<?= htmlspecialchars($service['image']) ?>"
                    alt="<?= htmlspecialchars($service['name']) ?> service at Elite Hair Studio"
                >

                <div class="ServiceTitle">

                    <i class="fa-solid <?= htmlspecialchars($service['icon']) ?>"></i>

                    <strong><?= htmlspecialchars($service['name']) ?></strong>

                </div>

            </a>

        <?php endforeach; ?>

    </div>

</section>

        <!-- CONSULTATION SECTION -->
        <section class="ConsultationBanner" id="about">

            <div class="ConsultationInner">

                <h2>
                    Your <em>transformation</em> starts<br>
                    with a conversation.
                </h2>

                <a class="Button ButtonGold" href="#contact">
                    <i class="fa-regular fa-calendar-days"></i>
                    BOOK YOUR CONSULTATION
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </section>

        <!-- CONSULTATION SECTION -->

<section class="Consultation Section" id="contact">

    <div class="ConsultationHeading">

        <p class="SectionKicker">
            <span></span> LET'S TALK <span></span>
        </p>

        <h2>Book Your Hair Consultation</h2>

        <p>
            Take the first step towards your new look.
            Share your requirements and our team will get in touch with you.
        </p>

    </div>


    <div class="ConsultationContent">

        <!-- LEFT SIDE -->

        <div class="ConsultationDetails">

            <h3>Your Journey Starts Here</h3>

            <p>
                Get personalized guidance to find a hair replacement
                solution that suits your style and preferences.
            </p>

            <div class="ConsultationBenefits">

                <div class="ConsultationBenefit">
                    <i class="fa-solid fa-user-check"></i>
                    <div>
                        <h4>Personal Hair Assessment</h4>
                        <p>Discuss your hair concerns and expectations.</p>
                    </div>
                </div>

                <div class="ConsultationBenefit">
                    <i class="fa-solid fa-scissors"></i>
                    <div>
                        <h4>Hair System Recommendations</h4>
                        <p>Explore suitable hair system options.</p>
                    </div>
                </div>

                <div class="ConsultationBenefit">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <div>
                        <h4>Professional Styling Guidance</h4>
                        <p>Get guidance on styling and appearance.</p>
                    </div>
                </div>

                <div class="ConsultationBenefit">
                    <i class="fa-solid fa-comments"></i>
                    <div>
                        <h4>Personalized Consultation</h4>
                        <p>Discuss your preferences with our team.</p>
                    </div>
                </div>

            </div>

        </div>


        <!-- RIGHT SIDE - FORM -->

        <div class="ConsultationFormWrapper">

            <h3>Request an Appointment</h3>

            <p>Fill in your details and we'll get back to you.</p>

            <form class="ConsultationForm"
      id="consultationForm"
      action="https://formsubmit.co/ajax/santhoshkumar68926@gmail.com"
      method="POST">
                <div class="FormGroup">
                    <label for="consultName">Full Name</label>
                    <input
                        type="text"
                        id="consultName"
                        name="name"
                        placeholder="Enter your name"
                        required
                    >
                </div>

                <div class="FormGroup">
                    <label for="consultPhone">Phone Number</label>
                    <input
                        type="tel"
                        id="consultPhone"
                        name="phone"
                        placeholder="Enter your phone number"
                        required
                    >
                </div>

                <div class="FormGroup">
                    <label for="consultEmail">Email Address</label>
                    <input
                        type="email"
                        id="consultEmail"
                        name="email"
                        placeholder="Enter your email"
                    >
                </div>

                <div class="FormGroup">
                    <label for="consultSystem">Interested In</label>
                    <select id="consultSystem" name="system" required>
                        <option value="" disabled selected>
                            Select a hair system
                        </option>
                        <option value="Mono Base">Mono Base</option>
                        <option value="Front Lace">Front Lace</option>
                        <option value="Full Lace">Full Lace</option>
                        <option value="Other">Other / Not Sure</option>
                    </select>
                </div>

                <div class="FormGroup">
                    <label for="consultDate">Preferred Date</label>
                    <input
                        type="date"
                        id="consultDate"
                        name="date"
                    >
                </div>

                <div class="FormGroup">
                    <label for="consultMessage">Message</label>
                    <textarea
                        id="consultMessage"
                        name="message"
                        rows="4"
                        placeholder="Tell us about your requirements..."
                    ></textarea>
                </div>

                 <div class="FormMessage" id="formMessage" role="status" aria-live="polite"></div>

                <button type="submit" class="ConsultationSubmit">
                    BOOK YOUR CONSULTATION
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </form>

        </div>

    </div>

</section>

    </main>

    <!-- FOOTER -->
    <footer class="SiteFooter" id="contact">

    <div class="FooterBrand">
        <img src="assets/images/logo-crop-1.png" alt="Elite Hair Studio">
    </div>

    <div class="FooterContact">

        <p>
            <i class="fa-brands fa-whatsapp"></i>
            +94 76 699 3395
        </p>

        <p>
            <i class="fa-regular fa-envelope"></i>
            macglamstudio@gmail.com
        </p>

        <p>
            <i class="fa-solid fa-location-dot"></i>
            No. 610, 2nd Floor,<br>
            Nawala Road, Rajagiriya, Sri Lanka
        </p>

    </div>

    <div class="FooterSocial">

    <p>Follow Us</p>

    <div>
        <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
            <i class="fa-brands fa-facebook"></i>
        </a>

        <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
            <i class="fa-brands fa-instagram"></i>
        </a>

        <a href="https://www.tiktok.com/login" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
            <i class="fa-brands fa-tiktok"></i>
        </a>
    </div>

</div>

    <div class="FooterBottom">
        <p>© 2026 Elite Hair Studio. All Rights Reserved.</p>
    </div>

</footer>

    <script src="assets/js/main.js"></script>

</body>
</html>

<!-- C:\xampp\php\php.exe -S localhost:8000 -t public -->