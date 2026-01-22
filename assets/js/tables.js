function toggleForm(id) {
    var form = document.getElementById(id);
    if (form) {
        form.style.display = (form.style.display === "none") ? "block" : "none";
    }
}

function promptReservation(tableId, today) {
    var date = prompt("Date de réservation (format AAAA-MM-JJ) :", today);
    if (date == null || date == "") return;

    var heure = prompt("Heure de réservation (format HH:MM) :", "19:00");
    if (heure == null || heure == "") return;

    window.location.href = "index.php?page=tables&action=update_status&id=" + tableId + "&status=reservee&date=" + encodeURIComponent(date) + "&heure=" + encodeURIComponent(heure);
}
