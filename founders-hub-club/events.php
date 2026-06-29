<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once 'includes/db.php';
// Optionally include PHPMailer if available
// require_once 'includes/mailer.php';

// Check user login and role
$user_id = $_SESSION['user_id'] ?? null;
$user_role = $_SESSION['role'] ?? null;
$user_email = $_SESSION['email'] ?? null;
$user_name = $_SESSION['name'] ?? null;

// Handle save/unsave event POST
$saveSuccess = $saveError = '';
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['save_event_id']) &&
    in_array($user_role, ['investor', 'entrepreneur']) &&
    $user_id
) {
    $event_id = (int)$_POST['save_event_id'];
    // Check that event exists
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM events WHERE id = ?');
    $stmt->execute([$event_id]);
    if ($stmt->fetchColumn() == 0) {
        $saveError = 'This event no longer exists.';
    } else {
        // Prevent duplicate saves
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM saved_events WHERE user_id = ? AND event_id = ?');
        $stmt->execute([$user_id, $event_id]);
        if ($stmt->fetchColumn() == 0) {
            $stmt = $pdo->prepare('INSERT INTO saved_events (user_id, event_id) VALUES (?, ?)');
            if ($stmt->execute([$user_id, $event_id])) {
                // Send email reminder
                $event = $pdo->prepare('SELECT title, event_date, event_time, location FROM events WHERE id = ?');
                $event->execute([$event_id]);
                $event = $event->fetch();
                if ($event && $user_email) {
                    $subject = 'Event Reminder: ' . $event['title'];
                    $message = "Dear $user_name,\n\nYou have saved the event: {$event['title']}\nDate: {$event['event_date']}\nTime: {$event['event_time']}\nLocation: {$event['location']}\n\nThank you for using Founders Hub!";
                    @mail($user_email, $subject, $message, "From: no-reply@foundershub.com");
                }
                header('Location: events.php?saved=1#event-' . $event_id);
                exit();
            } else {
                $saveError = 'Failed to save event.';
            }
        } else {
            $saveError = 'You have already saved this event.';
        }
    }
}
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['unsave_event_id']) &&
    in_array($user_role, ['investor', 'entrepreneur']) &&
    $user_id
) {
    $event_id = (int)$_POST['unsave_event_id'];
    $stmt = $pdo->prepare('DELETE FROM saved_events WHERE user_id = ? AND event_id = ?');
    if ($stmt->execute([$user_id, $event_id])) {
        header('Location: events.php?unsaved=1#event-' . $event_id);
        exit();
    } else {
        $saveError = 'Failed to unsave event.';
    }
}

