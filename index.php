<?php
session_start();

$whatsappNumber = '2349034208559';
$whatsappDisplay = '09034208559';
$defaultMessage = rawurlencode('Hi, I saw your profile on Desire Connect and I would like to connect.');
$whatsappLink = 'https://wa.me/' . $whatsappNumber . '?text=' . $defaultMessage;

if (isset($_GET['leave'])) {
    $_SESSION['age_verified'] = false;
    $_SESSION['age_denied'] = true;
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_age'])) {
    $_SESSION['age_verified'] = true;
    $_SESSION['age_denied'] = false;
    header('Location: index.php');
    exit;
}

$ageVerified = !empty($_SESSION['age_verified']);
$ageDenied = !empty($_SESSION['age_denied']);

$profiles = [
    [
        'name' => 'Amara',
        'tag' => 'Dinner Date',
        'image' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=900&q=80',
        'description' => 'Elegant, confident, and ready for a charming evening out. Perfect for dinner, drinks, and unforgettable conversation.',
        'message' => 'Hi Amara, I saw your profile on Desire Connect and I would like to connect.'
    ],
    [
        'name' => 'Bella',
        'tag' => 'Weekend Vibe',
        'image' => 'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?auto=format&fit=crop&w=900&q=80',
        'description' => 'Fun, playful, and full of energy. Choose Bella when you want a relaxed weekend connection with great chemistry.',
        'message' => 'Hi Bella, I saw your profile on Desire Connect and I would like to connect.'
    ],
    [
        'name' => 'Chloe',
        'tag' => 'Private Chat',
        'image' => 'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=900&q=80',
        'description' => 'Sweet, stylish, and easy to talk to. Start a private WhatsApp chat and see where the vibe takes you.',
        'message' => 'Hi Chloe, I saw your profile on Desire Connect and I would like to connect.'
    ],
    [
        'name' => 'Dani',
        'tag' => 'City Escape',
        'image' => 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=900&q=80',
        'description' => 'Bold and glamorous with a magnetic presence. Ideal for anyone looking for a confident companion and a night to remember.',
        'message' => 'Hi Dani, I saw your profile on Desire Connect and I would like to connect.'
    ],
    [
        'name' => 'Eva',
        'tag' => 'Late Night',
        'image' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=900&q=80',
        'description' => 'Warm, alluring, and naturally captivating. Reach out for a late-night chat and a smooth, flirty connection.',
        'message' => 'Hi Eva, I saw your profile on Desire Connect and I would like to connect.'
    ],
    [
        'name' => 'Fiona',
        'tag' => 'VIP Companion',
        'image' => 'https://images.unsplash.com/photo-1464863979621-258859e62245?auto=format&fit=crop&w=900&q=80',
        'description' => 'Classy, stunning, and unforgettable. Fiona is the perfect pick for a premium companion experience.',
        'message' => 'Hi Fiona, I saw your profile on Desire Connect and I would like to connect.'
    ]
];

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desire Connect | Adults Only</title>
    <meta name="description" content="Desire Connect is an adults-only hookup and companionship website. Browse profiles and connect on WhatsApp.">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php if (!$ageVerified): ?>
    <main class="age-gate">
        <section class="age-card" aria-labelledby="age-title">
            <p class="eyebrow">Adults Only</p>
            <h1 id="age-title">Welcome to <span style="color:#ff4d88;">Desire Connect</span></h1>
            <p>This website contains adult-oriented dating content intended only for people who are 18 years of age or older. By entering, you confirm that you are at least 18 and agree to view adult companionship content responsibly.</p>
            <form method="post" action="index.php" class="age-actions">
                <button type="submit" name="confirm_age" value="1" class="btn btn-primary">I Am 18 or Older - Enter</button>
                <a href="index.php?leave=1" class="btn btn-secondary">I Am Under 18 - Leave</a>
            </form>
            <?php if ($ageDenied): ?>
                <p class="age-warning">You must be 18 or older to enter this website.</p>
            <?php endif; ?>
        </section>
    </main>
