// Kalender pelatihan di landing page (welcome.blade.php).
// File ini ikut dimuat lewat app.js di semua halaman, jadi harus berhenti
// diam-diam bila elemen kalender landing page tidak ada.
document.addEventListener("DOMContentLoaded", function () {
    const calendar = document.getElementById("calendar");
    const headDay = document.querySelector(".head-day");
    const headMonth = document.querySelector(".head-month");
    const prevButton = document.querySelector(".pre-button");
    const nextButton = document.querySelector(".next-button");
    const resetButton = document.getElementById("reset");

    if (!calendar || !headDay || !headMonth || !prevButton || !nextButton || !resetButton) {
        return;
    }

    const monthNames = [
        "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];

    const render = (date) => {
        if (typeof window.renderPelatihan === "function") {
            window.renderPelatihan(date);
        }
    };

    const hasEvent = (date) => {
        if (typeof window.pelatihanOnDate === "function") {
            return window.pelatihanOnDate(date).length > 0;
        }
        return (window.pelatihanData || []).some(item => item.date === date);
    };

    let today = new Date();
    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();
    let selectedDate = formatDate(today);

    renderCalendar(currentMonth, currentYear);

    prevButton.addEventListener("click", function () {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        renderCalendar(currentMonth, currentYear, -1);
    });

    nextButton.addEventListener("click", function () {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        renderCalendar(currentMonth, currentYear, 1);
    });

    // Tombol bulan berupa <div role="button">: aktifkan juga dengan Enter/Spasi.
    [prevButton, nextButton].forEach((button) => {
        button.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                button.click();
            }
        });
    });

    resetButton.addEventListener("click", function () {
        today = new Date();
        currentMonth = today.getMonth();
        currentYear = today.getFullYear();
        selectedDate = formatDate(today);
        renderCalendar(currentMonth, currentYear);
        if (typeof window.renderPelatihanMendatang === "function") {
            window.renderPelatihanMendatang();
        }
    });

    calendar.addEventListener("click", function (e) {
        const cell = e.target.closest(".calendar-day");
        if (!cell || !cell.dataset.date) return;

        selectedDate = cell.dataset.date;
        const parts = selectedDate.split("-");
        headDay.textContent = parseInt(parts[2], 10);
        headMonth.textContent = `${monthNames[parseInt(parts[1], 10) - 1].toUpperCase()} ${parts[0]}`;

        highlightSelectedDate();
        render(selectedDate);
    });

    function renderCalendar(month, year, direction = 0) {
        let displayDate = today;
        if (selectedDate) {
            const parts = selectedDate.split("-");
            displayDate = new Date(parts[0], parts[1] - 1, parts[2]);
        }

        headDay.textContent = displayDate.getDate();
        headMonth.textContent = `${monthNames[month].toUpperCase()} ${year}`;

        const todayStr = formatDate(new Date());
        const cells = calendar.querySelectorAll("tbody td");
        cells.forEach(cell => {
            cell.textContent = "";
            cell.dataset.date = "";
            // Semua penanda dibersihkan. Dulu hanya "selected" yang dihapus,
            // sehingga "today" dan "has-event" ikut terbawa ke bulan lain.
            cell.classList.remove("selected", "today", "has-event");
        });

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        let date = 1;
        for (let i = firstDay; i < daysInMonth + firstDay; i++) {
            const cell = cells[i];
            if (!cell) continue;
            const formatted = formatDate(new Date(year, month, date));

            cell.textContent = date;
            cell.dataset.date = formatted;

            if (formatted === todayStr) cell.classList.add("today");
            if (formatted === selectedDate) cell.classList.add("selected");
            if (hasEvent(formatted)) cell.classList.add("has-event");

            date++;
        }

        // Dipakai landing.js untuk animasi pergantian bulan (-1 = mundur, 1 = maju).
        calendar.dispatchEvent(new CustomEvent('calendar:render', { detail: { direction } }));
    }

    function highlightSelectedDate() {
        calendar.querySelectorAll(".calendar-day").forEach(cell => {
            cell.classList.toggle("selected", cell.dataset.date === selectedDate);
        });
    }

    function formatDate(date) {
        const year = date.getFullYear();
        const month = ("0" + (date.getMonth() + 1)).slice(-2);
        const day = ("0" + date.getDate()).slice(-2);
        return `${year}-${month}-${day}`;
    }
});
