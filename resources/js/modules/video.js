/**
 * YouTube facade: replaces the thumbnail link with the privacy-enhanced player on click.
 */
export function initVideos() {
    document.querySelectorAll('[data-video]').forEach((wrap) => {
        const trigger = wrap.querySelector('[data-video-trigger]');
        trigger?.addEventListener('click', (event) => {
            event.preventDefault();
            const iframe = document.createElement('iframe');
            iframe.className = 'video-frame';
            iframe.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(wrap.dataset.video)}?autoplay=1&rel=0`;
            iframe.title = wrap.dataset.videoTitle || 'Видео';
            iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
            iframe.allowFullscreen = true;
            wrap.replaceChildren(iframe);
            iframe.focus();
        });
    });
}