<?php else: ?>
    <header class="site-header">
        <div class="container nav">
            <a class="brand" href="#home">Desire<span>Connect</span></a>
            <nav class="nav-links" aria-label="Primary">
                <a href="#home">Home</a>
                <a href="#services">Services</a>
                <a href="<?php echo e($whatsappLink); ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
            </nav>
        </div>
    </header>

    <main id="home">
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <p class="eyebrow">Private Adult Connections</p>
                    <h1>Find Your <span>Perfect Match</span> Tonight</h1>
                    <p>Desire Connect is a private adults-only hookup and companionship platform. Browse stunning profiles, choose the vibe you want, and connect instantly on WhatsApp for a discreet and exciting conversation.</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="#services">Browse Profiles</a>
                        <a class="btn btn-secondary" href="<?php echo e($whatsappLink); ?>" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a>
                    </div>
                    <p class="hero-note">18+ only. Discreet, direct, and designed for adults.</p>
                </div>
                <div class="hero-image-wrap">
                    <img
                        class="hero-image"
                        src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1200&q=80"
                        alt="Beautiful woman in a glamorous outfit posing confidently"
                    >
                    <div class="hero-badge">
                        <strong>Instant WhatsApp Connection</strong>
                        <span>Tap a profile and start chatting now.</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="services">
            <div class="container">
                <div class="section-head">
                    <p class="eyebrow">Service Selection</p>
                    <h2>Choose the Girl You Like</h2>
                    <p>Select from our featured profiles below. Each card includes a direct WhatsApp link so you can connect quickly with the girl of your choice.</p>
                </div>
                <div class="services-grid">
                    <?php foreach ($profiles as $profile): ?>
                        <?php $profileLink = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode($profile['message']); ?>
                        <article class="service-card">
                            <img src="<?php echo e($profile['image']); ?>" alt="<?php echo e($profile['name']); ?> profile photo">
                            <div class="service-body">
                                <p class="service-tag"><?php echo e($profile['tag']); ?></p>
                                <h3><?php echo e($profile['name']); ?></h3>
                                <p><?php echo e($profile['description']); ?></p>
                                <a class="btn btn-primary" href="<?php echo e($profileLink); ?>" target="_blank" rel="noopener noreferrer">Connect on WhatsApp</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="trust">
            <div class="container trust-box">
                <div class="trust-item">
                    <strong>18+ Verified Access</strong>
                    <span>Visitors must confirm they are adults before viewing the site content.</span>
                </div>
                <div class="trust-item">
                    <strong>Direct WhatsApp Contact</strong>
                    <span>Connect instantly at <?php echo e($whatsappDisplay); ?> with one tap.</span>
                </div>
                <div class="trust-item">
                    <strong>Discreet Experience</strong>
                    <span>Simple, private, and easy-to-use service selection for adult connections.</span>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Desire Connect. Adults only. All users must be 18+.</p>
        </div>
    </footer>

    <a
        class="whatsapp-float"
        href="<?php echo e($whatsappLink); ?>"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chat on WhatsApp"
    >
        <svg class="whatsapp-icon" viewBox="0 0 32 32" aria-hidden="true" focusable="false">
            <path d="M19.11 17.53c-.27-.14-1.6-.79-1.84-.88-.25-.09-.43-.14-.61.14-.18.27-.7.88-.86 1.06-.16.18-.32.2-.59.07-.27-.14-1.14-.42-2.17-1.35-.8-.72-1.34-1.61-1.5-1.88-.16-.27-.02-.42.12-.56.12-.12.27-.32.41-.48.14-.16.18-.27.27-.45.09-.18.05-.34-.02-.48-.07-.14-.61-1.48-.84-2.03-.22-.53-.44-.46-.61-.47l-.52-.01c-.18 0-.48.07-.73.34-.25.27-.95.93-.95 2.27 0 1.34.98 2.64 1.11 2.82.14.18 1.93 2.95 4.68 4.14.65.28 1.16.45 1.56.58.66.21 1.26.18 1.73.11.53-.08 1.6-.66 1.83-1.29.23-.63.23-1.17.16-1.29-.07-.11-.25-.18-.52-.32zM16.03 27.7h-.01a11.6 11.6 0 0 1-5.91-1.62l-.42-.25-4.39 1.15 1.17-4.28-.27-.44a11.62 11.62 0 1 1 9.83 5.44zm9.88-21.49A13.94 13.94 0 0 0 16.02 2C8.28 2 1.98 8.3 1.98 16.04c0 2.47.65 4.89 1.88 7.02L1.86 30l7.1-1.86a14 14 0 0 0 6.72 1.71h.01c7.74 0 14.04-6.3 14.04-14.04 0-3.75-1.46-7.28-4.11-9.93z"/>
        </svg>
        <span>Chat on WhatsApp</span>
    </a>
<?php endif; ?>
</body>
</html>