
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl      = document.getElementById('calendar');
    const dayButton       = document.getElementById('view-day');
    const activityButton  = document.getElementById('view-activity');

    // Modal elements
    const modalEl         = document.getElementById('rfBookingModal');
    const titleEl         = document.getElementById('rfSessionTitle');
    const dateEl          = document.getElementById('rfSessionDate');
    const timeEl          = document.getElementById('rfSessionTime');
    const typeRow         = document.getElementById('rfSessionTypeRow');
    const typeSpan        = document.getElementById('rfSessionType');
    const capacityRow     = document.getElementById('rfSessionCapacityRow');
    const capacitySpan    = document.getElementById('rfSessionCapacity');
    const contactLink     = document.getElementById('rfBookingContactLink');

    const contactBase    = (window.RecreaFamilyPlanning && window.RecreaFamilyPlanning.contactBase) || '/contact/';
    const eventsEndpoint = (window.RecreaFamilyPlanning && window.RecreaFamilyPlanning.eventsEndpoint) || '/wp-json/recreafamily/v1/sessions';


    if (!calendarEl) {
        return;
    }

    let eventsByDay      = [];
    let eventsByActivity = [];
    let currentEvents    = [];

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView : window.innerWidth < 600 ? 'listWeek' : 'timeGridWeek',
        locale      : 'fr',
        events      : [],
        height      : 'auto',
        slotMinTime : '07:00:00',
        slotMaxTime : '20:00:00',
        eventClick  : handleEventClick,
    });

    function handleEventClick(info) {
        const event     = info.event;
        const title     = event.title || '';
        const start     = event.start;
        const end       = event.end;
        const extended  = event.extendedProps || {};
        const type      = extended.type || '';
        const status    = extended.status || '';
        const capacity  = extended.capacity || '';
        const sessionId = event.id || '';

        // Type row
        if (typeRow && typeSpan) {
            if (type) {
                typeSpan.textContent  = type;
                typeRow.style.display = '';
            } else {
                typeSpan.textContent  = '';
                typeRow.style.display = 'none';
            }
        }

        // Capacity row
        if (capacityRow && capacitySpan) {
            if (capacity) {
                capacitySpan.textContent  = capacity;
                capacityRow.style.display = '';
            } else {
                capacitySpan.textContent  = '';
                capacityRow.style.display = 'none';
            }
        }

        // Date & time formatting
        const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const timeOptions = { hour: '2-digit', minute: '2-digit' };

        const dateStr = start
            ? start.toLocaleDateString('fr-FR', dateOptions)
            : '';
        const timeStr = (start && end)
            ? start.toLocaleTimeString('fr-FR', timeOptions) + ' – ' + end.toLocaleTimeString('fr-FR', timeOptions)
            : '';

        if (titleEl) titleEl.textContent = title;
        if (dateEl)  dateEl.textContent  = dateStr;
        if (timeEl)  timeEl.textContent  = timeStr;

        const params = new URLSearchParams({
            session_title : title,
            session_date  : dateStr,
            session_time  : timeStr,
            session_type  : type
        });

        if (contactLink) {
            contactLink.classList.remove('btn-outline-secondary', 'btn-primary');

            if (status === 'open' && sessionId) {
                params.set('session_id', sessionId);
                contactLink.textContent = 'Pré-réserver ce créneau';
                contactLink.classList.add('btn-primary');
                contactLink.removeAttribute('aria-disabled');
                contactLink.setAttribute('href', contactBase + '?' + params.toString());
            } else {
                contactLink.textContent = 'Séance complète — nous contacter';
                contactLink.classList.add('btn-outline-secondary');
                contactLink.setAttribute('href', contactBase);
                contactLink.setAttribute('aria-disabled', 'true');
            }
        }

        if (modalEl && window.bootstrap && window.bootstrap.Modal) {
            const modal = new bootstrap.Modal(modalEl);
            modal.show();
        }
    }

    calendar.render();
    loadEvents();

    // Toggle: view by day (original order from backend)
    if (dayButton) {
        dayButton.addEventListener('click', function () {
            if (currentEvents === eventsByDay) return;

            currentEvents = eventsByDay;
            calendar.removeAllEvents();
            calendar.addEventSource(currentEvents);

            dayButton.classList.add('active');
            if (activityButton) activityButton.classList.remove('active');
        });
    }

    // Toggle: view by activity (sorted by type, then time)
    if (activityButton) {
        activityButton.addEventListener('click', function () {
            if (currentEvents === eventsByActivity) return;

            currentEvents = eventsByActivity;
            calendar.removeAllEvents();
            calendar.addEventSource(currentEvents);

            activityButton.classList.add('active');
            if (dayButton) dayButton.classList.remove('active');
        });
    }

    function loadEvents() {
        fetch(eventsEndpoint, { credentials: 'same-origin' })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.json();
            })
            .then(function (events) {
                if (!Array.isArray(events)) {
                    throw new Error('Payload invalide');
                }

                eventsByDay      = events;
                eventsByActivity = sortEventsByActivity(events);
                currentEvents    = eventsByDay;

                calendar.removeAllEvents();
                calendar.addEventSource(currentEvents);
            })
            .catch(function (error) {
                console.error('Impossible de charger le planning', error);
                calendarEl.insertAdjacentHTML(
                    'afterend',
                    '<p class="text-danger mt-3">Impossible de charger le planning pour le moment. Merci de réessayer plus tard.</p>'
                );
            });
    }

    function sortEventsByActivity(events) {
        const activityOrder = ['Piscine', 'Mercredis Fantastiques', 'Stages Vacances', 'Anniversaire à thème'];

        function getIndex(type) {
            const idx = activityOrder.indexOf(type);
            return idx === -1 ? activityOrder.length : idx;
        }

        return events.slice().sort(function (a, b) {
            const aType = (a.extendedProps && a.extendedProps.type) ? a.extendedProps.type : '';
            const bType = (b.extendedProps && b.extendedProps.type) ? b.extendedProps.type : '';

            if (getIndex(aType) !== getIndex(bType)) {
                return getIndex(aType) - getIndex(bType);
            }

            // Sort by start time inside each type
            const aStart = a.start ? new Date(a.start).getTime() : 0;
            const bStart = b.start ? new Date(b.start).getTime() : 0;
            return aStart - bStart;
        });
    }
});