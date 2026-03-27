# Chattr — Real-time Chat App
**Student:** TAKU TABESSEM STEFF  
**Project:** Real-time Chat App (PHP + MySQL)

---

## How "real-time" works in this project

The chat page uses this one HTML tag inside `<head>`:

```html
<meta http-equiv="refresh" content="3">
```

This tells the browser to reload the page every 3 seconds.
On each reload, PHP runs a fresh SQL query and shows the latest messages.
No JavaScript, no AJAX — just PHP and HTML, exactly what was taught in class.

---

## Files

| File | Screen |
|---|---|
| `index.php` | Login |
| `register.php` | Register |
| `chat_list.php` | Chat List |
| `chat.php` | Chat Screen + Send Message |
| `notifications.php` | Notifications |
| `profile.php` | Profile |
| `logout.php` | Logs out and redirects |
| `db.php` | Database connection (edit this) |
| `setup.sql` | Run this once to create the database |

---

## Setup (XAMPP / WAMP)

### Step 1 — Import the database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click **Import**, choose `setup.sql`, click **Go**

### Step 2 — Edit db.php if needed
```php
$conn = new mysqli('localhost', 'root', '', 'chatapp');
//                  host        user   pass   db name
```
If your MySQL password is not blank, put it in the third argument.

### Step 3 — Copy the folder
Put the `chatapp` folder inside:
- XAMPP → `C:/xampp/htdocs/chatapp`
- WAMP  → `C:/wamp64/www/chatapp`

### Step 4 — Open in browser
`http://localhost/chatapp`

---

## Folder structure
```
chatapp/
├── index.php
├── register.php
├── chat_list.php
├── chat.php
├── notifications.php
├── profile.php
├── logout.php
├── db.php
├── setup.sql
├── assets/
│   └── style.css
├── includes/
│   ├── header.php
│   └── footer.php
└── uploads/
    └── avatars/
```

---

## Concepts used (all from class)
- HTML forms with POST and GET
- Sessions (`$_SESSION`) to track who is logged in
- MySQL queries with `prepare` and `bind_param`
- Loops (`while`) to display messages and users
- `if / elseif / else` for validation
- `password_hash` / `password_verify` for safe passwords
- `header("Location: ...")` to redirect between pages
- `htmlspecialchars()` to prevent XSS
- File upload for profile avatars
