/**
 * quiz-forceclose.js
 * Mengirim sinyal ke server jika browser ditutup paksa (force close)
 */

document.addEventListener("DOMContentLoaded", () => {
    const meta = document.querySelector("meta[name='quiz-session-id']");
    if (!meta) return;

    const sessionId = meta.content;

    // Deteksi tab/browser ditutup atau direfresh
    window.addEventListener("beforeunload", () => {
        const payload = JSON.stringify({ session_id: sessionId });
        navigator.sendBeacon("/mahasiswa/kuis/mark-closed", payload);
    });
});
