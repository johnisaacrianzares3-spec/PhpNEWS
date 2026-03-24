<?php
declare(strict_types=1);
require_once __DIR__ . '/content-data.php';

$activePage = $pageId ?? 'home';
$activeAlerts = urbanpulse_filter_alerts_for_page($activePage);
$spotlightId = $pulseSpotlightMap[$activePage] ?? array_key_first($urbanPulseTranscripts);
?>
<section class="pulse-launchpad" aria-label="UrbanPulse AI Studio">
    <div class="pulse-launchpad-copy">
        <span class="pulse-launchpad-eyebrow">UrbanPulse AI Studio</span>
        <h2 class="pulse-launchpad-title">Push-style alerts and transcript lenses, built straight into your newsroom layout.</h2>
        <p class="pulse-launchpad-text">Open the live alert desk, turn on browser notifications, and read major stories through a cleaner transcript view that feels like a broadcast rundown.</p>
    </div>
    <div class="pulse-launchpad-actions">
        <button class="pulse-chip-button" type="button" data-open-pulse-alerts>
            <span class="pulse-chip-dot" aria-hidden="true"></span>
            Open Pulse Alerts
        </button>
        <button class="pulse-chip-button pulse-chip-button--ghost" type="button" data-open-transcript-spotlight>
            Open Transcript Spotlight
        </button>
    </div>
    <div class="pulse-launchpad-meta">
        <span><strong><?php echo count($activeAlerts); ?></strong> live desk items</span>
        <span>AI transcript lens ready</span>
        <span>Theme switch stays visible</span>
    </div>
    <div class="pulse-aura pulse-aura--one" aria-hidden="true"></div>
    <div class="pulse-aura pulse-aura--two" aria-hidden="true"></div>
</section>

<div class="pulse-overlay" id="pulseOverlay" hidden></div>

<aside class="pulse-drawer" id="pulseDrawer" aria-hidden="true" aria-label="UrbanPulse alerts" hidden>
    <div class="pulse-drawer-header">
        <div>
            <span class="pulse-drawer-eyebrow">UrbanPulse Alerts</span>
            <h3 class="pulse-drawer-title">Live newsroom feed</h3>
        </div>
        <button class="pulse-close-btn" type="button" data-close-pulse aria-label="Close alerts panel">✕</button>
    </div>
    <p class="pulse-drawer-text">Enable browser alerts to receive quick breaking prompts while this tab is open. New items also appear inside this live feed.</p>
    <div class="pulse-drawer-controls">
        <button class="pulse-enable-btn" id="pulseEnableNotifications" type="button">Enable browser alerts</button>
        <span class="pulse-permission-state" id="pulsePermissionState">Status: checking permission</span>
    </div>
    <div class="pulse-alert-list" id="pulseAlertList" data-page="<?php echo htmlspecialchars($activePage, ENT_QUOTES, 'UTF-8'); ?>"></div>
</aside>

<section class="pulse-transcript-modal" id="pulseTranscriptModal" aria-hidden="true" hidden data-spotlight-id="<?php echo htmlspecialchars((string) $spotlightId, ENT_QUOTES, 'UTF-8'); ?>">
    <div class="pulse-transcript-shell">
        <button class="pulse-close-btn pulse-close-transcript" type="button" data-close-transcript aria-label="Close transcript">✕</button>
        <div class="pulse-transcript-content" id="pulseTranscriptContent">
            <div class="pulse-transcript-loading">Loading transcript lens...</div>
        </div>
    </div>
</section>
