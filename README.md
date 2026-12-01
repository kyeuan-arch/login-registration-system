# Meme Desktop — Login & Registration System

**Laboratory Examination · UI/UX Design + PHP Web Scripting**
**Student:** Jenny Aredondua

A Login and Registration System designed in Figma and built with PHP, HTML, CSS and JavaScript.

---

## 🎨 Figma Design

**Figma link:** https://www.figma.com/design/pJnTAxL5xjJk344lybyZcn

The design includes the **Login Page** and the **Registration Page**.

**Design concept: "Meme Desktop."** The form is a retro pop-up window (`login.exe` / `signup.exe`) floating over a sunny meme hill. It's decorated like a laptop covered in stickers: a black cat peeking over the window, a "meow!" starburst, a fish, a yarn ball, a heart, paw prints, sparkles and a mouse cursor. Everything has a thick black outline and a hard drop shadow. That keeps the design simple and readable, while the stickers make it playful.

| Token | Value |
|---|---|
| Title bar (sky blue) | `#3D8FF0` → `#5FB0FF` |
| Button (grass green) | `#6CC24A` |
| Sticker yellow | `#FFE24D` |
| Outlines / text (ink) | `#1D1D1F` |
| Window (paper) | `#FFFDF7` |
| Error | `#E5484D` |
| Fonts | Bricolage Grotesque (headings), Pixelify Sans (title bar), DM Sans (body) |

---

## 🎬 Screen Recording

▶ [`docs/demo/demo-recording.mp4`](docs/demo/demo-recording.mp4)

---

## ✅ Features & Validation

### Registration page (`register.php`)
| Field | Validation |
|---|---|
| Email address | Required, valid email format, must not already be registered |
| Username | Required, 3–20 characters, letters/numbers/underscore only, must not already be taken |
| Password | Required, min. 8 characters, with an uppercase letter, a lowercase letter, a number and a symbol |
| Confirm password | Required, must match the password |

### Login page (`login.php`)
| Field | Validation |
|---|---|
| Email address | Required, valid email format |
| Password | Required, checked against the stored password hash |

### Messages
- **Error messages:** a summary alert at the top of the window, plus a red message under each invalid field. A wrong login shows "Incorrect email or password."
- **Success messages:** "Account created successfully! You can now log in.", "Login successful. Welcome back, …!" and "You have been logged out successfully."

### Proper handling of user input
- **Two layers of validation:** JavaScript gives instant feedback, and PHP re-checks everything on the server.
- **Password hashing:** `password_hash()` / `password_verify()`. Plain-text passwords are never stored.
- **XSS protection:** all output is escaped with `htmlspecialchars()`.
- **CSRF protection:** every form carries a session token.
- **Input is trimmed and sanitized,** and typed values stay in the form after an error.
- **Protected page:** `dashboard.php` redirects to login when you are not signed in.

### Navigation
- **Login → Registration:** "New here? Create an account"
- **Registration → Login:** "Already have an account? Log in"
- **After registering:** you go to the Login page with your email already filled in.

---

## 📁 Project Structure

```
Aredondua_Jenny_LabExam/
├── index.php            # Redirects to login or dashboard
├── login.php            # Login page
├── register.php         # Registration page
├── dashboard.php        # Page shown after a successful login
├── logout.php           # Ends the session
├── includes/
│   ├── config.php       # Session, helpers, CSRF
│   ├── validation.php   # Server-side validation rules
│   ├── users.php        # JSON user storage
│   └── layout.php       # Shared window layout + stickers
├── assets/
│   ├── css/style.css
│   ├── js/validation.js # Client-side validation
│   ├── fonts/           # DM Sans + Archivo Black (free OFL fonts, work offline)
│   └── img/             # background.jpg + sticker SVGs
├── data/                # users.json is created here at runtime (web access blocked)
└── docs/
    ├── demo/demo-recording.mp4
    └── screenshots/
```

User accounts are saved in `data/users.json`, so **no database setup is needed**.

---

## ▶ How to Run Locally

You need **PHP** on your computer. The easiest way on Windows is **XAMPP**, which installs PHP for you.

### Option A: XAMPP (recommended on Windows)
1. Download and install XAMPP from <https://www.apachefriends.org>. The default options are fine.
2. Unzip this project. You should get a folder called `Aredondua_Jenny_LabExam`.
3. Copy that folder into `C:\xampp\htdocs\`, so you end up with `C:\xampp\htdocs\Aredondua_Jenny_LabExam\login.php`.
4. Open the **XAMPP Control Panel** and click **Start** next to **Apache**. It turns green. You don't need MySQL.
5. Open your browser and go to <http://localhost/Aredondua_Jenny_LabExam/>.
6. Click **Create an account**, register, and then log in. 🎉

### Option B: PHP's built-in server (any OS, if PHP is already installed)
1. Open a terminal (Command Prompt / PowerShell / Terminal).
2. Go into the project folder:
   ```bash
   cd path/to/Aredondua_Jenny_LabExam
   ```
3. Start the server:
   ```bash
   php -S localhost:8000
   ```
4. Open <http://localhost:8000> in your browser.
5. Press **Ctrl + C** in the terminal to stop the server.

### Troubleshooting
| Problem | Fix |
|---|---|
| Apache won't start in XAMPP | Port 80 is probably in use (often by Skype or IIS). In XAMPP click **Config → httpd.conf**, change `Listen 80` to `Listen 8080`, then open <http://localhost:8080/Aredondua_Jenny_LabExam/>. |
| `'php' is not recognized` (Option B) | PHP isn't installed or isn't on your PATH. Use XAMPP (Option A), or run `C:\xampp\php\php.exe -S localhost:8000` instead. |
| The browser shows the PHP code instead of the page | You opened the file directly (`file:///...`). Always open it through `http://localhost/...`. |
| "Something went wrong while saving your account" | PHP can't write to the `data` folder. Make sure the folder isn't read-only. |
| Want to start fresh with no accounts | Delete `data/users.json`. It's created again automatically. |

---

## 📸 Screenshots

| Login | Registration |
|---|---|
| ![Login](docs/screenshots/01-login.png) | ![Registration](docs/screenshots/02-register.png) |
| **Required-field errors** | **Invalid input** |
| ![Required](docs/screenshots/03-register-required.png) | ![Invalid](docs/screenshots/04-register-invalid.png) |
| **Success after registering** | **Wrong password** |
| ![Success](docs/screenshots/06-register-success.png) | ![Login error](docs/screenshots/07-login-error.png) |
| **After login** | **Logged out** |
| ![Dashboard](docs/screenshots/08-dashboard.png) | ![Logged out](docs/screenshots/09-logged-out.png) |
