/**
 * Proteksi navigasi & tab selama kuis berlangsung
 * ===============================================
 * Mencegah user keluar dari halaman kuis, refresh,
 * atau berpindah tab lebih dari 3 kali.
 */

document.addEventListener("DOMContentLoaded", () => {
    const maxWarnings = 3;
    let warningCount = 0;
    let tabWarningCount = 0;

    // ⚠️ Cegah refresh / close tab / back navigation
    window.onbeforeunload = function () {
        if (warningCount < maxWarnings) {
            warningCount++;
            return "⚠️ Jika Anda meninggalkan halaman, kemajuan kuis mungkin hilang.";
        } else {
            alert("🚨 Anda sudah meninggalkan halaman sebanyak 3 kali. Kuis akan dianggap selesai.");
            window.location.href = window.quizFinishUrl;
        }
    };

    // 🚫 Cegah klik link navigasi (header/footer)
    document.querySelectorAll("a:not(.quiz-safe), button:not(.quiz-safe)").forEach((el) => {
        el.addEventListener("click", (e) => {
            e.preventDefault();
            Swal.fire({
                title: "Navigasi Diblokir 🚫",
                text: "Anda tidak dapat meninggalkan halaman kuis sebelum menyelesaikannya.",
                icon: "warning",
                confirmButtonText: "Mengerti",
                confirmButtonColor: "#2A8E9E",
                allowOutsideClick: false,
                allowEscapeKey: false,
            });
        });
    });

    // 🔔 Deteksi pindah tab (visibility change)
    document.addEventListener("visibilitychange", async () => {
        if (document.hidden) {
            tabWarningCount++;
            try {
                new Audio("/sounds/beep.mp3").play();
            } catch {}

            if (tabWarningCount < maxWarnings) {
                await Swal.fire({
                    icon: "warning",
                    title: "🚫 Jangan berpindah tab!",
                    text: `Anda telah berpindah tab sebanyak ${tabWarningCount} dari ${maxWarnings} kesempatan.`,
                    confirmButtonText: "Saya mengerti",
                    confirmButtonColor: "#2A8E9E",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                });
            } else {
                await Swal.fire({
                    icon: "error",
                    title: "❌ Kuis Ditutup!",
                    text: "Anda telah berpindah tab lebih dari 3 kali. Kuis otomatis diselesaikan.",
                    confirmButtonText: "Kembali ke Hasil",
                    confirmButtonColor: "#d33",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                });

                // ✅ kirim ke server
                if (window.quizSessionId) {
                    navigator.sendBeacon("/api/quiz/mark-stopped", JSON.stringify({
                        session_id: window.quizSessionId,
                        reason: "tab_violation"
                    }));
                }

                // 🔁 lalu redirect
                window.location.href = window.quizFinishUrl;
            }

        }
    });

    // ✅ Nonaktifkan popup saat form dikirim (klik "Berikutnya")
    document.addEventListener("submit", (e) => {
        if (e.target && e.target.matches("form")) {
            // Tambahkan delay kecil agar popup tidak sempat muncul di koneksi lambat
            window.onbeforeunload = null;
            setTimeout(() => {
                window.onbeforeunload = null;
            }, 100);
        }
    });
});
