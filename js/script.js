(() => {
  const embeds = document.querySelectorAll('.instagram-media');
  if (!embeds.length) return;

  const script = document.createElement('script');
  script.src = 'https://www.instagram.com/embed.js';
  script.async = true;
  script.onload = () => {
    document.documentElement.classList.add('instagram-ready');
    window.instgrm?.Embeds?.process();
  };
  script.onerror = () => {
    document.documentElement.classList.add('instagram-unavailable');
  };
  document.body.appendChild(script);
})();
