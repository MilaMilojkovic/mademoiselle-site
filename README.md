# Mademoiselle – Custom WordPress Theme

![Cover](assets/mademoiselle-screenshots.png)

**Mademoiselle** is a fully custom-built WordPress theme designed for a modern fashion & lifestyle website.
This project demonstrates how a static UI design can be transformed into a **dynamic, modular, and scalable WordPress theme** using PHP, WordPress core functions, and template hierarchy.

The focus of this project is on **clean architecture, reusable components, and dynamic content rendering**, following WordPress best practices.

---

## Local Preview

**Main website**
http://localhost/mademoiselle

**Admin panel**
http://localhost/mademoiselle/wp-admin

---

## Key Learning Outcomes

- Building a **custom WordPress theme from scratch**
- Understanding **WordPress Template Hierarchy**
- Implementing **The Loop** for dynamic content
- Creating **reusable template parts**
- Working with **custom search functionality**
- Applying **escaping & security best practices**
- Structuring scalable and maintainable theme files
- Integrating **Bootstrap 5 + SCSS** into WordPress

---

## Features

- Modular template structure (`template-parts`)
- Dynamic post listing with thumbnails
- Fully responsive design (Bootstrap 5)
- SCSS architecture for styling
- Optimized and clean code structure
- Secure output with proper escaping functions

---

## Tech Stack

- **WordPress**
- **PHP**
- **Bootstrap 5**
- **SCSS**
- **Responsive**
- **HTML5 / CSS3**
- **JavaScript (jQuery)**

---

## Requirements

- XAMPP (Apache & MySQL)
- PHP **7.2+** (recommended 7.4+)
- MySQL **5.5+** (recommended 8.0+)

---

## Local Setup

### 1. Clone the repository

```

git clone https://github.com/<your-github-username>/mademoiselle.git

```

### 2. Start XAMPP

Start:

- Apache
- MySQL

---

### 3. Move project

Place the project in:

```

C:\xampp\htdocs\mademoiselle

```

### 4. Create database

Open:

```

http://localhost/phpmyadmin

```

Create a new database:

```

mademoiselle_db

```

### 5. Configure WordPress

Edit:

```

wp-config-sample.php

```

Save as:

```

wp-config.php

```

Example configuration:

```

DB_NAME = mademoiselle_db
DB_USER = root
DB_PASSWORD =
DB_HOST = localhost

```

### 6. Run installation

Open:

http://localhost/mademoiselle/wp-admin/install.php

Fill in:

```

Site Title
Username
Password
Email

```

Click "Install WordPress".

### 7. Login to admin panel

Open:

http://localhost/mademoiselle/wp-admin

Login using your credentials.

### 8. Activate theme

Go to:

Appearance → Themes

Activate:

Mademoiselle

### 9. First run (recommended)

After activating the theme:

- Set homepage in Settings → Reading
- Create a navigation menu in Appearance → Menus
- Assign menu location
- Add a few posts with featured images
- Test search functionality

## Screenshots

![Homepage](assets/mademoiselle-homepage-screenshots.png)
![About](assets/mademoiselle-about-screenshots.png)
![Services](assets/mademoiselle-services-screenshots.png)
![Blog](assets/mademoiselle-blog-screenshots.png)
![Contact](assets/mademoiselle-contact-screenshots.png)

---

## Resources

- https://wordpress.org
- https://developer.wordpress.org
- https://wordpress.org/support

---

## License

This project uses WordPress, licensed under the GNU General Public License (GPL).

https://www.gnu.org/licenses/gpl-2.0.html

---

## Author

**Mila Milojkovic**

---

## Notes

This project is part of a personal portfolio focused on **WordPress development and theme customization**, showcasing practical knowledge of building dynamic and reusable web solutions.

---
