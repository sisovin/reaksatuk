
# Reaksatuk App for Khmer Unicode

>A modern note-taking and label management app for Khmer Unicode, built with PHP, PDO MySQL, and Tailwind CSS v4.

## System Architecture

- **Backend:** PHP (with PDO for secure MySQL interactions)
- **Frontend:** Tailwind CSS v4 (utility-first CSS framework)
- **Database:** MySQL/MariaDB

## Features

- User authentication and profile management
- Create, edit, pin, archive, and delete notes
- Dynamic label creation, editing, and color customization
- Inline note editing (Google Keep-style)
- Khmer Unicode support throughout UI and database
- Responsive design with Tailwind CSS
- Avatar upload and display
- Sidebar, header, and footer components
- CRUD operations for notes and labels

## Project Structure

```
reaksatuk/
├── assets/
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── includes/
│   ├── config.php
│   ├── functions.php
│   ├── labels.php
│   ├── notes.php
│   ├── auth.php
│   ├── schema.sql
├── pages/
│   ├── index.php
│   ├── create_note.php
│   ├── labels.php
│   ├── login.php
│   ├── register.php
│   ├── update_note.php
├── partials/
│   ├── header.php
│   ├── footer.php
│   ├── sidebar.php
│   ├── note_card.php
├── input.css
├── package.json
├── README.md
└── index.html
```

## Database Schema

See `includes/schema.sql` for full table definitions and sample data. Key tables:

- `users`: User accounts, authentication, avatar
- `notes`: Note data, color, pin/archive/delete status
- `labels`: User-defined labels with color
- `note_labels`: Many-to-many relationship between notes and labels

## Setup Instructions

1. **Clone the repository:**
	```sh
	git clone https://github.com/sisovin/reaksatuk.git
	cd reaksatuk
	```
2. **Install dependencies:**
	- Tailwind CSS: See `package.json` and run `npm install`
	- Compile CSS: `npx tailwindcss -i ./input.css -o ./assets/css/app.css --watch`
3. **Configure database:**
	- Import `includes/schema.sql` into your MySQL/MariaDB server
	- Update `includes/config.php` with your DB credentials
4. **Run locally:**
	- Use XAMPP, MAMP, or similar to serve PHP files
	- Access via `http://localhost/reaksatuk/pages/index.php`

## Khmer Unicode Support

- All UI elements, forms, and database fields are designed for Khmer Unicode compatibility.
- Tailwind CSS ensures proper font rendering and responsive layout for Khmer text.

## Contributing

Pull requests and issues are welcome! For questions, contact [sisovin](https://github.com/sisovin).

## License

MIT License