// Fetch upcoming events
$events = $pdo->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC, event_time ASC")->fetchAll();
// Filter events by target audience
if (in_array($user_role, ['investor', 'entrepreneur'])) {
    $roleKey = $user_role === 'investor' ? 'investors' : 'entrepreneurs';
    $events = array_filter($events, function($event) use ($roleKey) {
        if (empty($event['audience'])) return true;
        $audArr = array_map('trim', explode(',', strtolower($event['audience'])));
        return in_array($roleKey, $audArr) || in_array('both', $audArr);
    });
}
// Fetch saved events for this user
$savedEventIds = [];
if ($user_id) {
    $stmt = $pdo->prepare('SELECT event_id FROM saved_events WHERE user_id = ?');
    $stmt->execute([$user_id]);
    $savedEventIds = array_column($stmt->fetchAll(), 'event_id');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Events | Founders Hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', Arial, sans-serif; background: #09121b; color: #fff; margin: 0; }
        .container { max-width: 900px; margin: 2.5rem auto; background: #09121b; border-radius: 1.2rem; box-shadow: 0 8px 32px rgba(159,134,95,0.10); padding: 2.5rem 2rem; }
        h1 { color: #9f865f; font-size: 2rem; margin-bottom: 1.2rem; }
        .msg { padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; text-align: center; }
        .msg.success { background: #e6f9ed; color: #27ae60; }
        .msg.error { background: #fdecea; color: #e74c3c; }
        .events-list { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
        .event-card { background: #09121b; border: 1.5px solid #9f865f; border-radius: 1rem; box-shadow: 0 4px 16px rgba(159,134,95,0.07); padding: 1.5rem 1.2rem; position: relative; min-height: 340px; display: flex; flex-direction: column; justify-content: flex-start; }
        .event-title { color: #9f865f; font-size: 1.2rem; margin-bottom: 0.7rem; font-weight: 700; }
        .event-meta { color: #fff; font-size: 0.98rem; margin-bottom: 0.5rem; }
        .event-meta strong { color: #9f865f; font-weight: 600; }
        .event-description { color: #fff; font-size: 0.98rem; margin-bottom: 0.7rem; }
        .event-actions { margin-top: auto; width: 100%; display: flex; justify-content: flex-end; }
        .save-btn { background: #8bc34a; color: #09121b; border: none; border-radius: 0.5rem; padding: 0.7rem 1.5rem; font-weight: 700; cursor: pointer; transition: background 0.2s; font-size: 1.05rem; display: flex; align-items: center; gap: 0.5rem; box-shadow: 0 2px 4px rgba(139,195,74,0.10); margin-top: 1.2rem; }
        .save-btn i { margin-right: 0.5rem; font-size: 1.1rem; }
        .save-btn.saved, .save-btn[disabled] { background: #9f865f; color: #09121b; cursor: not-allowed; }
        .save-btn:hover:not([disabled]):not(.saved) { background: #9f865f; color: #09121b; }
        .unsave-btn { background: #e74c3c; color: #fff; border: none; border-radius: 0.5rem; padding: 0.7rem 1.5rem; font-weight: 700; cursor: pointer; transition: background 0.2s; font-size: 1.05rem; display: flex; align-items: center; gap: 0.5rem; box-shadow: 0 2px 4px rgba(231,76,60,0.10); margin-top: 1.2rem; }
        .unsave-btn i { margin-right: 0.5rem; font-size: 1.1rem; }
        .unsave-btn:hover { background: #c0392b; color: #fff; }
        .event-attachment-link { color: #9f865f; text-decoration: underline; font-weight: 600; margin-top: 0.5rem; display: inline-block; }
        .event-attachment-link:hover { color: #fff; text-decoration: underline; }
        @media (max-width: 900px) { .container { padding: 1.2rem 0.5rem; } .events-list { grid-template-columns: 1fr; gap: 1.2rem; } .event-card { min-height: 260px; padding: 1.2rem 0.7rem; } }

.event-card-modern {
    background: #09121b;
    border-radius: 1.2rem;
    box-shadow: 0 8px 32px rgba(159,134,95,0.10);
    overflow: hidden;
    margin-bottom: 2rem;
    max-width: 420px;
    margin-left: auto;
    margin-right: auto;
    position: relative;
}
.event-banner-wrap {
    position: relative;
    width: 100%;
    height: 180px;
    background: #111;
}
.event-banner {
    width: 100%;
    height: 180px;
    object-fit: cover;
    display: block;
}
.event-banner-placeholder {
    width: 100%;
    height: 180px;
    background: #444;
}
.event-date-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #fff;
    color: #232324;
    border-radius: 10px;
    padding: 8px 12px;
    font-weight: 700;
    font-size: 1.1rem;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.10);
    z-index: 2;
    display: flex;
    flex-direction: column;
    align-items: center;
}
    .event-date-badge span {
        font-size: 0.8rem;
        font-weight: 600;
        color: #9f865f;
        margin-top: -2px;
    }
    .event-fav {
        position: absolute;
        top: 12px;
        right: 12px;
        color: #fff;
        background: #9f865f;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        z-index: 2;
    }
.event-content {
    padding: 1.5rem 1.2rem 1.2rem 1.2rem;
}
    .event-tag {
        display: inline-block;
        background: #9f865f;
        color: #09121b;
        border-radius: 8px;
        padding: 2px 10px;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 0.7rem;
    }
.event-title {
    font-size: 1.3rem;
    font-weight: 700;
    margin: 0.5rem 0 0.7rem 0;
    color: #fff;
}
    .event-location, .event-datetime {
        font-size: 1rem;
        color: #9f865f;
        margin-bottom: 0.4rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
.event-actions-modern {
    display: flex;
    gap: 1rem;
    margin-top: 1.2rem;
}
.btn-modern {
    padding: 0.7rem 1.5rem;
    border-radius: 0.5rem;
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none;
    display: inline-block;
    transition: background 0.2s, color 0.2s;
    border: none;
    cursor: pointer;
}
.btn-primary {
    background: #4caf50;
    color: #fff;
}
    .btn-secondary {
        background: #fff;
        color: #09121b;
        border: 1.5px solid #9f865f;
    }
    .btn-primary:hover {
        background: #388e3c;
    }
    .btn-secondary:hover {
        background: #9f865f;
        color: #09121b;
    }
    .event-details {
        display: none;
        background: #0a141f;
        color: #fff;
        border-radius: 0.7rem;
        margin-top: 1rem;
        padding: 1rem 1rem 0.5rem 1rem;
        font-size: 1rem;
        box-shadow: 0 2px 8px rgba(159,134,95,0.07);
    }
.event-details.active {
    display: block;
}
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-calendar-alt"></i> Upcoming Events</h1>
        <?php if ($saveSuccess): ?><div class="msg success"><?= htmlspecialchars($saveSuccess) ?></div><?php endif; ?>
        <?php if ($saveError): ?><div class="msg error"><?= htmlspecialchars($saveError) ?></div><?php endif; ?>
        <?php if (empty($events)): ?>
            <div class="msg error">No upcoming events found.</div>
        <?php else: ?>
        <div class="events-list">
            <?php foreach ($events as $event): ?>
            <div class="event-card-modern" id="event-<?= (int)$event['id'] ?>">
                <div class="event-banner-wrap">
                    <?php if (!empty($event['banner'])): ?>
                        <img class="event-banner" src="https://foundershub.us/admincontrol/uploads/events/<?= urlencode($event['banner']) ?>" alt="Event Banner" />
                    <?php elseif (!empty($event['attachment'])): ?>
                        <img class="event-banner" src="https://foundershub.us/admincontrol/uploads/events/<?= urlencode($event['attachment']) ?>" alt="Event Banner" />
                    <?php else: ?>
                        <div class="event-banner-placeholder"></div>
                    <?php endif; ?>
                    <div class="event-date-badge">
                        <?php
                            $date = DateTime::createFromFormat('Y-m-d', $event['event_date']);
                            echo $date ? $date->format('d') : '';
                        ?>
                        <span><?= $date ? strtoupper($date->format('M')) : '' ?></span>
                    </div>
                    <form method="post" style="position:absolute;top:12px;right:12px;z-index:3;">
                        <?php if (in_array($user_role, ['investor', 'entrepreneur']) && $user_id): ?>
                            <?php if (in_array($event['id'], $savedEventIds)): ?>
                                <input type="hidden" name="unsave_event_id" value="<?= (int)$event['id'] ?>">
                                <button type="submit" class="event-fav saved" title="Unsave Event" style="background:#e74c3c;"><i class="fas fa-heart"></i></button>
                            <?php else: ?>
                                <input type="hidden" name="save_event_id" value="<?= (int)$event['id'] ?>">
                                <button type="submit" class="event-fav" title="Save Event"><i class="far fa-heart"></i></button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button type="button" class="event-fav" title="Login to save" disabled><i class="far fa-heart"></i></button>
                        <?php endif; ?>
                    </form>
                </div>
                <div class="event-content">
                    <span class="event-tag"><?= htmlspecialchars($event['audience'] ?? 'Event') ?></span>
                    <h3 class="event-title"><?= htmlspecialchars($event['title']) ?></h3>
                    <div class="event-location"><i class="fas fa-map-marker-alt"></i> 
                        <?php 
                        $loc = trim($event['location']);
                        if (preg_match('/^https?:\/\//i', $loc)) {
                        ?>
                            <a href="<?= htmlspecialchars($loc) ?>" class="event-attachment-link" target="_blank"><?= htmlspecialchars($loc) ?></a>
                        <?php } else { ?>
                            <?= htmlspecialchars($loc) ?>
                        <?php } ?>
                    </div>
                    <div class="event-datetime"><i class="fas fa-calendar"></i>
                        <?= htmlspecialchars(date('l, F d, Y', strtotime($event['event_date']))) ?>
                        <?= htmlspecialchars($event['event_time']) ?>
                    </div>
                    <div class="event-actions-modern">
                        <button class="btn-modern btn-secondary" onclick="toggleDetails('details-<?= (int)$event['id'] ?>')">View Details</button>
                    </div>
                    <div class="event-details" id="details-<?= (int)$event['id'] ?>">
                        <strong>Description:</strong>
                        <div><?= nl2br(htmlspecialchars($event['description'])) ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    <script>
function toggleDetails(id) {
    var el = document.getElementById(id);
    if (el) {
        el.classList.toggle('active');
    }
}
</script>
</body>
</html> 