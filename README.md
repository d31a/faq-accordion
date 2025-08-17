# FAQ Accordion

A lightweight WordPress plugin to display FAQs in an accessible accordion format.  
Built with progressive enhancement — works without JavaScript, enhanced with JS when available.

👉 [Live Example](https://benbagley.io/custom-accordion-faq-shortcode-plugin/)

## Features

- Shortcode-based: `[faq_accordion]` with `[faq_item]` children
- Behaviour classes for flexibility:
  - `first-item-open` — expand the first item by default
  - `close-on-open` — opening one item closes the others
- Accessible markup with ARIA roles/attributes
- Minimal CSS & JS, only loaded when the shortcode is used
- Lists, buttons, and other HTML elements can be used within accordion items

## Installation

1. Upload the plugin folder to `/wp-content/plugins/`
2. Activate the plugin through the WordPress admin panel
3. Use the `[faq_accordion]` shortcode in posts or pages
4. Nest the questions and answers in `[faq_item]` shortcodes.
5. Set the question in the q parameter.
6. Set the answer in the content between an opening and closing `[faq_item]` shortcode.

## Usage

Basic example:

```shortcode
[faq_accordion]
  [faq_item q="What is Lorem Ipsum?"]
    Lorem Ipsum is dummy text used in printing and typesetting.
  [/faq_item]

  [faq_item q="Where does it come from?"]
    It has roots in classical Latin literature from 45 BC.
  [/faq_item]
[/faq_accordion]
```
