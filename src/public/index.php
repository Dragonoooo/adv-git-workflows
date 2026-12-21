<?php
require __DIR__ . '/../vendor/autoload.php';

use HTLW3R\WHP\FamilyMember;
use HTLW3R\WHP\CarBooking;
use HTLW3R\WHP\BookingManager;

date_default_timezone_set('Europe/Vienna');
session_start();

$members = [
    1 => new FamilyMember(1, 'Matthias Wagner'),
    2 => new FamilyMember(2, 'Florian Weiss'),
    3 => new FamilyMember(3, 'Franz Stimpfl'),
    4 => new FamilyMember(4, 'Lisa'),
];

if (!isset($_SESSION['manager']) || isset($_POST['reset'])) {
    $_SESSION['manager'] = new BookingManager();
}
$manager = $_SESSION['manager'];

$message = '';
$isError = false;


if (isset($_POST['person'])) {
    try {
        $booking = new CarBooking(
            $members[$_POST['person']],
            $_POST['destination'],
            new DateTimeImmutable($_POST['start']),
            new DateTimeImmutable($_POST['end'])
        );
        $manager->reserve($booking);
        $message = 'Auto reserviert.';
    } catch (Exception $e) {

        $message = $e->getMessage();
        $isError = true;
    }
}
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>Familienauto buchen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Familienauto buchen</h1>
    <p class="hint">Zeitzone: Europe/Vienna (gilt fuer alle Buchungen).</p>
    <?php if ($message !== ''): ?>
        <p class="notice <?= $isError ? 'error' : 'success' ?>"><?= $message ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Familienmitglied
            <select name="person">
                <?php foreach ($members as $person): ?>
                    <option value="<?= $person->getId() ?>"><?= $person->getName() ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Fahrtziel <input name="destination" required></label>
        <label>Beginn <input type="datetime-local" name="start" required></label>
        <label>Ende <input type="datetime-local" name="end" required></label>
        <button>Auto reservieren</button>
    </form>

    <h2>Reservierungen</h2>
    <?php foreach ($manager->getBookings() as $booking): ?>
        <article>
            <strong><?= $booking->getPerson()->getName() ?></strong>
            - <?= htmlspecialchars($booking->getDestination()) ?><br>
            <?= $booking->getStart()->format('d.m.Y H:i') ?> - <?= $booking->getEnd()->format('d.m.Y H:i') ?>
        </article>
    <?php endforeach; ?>

    <form method="post">
        <button name="reset" class="secondary">Testdaten zuruecksetzen</button>
    </form>
</main>
</body> 
</html>
