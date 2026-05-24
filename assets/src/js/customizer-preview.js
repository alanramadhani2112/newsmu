(function (api, config) {
  if (!api || !config) {
    return;
  }

  const optionName = config.option || 'newsmu_v2_options';
  const root = document.documentElement;
  const schemes = config.schemes || {};
  const fonts = config.fonts || {};
  const defaultScheme = schemes['muhammadiyah-default'] || {};

  const settingId = (path) => `${optionName}[${path}]`;

  const readSetting = (path, fallback = '') => {
    const setting = api(settingId(path));
    return setting ? setting.get() : fallback;
  };

  const bind = (path, callback) => {
    api(settingId(path), (value) => {
      value.bind(callback);
    });
  };

  const setVar = (name, value) => {
    if (value !== undefined && value !== null && value !== '') {
      root.style.setProperty(name, value);
    }
  };

  const updateColors = () => {
    const schemeName = readSetting('brand.color_scheme', 'muhammadiyah-default');
    const scheme = schemeName === 'custom' ? defaultScheme : (schemes[schemeName] || defaultScheme);

    setVar('--nm-color-primary', schemeName === 'custom' ? readSetting('brand.primary_color', scheme.primary) : scheme.primary);
    setVar('--nm-color-secondary', schemeName === 'custom' ? readSetting('brand.secondary_color', scheme.secondary) : scheme.secondary);
    setVar('--nm-color-accent', schemeName === 'custom' ? readSetting('brand.accent_color', scheme.accent) : scheme.accent);
    setVar('--nm-color-ink', scheme.ink);
    setVar('--nm-color-muted', scheme.muted);
    setVar('--nm-color-border', scheme.border);
    setVar('--nm-color-surface', scheme.surface);
    setVar('--nm-color-background', scheme.background);
  };

  const updateFonts = () => {
    setVar('--nm-font-body', fonts[readSetting('brand.body_font', 'system')] || fonts.system);
    setVar('--nm-font-heading', fonts[readSetting('brand.heading_font', 'system')] || fonts.system);
    setVar('--nm-font-arabic', fonts.arabic);
  };

  const updateLayout = () => {
    const width = parseInt(readSetting('layout.container_width', 1180), 10);
    const radius = parseInt(readSetting('layout.border_radius', 8), 10);

    setVar('--nm-container', `${Math.min(Math.max(width || 1180, 960), 1440)}px`);
    setVar('--nm-radius', `${Math.min(Math.max(radius || 8, 0), 16)}px`);
  };

  const updateIdentity = () => {
    const logoHeight = parseInt(readSetting('identity.logo_max_height', 64), 10);

    setVar('--nm-logo-max-height', `${Math.min(Math.max(logoHeight || 64, 32), 120)}px`);
  };

  const updateCopyright = (value) => {
    const node = document.querySelector('.nm-footer__legal span:first-child, .nm-footer__bottom div');
    if (node) {
      node.textContent = `\u00a9 ${new Date().getFullYear()} ${value || ''}`.trim();
    }
  };

  [
    'brand.color_scheme',
    'brand.primary_color',
    'brand.secondary_color',
    'brand.accent_color'
  ].forEach((path) => bind(path, updateColors));

  [
    'brand.body_font',
    'brand.heading_font'
  ].forEach((path) => bind(path, updateFonts));

  [
    'layout.container_width',
    'layout.border_radius'
  ].forEach((path) => bind(path, updateLayout));

  bind('identity.logo_max_height', updateIdentity);
  bind('footer.copyright_text', updateCopyright);
})(window.wp && window.wp.customize, window.NewsMuV2Customizer);
