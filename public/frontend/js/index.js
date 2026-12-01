$(function () {
    const $hamburger = $("#humberger");
    const $mobileNav = $("#mobileMenu");
    let isMenuOpen = false;

    function openMenu() {
        $mobileNav.removeClass("hidden").hide().slideDown(300);
        isMenuOpen = true;
    }

    function closeMenu() {
        $mobileNav.slideUp(300, function () {
            $mobileNav.addClass("hidden").css("display", "");
        });
        isMenuOpen = false;
    }

    $hamburger.on("click", function (e) {
        e.stopPropagation();
        if (!isMenuOpen) {
            openMenu();
        } else {
            closeMenu();
        }
    });

    $(".nav-link").on("click", function () {
        $(".nav-link").removeClass("text-amber-500 after:w-full");
        $(this).addClass("text-amber-500 after:w-full");
    });

    const $slider = $("#tabIndicator");
    const $tabIndralaya = $("#tabIndralaya");
    const $tabBukit = $("#tabBukit");
    const $indralaya = $("#timelineIndralaya");
    const $bukit = $("#timelineBukit");

    function setActiveTab(activeBtn, inactiveBtn, showPanel, hidePanel, isIndralaya) {
        $slider
            .toggleClass("translate-x-full", isIndralaya)
            .toggleClass("translate-x-0", !isIndralaya);

        activeBtn
            .addClass("text-white")
            .removeClass("text-slate-500 hover:text-slate-700");

        inactiveBtn
            .addClass("text-slate-500 hover:text-slate-700")
            .removeClass("text-white");

        showPanel.removeClass("hidden");
        hidePanel.addClass("hidden");
    }

    $tabBukit.on("click", function () {
        setActiveTab($tabBukit, $tabIndralaya, $bukit, $indralaya, false);
    });

    $tabIndralaya.on("click", function () {
        setActiveTab($tabIndralaya, $tabBukit, $indralaya, $bukit, true);
    });
});

(function () {
    const items = Array.from(document.querySelectorAll(".reveal-item"));
    if (!items.length) return;

    const prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (prefersReduced || !("IntersectionObserver" in window)) {
        items.forEach((el) => el.classList.add("is-visible"));
        return;
    }

    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const order = Number(el.dataset.revealOrder || 0);
                setTimeout(() => {
                    el.classList.add("is-visible");
                }, Math.min(order * 70, 280));
                obs.unobserve(el);
            });
        },
        {
            threshold: 0.12,
            rootMargin: "0px 0px -40px 0px",
        }
    );

    items.forEach((el, i) => {
        el.dataset.revealOrder = i % 5;
        if (!el.classList.contains("is-visible")) {
            observer.observe(el);
        }
    });
})();