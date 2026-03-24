<?php
declare(strict_types=1);

$urbanPulseAlerts = [
    [
        'id' => 'alert_agentic_shift',
        'pages' => ['home', 'technology'],
        'category' => 'AI Desk',
        'label' => 'New transcript lens',
        'headline' => 'Agentic AI coverage now tracks trust, safety, and workflow ownership in one transcript lens.',
        'summary' => 'The technology desk stitched the story into a readable timeline with anchor notes, field context, and quick signals.',
        'time' => '2026-03-25T08:20:00+08:00',
        'transcript_id' => 'tech-agentic',
        'action_text' => 'Open transcript',
    ],
    [
        'id' => 'alert_gpt6_memory',
        'pages' => ['home', 'technology'],
        'category' => 'Technology',
        'label' => 'Memory watch',
        'headline' => 'GPT-6 beta memory report added to the UrbanPulse transcript lens.',
        'summary' => 'Readers can now open a condensed spoken-style transcript focused on emotional reasoning and privacy risks.',
        'time' => '2026-03-25T08:05:00+08:00',
        'transcript_id' => 'tech-gpt6',
        'action_text' => 'View notes',
    ],
    [
        'id' => 'alert_eagles_film_room',
        'pages' => ['home', 'sports'],
        'category' => 'Sports Desk',
        'label' => 'Film room',
        'headline' => 'The Eagles Super Bowl story now has a play-by-play transcript mode.',
        'summary' => 'Open the transcript lens to see the scoring swing, pressure points, and the MVP angle in sequence.',
        'time' => '2026-03-25T07:42:00+08:00',
        'transcript_id' => 'sports-eagles',
        'action_text' => 'Open recap',
    ],
    [
        'id' => 'alert_thunder_title',
        'pages' => ['home', 'sports'],
        'category' => 'Sports',
        'label' => 'Championship wire',
        'headline' => 'OKC title coverage receives a quick transcript built for mobile reading.',
        'summary' => 'The updated transcript focuses on defensive stops, pressure possessions, and the MVP swing.',
        'time' => '2026-03-25T07:15:00+08:00',
        'transcript_id' => 'sports-thunder',
        'action_text' => 'Read transcript',
    ],
    [
        'id' => 'alert_blue_horizon',
        'pages' => ['home'],
        'category' => 'World News',
        'label' => 'Policy tracker',
        'headline' => 'Blue Horizon ocean pact gets a transcript lens for classroom-friendly reading.',
        'summary' => 'It breaks down the accord into promises, deadlines, and why the 2040 target matters.',
        'time' => '2026-03-25T06:58:00+08:00',
        'transcript_id' => 'home-blue-horizon',
        'action_text' => 'Explore lens',
    ],
    [
        'id' => 'alert_starship_route',
        'pages' => ['technology'],
        'category' => 'Space',
        'label' => 'Mission brief',
        'headline' => 'Starship orbital fuel transfer coverage is now available in transcript mode.',
        'summary' => 'The lens highlights why this one test changes Moon cargo planning and future Mars logistics.',
        'time' => '2026-03-25T06:40:00+08:00',
        'transcript_id' => 'tech-starship',
        'action_text' => 'Open mission brief',
    ],
    [
        'id' => 'alert_psg_treble',
        'pages' => ['sports'],
        'category' => 'Football',
        'label' => 'Tactics lens',
        'headline' => 'PSG treble coverage now includes a broadcast-style transcript.',
        'summary' => 'Read the final through pressure, spacing, and the Doué breakout moment.',
        'time' => '2026-03-25T06:18:00+08:00',
        'transcript_id' => 'sports-psg',
        'action_text' => 'Open analysis',
    ],
    [
        'id' => 'alert_quantum_signal',
        'pages' => ['technology'],
        'category' => 'Research',
        'label' => 'Lab notes',
        'headline' => 'Quantum materials story now has a simplified transcript lens for student readers.',
        'summary' => 'The transcript turns dense material into short spoken beats without losing the main scientific point.',
        'time' => '2026-03-25T05:55:00+08:00',
        'transcript_id' => 'tech-quantum',
        'action_text' => 'Read lab notes',
    ],
];

