# Nourished Landscapes — WordPress Theme

Custom WordPress theme for [Nourished Landscapes](https://nourished-landscapes.com) by Doreen Jachmann.

## Theme Files

| File | Purpose |
|------|---------|
| `style.css` | Theme header + all CSS (design system, layout, components) |
| `functions.php` | Theme setup, asset enqueueing, WooCommerce, menus, helpers |
| `header.php` | Site-wide header: nav, logo, mobile drawer |
| `footer.php` | Newsletter section, footer columns, floating CTA, wp_footer |
| `front-page.php` | Homepage — hero, marquee, intro, services, workshops, about, testimonials, partners |
| `page-about.php` | About page — hero, Meet, Timeline, Quals, Homestead, Elements, Testimonials, CTA |
| `index.php` | Blog index / archive / search results |
| `single.php` | Single blog post |
| `page.php` | Generic page template |
| `404.php` | Not Found page |
| `assets/js/main.js` | Nav scroll, mobile drawer, scroll reveal, testimonial slider, smooth scroll |

## Installation

1. Upload the `nourished-landscapes-theme` folder to `wp-content/themes/`
2. Activate in **Appearance → Themes**
3. Set **Reading → Your homepage displays** → "A static page" → select the correct pages
4. Upload your logo at **Appearance → Customize → Site Identity**
5. Register nav menus at **Appearance → Menus** (Primary, Footer–Services, Footer–Learn, Footer–Contact)
6. Install [Advanced Custom Fields](https://www.advancedcustomfields.com/) and add field group for image keys listed below

## Image Field Keys (ACF)

All images fall back to `/assets/images/` placeholder files if ACF is not installed.

### Homepage (front-page.php)
- `hero_background_image`
- `intro_image`
- `service_1_image` — `service_4_image`
- `consult_image`
- `workshops_banner_image`
- `cta_mosaic_1` — `cta_mosaic_4`
- `about_portrait_image`
- `partners_logos_image`

### About Page (page-about.php)
- `about_hero_background` (URL or image object)
- `about_meet_image`
- `homestead_banner_image`
- `homestead_pig_image`
- `el_cold_smokehouse`, `el_nursery`, `el_food_forest`, `el_syntropic`, `el_no_dig`, `el_cabin`, `el_offgrid_kitchen`, `el_hot_smoker`, `el_animals`, `el_spa`, `el_hot_shower`, `el_rocket_heater`, `el_wicking_beds`, `el_hugelkultur`, `el_rotational_grazing`

## WooCommerce

Theme declares full WooCommerce support. Shop pages render inside a `.woocommerce-main.container` wrapper styled to match the design system.

## Compatibility

- WordPress 6.0+
- PHP 8.0+
- WooCommerce 8.0+ (optional)
- Advanced Custom Fields (optional — graceful fallbacks)
