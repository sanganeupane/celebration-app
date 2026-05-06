# Note Stationery Design Guidelines

## Visual concept
- Warm cream paper with soft blush gradients and subtle texture.
- A polished envelope front with matching stamp, seal, and a curved flap.
- A revealed note panel that feels tactile and layered.
- Decorative details should feel elegant, romantic, and handcrafted.

## Color palette
- Primary: #ffb2d3 (soft blush)
- Accent: #c22e6d (deep rose)
- Paper: #fff8f2 (warm cream)
- Shadow: rgba(171, 74, 120, 0.12)
- Border: rgba(255, 189, 202, 0.45)

## Typography
- Headings: serif display style (`Playfair Display`) for romance and refinement.
- Body copy: modern sans-serif (`Poppins`) for readability and gentle contrast.
- Use uppercase labels sparingly for metadata blocks.

## Layout notes
- Use generous padding and soft rounded corners for each stationery surface.
- Keep the envelope centered with a balanced open note below.
- Use a small, elegant button to trigger the open animation.
- Ensure the note detail grid stacks into a single column on mobile.

## Responsive behavior
- On screens < 768px, stack metadata cards vertically.
- Keep the envelope width fluid and centered.
- Preserve enough whitespace so the note remains spacious.

## Asset guidance
- Use vector icons for stamps, hearts, and flourishes.
- Prefer SVG or inline CSS accents for crisp scaling.
- The envelope ROI should be usable as a standalone hero section.

## Integration
- The new stationery section is built into `resources/views/public/celebration_view.blade.php`.
- The design uses custom styles scoped to the stationery section and does not alter existing cards.
- The open interaction toggles `.visible` on the note panel and `.open` on the envelope shell.

## Notes
- Keep the palette consistent with the rest of the celebration page by using the same pink/magenta family.
- The visual treatment is intentionally layered and luminous for a premium stationery impression.
