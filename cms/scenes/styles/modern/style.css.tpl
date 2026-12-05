{literal}/* Modern scene element styles. Local assets only, theme tokens with fallbacks. */
.type_button.style_glass,
.type_switch.style_glass,
.type_mode.style_glass,
.type_nav.style_glass,
.type_navgo.style_glass,
.type_informer.style_glass,
.type_warning.style_glass,
.type_html.style_glass,
.type_img.style_glass {
 box-sizing: border-box;
 min-width: 0;
 border-radius: 14px;
 border: 1px solid rgba(255, 255, 255, 0.55);
 background-color: rgba(255, 255, 255, 0.62);
 box-shadow: 0 8px 24px var(--mj-color-shadow-subtle, rgba(0, 0, 0, 0.12));
 backdrop-filter: blur(8px);
 -webkit-backdrop-filter: blur(8px);
 color: var(--mj-color-fg, #333333);
 transition: background-color 160ms ease, box-shadow 160ms ease, transform 160ms ease;
}

.type_button.style_flat,
.type_switch.style_flat,
.type_mode.style_flat,
.type_nav.style_flat,
.type_navgo.style_flat,
.type_informer.style_flat,
.type_warning.style_flat,
.type_html.style_flat,
.type_img.style_flat {
 box-sizing: border-box;
 min-width: 0;
 border-radius: 8px;
 border: 1px solid var(--mj-color-border, #dddddd);
 background-color: var(--mj-color-surface, #f5f5f5);
 color: var(--mj-color-fg, #333333);
 box-shadow: 0 1px 2px var(--mj-color-shadow-subtle, rgba(0, 0, 0, 0.075));
 transition: background-color 160ms ease, border-color 160ms ease;
}

.type_button.style_outline,
.type_switch.style_outline,
.type_mode.style_outline,
.type_nav.style_outline,
.type_navgo.style_outline,
.type_informer.style_outline,
.type_warning.style_outline,
.type_html.style_outline,
.type_img.style_outline {
 box-sizing: border-box;
 min-width: 0;
 border-radius: 10px;
 border: 2px solid var(--mj-color-link, #26648f);
 background-color: rgba(0, 0, 0, 0.12);
 color: var(--mj-color-fg, #333333);
 box-shadow: 0 0 12px rgba(38, 100, 143, 0.25);
 transition: box-shadow 160ms ease, border-color 160ms ease;
}

[data-theme="dark"] .type_button.style_glass,
[data-theme="dark"] .type_switch.style_glass,
[data-theme="dark"] .type_mode.style_glass,
[data-theme="dark"] .type_nav.style_glass,
[data-theme="dark"] .type_navgo.style_glass,
[data-theme="dark"] .type_informer.style_glass,
[data-theme="dark"] .type_warning.style_glass,
[data-theme="dark"] .type_html.style_glass,
[data-theme="dark"] .type_img.style_glass {
 background-color: rgba(45, 45, 45, 0.62);
 border-color: rgba(255, 255, 255, 0.16);
 color: var(--mj-color-fg, #eeeeee);
}

[data-theme="dark"] .type_button.style_flat,
[data-theme="dark"] .type_switch.style_flat,
[data-theme="dark"] .type_mode.style_flat,
[data-theme="dark"] .type_nav.style_flat,
[data-theme="dark"] .type_navgo.style_flat,
[data-theme="dark"] .type_informer.style_flat,
[data-theme="dark"] .type_warning.style_flat,
[data-theme="dark"] .type_html.style_flat,
[data-theme="dark"] .type_img.style_flat {
 background-color: var(--mj-color-surface, #2d2d2d);
 border-color: var(--mj-color-border, #444444);
 color: var(--mj-color-fg, #eeeeee);
}

[data-theme="dark"] .type_button.style_outline,
[data-theme="dark"] .type_switch.style_outline,
[data-theme="dark"] .type_mode.style_outline,
[data-theme="dark"] .type_nav.style_outline,
[data-theme="dark"] .type_navgo.style_outline,
[data-theme="dark"] .type_informer.style_outline,
[data-theme="dark"] .type_warning.style_outline,
[data-theme="dark"] .type_html.style_outline,
[data-theme="dark"] .type_img.style_outline {
 border-color: var(--mj-color-link, #9ecf15);
 box-shadow: 0 0 12px rgba(158, 207, 21, 0.25);
}

.mj-slideshow {
 position: relative;
 width: 100%;
 height: 100%;
 min-height: 80px;
 overflow: hidden;
 border-radius: 12px;
 background-color: var(--mj-color-surface, #f5f5f5);
}

.mj-slideshow .mj-slide {
 position: absolute;
 inset: 0;
 width: 100%;
 height: 100%;
 opacity: 0;
 animation: mj-slide-fade var(--mj-slide-duration, 20s) infinite;
}

.mj-slideshow-fit-cover .mj-slide { object-fit: cover; }
.mj-slideshow-fit-contain .mj-slide { object-fit: contain; }

@keyframes mj-slide-fade {
 0%, 100% { opacity: 0; }
 4%, 24% { opacity: 1; }
}

.mj-progress {
 position: relative;
 box-sizing: border-box;
 width: 100%;
 min-width: 0;
 min-height: 44px;
 border-radius: 999px;
 background-color: var(--mj-color-surface, #f5f5f5);
 border: 1px solid var(--mj-color-border, #dddddd);
 overflow: hidden;
}

.mj-progress-fill {
 height: 100%;
 min-height: 44px;
 border-radius: inherit;
 transition: width 300ms ease;
}

.mj-progress-label {
 position: absolute;
 top: 50%;
 left: 12px;
 transform: translateY(-50%);
 font-size: 12px;
 color: var(--mj-color-fg, #333333);
 text-shadow: 0 1px 2px var(--mj-color-shadow-subtle, rgba(0, 0, 0, 0.12));
}

[data-theme="dark"] .mj-progress {
 background-color: var(--mj-color-surface, #2d2d2d);
 border-color: var(--mj-color-border, #444444);
}

@media (prefers-reduced-motion: reduce) {
 .type_button.style_glass, .type_switch.style_glass, .type_mode.style_glass,
 .type_nav.style_glass, .type_navgo.style_glass, .type_informer.style_glass,
 .type_warning.style_glass, .type_html.style_glass, .type_img.style_glass,
 .mj-progress-fill { transition: none !important; }
 .mj-slideshow .mj-slide { animation: none; opacity: 1; }
}
{/literal}