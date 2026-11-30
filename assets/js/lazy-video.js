document.addEventListener("DOMContentLoaded", function () {
    const lazyVideos = document.querySelectorAll("video[data-lazy-video]");
    if (!lazyVideos.length) return;

    const loadVideo = (video) => {
        video.querySelectorAll("source[data-src]").forEach((source) => {
            source.src = source.dataset.src;
            source.removeAttribute("data-src");
        });
        video.load();
        video.removeAttribute("data-lazy-video");
    };

    if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    loadVideo(entry.target);
                    obs.unobserve(entry.target);
                }
            });
        }, { rootMargin: "200px 0px" });
        lazyVideos.forEach((video) => observer.observe(video));
    } else {
        lazyVideos.forEach(loadVideo);
    }
});