$urbanPulseTranscripts = [
    'tech-agentic' => [
        'id' => 'tech-agentic',
        'page' => 'technology',
        'eyebrow' => 'AI and Robotics',
        'headline' => 'Transcript Lens: The Transition to Agentic AI and Autonomous Systems',
        'deck' => 'A spoken-style newsroom transcript that turns the article into a clean sequence of anchor notes, field context, and signal checks.',
        'author' => 'Aris Thorne',
        'published' => 'February 23, 2026 · 9:00 AM PST',
        'duration' => '3 min read',
        'summary' => 'UrbanPulse frames the shift to agentic AI as more than a feature upgrade. The core story is about what happens when software starts making chained decisions that affect logistics, operations, and accountability.',
        'quote' => 'The question is no longer whether AI can act. The question is how humans stay meaningfully responsible when it does.',
        'signals' => ['Trust architecture', 'Human-on-the-loop', 'Workflow delegation'],
        'transcript' => [
            ['speaker' => 'ANCHOR', 'time' => '00:00', 'text' => 'Across companies, AI is moving from assistant mode into operator mode. These systems are starting to schedule tasks, route decisions, and complete multi-step work with less direct human prompting.'],
            ['speaker' => 'DESK NOTE', 'time' => '00:28', 'text' => 'That shift sounds efficient, but it changes the risk. One fast mistake can now be repeated at scale because the machine is acting across an entire workflow instead of a single step.'],
            ['speaker' => 'FIELD REPORT', 'time' => '00:57', 'text' => 'Executives say the value is speed and consistency. Critics say the hidden issue is traceability. If an agent makes ten connected choices, teams need to know where the judgment really came from.'],
            ['speaker' => 'ANCHOR', 'time' => '01:34', 'text' => 'UrbanPulse reads this moment as a trust problem, not only a productivity story. Safety rules, escalation paths, and logging systems are becoming as important as the model itself.'],
        ],
    ],
    'tech-gpt6' => [
        'id' => 'tech-gpt6',
        'page' => 'technology',
        'eyebrow' => 'AI and Robotics',
        'headline' => 'Transcript Lens: GPT-6 Early Beta Users Report Near-Human Emotional Reasoning',
        'deck' => 'A quick transcript focused on continuity, memory, emotional tone, and the privacy debate around persistent AI behavior.',
        'author' => 'Julian Vane',
        'published' => 'February 23, 2026 · 11:15 AM EST',
        'duration' => '2 min read',
        'summary' => 'This lens condenses the story into what readers care about most: why the model feels more personal, why that matters, and where the concern starts.',
        'quote' => 'When a model remembers your tone, your habits, and your history, the product stops feeling disposable.',
        'signals' => ['Persistent memory', 'Emotional inference', 'Privacy boundary'],
        'transcript' => [
            ['speaker' => 'ANCHOR', 'time' => '00:00', 'text' => 'Beta users say the new system feels less like a tool and more like an ongoing conversation partner because it carries context across longer stretches of use.'],
            ['speaker' => 'USER LOG', 'time' => '00:18', 'text' => 'Testers report smoother follow-up answers, better emotional calibration, and fewer resets in tone. That creates a stronger sense of continuity.'],
            ['speaker' => 'DESK NOTE', 'time' => '00:40', 'text' => 'The same feature that makes the experience feel warm also makes it sensitive. Memory design now touches consent, storage, and what users expect the model to forget.'],
            ['speaker' => 'ANCHOR', 'time' => '01:05', 'text' => 'UrbanPulse sees the real debate here as governance. Emotional intelligence in AI is no longer only a demo trick. It is becoming a product decision with social consequences.'],
        ],
    ],
    'tech-starship' => [
        'id' => 'tech-starship',
        'page' => 'technology',
        'eyebrow' => 'Infrastructure and Hardware',
        'headline' => 'Transcript Lens: Starship 5 and the Orbital Fuel Transfer Breakthrough',
        'deck' => 'A mission-brief transcript that explains why one fueling test matters far beyond a single launch window.',
        'author' => 'David Sutherland',
        'published' => 'February 23, 2026 · 7:10 PM CST',
        'duration' => '2 min read',
        'summary' => 'The transcript focuses on the infrastructure logic behind lunar cargo and future Mars missions.',
        'quote' => 'Deep-space missions become practical only when refueling is treated like infrastructure, not spectacle.',
        'signals' => ['Orbital refueling', 'Moon logistics', 'Mars architecture'],
        'transcript' => [
            ['speaker' => 'MISSION DESK', 'time' => '00:00', 'text' => 'The headline is simple: fuel moved between vehicles in orbit. The implication is bigger. Heavy missions no longer need to carry every kilogram from Earth in one final launch state.'],
            ['speaker' => 'ANCHOR', 'time' => '00:24', 'text' => 'For Moon operations, that means more flexible cargo planning. For Mars missions, it points to a repeatable logistics chain instead of a one-shot gamble.'],
            ['speaker' => 'DESK NOTE', 'time' => '00:52', 'text' => 'UrbanPulse treats this as a backbone story. The public sees rockets. Engineers see a transport system finally learning how to refuel itself away from home.'],
        ],
    ],
    'tech-quantum' => [
        'id' => 'tech-quantum',
        'page' => 'technology',
        'eyebrow' => 'Cybersecurity and Science',
        'headline' => 'Transcript Lens: Quantum Materials and True 1D Electron Behavior',
        'deck' => 'A simplified spoken transcript that keeps the science readable for student audiences.',
        'author' => 'Elena Costas',
        'published' => 'February 23, 2026 · 3:00 PM GMT',
        'duration' => '2 min read',
        'summary' => 'UrbanPulse reframes the science around one main question: why is this strange electron behavior useful for future computing materials?',
        'quote' => 'When electrons stop behaving like crowded traffic and start acting like a single-file lane, materials can reveal new rules.',
        'signals' => ['1D electron flow', 'Quantum materials', 'Future hardware'],
        'transcript' => [
            ['speaker' => 'SCIENCE DESK', 'time' => '00:00', 'text' => 'Researchers are studying a material where electrons appear to move in an unusually constrained path, almost like they are lined up instead of spread out.'],
            ['speaker' => 'ANCHOR', 'time' => '00:25', 'text' => 'That matters because the more clearly scientists understand this behavior, the better they can design components for faster and more efficient devices later on.'],
            ['speaker' => 'DESK NOTE', 'time' => '00:48', 'text' => 'UrbanPulse turns this into a hardware story. Basic science is doing the quiet work that future chips and energy systems may depend on.'],
        ],
    ],
    'sports-eagles' => [
        'id' => 'sports-eagles',
        'page' => 'sports',
        'eyebrow' => 'American Football',
        'headline' => 'Transcript Lens: Philadelphia Eagles Triumph in Super Bowl LIX',
        'deck' => 'A fast, readable game-call transcript built for students and fans who want the rhythm of the night without scanning a full recap.',
        'author' => 'Marcus Thompson',
        'published' => 'February 9, 2025 · 6:30 PM EST',
        'duration' => '3 min read',
        'summary' => 'The transcript captures the defensive tone, the scoring momentum, and why the game ended the Chiefs’ push for a three-peat.',
        'quote' => 'The Eagles did not just win the game. They changed the emotional weather of it before halftime.',
        'signals' => ['Defensive pressure', 'Momentum swing', 'MVP path'],
        'transcript' => [
            ['speaker' => 'ANCHOR', 'time' => '00:00', 'text' => 'From the opening stretch, Philadelphia looked sharper at the line and more comfortable controlling the pace.'],
            ['speaker' => 'GAME CALL', 'time' => '00:21', 'text' => 'The turning point came when the Eagles created pressure without giving away space, forcing Kansas City into a more reactive game than usual.'],
            ['speaker' => 'DESK NOTE', 'time' => '00:49', 'text' => 'Once the score tilted, the mood of the night changed. The Chiefs were chasing stability while the Eagles were playing with conviction.'],
            ['speaker' => 'ANCHOR', 'time' => '01:10', 'text' => 'UrbanPulse reads the result as a complete-team win, with the MVP storyline fitting into a larger story about control and discipline.'],
        ],
    ],
    'sports-thunder' => [
        'id' => 'sports-thunder',
        'page' => 'sports',
        'eyebrow' => 'Basketball',
        'headline' => 'Transcript Lens: Oklahoma City Thunder Win First Title in 46 Years',
        'deck' => 'A championship transcript that highlights the defensive backbone and the pressure moments of Game 7.',
        'author' => 'Sarah Jenkins',
        'published' => 'June 22, 2025 · 8:00 PM CST',
        'duration' => '2 min read',
        'summary' => 'This transcript turns the story into a scoreboard of turning points instead of a long recap.',
        'quote' => 'Game 7 rewards the team that can stay calm when the shot clock feels louder than the crowd.',
        'signals' => ['Game 7 composure', 'Shot-blocking swing', 'MVP season'],
        'transcript' => [
            ['speaker' => 'ANCHOR', 'time' => '00:00', 'text' => 'Oklahoma City entered the deciding game with energy, but the title was earned through patience more than speed.'],
            ['speaker' => 'COURTSIDE NOTE', 'time' => '00:24', 'text' => 'The Thunder kept winning the hidden possessions, contesting finishes, rotating early, and shrinking the easy angles that Indiana wanted.'],
            ['speaker' => 'ANCHOR', 'time' => '00:51', 'text' => 'As the fourth quarter tightened, the game turned into a composure test. The Thunder looked like a team that trusted its identity more than the moment.'],
        ],
    ],
    'sports-psg' => [
        'id' => 'sports-psg',
        'page' => 'sports',
        'eyebrow' => 'Football / Soccer',
        'headline' => 'Transcript Lens: PSG Claims Maiden Champions League Trophy',
        'deck' => 'A finals transcript focused on spacing, confidence, and the club’s breakthrough moment on the biggest stage.',
        'author' => 'James Pratt',
        'published' => 'May 31, 2025 · 9:00 PM CET',
        'duration' => '2 min read',
        'summary' => 'UrbanPulse reduces the final into three talking points: control, creativity, and the arrival of a fearless young star.',
        'quote' => 'For PSG, the breakthrough felt less like one lucky night and more like a team finally matching talent with belief.',
        'signals' => ['Treble moment', 'Wide overloads', 'Breakout performance'],
        'transcript' => [
            ['speaker' => 'ANCHOR', 'time' => '00:00', 'text' => 'PSG started the final like a team that had already accepted the stage instead of fearing it.'],
            ['speaker' => 'TACTICS NOTE', 'time' => '00:22', 'text' => 'Their movement forced Inter to defend wider and later, opening spaces that PSG attacked with speed and confidence.'],
            ['speaker' => 'ANCHOR', 'time' => '00:46', 'text' => 'When the goals arrived, the pressure disappeared from PSG and multiplied for Inter. The scoreline became a reflection of control, not only finishing.'],
        ],
    ],
    'home-blue-horizon' => [
        'id' => 'home-blue-horizon',
        'page' => 'home',
        'eyebrow' => 'World News',
        'headline' => 'Transcript Lens: Global Summit Targets Plastic-Free Oceans by 2040',
        'deck' => 'A public-policy transcript made simpler for school readers and quick web browsing.',
        'author' => 'Julian Vane',
        'published' => 'February 21, 2026 · 1:10 PM CET',
        'duration' => '2 min read',
        'summary' => 'The lens explains what countries promised, how ambitious the target is, and why marine recovery is tied to long deadlines.',
        'quote' => 'Big agreements become real only when the timeline is clear enough to be measured.',
        'signals' => ['2040 target', 'Plastic reduction', 'Coral recovery'],
        'transcript' => [
            ['speaker' => 'ANCHOR', 'time' => '00:00', 'text' => 'Leaders gathering in Geneva pushed for a single message: ocean recovery cannot happen if disposable plastic remains normal at global scale.'],
            ['speaker' => 'POLICY NOTE', 'time' => '00:25', 'text' => 'The proposed target is aggressive, aiming for a steep reduction in single-use plastics over the next decade and a half.'],
            ['speaker' => 'ANCHOR', 'time' => '00:48', 'text' => 'UrbanPulse frames this as a deadline story. The promise sounds inspiring, but the public will judge it by what changes in packaging, trade, and waste systems.'],
        ],
    ],
];

