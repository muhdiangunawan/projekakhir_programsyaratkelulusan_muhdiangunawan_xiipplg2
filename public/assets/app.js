(() => {
  const setActiveNav = () => {
    const path = window.location.pathname.replace(/\/+$/, '') || '/';
    document.querySelectorAll('[data-nav]').forEach((a) => {
      const href = (a.getAttribute('href') || '').replace(/\/+$/, '') || '/';
      const isActive = href === path || (href !== '/' && path.startsWith(href));
      a.classList.toggle('active', isActive);
    });
  };

  const initUpload = () => {
    const input = document.querySelector('[data-upload-input]');
    const thumbs = document.querySelector('[data-upload-thumbs]');
    if (!input || !thumbs) return;

    const addFiles = (files) => {
      [...files].forEach((file) => {
        if (!file.type || !file.type.startsWith('image/')) return;
        const url = URL.createObjectURL(file);
        const el = document.createElement('div');
        el.className = 'thumb';
        el.innerHTML = `
          <img alt="Preview" src="${url}">
          <div class="meta">
            <div style="font-weight:800;color:#0f172a">${file.name}</div>
            <div>${Math.round(file.size / 1024)} KB</div>
          </div>
        `;
        thumbs.appendChild(el);
      });
    };

    input.addEventListener('change', (e) => {
      addFiles(e.target.files || []);
    });

    const dz = document.querySelector('[data-dropzone]');
    if (!dz) return;
    dz.addEventListener('dragover', (e) => {
      e.preventDefault();
      dz.style.borderColor = '#93c5fd';
      dz.style.background = '#f0f9ff';
    });
    dz.addEventListener('dragleave', () => {
      dz.style.borderColor = '#cbd5e1';
      dz.style.background = '#fbfdff';
    });
    dz.addEventListener('drop', (e) => {
      e.preventDefault();
      dz.style.borderColor = '#cbd5e1';
      dz.style.background = '#fbfdff';
      const files = (e.dataTransfer && e.dataTransfer.files) ? e.dataTransfer.files : [];
      addFiles(files);
    });
  };

  document.addEventListener('DOMContentLoaded', () => {
    setActiveNav();
    initUpload();
  });
})();

