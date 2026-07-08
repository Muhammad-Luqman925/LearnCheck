document.addEventListener("DOMContentLoaded", () => {
    const maxWarnings = 3;
    let warningCount = 0;
    let tabWarningCount = 0;
    let lastVisibilityTs = 0; // untuk debounce visibilitychange (ms)
    // flag kontrol tambahan (bisa juga digunakan oleh script lain)
    window._quizNavigationProtected = true;

    // Helper untuk non-aktifkan / aktifkan proteksi (panggil sebelum submit)
    window.quizDisableNavigationProtection = function () {
        try {
            window.onbeforeunload = null;
        } catch (e) {}
        window._quizNavigationProtected = false;
    };
    window.quizEnableNavigationProtection = function () {
        window._quizNavigationProtected = true;
        window.onbeforeunload = handleBeforeUnload;
    };

    // beforeunload handler tersentral
    function handleBeforeUnload(e) {
        if (!window._quizNavigationProtected) return undefined;
        if (warningCount < maxWarnings) {
            warningCount++;
            e.preventDefault();
            e.returnValue =
                "⚠️ Jika Anda meninggalkan halaman, kemajuan kuis mungkin hilang.";
            return e.returnValue;
        } else {
            try {
                alert(
                    "🚨 Anda sudah meninggalkan halaman sebanyak 3 kali. Kuis akan dianggap selesai."
                );
                window._quizNavigationProtected = false;
                // Pastikan quizFinishUrl ter-define di global sebelum ini dipakai
                window.location.href = window.quizFinishUrl;
            } catch (err) {}
            return undefined;
        }
    }

    // Pasang handler awal
    window.onbeforeunload = handleBeforeUnload;

    // Event delegation untuk klik navigasi
    document.body.addEventListener("click", (e) => {
        const el = e.target.closest("a[href], button");
        if (!el) return;

        // Jika proteksi nonaktif (mis. sedang submit), biarkan
        if (!window._quizNavigationProtected) return;

        // Jika klik terjadi di dalam modal Swal2, biarkan (penting!)
        // SweetAlert2 container class biasanya 'swal2-container' / 'swal2-popup' / 'swal2-modal'
        if (e.target.closest(".swal2-container, .swal2-popup, .swal2-modal"))
            return;

        // Kecualikan elemen yang diberi kelas/atribut quiz-safe
        if (el.classList && el.classList.contains("quiz-safe")) return;
        if (el.hasAttribute("data-quiz-safe")) return;

        // Hanya block link nyata dan button type=button (bukan submit)
        const isLink = el.matches("a[href]");
        const isButtonTypeButton = el.matches('button[type="button"]');
        if (isLink || isButtonTypeButton) {
            e.preventDefault();
            // tampilkan modal blokir
            Swal.fire({
                title: "Navigasi Diblokir 🚫",
                text: "Anda tidak dapat meninggalkan halaman kuis sebelum menyelesaikannya.",
                icon: "warning",
                confirmButtonText: "Mengerti",
                confirmButtonColor: "#2A8E9E",
                allowOutsideClick: false,
                allowEscapeKey: false,
            });
        }
        // tombol submit (type="submit") atau button tanpa type (default submit dalam form) dibiarkan
    });

    // Deteksi pindah tab (visibility change) dengan debounce
    document.addEventListener("visibilitychange", async () => {
        if (!window._quizNavigationProtected) return;

        const now = Date.now();
        // ignore rapid duplicate visibilitychange events (mis. within 700ms)
        if (now - lastVisibilityTs < 700) return;
        lastVisibilityTs = now;

        if (document.hidden) {
            tabWarningCount++;

            try {
                // coba mainkan bunyi, tapi jangan block bila gagal
                new Audio("/sounds/beep.mp3").play().catch(() => {});
            } catch (e) {}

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

                if (window.quizSessionId) {
                    const payload = JSON.stringify({
                        session_id: window.quizSessionId,
                        reason: "tab_violation",
                    });
                    try {
                        const blob = new Blob([payload], {
                            type: "application/json",
                        });
                        navigator.sendBeacon("/api/quiz/mark-stopped", blob);
                    } catch (err) {
                        // fallback keepalive fetch
                        fetch("/api/quiz/mark-stopped", {
                            method: "POST",
                            headers: { "Content-Type": "application/json" },
                            body: payload,
                            keepalive: true,
                        }).catch(() => {});
                    }
                }

                // nonaktifkan proteksi lalu redirect
                window._quizNavigationProtected = false;
                window.location.href = window.quizFinishUrl;
            }
        }
    });

    // Saat form dikirim (submit native) → matikan proteksi lebih awal
    document.addEventListener("submit", (e) => {
        if (e.target && e.target.matches("form")) {
            window.quizDisableNavigationProtection();
            setTimeout(() => {
                window.quizDisableNavigationProtection();
            }, 100);
        }
    });
});