$pulseSpotlightMap = [
    'home' => 'tech-agentic',
    'sports' => 'sports-eagles',
    'technology' => 'tech-agentic',
];


function urbanpulse_get_db(): ?PDO
{
    static $db = false;

    if ($db instanceof PDO) {
        return $db;
    }
    if ($db === null) {
        return null;
    }

    $db = null;
    $dbFile = dirname(__DIR__) . '/db.php';
    if (!file_exists($dbFile)) {
        return null;
    }

    require_once $dbFile;
    if (!function_exists('getDB')) {
        return null;
    }

    try {
        $db = getDB();
    } catch (Throwable $exception) {
        $db = null;
    }

    return $db;
}

function urbanpulse_table_exists(?PDO $db, string $table): bool
{
    static $cache = [];

    if (!$db) {
        return false;
    }

    $key = spl_object_id($db) . ':' . $table;
    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }

    try {
        $statement = $db->prepare('SHOW TABLES LIKE ?');
        $statement->execute([$table]);
        return $cache[$key] = (bool) $statement->fetchColumn();
    } catch (Throwable $exception) {
        return $cache[$key] = false;
    }
}

function urbanpulse_normalize_alert_row(array $row): array
{
    return [
        'id' => (string) ($row['alert_key'] ?? $row['id'] ?? ''),
        'pages' => array_values(array_filter(array_map('trim', explode(',', (string) ($row['page_scope'] ?? ''))))),
        'category' => (string) ($row['category'] ?? ''),
        'label' => (string) ($row['label'] ?? ''),
        'headline' => (string) ($row['headline'] ?? ''),
        'summary' => (string) ($row['summary'] ?? ''),
        'time' => (string) ($row['event_time'] ?? $row['time'] ?? ''),
        'transcript_id' => (string) ($row['transcript_id'] ?? ''),
        'action_text' => (string) ($row['action_text'] ?? 'Open transcript'),
    ];
}

