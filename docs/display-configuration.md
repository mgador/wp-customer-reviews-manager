# Display configuration

Open **Customer Reviews → Display Settings** to control marquee behavior. The generic `[customer_reviews]` shortcode deliberately leaves its surrounding presentation to the theme.

## Generic marquee settings

**Desktop Rows**, **Mobile Rows**, **First Row Duration**, and **Second Row Duration** apply to `[customer_reviews]` as well as the legacy renderer.

## Legacy full-section settings

The following text and color settings apply to `[kaia_customer_reviews]`, `kaia_home_after_story`, and the legacy `customer_reviews_section` action. They do not add a wrapper around `[customer_reviews]`.

### Text settings

| Setting | Front-end location |
| --- | --- |
| Eyebrow Text | Small uppercase line above the main heading. It can be left empty. |
| Heading | First line of the main heading. |
| Emphasized Heading | Accent-colored second line of the heading. It can be left empty. |
| Introduction | Supporting paragraph under the heading. It can be left empty. |
| Button Label | Text used by the optional call-to-action button. |
| View More Reviews URL | Destination of the optional button. The button is hidden when the URL is empty. |

### Color settings

**Accent Color** controls the highlighted heading, CTA border and hover state, screenshot labels, initial avatar, and other pink accents. Choose a color with sufficient contrast against white backgrounds.

The Kaia default is `#e93a8b`.

**Background Start Color** controls the color at the top of the complete review section. **Background End Color** controls the color at the bottom.

- Use different colors for a subtle vertical gradient.
- Use the same value in both fields for a solid background.
- The existing Kaia gradient uses `#fff9fc` at the top and `#ffffff` at the bottom.

These settings affect the section background behind both the heading and review cards. Individual review cards remain white for readability.

## Row settings

**Desktop Rows** and **Mobile Rows** accept values from one to three.

- One row produces the shortest section.
- Two rows provide variety without making the section excessively tall and are recommended.
- Three rows are available for websites with many reviews but may extend beyond a typical laptop viewport.

Desktop and mobile values are independent. The responsive layout switches at 900 pixels.

## Speed settings

**First Row Duration** and **Second Row Duration** represent the seconds required for one complete animation loop.

A larger value produces slower movement:

| Duration | Approximate behavior |
| --- | --- |
| 40–60 seconds | Fast |
| 80–120 seconds | Moderate |
| 150–180 seconds | Slow and readable |
| 200–300 seconds | Very slow |

The default durations are 150 seconds for the first row and 160 seconds for the second. Slightly different durations prevent both rows from appearing mechanically synchronized.

The marquee pauses while a visitor hovers over a row, focuses an interactive element, or opens a screenshot. When the operating system’s reduced-motion preference is enabled, automatic movement is disabled and the rows become horizontally scrollable.

## Recommended Kaia configuration

| Setting | Value |
| --- | --- |
| Eyebrow Text | `MULA SA AMING MGA HOMEOWNER` |
| Heading | `Patunay sa magandang buhay,` |
| Emphasized Heading | `hatid ng mga Kaia Homeowners.` |
| Accent Color | `#e93a8b` |
| Background Start Color | `#fff9fc` |
| Background End Color | `#ffffff` |
| Desktop Rows | `2` |
| Mobile Rows | `2` |
| First Row Duration | `150` |
| Second Row Duration | `160` |

After saving, clear any page cache or CDN cache if the front end still shows earlier values.

## Theme styling for the generic shortcode

The component inherits the theme’s font family. A theme can optionally set card accent and text variables on the shortcode’s parent wrapper:

```css
.cbdi-testimonials {
  --customer-reviews-accent: #005596;
  --customer-reviews-text: #202b33;
  --customer-reviews-muted: #65717a;
  background: #f4f7f9;
  color: #202b33;
  font-family: var(--wp--preset--font-family--body);
  padding-block: 5rem;
}
```

The theme remains responsible for the wrapper class, background, headings, and outer spacing.
