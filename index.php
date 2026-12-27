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

$profileGroups = [
    'lesbian' => [
        'Amara', 'Bella', 'Chloe', 'Dani', 'Eva', 'Fiona', 'Grace', 'Hannah', 'Imani', 'Jade',
        'Kendra', 'Lily', 'Maya', 'Nadia', 'Olivia', 'Priya', 'Renee', 'Sarah', 'Tara', 'Uma', 'Zara'
    ],
    'gay' => [
        'Mateo', 'Andre', 'Leo', 'Dylan', 'Ethan', 'Felix', 'Gabriel', 'Hugo', 'Isaac', 'Jordan',
        'Kai', 'Liam', 'Marco', 'Nico', 'Omar', 'Pablo', 'Quinn', 'Ryan', 'Sam', 'Theo', 'Victor'
    ],
    'other' => [
        'Alex', 'Ari', 'Blair', 'Casey', 'Devon', 'Emery', 'Finley', 'Harper', 'Indigo', 'Jules',
        'Kelsey', 'Logan', 'Morgan', 'Noah', 'Parker', 'Reese', 'Robin', 'Skyler', 'Taylor', 'Val', 'Winter'
    ]
];

$profileLocations = [
    ['Lagos', 'Nigeria'], ['Cape Town', 'South Africa'], ['London', 'United Kingdom'],
    ['Barcelona', 'Spain'], ['Rio de Janeiro', 'Brazil'], ['New York', 'United States'],
    ['Paris', 'France'], ['Toronto', 'Canada'], ['Sydney', 'Australia'], ['Tokyo', 'Japan'],
    ['Berlin', 'Germany'], ['Nairobi', 'Kenya'], ['Accra', 'Ghana'], ['Dubai', 'United Arab Emirates'],
    ['Rome', 'Italy'], ['Amsterdam', 'Netherlands'], ['Mumbai', 'India'], ['Seoul', 'South Korea'],
    ['Lisbon', 'Portugal'], ['Mexico City', 'Mexico'], ['Johannesburg', 'South Africa']
];

$profileImages = [
    'lesbian' => [
        'photo-1524504388940-b1c1722653e1', 'photo-1488426862026-3ee34a7d66df',
        'photo-1531746020798-e6953c6e8e04', 'photo-1494790108377-be9c29b29330',
        'photo-1544005313-94ddf0286df2', 'photo-1529626455594-4ff0802cfb7e',
        'photo-1524250502761-1ac6f2e30d43', 'photo-1534528741775-53994a69daeb'
    ],
    'gay' => [
        'photo-1500648767791-00dcc994a43e', 'photo-1506794778202-cad84cf45f1d',
        'photo-1507003211169-0a1dd7228f2d', 'photo-1539571696357-5a69c17a67c6',
        'photo-1504257432389-52343af06ae3', 'photo-1527980965255-d3b416303d12',
        'photo-1507591064344-4c6ce51588c0', 'photo-1506277886164-e25aa3f4ef7f'
    ],
    'other' => [
        'photo-1534528741775-53994a69daeb', 'photo-1500648767791-00dcc994a43e',
        'photo-1494790108377-be9c29b29330', 'photo-1506794778202-cad84cf45f1d',
        'photo-1529626455594-4ff0802cfb7e', 'photo-1507003211169-0a1dd7228f2d',
        'photo-1544005313-94ddf0286df2', 'photo-1539571696357-5a69c17a67c6'
    ]
];

$profileTags = ['Dinner Date', 'Weekend Vibe', 'Private Chat', 'City Escape', 'Late Night', 'Coffee & Conversation'];
$profiles = [];

foreach ($profileGroups as $orientation => $names) {
    foreach ($names as $index => $name) {
        [$city, $country] = $profileLocations[$index];
        $imageId = $profileImages[$orientation][$index % count($profileImages[$orientation])];
        $profiles[] = [
            'name' => $name,
            'tag' => $profileTags[$index % count($profileTags)],
            'orientation' => $orientation,
            'country' => $country,
            'city' => $city,
            'image' => 'https://images.unsplash.com/' . $imageId . '?auto=format&fit=crop&w=900&q=80',
            'description' => 'Warm, open-minded, and ready to meet someone for a genuine connection.',
            'message' => 'Hi ' . $name . ', I saw your profile on Desire Connect and I would like to connect.'
        ];
    }
}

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
    <meta name="description" content="Desire Connect is an adults-only dating website for genuine, consensual connections.">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php if (!$ageVerified): ?>
    <main class="age-gate">
        <section class="age-card" aria-labelledby="age-title">
            <p class="eyebrow">Adults Only</p>
            <h1 id="age-title">Welcome to <span style="color:#ff4d88;">Desire Connect</span></h1>
            <p>This website contains adult-oriented dating content intended only for people who are 18 years of age or older. By entering, you confirm that you are at least 18 and agree to use the platform respectfully.</p>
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
                    <h1>Meet Someone <span>You Could Love</span></h1>
                    <p>Desire Connect is a private adults-only dating platform for genuine, consensual connections. Browse profiles, choose a vibe, and start a respectful conversation.</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="#services">Browse Profiles</a>
                        <a class="btn btn-secondary" href="<?php echo e($whatsappLink); ?>" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a>
                    </div>
                    <p class="hero-note">18+ only. Discreet, direct, and designed for adults.</p>
                </div>
                <div class="hero-image-wrap">
                    <img
                        class="hero-image"
                        src="assets/interface.png"
                        alt="Woman relaxing in a stylish black outfit"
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
                    <h2>Choose Your Connection</h2>
                    <p>Filter by orientation, then choose a profile. Country and city details appear directly on each image.</p>
                    <div class="orientation-filter" role="group" aria-label="Filter profiles by orientation">
                        <button type="button" class="filter-button is-active" data-filter="all" aria-pressed="true">All Profiles</button>
                        <button type="button" class="filter-button" data-filter="lesbian" aria-pressed="false">Lesbian</button>
                        <button type="button" class="filter-button" data-filter="gay" aria-pressed="false">Gay</button>
                        <button type="button" class="filter-button" data-filter="other" aria-pressed="false">Other</button>
                    </div>
                </div>
                <div class="services-grid">
                    <?php foreach ($profiles as $profile): ?>
                        <?php $profileLink = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode($profile['message']); ?>
                        <article class="service-card" data-orientation="<?php echo e($profile['orientation']); ?>">
                            <div class="profile-image-wrap">
                                <img src="<?php echo e($profile['image']); ?>" alt="<?php echo e($profile['name']); ?> profile photo">
                                <div class="profile-details">
                                    <span><?php echo e($profile['orientation']); ?></span>
                                    <strong><?php echo e($profile['city']); ?>, <?php echo e($profile['country']); ?></strong>
                                </div>
                            </div>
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
<script>
    const filterButtons = document.querySelectorAll('.filter-button');
    const profileCards = document.querySelectorAll('.service-card');

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const selectedFilter = button.dataset.filter;

            filterButtons.forEach((item) => {
                const isSelected = item === button;
                item.classList.toggle('is-active', isSelected);
                item.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            });

            profileCards.forEach((card) => {
                card.hidden = selectedFilter !== 'all' && card.dataset.orientation !== selectedFilter;
            });
        });
    });
</script>
</body>
</html>