function urbanpulse_fetch_alerts_from_db(string $pageId): array
{
    $db = urbanpulse_get_db();
    if (!$db || !urbanpulse_table_exists($db, 'pulse_alerts')) {
        return [];
    }

    try {
        $statement = $db->prepare(
            "SELECT alert_key, page_scope, category, label, headline, summary, event_time, transcript_id, action_text
             FROM pulse_alerts
             WHERE is_active = 1
               AND (FIND_IN_SET(:page_id, page_scope) > 0 OR FIND_IN_SET('all', page_scope) > 0)
             ORDER BY event_time DESC, id DESC"
        );
        $statement->execute(['page_id' => $pageId]);
        $rows = $statement->fetchAll();
        return array_map('urbanpulse_normalize_alert_row', $rows ?: []);
    } catch (Throwable $exception) {
        return [];
    }
}

function urbanpulse_filter_alerts_for_page(string $pageId): array
{
    global $urbanPulseAlerts;

    $dbAlerts = urbanpulse_fetch_alerts_from_db($pageId);
    if ($dbAlerts !== []) {
        return $dbAlerts;
    }

    $filtered = array_filter(
        $urbanPulseAlerts,
        static fn(array $alert): bool => in_array($pageId, $alert['pages'], true) || in_array('all', $alert['pages'], true)
    );

    usort(
        $filtered,
        static fn(array $a, array $b): int => strtotime($b['time']) <=> strtotime($a['time'])
    );

    return array_values($filtered);
}

