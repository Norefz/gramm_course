---
name: GramCourse
description: Indonesian digital skills courses presented through a bold handbill visual system.
colors:
  course-navy: "#1e293b"
  panel-navy: "#172235"
  navbar-blue: "#3653c7"
  course-blue: "#1f4fa3"
  action-blue: "#2563eb"
  handbill-red: "#e8452c"
  ticket-yellow: "#f5d64c"
typography:
  display:
    fontFamily: "Urbanist, ui-sans-serif, system-ui, sans-serif"
  body:
    fontFamily: "Outfit, ui-sans-serif, system-ui, sans-serif"
rounded:
  none: "0px"
spacing:
  compact: "12px"
  section: "28px"
  spacious: "48px"
---

# Design System: GramCourse

## Overview

**Creative North Star: "Fillmore Handbill on GramCourse Blue"**

GramCourse keeps its existing navy and blue interface as the main visual field. The Fillmore Handbill direction appears through decisive course headlines, compact red or yellow print marks, and real course information treated as the main visual material. The system stays energetic while course names, tags, instructor, and price remain easy to scan.

Use the established blue surfaces across the site. Reserve red and yellow for compact handbill accents; avoid large paper or yellow sections. Course imagery and product data carry the story. Keep the product's Indonesian language and actual course details intact.

**Key Characteristics:**

- Navy and blue fields with small red and yellow accents.
- Urbanist display lettering paired with readable Outfit body text.
- Rounded blue surfaces with compact handbill accents.
- Real course content takes priority over decorative treatments.

## Colors

The palette uses GramCourse navy and blue as its base, with red and yellow as print accents.

### Primary

- **Course Navy** (#1e293b): Main page background.
- **Panel Navy** (#172235): Secondary dark surfaces.
- **Navbar Blue** (#3653c7): Brand navigation and closing CTA field.
- **Course Blue** (#1f4fa3): Course cards and featured course panel.
- **Action Blue** (#2563eb): Primary action color.
- **Handbill Red** (#e8452c): Compact labels and small accents.
- **Ticket Yellow** (#f5d64c): Ratings and small high-salience marks on blue fields.

### Neutral

**The Blue Field Rule.** Build clear blocks from course navy, panel navy, navbar blue, and course blue. Reserve red and yellow for compact accents with strong contrast against blue.

## Typography

**Display / Body Fonts:** Urbanist for display; Outfit for body and course data. Urbanist keeps homepage headings consistent with the rest of GramCourse; Outfit keeps longer reading and compact metadata clear.

### Hierarchy

- **Display** (bold, fluid 3rem–5.4rem): Large sentence-case headlines; use scale and line breaks to create handbill energy.
- **Body** (Outfit, 16px with 28px line-height at the handbill introduction): Explanations and course descriptions.
- **Label** (Outfit, bold uppercase, 10–12px, tracked): Tags, eyebrows, and compact printed metadata; keep labels legible and secondary to course names.

## Layout

The homepage hero pairs a left-aligned learning promise and two distinct actions with a right-side collage built from real course covers and catalog details. The featured course gets the largest image; supporting courses appear in smaller image and detail panels. Show actual learning outcomes, teacher, schedule, and price where available so a student can compare a course before opening it. Follow the course list with a curriculum preview drawn from real lesson titles, then answer common enrollment questions. Keep the panels rounded and blue, with the existing navy page as their ground. At medium widths, balance copy and collage as two columns; on narrow screens, stack the copy first, then the featured cover and supporting course panels. Let the next content block enter naturally rather than forcing a fixed viewport composition.

At widths up to 767px, stack the feature content, preserve readable gutters, and keep navigation usable without horizontal overflow. Maintain visible keyboard focus with a 3px outline and 4px offset; the homepage uses handbill red for its focus outline.

## Shapes

Use rounded section surfaces, rounded course cards, and smaller rounded controls. Keep corner sizes distinct by hierarchy: about 26px for sections, 20–22px for course panels, and 12px for controls. Avoid full-page cream/yellow blocks and paper-texture effects on the blue homepage.

## Do's and Don'ts

### Do:

- **Do** use blue as the main field: navy `#1e293b`, panel `#172235`, navbar `#3653c7`, and cards `#1f4fa3`.
- **Do** use Urbanist display and Outfit for readable copy and course data.
- **Do** keep yellow and red to compact accents.
- **Do** use modern rounded corners with larger radii on sections and smaller radii on controls.
- **Do** keep course details and real imagery more prominent than decoration.
- **Do** retain responsive stacking and a clearly visible keyboard focus outline.

### Don't:

- **Don't** add large paper or yellow sections that fight the blue application background.
- **Don't** use yellow for small text on light surfaces.
- **Don't** flatten all panels into square boxes or give every element the same radius.
- **Don't** shrink course information or body copy to make room for ornamental display elements.
