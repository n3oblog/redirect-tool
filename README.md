# Redirect Tool

A lightweight, minimalist WordPress plugin for creating permanent short redirect links with an automatic 6-character alphanumeric code (`A–Z`, `a–z`, `0–9`), a 5-second countdown screen, and a direct transition button.

## Features

- **Automatic Code Generation:** Creates unique, case-sensitive 6-character codes (`0–9`, `a–z`, `A–Z`) for every target URL.
- **5-Second Countdown Page:** Displays a clean, distraction-free waiting screen (`5 → 4 → 3 → 2 → 1 → 0`) before redirecting automatically.
- **Instant Action Button:** Includes a direct "Go to link" button for users who prefer not to wait.
- **Zero Theme Overhead:** Renders the waiting page independently without loading heavy WordPress theme assets.
- **SEO-Friendly:** Automatically sends `X-Robots-Tag: noindex, nofollow` headers and meta tags to prevent search engines from indexing intermediate redirect pages.
- **Admin Management:** Simple interface under **Tools → Redirects** to generate, copy, and delete links.

## File Structure

```text
redirect-tool/
├── redirect-tool.php   # Main plugin file, admin hooks, and redirect handler
├── admin-page.php      # WordPress admin dashboard UI template
├── wait-page.php       # Minimalist countdown waiting page template
└── README.md           # Documentation
```

## Installation

1. Download or clone this repository into your WordPress plugins directory:
   ```bash
   git clone https://github.com /path/to/wordpress/wp-content/plugins/redirect-tool
   ```
2. Log in to your WordPress Admin Panel.
3. Navigate to **Plugins → Installed Plugins** and activate **Redirect Tool**.

## Usage

1. Go to **Tools → Redirects** in the WordPress admin menu.
2. Enter the target URL (must start with `http://` or `https://`) and click **Generate Link**.
3. Copy the generated short link (`https://yourdomain.com`) from the table below.
4. When a visitor opens the link, a 5-second countdown starts and automatically redirects to the destination URL (or immediately upon clicking the button).

## Requirements

- WordPress 6.0 or higher
- PHP 7.4 or higher (tested up to PHP 8.4)

## License

This project is open-source and available under the [GPLv2 or later](https://gnu.org) license.
