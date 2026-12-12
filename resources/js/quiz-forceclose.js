/**
 * quiz-forceclose.js
 * Mengirim sinyal ke server jika browser ditutup paksa (force close)
 */

document.addEventListener("DOMContentLoaded", () => {
    const meta = document.querySelector("meta[name='quiz-session-id']");
    if (!meta) return;

    const sessionId = meta.content;

    window.addEventListener("beforeunload", () => {
        if (window._quizNavigationProtected === false) return;
        const payload = new Blob(
            [JSON.stringify({ session_id: sessionId })],
            { type: "application/json" }
        );
        navigator.sendBeacon("/mahasiswa/kuis/mark-closed", payload);
    });
});
