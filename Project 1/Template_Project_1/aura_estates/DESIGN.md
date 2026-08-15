---
name: Aura Estates
colors:
  surface: '#fbf9f9'
  surface-dim: '#dbdad9'
  surface-bright: '#fbf9f9'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f5f3f3'
  surface-container: '#efeded'
  surface-container-high: '#e9e8e7'
  surface-container-highest: '#e4e2e2'
  on-surface: '#1b1c1c'
  on-surface-variant: '#44474a'
  inverse-surface: '#303031'
  inverse-on-surface: '#f2f0f0'
  outline: '#75777b'
  outline-variant: '#c5c6ca'
  surface-tint: '#5a5f65'
  primary: '#03060a'
  on-primary: '#ffffff'
  primary-container: '#1a1f24'
  on-primary-container: '#82878d'
  inverse-primary: '#c2c7ce'
  secondary: '#735c00'
  on-secondary: '#ffffff'
  secondary-container: '#fed65b'
  on-secondary-container: '#745c00'
  tertiary: '#050605'
  on-tertiary: '#ffffff'
  tertiary-container: '#1e1f1e'
  on-tertiary-container: '#868685'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dee3ea'
  primary-fixed-dim: '#c2c7ce'
  on-primary-fixed: '#171c21'
  on-primary-fixed-variant: '#42474d'
  secondary-fixed: '#ffe088'
  secondary-fixed-dim: '#e9c349'
  on-secondary-fixed: '#241a00'
  on-secondary-fixed-variant: '#574500'
  tertiary-fixed: '#e3e2e0'
  tertiary-fixed-dim: '#c7c6c5'
  on-tertiary-fixed: '#1a1c1b'
  on-tertiary-fixed-variant: '#464746'
  background: '#fbf9f9'
  on-background: '#1b1c1c'
  surface-variant: '#e4e2e2'
typography:
  display-lg:
    fontFamily: Playfair Display
    fontSize: 64px
    fontWeight: '400'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Playfair Display
    fontSize: 40px
    fontWeight: '400'
    lineHeight: '1.2'
    letterSpacing: -0.01em
  headline-lg:
    fontFamily: Playfair Display
    fontSize: 32px
    fontWeight: '400'
    lineHeight: '1.3'
  headline-md:
    fontFamily: Playfair Display
    fontSize: 24px
    fontWeight: '400'
    lineHeight: '1.4'
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.6'
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '600'
    lineHeight: '1.4'
    letterSpacing: 0.1em
  label-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: '1.4'
    letterSpacing: 0.05em
spacing:
  container-max: 1440px
  gutter: 32px
  margin-desktop: 80px
  margin-mobile: 24px
  stack-lg: 64px
  stack-md: 32px
  stack-sm: 16px
---

## Brand & Style

The design system is rooted in **Modern Minimalism** with a focus on high-end editorial aesthetics. It targets a discerning clientele seeking exclusivity and precision in the UK luxury real estate market. The visual language evokes a sense of architectural permanence, quiet confidence, and heritage.

The UI emphasizes high-quality, full-bleed imagery framed by generous whitespace. Elements are characterized by thin strokes, intentional alignment, and a "less is more" philosophy. Motion should be slow and purposeful, utilizing fades rather than aggressive transitions to maintain a calm, sophisticated atmosphere.

## Colors

The palette is anchored by **Dark Slate (#1A1F24)**, used for primary typography and heavy structural elements to convey authority. **Warm Gold (#D4AF37)** is used sparingly as a high-contrast accent for primary calls to action, active states, and premium signifiers.

Backgrounds utilize an off-white **Alabaster (#F9F8F6)** to reduce eye strain and provide a softer, more expensive feel than pure white. Neutral tones are used for secondary text and subtle borders, ensuring the focus remains on the property photography.

## Typography

This design system employs a classic typographic pairing. **Playfair Display** provides an authoritative, editorial voice for headlines and property titles. It should be set with slightly tighter letter spacing for large displays to enhance its elegance.

**Inter** is the functional workhorse for body copy and metadata. Its neutral, systematic nature ensures high legibility against the more expressive serif headlines. Labels and navigation items utilize Inter in uppercase with increased tracking to create a rhythmic, architectural feel in the interface.

## Layout & Spacing

The layout follows a **Fixed Grid** model on desktop (12 columns) centered within the viewport. To evoke luxury, the system uses "extravagant" margins of 80px on larger screens, forcing the content into a focused vertical column that mimics a high-end magazine.

Vertical rhythm is strictly controlled. Large sections should be separated by `stack-lg` (64px) to allow the design to breathe. On mobile, the grid collapses to 4 columns with reduced margins, but the generous vertical spacing remains to preserve the brand's sense of "calm."

## Elevation & Depth

The design system avoids heavy shadows in favor of **Tonal Layers** and **Low-contrast outlines**. Depth is communicated through subtle shifts in background color (e.g., Alabaster to a very light gray) or 1px borders in a muted neutral hex.

When elevation is required for interactive elements like modals or dropdowns, use "Ambient Shadows"—ultra-diffused, 10-15% opacity shadows with a large blur radius (20px+) and no spread. This creates a soft glow rather than a hard lift, maintaining the minimalist aesthetic.

## Shapes

The shape language is strictly **Sharp (0px)**. Precision and structure are paramount. Rectangular containers and square-edged buttons mirror the lines of modern luxury architecture. 

The only exception to the sharp-edge rule is for small functional icons or user avatars, which may be circular to provide a minor organic counterpoint to the rigid grid. However, all structural UI components—cards, inputs, and primary buttons—must maintain 90-degree corners.

## Components

### Buttons
Primary buttons are solid Dark Slate with White text, or Gold with Dark Slate text for high-priority actions. Secondary buttons use a 1px border (Ghost style) in Dark Slate or Gold with no fill. All buttons feature uppercase label-md typography.

### Input Fields
Inputs are minimalist: a 1px bottom border only, or a very light gray stroke on all sides. Focus states transition the border color to Gold. Labels sit above the field in label-sm styling.

### Property Cards
Cards are borderless with the image taking priority. Content is placed below the image on the off-white background. Use a subtle zoom-in transition on the image when the card is hovered.

### Chips & Tags
Used for property status (e.g., "Sold," "Exclusive"). These should be small, rectangular, and use the label-sm typography. Use a Gold background with Dark Slate text for "Featured" listings.

### Navigation
The header is sticky and transparent, transitioning to a solid Alabaster background on scroll. Links are Inter, uppercase, with a subtle underline animation on hover.