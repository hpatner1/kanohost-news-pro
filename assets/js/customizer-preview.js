/**
 * Kanohost News Pro — Customizer Live Preview
 */
(function () {
  'use strict';

  if (typeof wp === 'undefined' || !wp.customize) {
    return;
  }

  var root = document.documentElement;
  var colorMap = {
    'kh_news_settings[primary_color]': '--kh-primary',
    'kh_news_settings[accent_color]': '--kh-accent',
    'kh_news_settings[navy_color]': '--kh-navy',
    'kh_news_settings[bg_color]': '--kh-bg'
  };

  Object.keys(colorMap).forEach(function (settingId) {
    wp.customize(settingId, function (value) {
      value.bind(function (newVal) {
        if (newVal) {
          root.style.setProperty(colorMap[settingId], newVal);
        }
      });
    });
  });

  wp.customize('kh_news_settings[breaking_text]', function (value) {
    value.bind(function (newVal) {
      var el = document.querySelector('.kh-breaking-text');
      if (el) el.textContent = newVal;
    });
  });

  wp.customize('kh_news_settings[footer_copyright]', function (value) {
    value.bind(function (newVal) {
      var el = document.querySelector('.kh-footer-copyright');
      if (el) {
        var year = new Date().getFullYear();
        var site = el.getAttribute('data-site') || '';
        el.textContent = (newVal || '').replace('{year}', year).replace('{site}', site);
      }
    });
  });
})();