function urbanpulse_map_transcript_row(array $row): array
{
    $signals = [];
    $transcript = [];

    if (!empty($row['signals_json'])) {
        $decoded = json_decode((string) $row['signals_json'], true);
        if (is_array($decoded)) {
            $signals = $decoded;
        }
    }

    if (!empty($row['transcript_json'])) {
        $decoded = json_decode((string) $row['transcript_json'], true);
        if (is_array($decoded)) {
            $transcript = $decoded;
        }
    }

    return [
        'id' => (string) ($row['transcript_key'] ?? $row['id'] ?? ''),
        'page' => (string) ($row['page_slug'] ?? 'home'),
        'eyebrow' => (string) ($row['eyebrow'] ?? 'Transcript Lens'),
        'headline' => (string) ($row['headline'] ?? $row['source_title'] ?? 'UrbanPulse Transcript'),
        'deck' => (string) ($row['deck'] ?? ''),
        'author' => (string) ($row['author'] ?? 'UrbanPulse Desk'),
        'published' => (string) ($row['published_label'] ?? ''),
        'duration' => (string) ($row['duration_label'] ?? ''),
        'summary' => (string) ($row['summary'] ?? ''),
        'quote' => (string) ($row['quote_text'] ?? ''),
        'signals' => $signals,
        'transcript' => $transcript,
    ];
}

function urbanpulse_get_transcript(string $id): ?array
{
    global $urbanPulseTranscripts;

    $db = urbanpulse_get_db();
    if ($db && urbanpulse_table_exists($db, 'article_transcripts')) {
        try {
            $statement = $db->prepare(
                "SELECT transcript_key, page_slug, eyebrow, headline, deck, author, published_label, duration_label, summary, quote_text, signals_json, transcript_json
                 FROM article_transcripts
                 WHERE transcript_key = :id AND is_active = 1
                 LIMIT 1"
            );
            $statement->execute(['id' => $id]);
            $row = $statement->fetch();
            if ($row) {
                return urbanpulse_map_transcript_row($row);
            }
        } catch (Throwable $exception) {
            // fall through to static data
        }
    }

    return $urbanPulseTranscripts[$id] ?? null;
}
