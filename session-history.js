// A back/forward cache entry can restore the entire DOM without a request.
window.addEventListener('pagehide', (event) => {
    if (event.persisted) {
        document.documentElement.hidden = true;
    }
});

window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        // Request the page with GET, including when the snapshot followed a POST.
        window.location.replace(window.location.pathname + window.location.search);
    }
});
