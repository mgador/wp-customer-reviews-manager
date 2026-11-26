# Display configuration

Open **Customer Reviews → Display Settings** to control marquee behavior. The plugin deliberately leaves headings, typography, backgrounds, colors, spacing, and CTA buttons to the active theme or page builder.

## Row settings

**Desktop Rows** and **Mobile Rows** accept values from one to three.

- One row produces the shortest section.
- Two rows provide variety without making the section excessively tall and are recommended.
- Three rows are available for websites with many reviews but may extend beyond a typical laptop viewport.

Desktop and mobile values are independent. The responsive layout switches at 900 pixels.

On desktop, each row stays centered while all of its cards fit the available width. Rows start scrolling when their cards overflow, including when the page builder uses a narrow container. The plugin checks the fit again when the layout resizes.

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

## Theme-owned presentation

Create the outer section with the theme, block editor, or page builder, then place `[customer_reviews]` inside it. The component inherits the surrounding font family.

A theme can optionally define card colors through CSS custom properties:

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

A typical page-builder structure is:

```text
Section or Group controlled by the website
├── Eyebrow text
├── Heading
├── Introduction
├── [customer_reviews]
└── Optional CTA button
```

## Legacy Kaia compatibility

The legacy `[kaia_customer_reviews]` shortcode and `customer_reviews_section` action can still read presentation options retained during migration. Those presentation options are intentionally not exposed on fresh installations. New websites should use `[customer_reviews]` and style its wrapper through the theme.
