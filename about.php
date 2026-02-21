<?php include("includes/db.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - WanderLog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background: #f0f4f8; }
        .about-hero {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.6)),
                        url('https://images.unsplash.com/photo-1501854140801-50d01698950b?w=1400&q=80') center/cover;
            color: white;
            padding: 80px 20px;
            text-align: center;
            border-radius: 16px;
        }
        .team-card { border-radius: 12px; overflow: hidden; }
        .icon-box { width:60px; height:60px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:24px; }
    </style>
</head>
<body>
<?php include("includes/navbar.php"); ?>

<!-- Hero -->
<div class="container mt-4">
    <div class="about-hero shadow">
        <h1 class="display-4 fw-bold">About WanderLog</h1>
        <p class="lead mt-3">We believe every journey tells a story worth sharing.</p>
    </div>
</div>

<!-- Mission Section -->
<div class="container mt-5">
    <div class="row align-items-center g-4">
        <div class="col-md-6">
            <h2 class="fw-bold" style="color:#0d4a6e;">Our Mission</h2>
            <p class="mt-3" style="font-size:16px; line-height:1.8;">
                Welcome to <strong>WanderLog</strong> — your trusted companion for all things travel and adventure. 
                We are a passionate team of explorers, backpackers, and adventure seekers who have collectively 
                visited over 80 countries across 7 continents.
            </p>
            <p style="font-size:16px; line-height:1.8;">
                Our mission is simple: inspire you to step outside your comfort zone, discover new cultures, 
                taste new cuisines, and create memories that last a lifetime. Whether you're planning a weekend 
                hike or a year-long sabbatical around the globe, WanderLog has the guides, tips, and stories to 
                fuel your wanderlust.
            </p>
        </div>
        <div class="col-md-6">
            <div class="row g-3">
                <div class="col-6">
                    <div class="card border-0 shadow-sm p-3 text-center">
                        <div class="icon-box bg-warning mx-auto mb-2">🌍</div>
                        <h4 class="fw-bold text-warning">80+</h4>
                        <p class="text-muted small">Countries Explored</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm p-3 text-center">
                        <div class="icon-box bg-info mx-auto mb-2" style="background:#e8f4fd!important;">✍️</div>
                        <h4 class="fw-bold" style="color:#0d4a6e;">500+</h4>
                        <p class="text-muted small">Travel Guides</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm p-3 text-center">
                        <div class="icon-box mx-auto mb-2" style="background:#e8f8f0;">🏔️</div>
                        <h4 class="fw-bold text-success">200+</h4>
                        <p class="text-muted small">Adventures Covered</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm p-3 text-center">
                        <div class="icon-box mx-auto mb-2" style="background:#fff3e0;">❤️</div>
                        <h4 class="fw-bold text-danger">50K+</h4>
                        <p class="text-muted small">Happy Readers</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- What We Cover -->
<div class="container mt-5">
    <h3 class="fw-bold text-center mb-4" style="color:#0d4a6e;">What We Cover</h3>
    <div class="row g-3 text-center">
        <?php
        $topics = [
            ['🏔️','Mountain Trekking','From beginner trails to extreme summit attempts.'],
            ['🏖️','Beach & Islands','Tropical escapes, snorkeling, and island-hopping.'],
            ['🏕️','Camping & Hiking','Wilderness survival, camping tips, and trail guides.'],
            ['🗺️','City Exploration','Urban adventures, culture, food, and hidden gems.'],
            ['🌊','Water Adventures','Scuba diving, kayaking, surfing, and river rafting.'],
            ['✈️','Budget Travel','How to see the world without breaking the bank.'],
        ];
        foreach ($topics as $t) { ?>
            <div class="col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <div class="fs-2 mb-2"><?php echo $t[0]; ?></div>
                    <h6 class="fw-bold"><?php echo $t[1]; ?></h6>
                    <p class="text-muted small"><?php echo $t[2]; ?></p>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<div class="container mt-5 mb-5 text-center">
    <a href="index.php" class="btn btn-warning fw-bold px-5 py-2">Explore Adventures 🌍</a>
</div>

<?php include("includes/footer.php"); ?>
</body>
</html>
