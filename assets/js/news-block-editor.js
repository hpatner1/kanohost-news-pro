/**
 * Kanohost News Pro v2.0 — Gutenberg Blocks Editor Script (Zero-Build)
 */
(function (wp) {
  'use strict';

  if (!wp || !wp.blocks || !wp.element || !wp.components || !wp.blockEditor) {
    return;
  }

  var el = wp.element.createElement;
  var registerBlockType = wp.blocks.registerBlockType;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var TextControl = wp.components.TextControl;
  var SelectControl = wp.components.SelectControl;
  var RangeControl = wp.components.RangeControl;
  var ToggleControl = wp.components.ToggleControl;
  var ServerSideRender = wp.serverSideRender;

  registerBlockType('kanohost/news-section', {
    title: 'News Section',
    description: 'Insert a modern editorial news grid, bento hero, carousel, timeline, or dark spotlight band.',
    icon: 'grid-view',
    category: 'widgets',
    supports: { html: false, align: ['wide', 'full'] },
    edit: function (props) {
      var attrs = props.attributes;
      var set = props.setAttributes;
      return el(
        'div',
        useBlockProps(),
        el(
          InspectorControls,
          null,
          el(
            PanelBody,
            { title: 'Grid Template & Style', initialOpen: true },
            el(TextControl, {
              label: 'Section Title',
              value: attrs.title,
              onChange: function (val) { set({ title: val }); }
            }),
            el(SelectControl, {
              label: 'Grid Template',
              value: attrs.layout,
              options: [
                { label: 'Bento Hero Mosaic', value: 'bento' },
                { label: 'Asymmetric 3-Col Magazine', value: 'magazine-3col' },
                { label: 'Featured Split (Lead + Side)', value: 'featured' },
                { label: 'Classic Grid (2-Col)', value: 'grid' },
                { label: 'Balanced Grid (3-Col)', value: 'grid-3col' },
                { label: 'Quick Briefings (4-Col)', value: 'grid-4col' },
                { label: 'Overlay Poster Cards', value: 'overlay' },
                { label: 'Editorial List (Horizontal)', value: 'list' },
                { label: 'Masonry Digest', value: 'masonry' },
                { label: 'Horizontal Carousel Rail', value: 'carousel' },
                { label: 'Live Updates Timeline', value: 'timeline' },
                { label: 'Opinion & Columnists Row', value: 'opinion' },
                { label: 'Compact Numbered List', value: 'compact' },
                { label: 'Split Wide Story Cards', value: 'split-wide' },
                { label: 'Two-Column Editorial Cards', value: 'cards-2' },
                { label: 'Hero Story + Briefing List', value: 'hero-list' },
                { label: 'Photo Mosaic with Headlines', value: 'photo-grid' },
                { label: 'Magazine Mini Digest', value: 'magazine-mini' }
              ],
              onChange: function (val) { set({ layout: val }); }
            }),
            el(SelectControl, {
              label: 'Surface Tone',
              value: attrs.tone,
              options: [
                { label: 'Default Surface', value: 'default' },
                { label: 'Subtle Tinted Band', value: 'subtle' },
                { label: 'Dark Spotlight Band', value: 'dark' }
              ],
              onChange: function (val) { set({ tone: val }); }
            }),
            el(SelectControl, {
              label: 'Width',
              value: attrs.width,
              options: [
                { label: 'Contained', value: 'contained' },
                { label: 'Full Width', value: 'full-width' }
              ],
              onChange: function (val) { set({ width: val }); }
            }),
            el(SelectControl, {
              label: 'Sidebar',
              value: attrs.sidebar,
              options: [
                { label: 'No Sidebar', value: 'none' },
                { label: 'Right Sidebar', value: 'right' },
                { label: 'Left Sidebar', value: 'left' }
              ],
              onChange: function (val) { set({ sidebar: val }); }
            })
          ),
          el(
            PanelBody,
            { title: 'Query & Filtering', initialOpen: false },
            el(TextControl, {
              label: 'Category Slug',
              value: attrs.category,
              onChange: function (val) { set({ category: val }); }
            }),
            el(TextControl, {
              label: 'Tag Slug',
              value: attrs.tag,
              onChange: function (val) { set({ tag: val }); }
            }),
            el(RangeControl, {
              label: 'Number of Posts',
              value: attrs.count,
              min: 1,
              max: 20,
              onChange: function (val) { set({ count: val }); }
            }),
            el(RangeControl, {
              label: 'Offset (Skip Posts)',
              value: attrs.offset || 0,
              min: 0,
              max: 20,
              onChange: function (val) { set({ offset: val }); }
            }),
            el(SelectControl, {
              label: 'Sort By',
              value: attrs.orderby,
              options: [
                { label: 'Latest (Date)', value: 'date' },
                { label: 'Most Commented', value: 'comment_count' },
                { label: 'Recently Modified', value: 'modified' },
                { label: 'Random', value: 'rand' }
              ],
              onChange: function (val) { set({ orderby: val }); }
            }),
            el(TextControl, {
              label: 'Exclude Post IDs (e.g. 12,45)',
              value: attrs.exclude,
              onChange: function (val) { set({ exclude: val }); }
            }),
            el(ToggleControl, {
              label: 'Avoid Duplicate Posts (Dedupe)',
              checked: !!attrs.dedupe,
              onChange: function (val) { set({ dedupe: val }); }
            }),
            el(ToggleControl, {
              label: 'Show Pagination',
              checked: !!attrs.pagination,
              onChange: function (val) { set({ pagination: val }); }
            })
          )
        ),
        el(ServerSideRender, { block: 'kanohost/news-section', attributes: attrs })
      );
    },
    save: function () { return null; }
  });

  registerBlockType('kanohost/newsletter-cta', {
    title: 'Newsletter CTA',
    description: 'Modern email briefing signup banner.',
    icon: 'email-alt',
    category: 'widgets',
    supports: { html: false, align: ['wide', 'full'] },
    edit: function (props) {
      var attrs = props.attributes;
      var set = props.setAttributes;
      return el(
        'div',
        useBlockProps(),
        el(
          InspectorControls,
          null,
          el(
            PanelBody,
            { title: 'Newsletter Banner Settings', initialOpen: true },
            el(TextControl, {
              label: 'Headline',
              value: attrs.headline,
              onChange: function (val) { set({ headline: val }); }
            }),
            el(TextControl, {
              label: 'Description',
              value: attrs.description,
              onChange: function (val) { set({ description: val }); }
            }),
            el(TextControl, {
              label: 'Button Text',
              value: attrs.button_text,
              onChange: function (val) { set({ button_text: val }); }
            }),
            el(TextControl, {
              label: 'Form Action URL',
              value: attrs.action_url,
              onChange: function (val) { set({ action_url: val }); }
            }),
            el(SelectControl, {
              label: 'Style',
              value: attrs.style,
              options: [
                { label: 'Dark', value: 'dark' },
                { label: 'Brand Gradient', value: 'gradient' },
                { label: 'Clean Card', value: 'card' }
              ],
              onChange: function (val) { set({ style: val }); }
            })
          )
        ),
        el(ServerSideRender, { block: 'kanohost/newsletter-cta', attributes: attrs })
      );
    },
    save: function () { return null; }
  });
  registerBlockType('kanohost/category-tabs', {
    title: 'Category Tabs',
    description: 'Interactive topic tabs that load articles without reloading the page.',
    icon: 'index-card',
    category: 'widgets',
    supports: { html: false, align: ['wide', 'full'] },
    edit: function (props) {
      var attrs = props.attributes;
      var set = props.setAttributes;
      return el(
        'div',
        useBlockProps(),
        el(
          InspectorControls,
          null,
          el(
            PanelBody,
            { title: 'Category Tabs Settings', initialOpen: true },
            el(TextControl, { label: 'Title', value: attrs.title, onChange: function (v) { set({ title: v }); } }),
            el(TextControl, { label: 'Category Slugs (comma-separated, blank = top 4)', value: attrs.categories, onChange: function (v) { set({ categories: v }); } }),
            el(RangeControl, { label: 'Posts per Tab', value: attrs.count, min: 1, max: 8, onChange: function (v) { set({ count: v }); } }),
            el(SelectControl, {
              label: 'Columns',
              value: attrs.columns,
              options: [
                { label: '2 Columns', value: 2 },
                { label: '3 Columns', value: 3 },
                { label: '4 Columns', value: 4 }
              ],
              onChange: function (v) { set({ columns: parseInt(v, 10) }); }
            })
          )
        ),
        el(ServerSideRender, { block: 'kanohost/category-tabs', attributes: attrs })
      );
    },
    save: function () { return null; }
  });

  registerBlockType('kanohost/author-strip', {
    title: 'Author Strip',
    description: 'Showcase journalists and columnists with avatars and article counts.',
    icon: 'groups',
    category: 'widgets',
    supports: { html: false, align: ['wide', 'full'] },
    edit: function (props) {
      var attrs = props.attributes;
      var set = props.setAttributes;
      return el(
        'div',
        useBlockProps(),
        el(
          InspectorControls,
          null,
          el(
            PanelBody,
            { title: 'Author Strip Settings', initialOpen: true },
            el(TextControl, { label: 'Title', value: attrs.title, onChange: function (v) { set({ title: v }); } }),
            el(RangeControl, { label: 'Number of Authors', value: attrs.count, min: 1, max: 8, onChange: function (v) { set({ count: v }); } })
          )
        ),
        el(ServerSideRender, { block: 'kanohost/author-strip', attributes: attrs })
      );
    },
    save: function () { return null; }
  });
})(window.wp);
