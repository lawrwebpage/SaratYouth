<?php
$page_title = 'Events - SABAY Organization';
require_once __DIR__ . '/layouts/header.php';
?>

<!-- Add FullCalendar CSS and JS -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>

<div class="content">
    <h4 class="mb-4"><i class="bi bi-calendar-event me-2 text-warning"></i>Community Events Calendar</h4>
    
    <div id="calendar" style="background: var(--card-bg); border-radius: 15px; padding: 20px; min-height: 600px;"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: [
            {
                title: 'Barangay Cleanup Day',
                start: '2025-10-12',
                description: 'A community clean-up event for all residents.'
            },
            {
                title: 'Health Checkup Drive',
                start: '2025-10-25',
                description: 'Free health checkup for all barangay members.'
            },
            {
                title: 'Christmas Caroling Rehearsal',
                start: '2025-12-01T18:00:00',
                description: 'Rehearsal for the Christmas caroling event.'
            },
            {
                title: 'New Year Celebration',
                start: '2025-12-31T22:00:00',
                description: 'Community New Year countdown celebration.'
            }
        ],
        eventClick: function(info) {
            alert(info.event.title + '\n\n' + (info.event.extendedProps.description || 'No additional details.'));
        },
        eventColor: '#cc0000'
    });
    calendar.render();
});
</script>

<?php
require_once __DIR__ . '/layouts/footer.php';
?>