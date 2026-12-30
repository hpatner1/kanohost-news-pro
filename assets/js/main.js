/**
 * Kanohost News Pro v2.0 — Zero-Dependency Frontend UX
 * Handles Dark Mode, Glass Header Scroll, Slide-Over Drawer, Ctrl+K Search Modal,
 * Reading Progress Bar, Font Sizer, Auto TOC, Bookmarks Drawer, Toast & Lightbox.
 */
(function () {
  'use strict';

  var root = document.documentElement;
  var toastTimer = null;

  function showToast(msg) {
    var toast = document.getElementById('kh-toast');
    if (!toast || !msg) return;
    toast.textContent = msg;
    toast.hidden = false;
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toast.hidden = true; }, 2200);
  }

  function syncOverlayScrollLock() {
    var mobileDrawerEl = document.getElementById('kh-mobile-drawer');
    var searchModalEl = document.getElementById('kh-search-modal');
    var bookmarksDrawerEl = document.getElementById('kh-bookmarks-drawer');
    var lightboxEl = document.getElementById('kh-lightbox');
    var isLocked =
      (mobileDrawerEl && mobileDrawerEl.classList.contains('is-open')) ||
      (searchModalEl && !searchModalEl.hidden) ||
      (bookmarksDrawerEl && bookmarksDrawerEl.classList.contains('is-open')) ||
      (lightboxEl && !lightboxEl.hidden);
    document.body.style.overflow = isLocked ? 'hidden' : '';
  }

  function fallbackCopyLink(url, onSuccess) {
    var textarea = document.createElement('textarea');
    textarea.value = url;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    try {
      if (document.execCommand && document.execCommand('copy')) {
        if (onSuccess) onSuccess();
      } else {
        showToast('Copy unavailable. Select and copy the address from the browser.');
      }
    } catch (e) {
      showToast('Copy unavailable. Select and copy the address from the browser.');
    }
    textarea.remove();
  }

  // 1. Dark Mode Toggle
  var themeBtns = document.querySelectorAll('.kh-theme-toggle');
  function syncThemeButton() {
    var isDark = root.getAttribute('data-theme') === 'dark';
    themeBtns.forEach(function (themeBtn) {
      var labelEl = themeBtn.querySelector('.kh-theme-label');
      if (labelEl) {
        labelEl.textContent = isDark
          ? (themeBtn.getAttribute('data-label-light') || 'Light Mode')
          : (themeBtn.getAttribute('data-label-dark') || 'Dark Mode');
      }
      themeBtn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
      themeBtn.setAttribute('aria-label', isDark
        ? (themeBtn.getAttribute('data-aria-light') || 'Switch to light mode')
        : (themeBtn.getAttribute('data-aria-dark') || 'Switch to dark mode'));
    });
  }
  syncThemeButton();
  if (themeBtns.length) {
    themeBtns.forEach(function (themeBtn) {
      themeBtn.addEventListener('click', function () {
        var isDark = root.getAttribute('data-theme') === 'dark';
        if (isDark) {
          root.removeAttribute('data-theme');
          try { localStorage.setItem('kh-theme', 'light'); } catch (e) {}
        } else {
          root.setAttribute('data-theme', 'dark');
          try { localStorage.setItem('kh-theme', 'dark'); } catch (e) {}
        }
        syncThemeButton();
      });
    });
  }

  // 2. Sticky Glass Header Scroll State
  var headerEl = document.getElementById('kh-header');
  if (headerEl) {
    window.addEventListener('scroll', function () {
      headerEl.classList.toggle('is-scrolled', window.scrollY > 24);
    }, { passive: true });
  }

  // 3. Slide-Over Mobile Drawer
  var mobileBtn = document.getElementById('kh-mobile-toggle');
  var desktopDrawerBtn = document.getElementById('kh-desktop-drawer-toggle');
  var drawerButtons = [mobileBtn, desktopDrawerBtn].filter(function (button) { return !!button; });
  var mobileClose = document.getElementById('kh-mobile-close');
  var mobileDrawer = document.getElementById('kh-mobile-drawer');
  var drawerBackdrop = document.getElementById('kh-drawer-backdrop');
  var drawerReturnFocus = null;
  var searchReturnFocus = null;

  function getFocusable(container) {
    if (!container) return [];
    return Array.prototype.slice.call(container.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')).filter(function (el) {
      return !el.hidden && el.getAttribute('aria-hidden') !== 'true' && el.getClientRects().length > 0;
    });
  }

  function trapTabKey(e, container) {
    if (e.key !== 'Tab') return;
    var focusable = getFocusable(container);
    if (!focusable.length) {
      e.preventDefault();
      container.focus();
      return;
    }
    var first = focusable[0];
    var last = focusable[focusable.length - 1];
    if (e.shiftKey && (document.activeElement === first || !container.contains(document.activeElement))) {
      e.preventDefault();
      last.focus();
    } else if (!e.shiftKey && (document.activeElement === last || !container.contains(document.activeElement))) {
      e.preventDefault();
      first.focus();
    }
  }

  function setDrawerOpen(open, restoreFocus) {
    if (!mobileDrawer || !drawerButtons.length) return;
    if (open) drawerReturnFocus = document.activeElement;
    mobileDrawer.classList.toggle('is-open', open);
    mobileDrawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    mobileDrawer.inert = !open;
    drawerButtons.forEach(function (button) { button.setAttribute('aria-expanded', open ? 'true' : 'false'); });
    if (drawerBackdrop) drawerBackdrop.hidden = !open;
    syncOverlayScrollLock();
    if (open) {
      var drawerFocus = mobileDrawer.querySelector('#kh-mobile-close') || getFocusable(mobileDrawer)[0];
      if (drawerFocus) drawerFocus.focus();
    } else if (!open && restoreFocus) {
      var drawerTarget = drawerReturnFocus && document.contains(drawerReturnFocus) ? drawerReturnFocus : (mobileBtn || desktopDrawerBtn);
      if (drawerTarget && typeof drawerTarget.focus === 'function') drawerTarget.focus();
      drawerReturnFocus = null;
    }
  }
  drawerButtons.forEach(function (button) {
    button.addEventListener('click', function () { setDrawerOpen(!mobileDrawer.classList.contains('is-open'), false); });
  });
  if (mobileClose) mobileClose.addEventListener('click', function () { setDrawerOpen(false, true); });
  if (drawerBackdrop) drawerBackdrop.addEventListener('click', function () { setDrawerOpen(false, true); });
  if (mobileDrawer) {
    mobileDrawer.addEventListener('click', function (e) {
      if (e.target && e.target.closest('a')) setDrawerOpen(false, false);
    });
  }

  // 4. Ctrl+K Command Search Modal
  var searchBtn = document.getElementById('kh-search-toggle');
  var searchModal = document.getElementById('kh-search-modal');

  function setSearchOpen(open, restoreFocus) {
    if (!searchModal) return;
    if (open) searchReturnFocus = document.activeElement;
    searchModal.hidden = !open;
    if (searchBtn) searchBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    syncOverlayScrollLock();
    if (open) {
      var input = searchModal.querySelector('input[type="search"]');
      if (input) setTimeout(function () { if (!searchModal.hidden) input.focus(); }, 30);
    } else if (restoreFocus) {
      var searchTarget = searchReturnFocus && document.contains(searchReturnFocus) ? searchReturnFocus : searchBtn;
      if (searchTarget && typeof searchTarget.focus === 'function') searchTarget.focus();
      searchReturnFocus = null;
    }
  }
  if (searchBtn) searchBtn.addEventListener('click', function () { setSearchOpen(true, false); });
  document.querySelectorAll('[data-close-modal="kh-search-modal"]').forEach(function (el) {
    el.addEventListener('click', function () { setSearchOpen(false, true); });
  });

  // Escape closes the active overlay and returns focus to its trigger.
  document.addEventListener('keydown', function (e) {
    if (bmDrawer && bmDrawer.classList.contains('is-open')) {
      trapTabKey(e, bmDrawer);
    } else if (lightbox && !lightbox.hidden) {
      trapTabKey(e, lightbox);
    }
    if (mobileDrawer && mobileDrawer.classList.contains('is-open')) {
      trapTabKey(e, mobileDrawer);
    } else if (searchModal && !searchModal.hidden) {
      trapTabKey(e, searchModal);
    }
    if (e.key !== 'Escape') return;
    if (mobileDrawer && mobileDrawer.classList.contains('is-open')) {
      setDrawerOpen(false, true);
      return;
    }
    if (searchModal && !searchModal.hidden) {
      setSearchOpen(false, true);
    }
  });

  // 5. Saved Articles / Bookmarks (localStorage)
  var BM_KEY = 'kh-bookmarks';
  var bmBtn = document.getElementById('kh-bookmarks-toggle');
  var bmDrawer = document.getElementById('kh-bookmarks-drawer');
  var bmClose = document.getElementById('kh-bookmarks-close');
  var bmBackdrop = document.getElementById('kh-bookmarks-backdrop');
  var bmList = document.getElementById('kh-bookmarks-list');
  var bmCount = document.getElementById('kh-bookmark-count');
  var bmReturnFocus = null;
  var bmHideTimer = null;

  function loadBookmarks() {
    try {
      var parsed = JSON.parse(localStorage.getItem(BM_KEY) || '[]');
      if (!Array.isArray(parsed)) return [];
      return parsed.filter(function (item) {
        if (!item || typeof item !== 'object'
          || item.id === undefined
          || typeof item.title !== 'string'
          || typeof item.url !== 'string') {
          return false;
        }
        try {
          var url = new URL(item.url, location.href);
          return url.protocol === 'http:' || url.protocol === 'https:';
        } catch (e) {
          return false;
        }
      });
    } catch (e) {
      return [];
    }
  }
  function saveBookmarks(items) {
    try { localStorage.setItem(BM_KEY, JSON.stringify(items)); } catch (e) {}
  }
  function syncBookmarksUI() {
    var items = loadBookmarks();
    if (bmCount) {
      bmCount.textContent = items.length;
      bmCount.hidden = items.length === 0;
    }
    var ids = items.map(function (i) { return String(i.id); });
    document.querySelectorAll('.kh-bookmark-toggle').forEach(function (btn) {
      var saved = ids.indexOf(String(btn.getAttribute('data-post-id'))) !== -1;
      btn.classList.toggle('is-saved', saved);
      btn.setAttribute('aria-pressed', saved ? 'true' : 'false');
      var lbl = btn.querySelector('.kh-bm-label');
      if (lbl) lbl.textContent = saved ? 'Saved' : 'Save';
    });
    if (bmList) {
      bmList.innerHTML = '';
      if (!items.length) {
        var empty = document.createElement('p');
        empty.className = 'kh-meta';
        empty.textContent = 'No saved articles yet. Click the bookmark icon on any story.';
        bmList.appendChild(empty);
      } else {
        items.forEach(function (item) {
          var row = document.createElement('div');
          row.className = 'kh-bm-item';
          var link = document.createElement('a');
          link.href = item.url;
          link.textContent = item.title;
          var rm = document.createElement('button');
          rm.type = 'button';
          rm.className = 'kh-bm-remove';
          rm.setAttribute('aria-label', 'Remove bookmark');
          rm.textContent = '×';
          rm.addEventListener('click', function () {
            saveBookmarks(loadBookmarks().filter(function (b) { return String(b.id) !== String(item.id); }));
            syncBookmarksUI();
          });
          row.appendChild(link);
          row.appendChild(rm);
          bmList.appendChild(row);
        });
      }
    }
  }
  function setBmDrawerOpen(open) {
    if (!bmDrawer) return;
    if (open) {
      if (bmHideTimer) clearTimeout(bmHideTimer);
      bmReturnFocus = document.activeElement;
      bmDrawer.hidden = false;
      bmDrawer.setAttribute('aria-hidden', 'false');
      bmDrawer.inert = false;
      bmDrawer.classList.add('is-open');
      syncOverlayScrollLock();
      requestAnimationFrame(function () {
        if (!bmDrawer.hidden && bmDrawer.getAttribute('aria-hidden') === 'false') {
          bmDrawer.classList.add('is-open');
          syncOverlayScrollLock();
        }
      });
      var closeButton = document.getElementById('kh-bookmarks-close');
      if (closeButton) closeButton.focus();
    } else {
      bmDrawer.classList.remove('is-open');
      bmDrawer.setAttribute('aria-hidden', 'true');
      bmDrawer.inert = true;
      bmHideTimer = setTimeout(function () { bmDrawer.hidden = true; }, 220);
      if (bmReturnFocus && document.contains(bmReturnFocus) && typeof bmReturnFocus.focus === 'function') {
        bmReturnFocus.focus();
      }
      bmReturnFocus = null;
    }
    if (bmBtn) bmBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (bmBackdrop) bmBackdrop.hidden = !open;
    syncOverlayScrollLock();
  }
  document.addEventListener('click', function (e) {
    var toggle = e.target && e.target.closest('.kh-bookmark-toggle');
    if (!toggle) return;
    e.preventDefault();
    var id = String(toggle.getAttribute('data-post-id') || '');
    if (!id) return;
    var items = loadBookmarks();
    var exists = items.some(function (i) { return String(i.id) === id; });
    if (exists) {
      items = items.filter(function (i) { return String(i.id) !== id; });
      showToast('Removed from saved articles');
    } else {
      items.unshift({ id: id, title: toggle.getAttribute('data-post-title') || document.title, url: toggle.getAttribute('data-post-url') || location.href });
      showToast('Article saved!');
    }
    saveBookmarks(items);
    syncBookmarksUI();
  });
  if (bmBtn) bmBtn.addEventListener('click', function () { syncBookmarksUI(); setBmDrawerOpen(true); });
  if (bmClose) bmClose.addEventListener('click', function () { setBmDrawerOpen(false); });
  if (bmBackdrop) bmBackdrop.addEventListener('click', function () { setBmDrawerOpen(false); });
  syncBookmarksUI();

  // 6. Keyboard Shortcuts (Ctrl/Cmd+K & Escape)
  var lightbox = document.getElementById('kh-lightbox');
  var lightboxImg = document.getElementById('kh-lightbox-img');
  var lightboxClose = document.getElementById('kh-lightbox-close');

  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k' && searchModal) {
      e.preventDefault();
      setSearchOpen(searchModal.hidden, true);
      return;
    }
    if (e.key !== 'Escape') return;
    if (lightbox && !lightbox.hidden) { setLightboxOpen(false); return; }
    if (searchModal && !searchModal.hidden) { setSearchOpen(false, true); return; }
    if (mobileDrawer && mobileDrawer.classList.contains('is-open')) { setDrawerOpen(false, true); return; }
    if (bmDrawer && !bmDrawer.hidden) { setBmDrawerOpen(false); }
  });

  // 7. Reading Progress Bar
  var progressBar = document.getElementById('kh-reading-progress');
  var articleEl = document.querySelector('.kh-article-content');
  if (progressBar && articleEl) {
    var updateProgress = function () {
      var rect = articleEl.getBoundingClientRect();
      var total = articleEl.offsetHeight - window.innerHeight * 0.5;
      progressBar.style.width = total <= 0 ? '100%' : Math.round((Math.min(Math.max(-rect.top, 0), total) / total) * 100) + '%';
    };
    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress();
  }

  // 8. Font Size Switcher (A-/A/A+) & Print
  var FONT_KEY = 'kh-article-font';
  var savedSize = 0;
  try { savedSize = parseInt(localStorage.getItem(FONT_KEY) || '0', 10); } catch (e) {}
  if (savedSize >= 14 && savedSize <= 24) root.style.setProperty('--kh-article-size', savedSize + 'px');
  document.querySelectorAll('[data-font-action]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var cur = parseInt(getComputedStyle(root).getPropertyValue('--kh-article-size'), 10) || 17;
      var act = btn.getAttribute('data-font-action');
      if (act === 'inc') cur = Math.min(24, cur + 2);
      else if (act === 'dec') cur = Math.max(14, cur - 2);
      else cur = 17;
      root.style.setProperty('--kh-article-size', cur + 'px');
      try { localStorage.setItem(FONT_KEY, String(cur)); } catch (e) {}
    });
  });
  var printBtn = document.getElementById('kh-print-article');
  if (printBtn) printBtn.addEventListener('click', function () { window.print(); });

  // 9. Auto-Generated Table of Contents (3+ H2 headings)
  var tocNav = document.getElementById('kh-auto-toc');
  if (tocNav && articleEl) {
    var headings = articleEl.querySelectorAll('h2');
    if (headings.length >= 3) {
      var title = document.createElement('h2');
      title.className = 'kh-toc-title';
      title.textContent = 'In This Article';
      var list = document.createElement('ol');
      list.className = 'kh-toc-list';
      headings.forEach(function (h, i) {
        if (!h.id) h.id = 'section-' + (i + 1);
        var li = document.createElement('li');
        var a = document.createElement('a');
        a.href = '#' + h.id;
        a.textContent = h.textContent;
        li.appendChild(a);
        list.appendChild(li);
      });
      tocNav.appendChild(title);
      tocNav.appendChild(list);
      tocNav.hidden = false;
    }
  }

  // 10. Copy Link Button with Toast
  var copyBtn = document.getElementById('kh-copy-link');
  if (copyBtn) {
    copyBtn.addEventListener('click', function () {
      var url = copyBtn.getAttribute('data-url') || window.location.href;
      var copied = function () {
        showToast(copyBtn.getAttribute('data-label-copied') || 'Link copied!');
      };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(copied).catch(function () {
          fallbackCopyLink(url, copied);
        });
      } else {
        fallbackCopyLink(url, copied);
      }
    });
  }

  // 11. Article Image Lightbox
  var lightboxReturnFocus = null;
  function setLightboxOpen(open, returnTarget) {
    if (!lightbox) return;
    if (open) {
      lightboxReturnFocus = returnTarget || document.activeElement;
      lightbox.hidden = false;
      if (lightboxClose) lightboxClose.focus();
    } else {
      lightbox.hidden = true;
      if (lightboxReturnFocus && document.contains(lightboxReturnFocus) && typeof lightboxReturnFocus.focus === 'function') {
        if (lightboxReturnFocus.tagName === 'IMG' && !lightboxReturnFocus.hasAttribute('tabindex')) {
          lightboxReturnFocus.setAttribute('tabindex', '-1');
        }
        lightboxReturnFocus.focus();
      }
      lightboxReturnFocus = null;
    }
    syncOverlayScrollLock();
  }
  if (lightbox && lightboxImg && articleEl && articleEl.getAttribute('data-lightbox') === '1') {
    articleEl.addEventListener('click', function (e) {
      var img = e.target && e.target.closest('img');
      if (!img) return;
      lightboxImg.src = img.currentSrc || img.src;
      lightboxImg.alt = img.alt || '';
      setLightboxOpen(true, img.closest('a') || img);
    });
    if (lightboxClose) lightboxClose.addEventListener('click', function () { setLightboxOpen(false); });
    lightbox.addEventListener('click', function (e) { if (e.target === lightbox) setLightboxOpen(false); });
  }

  // 12. Back to Top & Mobile Bottom Quick Bar triggers
  var topBtn = document.getElementById('kh-back-to-top');
  if (topBtn) {
    topBtn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
  document.querySelectorAll('.kh-mobile-bottom-bar [data-trigger]').forEach(function (mb) {
    mb.addEventListener('click', function () {
      var targetId = mb.getAttribute('data-trigger');
      if (targetId === 'kh-back-to-top') {
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return;
      }
      var target = targetId ? document.getElementById(targetId) : null;
      if (target) target.click();
    });
  });

  // 13. Cycling Breaking News Ticker (Pause on Hover)
  var tickerWrap = document.querySelector('.kh-ticker-wrap');
  if (tickerWrap) {
    var tickerItems = tickerWrap.querySelectorAll('.kh-ticker-item');
    var tIdx = 0;
    var tPaused = false;
    var showTicker = function (next) {
      if (!tickerItems.length) return;
      tickerItems[tIdx].classList.remove('is-active');
      tIdx = (next + tickerItems.length) % tickerItems.length;
      tickerItems[tIdx].classList.add('is-active');
    };
    tickerWrap.querySelectorAll('[data-ticker-dir]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        showTicker(tIdx + parseInt(btn.getAttribute('data-ticker-dir'), 10));
      });
    });
    tickerWrap.addEventListener('mouseenter', function () { tPaused = true; });
    tickerWrap.addEventListener('mouseleave', function () { tPaused = false; });
    if (tickerItems.length > 1) {
      setInterval(function () { if (!tPaused) showTicker(tIdx + 1); }, 4500);
    }
  }

  // 14. Interactive Category Tabs (REST fetch with cache)
  var restCache = {};
  document.querySelectorAll('.kh-cat-tabs-block').forEach(function (section) {
    var endpoint = section.getAttribute('data-endpoint');
    var count = section.getAttribute('data-count') || '3';
    var panel = section.querySelector('.kh-tabs-panel');
    var tabGeneration = 0;
    if (!endpoint || !panel) return;
    section.querySelectorAll('.kh-tab-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var cat = btn.getAttribute('data-cat') || 'all';
        var requestGeneration = ++tabGeneration;
        section.querySelectorAll('.kh-tab-btn').forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
          b.setAttribute('aria-selected', b === btn ? 'true' : 'false');
        });
        var key = 'cards:' + cat + ':' + count;
        if (restCache[key]) {
          panel.classList.remove('is-loading');
          panel.innerHTML = restCache[key];
          syncBookmarksUI();
          return;
        }
        panel.classList.add('is-loading');
        fetch(endpoint + '?category=' + encodeURIComponent(cat) + '&count=' + encodeURIComponent(count) + '&format=cards')
          .then(function (r) { return r.json(); })
          .then(function (data) {
            if (requestGeneration === tabGeneration && data && typeof data.html === 'string') {
              restCache[key] = data.html;
              panel.innerHTML = data.html;
              syncBookmarksUI();
            }
          })
          .catch(function () {})
          .finally(function () {
            if (requestGeneration === tabGeneration) panel.classList.remove('is-loading');
          });
      });
    });
  });

  // 15. Desktop Header Mega-Dropdown Preview
  var catRail = document.querySelector('.kh-category-rail[data-mega-endpoint]');
  var megaPanel = document.getElementById('kh-mega-panel');
  var megaBody = document.getElementById('kh-mega-body');
  var megaTitle = document.getElementById('kh-mega-title');
  var megaAll = document.getElementById('kh-mega-all');
  if (catRail && megaPanel && megaBody && window.matchMedia('(min-width: 961px)').matches) {
    var megaEndpoint = catRail.getAttribute('data-mega-endpoint');
    var megaTimer = null;
    var megaGeneration = 0;
    catRail.querySelectorAll('[data-mega-cat]').forEach(function (pill) {
      pill.addEventListener('mouseenter', function () {
        clearTimeout(megaTimer);
        var slug = pill.getAttribute('data-mega-cat');
        var name = pill.getAttribute('data-mega-name') || slug;
        var requestGeneration = ++megaGeneration;
        megaTimer = setTimeout(function () {
          if (megaTitle) megaTitle.textContent = name;
          if (megaAll) megaAll.href = pill.href;
          var key = 'mini:' + slug + ':4';
          megaPanel.hidden = false;
          if (restCache[key]) { megaBody.innerHTML = restCache[key]; return; }
          fetch(megaEndpoint + '?category=' + encodeURIComponent(slug) + '&count=4&format=mini')
            .then(function (r) { return r.json(); })
            .then(function (data) {
              if (requestGeneration === megaGeneration && data && typeof data.html === 'string') {
                restCache[key] = data.html;
                megaBody.innerHTML = data.html;
              }
            })
            .catch(function () {});
        }, 160);
      });
    });
    catRail.addEventListener('mouseleave', function () {
      clearTimeout(megaTimer);
      megaGeneration++;
      megaPanel.hidden = true;
    });
  }
})();
