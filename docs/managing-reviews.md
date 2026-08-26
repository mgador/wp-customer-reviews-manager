# Managing reviews

Customer reviews are managed under **WordPress Dashboard → Customer Reviews**.

## Review fields

| Field | Required | Purpose |
| --- | --- | --- |
| Customer name | Yes | The WordPress title field and the name shown on the card. A review without a name stays in draft. |
| Review Text | Recommended | The testimonial text shown on a designed card. Plain text and line breaks are supported. |
| Community / Project | No | A free-text location, branch, community, product, service, or project label. |
| Rating | No | A rating from one to five stars. The default is five. |
| Review Source | No | Facebook, Messenger, email, website, SMS, or another source. |
| Original Review URL | No | A public `http` or `https` link to the original review. Facebook links display as **View on Facebook**. |
| Review Date | No | The date associated with the customer’s original review. |
| Display Type | Yes | Designed card, original screenshot, or both. |
| Customer Photo | No | A profile or customer image displayed as a circular photo. |
| Original Review Screenshot | No | An image of the original feedback that visitors can open at full size. |
| Featured on Homepage | Yes for display | Controls whether the published review is included in the marquee query. |
| Permission obtained | Strongly recommended | Records that the website has permission to publish the testimonial. |

## Display types

### Designed Review Card

Shows the rating, review text, customer photo or initial, customer name, project label, source, date, and optional original-review link.

### Original Screenshot

Shows the uploaded screenshot as the card. Visitors can select it to open the original image in a full-size modal. If no screenshot is available, the plugin falls back to the designed card.

### Both

Shows the designed card and adds a **View Original Feedback** button when a screenshot exists.

## Photos and screenshots

Use WordPress’s Media Library selector inside the review form. The plugin accepts WordPress-supported image formats and explicitly permits WebP.

For screenshots:

- Crop or redact private information before uploading.
- Check for phone numbers, email addresses, home addresses, private Messenger details, order information, and account identifiers.
- Upload the clearest available original because the modal uses the full-size attachment.
- Use a meaningful customer name; WordPress derives the screenshot alternative text from it.

For customer photos, use a square image when possible. The front end crops the image into a circle with `object-fit: cover`.

## Publishing checklist

Before publishing a review, confirm that:

- The customer name is present.
- The text and rating match the source material.
- Private information has been removed from screenshots.
- The original-review URL is public and correct.
- Permission to publish has been obtained.
- **Featured on Homepage** is selected if the review should appear in the section.
