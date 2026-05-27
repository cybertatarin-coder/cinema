<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$sessionId = isset($_GET['session_id']) ? (int)$_GET['session_id'] : 0;

if ($sessionId <= 0) {
    die('Некорректный сеанс.');
}

require_once 'includes/header.php';
?>

<section class="info">
    <h2>Выбор места</h2>
    <p>Выберите место для бронирования на сеанс №<?= htmlspecialchars($sessionId) ?>.</p>

    <div id="seats-container">
        <?php for ($i = 1; $i <= 20; $i++): ?>
            <button type="button" class="seat-btn" data-seat="<?= $i ?>">
                <?= $i ?>
            </button>
        <?php endfor; ?>
    </div>
</section>

<script>
    const sessionId = <?= (int)$sessionId ?>;
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const seatButtons = document.querySelectorAll('.seat-btn');

    fetch(`get_booked_seats.php?session_id=${sessionId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                data.booked_seats.forEach(seat => {
                    const btn = document.querySelector(`.seat-btn[data-seat="${seat}"]`);
                    if (btn) {
                        btn.disabled = true;
                        btn.classList.add('booked');
                    }
                });
            }
        })
        .catch(error => {
            console.error('Ошибка загрузки занятых мест:', error);
        });

    seatButtons.forEach(button => {
        button.addEventListener('click', function () {
            const seatNumber = this.dataset.seat;

            if (this.disabled) {
                return;
            }

            if (!confirm(`Забронировать место ${seatNumber}?`)) {
                return;
            }

            fetch('book_seat_ajax.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    session_id: sessionId,
                    seat_number: seatNumber
                })
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);

                if (data.success) {
                    this.disabled = true;
                    this.classList.add('booked');
                }
            })
            .catch(error => {
                console.error('Ошибка бронирования:', error);
                alert('Произошла ошибка при бронировании.');
            });
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>