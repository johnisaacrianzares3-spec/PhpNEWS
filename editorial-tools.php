<?php
$editorialColumns = [
    'home' => [
        ['name' => 'Aris Thorne', 'beat' => 'AI governance and digital policy', 'hook' => 'Tracks how tools become systems, and how systems quietly reshape accountability.'],
        ['name' => 'Sarah Jenkins', 'beat' => 'Sports x future culture', 'hook' => 'Writes game stories like momentum maps, showing how one quarter or one call changes everything.'],
        ['name' => 'Julian Vane', 'beat' => 'Climate and world affairs', 'hook' => 'Focuses on deadlines, treaties, and whether public promises survive the messy part of reality.'],
    ],
    'sports' => [
        ['name' => 'Marcus Thompson', 'beat' => 'American football and title games', 'hook' => 'Breaks down control, pressure, and the emotional turning point before the scoreboard says it out loud.'],
        ['name' => 'Sarah Jenkins', 'beat' => 'Basketball rhythm and finals pressure', 'hook' => 'Reads big games through patience, poise, and the possessions that never make the loudest highlight reel.'],
        ['name' => 'James Pratt', 'beat' => 'European football and tactical identity', 'hook' => 'Looks at why clubs finally click, not just when they win.'],
    ],
    'technology' => [
        ['name' => 'Aris Thorne', 'beat' => 'Autonomous systems and trust', 'hook' => 'Follows the moment when AI stops being a tool on screen and starts acting inside real workflows.'],
        ['name' => 'Elena Costas', 'beat' => 'Science, hardware, and quantum research', 'hook' => 'Turns difficult technical stories into readable explanations without losing the important signal.'],
        ['name' => 'Julian Vane', 'beat' => 'Product design and human behavior', 'hook' => 'Studies how memory, interface changes, and platform decisions alter what people expect from tech.'],
    ],
];
$editorialPage = $pageId ?? 'home';
$columnCards = $editorialColumns[$editorialPage] ?? $editorialColumns['home'];
?>
<section class="editorial-rail" aria-label="UrbanPulse editorial tools">
    <article class="editorial-meter-card">
        <div class="editorial-card-head">
            <span class="editorial-kicker">Ripple Meter</span>
            <button class="editorial-link-btn" type="button" data-open-paywall>How it works</button>
        </div>
        <h2 class="editorial-title">A metered reading pass that feels like a newsroom feature, not a wall.</h2>
        <p class="editorial-copy">Premium analysis opens with a three-story free meter. UrbanPulse tracks the count inside this browser, then offers a soft campus-style pass or a subscribe route instead of a dead end.</p>
        <div class="editorial-meter-track" aria-hidden="true">
            <span class="editorial-meter-fill" id="rippleMeterProgress"></span>
        </div>
        <div class="editorial-meter-meta">
            <strong><span id="rippleMeterRemaining">3</span> premium reads left</strong>
            <span id="rippleMeterStatus">Fresh meter ready</span>
        </div>
    </article>

    <article class="editorial-author-card">
        <div class="editorial-card-head">
            <span class="editorial-kicker">Author columns</span>
            <span class="editorial-pill">Filter-ready</span>
        </div>
        <h2 class="editorial-title">Follow writers by beat, then jump straight into their stories.</h2>
        <div class="author-column-list">
            <?php foreach ($columnCards as $card): ?>
                <button class="author-column-item" type="button" data-author-column data-author-name="<?php echo htmlspecialchars($card['name'], ENT_QUOTES, 'UTF-8'); ?>">
                    <span class="author-column-topline"><?php echo htmlspecialchars($card['beat'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <strong class="author-column-name"><?php echo htmlspecialchars($card['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                    <span class="author-column-hook"><?php echo htmlspecialchars($card['hook'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="author-column-cta">Show this writer’s stories</span>
                </button>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<div class="ripple-paywall-backdrop" id="ripplePaywallBackdrop" hidden></div>
<section class="ripple-paywall-modal" id="ripplePaywallModal" aria-hidden="true" hidden>
    <div class="ripple-paywall-shell">
        <button class="ripple-close-btn" type="button" data-close-paywall aria-label="Close paywall">✕</button>
        <span class="editorial-kicker">UrbanPulse Premium Analysis</span>
        <h2 class="editorial-title">You hit the Ripple Meter for premium story depth.</h2>
        <p class="editorial-copy">The headline and summary stay open, but the long-form analysis is metered after three premium reads. That keeps the experience realistic for a newsroom product while still feeling smooth for your project demo.</p>
        <div class="ripple-paywall-actions">
            <a class="ripple-primary-btn" href="subscription.php">Go to subscription page</a>
            <button class="ripple-secondary-btn" type="button" id="rippleCampusPass">Use 24-hour campus pass</button>
        </div>
        <p class="ripple-footnote">The campus pass stores only in this browser and unlocks premium analysis for one day.</p>
    </div>
</section>
