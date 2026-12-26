/*
 * Login and register pages (resources/views/auth/)
 *
 * Fills the hidden timezone field, so the dashboard can show the right dates.
 */

document.addEventListener('DOMContentLoaded', () => {
    const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;

    document.getElementById('timezone').value = timezone;
});
