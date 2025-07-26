# Nurul Asna Islamic Boarding School — Portfolio Website

A modern, responsive portfolio and informational website for Nurul Asna Islamic Boarding School. Built with HTML, CSS, JavaScript, and PHP for backend email handling, this project is designed for organizational clarity, accessibility, and professional presentation.

## Features
- **Fully Responsive Design:** Seamless experience across desktop, tablet, and mobile devices.
- **Modern UI/UX:** Clean layout, intuitive navigation, and visually engaging elements.
- **Dynamic Contact Form:** AJAX-powered form with PHP backend using PHPMailer for secure SMTP email delivery (Gmail/App Password compatible).
- **Gallery & Information Sections:** Showcase activities, documentation, and institutional information.
- **CDN-Served Vendor Assets:** All third-party libraries (Bootstrap, Swiper, Glightbox, AOS, etc.) are loaded via CDN for optimal performance and easy maintenance.
- **Accessibility:** Designed with accessibility and usability best practices in mind.

## Tech Stack
- **Frontend:** HTML5, CSS3, Vanilla JavaScript, Bootstrap 5
- **Backend:** PHP 7.4+, PHPMailer (via Composer)
- **Deployment:** Compatible with any PHP-enabled hosting provider (cPanel, Plesk, Vercel with PHP adapter, etc.)
- **Version Control:** Git & GitHub

## Folder Structure
```
├── index.html              # Main landing page
├── assets/
│   ├── css/
│   │   └── main.css        # Main stylesheet
│   ├── js/
│   │   └── main.js         # Main JavaScript (UI, AJAX)
│   └── img/                # Images and icons
├── forms/
│   └── contact.php         # PHP mail handler (requires Composer & PHPMailer)
├── vendor/                 # Composer dependencies (PHPMailer)
├── composer.json           # Composer config
├── composer.lock           # Composer lockfile
├── README.md               # Project documentation
├── .gitignore              # Git ignore rules
```

## Deployment Guide

### 1. Push to GitHub
- Initialize a Git repository and push all necessary files (excluding those in `.gitignore`).

### 2. Deploy to Any PHP-Enabled Hosting Provider
- Use your hosting provider's Git deployment feature, SSH, or upload files manually via control panel.
- Ensure the `vendor/` directory (created by running `composer install`) is present for PHPMailer functionality.
- Configure SMTP credentials as environment variables or securely in `forms/contact.php`.
- Set up your custom domain and SSL via your hosting provider.

### 3. Custom Domain & Auto-Deploy
- Most modern PHP hosting providers support custom domains and GitHub auto-deploy.
- Refer to your hosting provider's documentation for connecting your domain and enabling GitHub integration.

## Contact Form Notes
- The contact form requires PHP and Composer dependencies (PHPMailer).
- For static hosting (e.g., GitHub Pages), the contact form will not function.
- SMTP credentials (such as Gmail App Password) should be set securely, preferably using environment variables for production.
- Ensure compliance with privacy and data protection regulations when handling user data.

## Credits
- **UI Base:** [BootstrapMade](https://bootstrapmade.com/)
- **Customization & Backend:** [ustadzCoding-dev](https://www.instagram.com/afrizalilza?igsh=MWE5ZWpsNjd0YnVrOQ==)
- **Icons & Libraries:** [Bootstrap Icons](https://icons.getbootstrap.com/), [Swiper](https://swiperjs.com/), [Glightbox](https://glightbox.mcstudios.com/), [AOS](https://michalsnik.github.io/aos/), [Isotope](https://isotope.metafizzy.co/), [ImagesLoaded](https://imagesloaded.desandro.com/) (all via CDN)

---

> For questions, improvements, or collaboration, please submit an issue or pull request on GitHub.
