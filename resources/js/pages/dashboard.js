/*
 * Dashboard page (resources/views/dashboard.blade.php)
 *
 * This file controls only the focus calendar. The statistics and the weekly
 * graph are calculated in DashboardController and drawn by Blade.
 *
 * Order of this file:
 *   Setup, Draw calendar, Show one day, Change month
 */

document.addEventListener('DOMContentLoaded', function () {
    // ------------------------------------------------------------
    // Setup
    // ------------------------------------------------------------
    const calendarGrid = document.getElementById('calendarDays');
    const monthLabel = document.getElementById('calendarMonthLabel');
    const dailyActivityPanel = document.getElementById('dailyFocusActivity');
    const activityDate = document.getElementById('activityDate');
    const activityDetails = document.getElementById('activityDetails');
    const previousButton = document.getElementById('previousMonth');
    const nextButton = document.getElementById('nextMonth');

    const closeActivityButton = document.getElementById('closeDailyActivity');

    closeActivityButton.addEventListener('click', () => {
        dailyActivityPanel.classList.add('hidden');
    });

    let currentMonth = calendarGrid.dataset.month;

    const today = calendarGrid.dataset.today;

    const activityUrl = calendarGrid.dataset.activityUrl;

    let monthlyActivity = {};

    // ------------------------------------------------------------
    // Draw calendar
    // ------------------------------------------------------------
    async function renderCalendar(monthString) {
        // Request focus activity for the complete calendar range
        try {
            const response = await fetch(
                `${activityUrl}?month=${encodeURIComponent(monthString)}`,
                {
                    headers: {
                        Accept: 'application/json',
                    },
                },
            );

            if (!response.ok) {
                throw new Error('Unable to load focus activity.');
            }

            const data = await response.json();

            monthlyActivity = data.activity || {};
        } catch (error) {
            console.error('Calendar activity error:', error);
            monthlyActivity = {};
        }

        const [year, month] = monthString.split('-').map(Number);

        // Get the first day of the selected month
        const firstDay = new Date(Date.UTC(year, month - 1, 1));

        // Get the number of days in the selected month
        const daysInMonth = new Date(Date.UTC(year, month, 0)).getUTCDate();

        // Find the Monday before or on the first day
        const startingDay = (firstDay.getUTCDay() + 6) % 7;

        // Start the calendar from the first visible date
        const calendarStart = new Date(firstDay);
        calendarStart.setUTCDate(firstDay.getUTCDate() - startingDay);

        // Update the month heading
        monthLabel.textContent = firstDay.toLocaleDateString('en-US', {
            month: 'long',
            year: 'numeric',
            timeZone: 'UTC',
        });

        // Clear the previous calendar
        calendarGrid.innerHTML = '';

        // Generate all 42 calendar dates
        for (let i = 0; i < 42; i++) {
            const currentDate = new Date(calendarStart);

            currentDate.setUTCDate(calendarStart.getUTCDate() + i);

            const dateYear = currentDate.getUTCFullYear();
            const dateMonth = currentDate.getUTCMonth() + 1;
            const day = currentDate.getUTCDate();

            const dateString = `${dateYear}-${String(dateMonth).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

            // Check whether the date belongs to the selected month
            const isCurrentMonth = dateMonth === month && dateYear === year;

            // Check whether the date has focus activity
            const activity = monthlyActivity[dateString];

            const dateCell = document.createElement('div');
            dateCell.className = 'flex justify-center';

            const dateNumber = document.createElement('span');

            dateNumber.className = 'flex h-9 w-9 items-center justify-center rounded-full text-sm';

            // Style dates from other months
            if (!isCurrentMonth) {
                if (activity) {
                    dateNumber.classList.add(
                        'bg-cosmos-aqua/10',
                        'text-cosmos-aqua/50',
                        'font-semibold',
                        'ring-1',
                        'ring-cosmos-aqua/20',
                    );
                } else {
                    dateNumber.classList.add('text-cosmos-muted', 'opacity-40');
                }
            }

            // Highlight today with a subtle outline
            else if (dateString === today) {
                dateNumber.classList.add(
                    'text-cosmos-text',
                    'font-semibold',
                    'ring-2',
                    'ring-cosmos-aqua',
                    'ring-inset',
                );
            }

            // Highlight dates with completed focus cycles
            else if (activity) {
                dateNumber.classList.add(
                    'bg-cosmos-aqua/15',
                    'text-cosmos-aqua',
                    'font-semibold',
                    'ring-1',
                    'ring-cosmos-aqua/40',
                );
            } else {
                dateNumber.classList.add('text-cosmos-text');
            }

            dateNumber.textContent = day;

            // Only current-month dates are clickable
            if (isCurrentMonth) {
                dateNumber.classList.add(
                    'cursor-pointer',
                    'transition-all',
                    'duration-200',
                    'hover:bg-white/10',
                    'hover:scale-110',
                );

                dateNumber.addEventListener('click', () => {
                    showDailyActivity(dateString);
                });
            }

            dateCell.appendChild(dateNumber);
            calendarGrid.appendChild(dateCell);
        }

        currentMonth = monthString;

        // Update the URL without refreshing the page
        const url = new URL(window.location.href);
        url.searchParams.set('month', currentMonth);

        window.history.pushState({}, '', url);
    }

    // ------------------------------------------------------------
    // Show one day
    // ------------------------------------------------------------
    function showDailyActivity(dateString) {
        // Get the selected date's activity
        const activity = monthlyActivity[dateString];

        // Format the date for display
        const selectedDate = new Date(`${dateString}T00:00:00Z`);

        const formattedDate = selectedDate.toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            timeZone: 'UTC',
        });

        // Update the activity panel
        activityDate.textContent = formattedDate;

        if (activity) {
            const cycles = activity.cycles;
            const minutes = activity.minutes;

            activityDetails.textContent = `${cycles} completed focus cycle${cycles === 1 ? '' : 's'} · ${minutes} minutes of focus time`;
        } else {
            activityDetails.textContent = 'No completed focus cycles on this day. Keep going!';
        }

        // Show the activity panel
        dailyActivityPanel.classList.remove('hidden');
    }

    // ------------------------------------------------------------
    // Change month
    // ------------------------------------------------------------
    function changeMonth(offset) {
        const [year, month] = currentMonth.split('-').map(Number);

        const date = new Date(Date.UTC(year, month - 1 + offset, 1));

        const newMonth = `${date.getUTCFullYear()}-${String(date.getUTCMonth() + 1).padStart(2, '0')}`;

        renderCalendar(newMonth);
    }

    previousButton.addEventListener('click', function () {
        changeMonth(-1);
    });

    nextButton.addEventListener('click', function () {
        changeMonth(1);
    });

    // Support browser back and forward buttons
    window.addEventListener('popstate', function () {
        const month = new URL(window.location.href).searchParams.get('month');

        if (month && /^\d{4}-(0[1-9]|1[0-2])$/.test(month)) {
            renderCalendar(month);
        }
    });

    // Load focus activity for the initially displayed month
    renderCalendar(currentMonth);
});
