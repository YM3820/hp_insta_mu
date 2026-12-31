(() => {
  const embedBlocks = [...document.querySelectorAll('.js-embed')];
  const pendingEmbeds = new Set();
  let embedScript = null;
  let embedScriptReady = false;

  const recordMarkup = '<svg class="disc" viewBox="0 0 100 100" aria-hidden="true"><g><circle cx="50" cy="50" r="42" pathLength="100" stroke-dasharray="78 22"/><circle cx="50" cy="50" r="18" pathLength="100" stroke-dasharray="60 40"/></g></svg>';

  const clearStatus = (block) => {
    const status = block.parentElement?.querySelector(':scope > .embed-status');
    if (status) status.remove();
    block.classList.remove('is-loading');
  };

  const failEmbed = (block) => {
    if (block.dataset.embedState !== 'loading') return;
    block.dataset.embedState = 'failed';
    block._embedObserver?.disconnect();
    block._embedResizeObserver?.disconnect();
    window.clearTimeout(block._embedTimer);
    clearStatus(block);
    const status = document.createElement('p');
    status.className = 'embed-status embed-error';
    status.textContent = '投稿を表示できませんでした。Instagramでご覧ください。';
    block.insertAdjacentElement('afterend', status);
  };

  const finishEmbed = (block, frame) => {
    if (block.dataset.embedState !== 'loading') return;
    if (!frame.hasAttribute('title')) frame.setAttribute('title', 'Instagramの投稿');
    const wrapper = block.closest('.embed-wrap');
    const fitFrame = () => {
      const frameWidth = frame.offsetWidth;
      const frameHeight = frame.offsetHeight;
      if (!wrapper || frameWidth < 1 || frameHeight < 1) return;
      const scale = Math.min(1, wrapper.clientWidth / frameWidth, wrapper.clientHeight / frameHeight);
      frame.style.setProperty('--embed-scale', String(scale));
    };
    fitFrame();
    if ('ResizeObserver' in window) {
      block._embedResizeObserver = new ResizeObserver(fitFrame);
      block._embedResizeObserver.observe(frame);
      if (wrapper) block._embedResizeObserver.observe(wrapper);
    }
    block.dataset.embedState = 'ready';
    block._embedObserver?.disconnect();
    window.clearTimeout(block._embedTimer);
    clearStatus(block);
  };

  const watchForFrame = (block) => {
    const frameNow = block.querySelector('iframe');
    if (frameNow) {
      if (!frameNow.hasAttribute('title')) frameNow.setAttribute('title', 'Instagramの投稿');
      frameNow.addEventListener('load', () => finishEmbed(block, frameNow), { once: true });
      return;
    }
    if (!('MutationObserver' in window)) return;
    block._embedObserver = new MutationObserver(() => {
      const frame = block.querySelector('iframe');
      if (!frame) return;
      if (!frame.hasAttribute('title')) frame.setAttribute('title', 'Instagramの投稿');
      frame.addEventListener('load', () => finishEmbed(block, frame), { once: true });
      block._embedObserver.disconnect();
    });
    block._embedObserver.observe(block, { childList: true, subtree: true });
  };

  const processPending = () => {
    if (!embedScriptReady || !window.instgrm?.Embeds?.process) return;
    try {
      window.instgrm.Embeds.process();
      pendingEmbeds.clear();
    } catch {
      pendingEmbeds.forEach(failEmbed);
      pendingEmbeds.clear();
    }
  };

  const loadEmbedScript = () => {
    if (embedScript) return;
    embedScript = document.createElement('script');
    embedScript.src = 'https://www.instagram.com/embed.js';
    embedScript.async = true;
    embedScript.onload = () => {
      embedScriptReady = true;
      processPending();
    };
    embedScript.onerror = () => {
      pendingEmbeds.forEach(failEmbed);
      pendingEmbeds.clear();
    };
    document.body.appendChild(embedScript);
  };

  const beginEmbed = (block) => {
    if (block.dataset.embedState) return;
    block.dataset.embedState = 'loading';
    block.classList.add('instagram-media', 'is-loading');
    const status = document.createElement('p');
    status.className = 'embed-status';
    status.innerHTML = `${recordMarkup}<span>投稿を読み込んでいます</span>`;
    block.insertAdjacentElement('afterend', status);
    block._embedTimer = window.setTimeout(() => failEmbed(block), 12000);
    watchForFrame(block);
    pendingEmbeds.add(block);
    if (embedScriptReady) processPending();
    else loadEmbedScript();
  };

  if (embedBlocks.length) {
    if ('IntersectionObserver' in window) {
      const embedObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          beginEmbed(entry.target);
          embedObserver.unobserve(entry.target);
        });
      }, { rootMargin: '600px 0px' });
      embedBlocks.forEach((block) => embedObserver.observe(block));
    } else {
      embedBlocks.forEach(beginEmbed);
    }
  }

  const postCells = document.querySelectorAll('.post-cell');
  if ('IntersectionObserver' in window && postCells.length) {
    document.documentElement.classList.add('motion-ready');
    const drawObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-in');
        drawObserver.unobserve(entry.target);
      });
    }, { threshold: 0.25 });
    postCells.forEach((cell) => drawObserver.observe(cell));
  }
})();
