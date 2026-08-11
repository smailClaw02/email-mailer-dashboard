/**
 * Email Mailer Resource & Operations Dashboard
 * App JS Module
 */

document.addEventListener('DOMContentLoaded', () => {
  initThemeToggle();
  initWorldClock();
  initCopyButtons();
  initSpintaxTool();
  initDeleteConfirmations();
});

/* -------------------------------------------------------------------------- */
/* 1. Dark Mode Theme Toggle                                                   */
/* -------------------------------------------------------------------------- */
function initThemeToggle() {
  const toggleBtn = document.getElementById('theme-toggle-btn');
  if (!toggleBtn) return;

  const currentTheme = localStorage.getItem('theme') || 
    (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
  
  setTheme(currentTheme);

  toggleBtn.addEventListener('click', () => {
    const activeTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = activeTheme === 'dark' ? 'light' : 'dark';
    setTheme(newTheme);
  });
}

function setTheme(theme) {
  document.documentElement.setAttribute('data-theme', theme);
  localStorage.setItem('theme', theme);
  const toggleBtn = document.getElementById('theme-toggle-btn');
  if (toggleBtn) {
    toggleBtn.innerHTML = theme === 'dark' ? '☀️' : '🌙';
    toggleBtn.setAttribute('title', theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode');
  }
}

/* -------------------------------------------------------------------------- */
/* 2. Live World Clock Updates                                                */
/* -------------------------------------------------------------------------- */
function initWorldClock() {
  const clockElements = document.querySelectorAll('.live-clock');
  if (!clockElements.length) return;

  setInterval(() => {
    clockElements.forEach(el => {
      const tz = el.getAttribute('data-timezone');
      if (!tz) return;
      try {
        const now = new Date();
        const formatter = new Intl.DateTimeFormat('en-GB', {
          timeZone: tz,
          hour: '2-digit',
          minute: '2-digit',
          second: '2-digit',
          hour12: false
        });
        el.textContent = formatter.format(now);
      } catch (e) {
        // Fallback
      }
    });
  }, 1000);
}

/* -------------------------------------------------------------------------- */
/* 3. 1-Click Clipboard Copying                                               */
/* -------------------------------------------------------------------------- */
function initCopyButtons() {
  document.addEventListener('click', (e) => {
    const copyBtn = e.target.closest('.copy-action-btn');
    if (!copyBtn) return;

    const targetId = copyBtn.getAttribute('data-target-id');
    let textToCopy = '';

    if (targetId) {
      const targetEl = document.getElementById(targetId);
      if (targetEl) {
        textToCopy = targetEl.value || targetEl.innerText;
      }
    } else if (copyBtn.getAttribute('data-copy-text')) {
      textToCopy = copyBtn.getAttribute('data-copy-text');
    }

    if (textToCopy) {
      navigator.clipboard.writeText(textToCopy).then(() => {
        showToast('Copied to clipboard!');
      }).catch(err => {
        console.error('Failed to copy: ', err);
      });
    }
  });
}

function showToast(message) {
  let container = document.querySelector('.toast-container');
  if (!container) {
    container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = 'toast';
  toast.innerHTML = `📋 <span>${message}</span>`;
  container.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transition = 'opacity 0.3s ease';
    setTimeout(() => toast.remove(), 300);
  }, 2500);
}

/* -------------------------------------------------------------------------- */
/* 4. Interactive Spintax Tester                                              */
/* -------------------------------------------------------------------------- */
function initSpintaxTool() {
  const generateBtn = document.getElementById('spintax-generate-btn');
  const inputEl = document.getElementById('spintax-input');
  const outputContainer = document.getElementById('spintax-output-container');
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

  if (!generateBtn || !inputEl || !outputContainer) return;

  generateBtn.addEventListener('click', async () => {
    const text = inputEl.value.trim();
    if (!text) {
      showToast('Please enter text with Spintax syntax {a|b}');
      return;
    }

    generateBtn.disabled = true;
    generateBtn.innerText = 'Generating...';

    try {
      const response = await fetch('/spintax/parse', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: JSON.stringify({ text: text, count: 4 })
      });

      const data = await response.json();
      generateBtn.disabled = false;
      generateBtn.innerText = '🎲 Generate 4 Variations';

      if (data.success && data.variations.length) {
        outputContainer.innerHTML = '';
        data.variations.forEach((varText, index) => {
          const card = document.createElement('div');
          card.className = 'code-preview';
          card.style.marginBottom = '0.75rem';
          card.innerHTML = `
            <button class="copy-btn copy-action-btn" data-copy-text="${escapeHtml(varText)}">Copy</button>
            <div style="font-size: 0.75rem; color: #8b949e; margin-bottom: 0.25rem;">Variation #${index + 1}</div>
            <div>${escapeHtml(varText)}</div>
          `;
          outputContainer.appendChild(card);
        });
      }
    } catch (err) {
      generateBtn.disabled = false;
      generateBtn.innerText = '🎲 Generate 4 Variations';
      showToast('Failed to parse Spintax');
    }
  });
}

function escapeHtml(string) {
  return String(string).replace(/[&<>"']/g, function(s) {
    return {
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#39;"
    }[s];
  });
}

/* -------------------------------------------------------------------------- */
/* 5. Delete Confirmations                                                    */
/* -------------------------------------------------------------------------- */
function initDeleteConfirmations() {
  document.addEventListener('submit', (e) => {
    const form = e.target;
    if (form.classList.contains('confirm-delete-form')) {
      const entity = form.getAttribute('data-entity') || 'item';
      if (!confirm(`Are you sure you want to delete this ${entity}? This action cannot be undone.`)) {
        e.preventDefault();
      }
    }
  });
}
