<?php
$lang = $_GET['lang'] ?? 'en';

// load FAQ data
require_once __DIR__ . '/data/faq.php';

// safety fallback
if (!isset($faqs[$lang])) {
    $lang = 'en';
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Pension FAQs</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>


<script>
function changeLang() {
    const lang = document.getElementById('langSelect').value;
    window.location = "?lang=" + lang;
}
</script>

<!-- LANGUAGE BAR -->
<div class="lang-ribbon">
    <div class="lang-content">
        <label for="langSelect">Language :</label>
        <select id="langSelect" onchange="changeLang()">
            <option value="en" <?= $lang=='en'?'selected':'' ?>>English</option>
            <option value="bn" <?= $lang=='bn'?'selected':'' ?>>বাংলা</option>
        </select>
    </div>
</div>

<div class="container">

    <!-- HEADER -->
    <div class="header">
    <img src="assets/images/emblem.png" alt="Left Logo" class="logo-left">

    <div class="header-text">
        <h1>Office of the Principal Accountant General (A&E)</h1>
        <div class="sub-title">Indian Audit & Accounts Department</div>
    </div>

    <img src="assets/images/logo.png" alt="Right Logo" class="logo-right">
</div>



    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        Home › FAQs › Pension
    </div>

    
    <div class="faq-heading-bar">
    <h2>
        <?= $lang == 'bn'
            ? 'পেনশন সংক্রান্ত সচরাচর জিজ্ঞাসিত প্রশ্নাবলী'
            : 'Pension – Frequently Asked Questions'
        ?>
    </h2>

    <?php if ($lang == 'en'): ?>
        <a href="?lang=bn" class="lang-switch-btn">বাংলায় পড়ুন</a>
    <?php else: ?>
        <a href="?lang=en" class="lang-switch-btn">Switch to English</a>
    <?php endif; ?>
</div>



    <!-- FAQ CONTENT -->
<?php foreach ($faqs[$lang] as $section): ?>

    <!-- SECTION HEADER -->
    <div class="faq-section">
        <div class="faq-section-title">
            <?= htmlspecialchars($section['section']) ?>
        </div>

        <!-- SECTION CONTENT (HIDDEN INITIALLY) -->
        <div class="faq-section-content">

            <?php foreach ($section['items'] as $f): ?>
                <div class="faq-q"><?= htmlspecialchars($f['q']) ?></div>
                <div class="faq-a"><?= nl2br(htmlspecialchars($f['a'])) ?></div>
            <?php endforeach; ?>

        </div>
    </div>

<?php endforeach; ?>




</div>

<!-- FOOTER -->
<div class="footer">
    <p class="footer-line-1">
        © Copyright 2025 - Content Owned by Principal Accountant General (A&E), West Bengal, Kolkata.
    </p>
    <p class="footer-line-2">
        All Rights Reserved.
    </p>
</div>

<script>
// SECTION toggle
document.querySelectorAll('.faq-section-title').forEach(sectionTitle => {
    sectionTitle.addEventListener('click', () => {
        const content = sectionTitle.nextElementSibling;
        content.style.display =
            content.style.display === 'block' ? 'none' : 'block';
            sectionTitle.classList.toggle('active');
    }    );
});

// QUESTION toggle
document.querySelectorAll('.faq-q').forEach(q => {
    q.addEventListener('click', () => {
        const a = q.nextElementSibling;
        a.style.display =
            a.style.display === 'block' ? 'none' : 'block';
    });
});
</script>


</body>
</html>
