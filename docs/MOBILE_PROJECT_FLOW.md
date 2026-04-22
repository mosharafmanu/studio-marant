# Mobile Project Flow

This note documents the implemented mobile behavior for the Studio Marant landing, home reveal, and single project pages.

The mobile breakpoint for this behavior is:

```css
@media only screen and (max-width: 767px)
```

Main files:

- `front-page.php`
- `single-project.php`
- `assets/js/scripts.js`
- `style.css`

## Home Reveal

After the landing page reveals into the homepage:

- The left column keeps the vertical project image scroll.
- The right column shows the Studio Marant logo area and the mobile menu button.
- Clicking a project image opens a project overview panel.
- The project overview shows:
  - project featured image on the left
  - project short title/name and year on the right
  - a `See More` link/button
- While the project overview is open, the background project scroll should pause.
- The mobile project overview does not use hover behavior.
- The project image and `See More` both link to the project single page.

Relevant selectors and attributes:

- `.home-mobile-project-preview`
- `.home-mobile-project-preview__image-wrap`
- `[data-home-mobile-project-preview]`
- `[data-home-mobile-project-image-link]`
- `[data-entry-reveal]`
- `.is-mobile-project-preview-open`

## From Home To Single Project

From the home project overview:

- Clicking the project image should open the selected project single page.
- Clicking `See More` should also open the selected project single page.
- The single project page should start on the gallery step, not directly on the content/details step.
- No query string is needed for the default gallery step. The single project page starts with `is-mobile-gallery-step`.

## Single Project: Gallery Step

The first mobile state of the single project page is the gallery step.

It should show:

- project short title/name and year at the top
- project gallery in the middle
- gallery scrolling horizontally
- gallery auto-scrolls horizontally every 5 seconds
- bottom actions:
  - `Back to Projects`
  - `Read More`
  - `Menu`

Clicking a gallery image should open the full-image step.

There should be no hover preview behavior on mobile.

Important implementation details:

- The desktop centered carousel is skipped on mobile for the single project gallery with `data-mobile-native-scroll="true"`.
- Mobile gallery autoplay is handled in `assets/js/scripts.js` with native `scrollBy()`.
- The autoplay only runs while the page has `is-mobile-gallery-step`.
- The autoplay pauses/stops when entering the image step or details step.
- The repeated gallery lists remain available on mobile so autoplay has enough horizontal content and does not hit a blank end.

Relevant selectors and attributes:

- `.single-project-page`
- `.single-project-gallery`
- `.single-project-mobile-header`
- `.single-project-mobile-actions`
- `[data-single-project]`
- `[data-single-project-preview-trigger]`
- `data-mobile-native-scroll="true"`
- `.is-mobile-gallery-step`

## Single Project: Full-Image Step

The full-image step should keep the same page frame:

- project short title/name and year at the top
- selected image displayed as a fixed overlay/page-step
- bottom actions:
  - `Back to Projects`
  - `Read More`
  - `Menu`

This is an image-focused state. It should not show the project text content.

Important implementation details:

- The selected image is rendered through `.single-project-preview`.
- On mobile this preview is fixed, not normal document flow.
- The preview should cover the page area between the fixed top title/year and fixed bottom actions.
- The gallery is hidden while `is-mobile-image-step` is active.
- This mobile image step is click/tap based. Desktop hover preview behavior should not run on mobile.

Relevant selectors and attributes:

- `.single-project-preview`
- `.single-project-preview__image`
- `.single-project-preview__image-wrap`
- `.is-mobile-image-step`
- `.is-preview-active`

## Single Project: Details Step

Clicking `Read More` from either the gallery step or the full-image step should show the details step.

It should show:

- project short title/name and year at the top
- project detail date
- project location
- default editor content
- featuring list, when available
- bottom actions:
  - `Back to Projects`
  - `Close`
  - `Menu`

Clicking `Close` should return to the gallery/image state instead of leaving the project page.

Important implementation details:

- The details step is rendered through the existing `.single-project-content`.
- On mobile this content is fixed and scrollable, like a page-step overlay.
- The gallery and image preview are hidden while `is-mobile-details-step` is active.
- `Read More` stores the previous visual step before opening details.
- `Close` returns to the previous visual step:
  - gallery, if details opened from gallery
  - image, if details opened from the full-image step and an image is still selected

Relevant selectors and attributes:

- `.single-project-content`
- `[data-single-project-read-more]`
- `[data-single-project-close]`
- `.is-mobile-details-step`

## Implementation Contract

- Desktop behavior should stay separate from the mobile step flow.
- Mobile should use explicit state classes on the single project page:
  - `is-mobile-gallery-step`
  - `is-mobile-image-step`
  - `is-mobile-details-step`
- JavaScript should only switch mobile states and selected image data.
- CSS should control visibility and layout for each mobile state.
- The single project mobile gallery should be horizontal, even though the homepage mobile project strip scrolls vertically.
- Mobile project interactions should be click/tap based, not hover based.
- The single project top title/year and bottom actions should stay fixed during image and details steps.
- `Menu` on the single project page uses a mobile overlay and toggles `.is-mobile-menu-open`.
- Do not make the mobile full-image step appear below the carousel. It must remain a fixed overlay/page-step.
- Do not make the mobile details step appear below the carousel. It must remain a fixed scrollable overlay/page-step.
