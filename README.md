# 🎨 ThemeForge — Theme Studio & Gallery

ThemeForge is a modern, interactive design lab application built in PHP and styled with modern CSS features. It allows creators to select from various typography and color palettes, toggle dark/light modes, preview dynamic changes in a live banner, and capture and organize design snapshots in a gallery.

---

## 🌟 Key Features

- **Dynamic Theme Selection**: Choose from 6 curated color presets, each paired with its own Google Font family:
  - 🌌 **Midnight Navy** (featuring *Archivo Black*)
  - 🍷 **Crimson Editorial** (featuring *Times New Roman*)
  - 🌲 **Forest Sage** (featuring *Playfair Display*)
  - ☀️ **Golden Dusk** (featuring *Raleway*)
  - 🍇 **Violet Deco** (featuring *Josefin Sans*)
  - 🍑 **Coral Warmth** (featuring *Poppins*)
- **Theme & Mode State Management**: Seamlessly toggles between light and dark modes. Applied using HTML attributes (`data-theme` and `data-mode`) and styled using CSS custom properties for instant rendering.
- **Live Studio Canvas**: A responsive, live-updating banner showcasing font selections and typography matching your chosen theme.
- **Snapshot Capture & Storage**: Upload images/screenshots of theme configurations directly from the dashboard. Files are auto-named with the theme and timestamp (`theme_timestamp.ext`).
- **Organized Theme Gallery**: View and manage all your uploaded snapshots in a structured gallery card grid, showing tags, color dots, upload dates, and filenames.
- **Session Duration Counter**: A live topbar tracker displaying the elapsed session time since login using persistent browser cookies.
- **Role-Based Authentication**: Seamless cookie-based user verification supporting administrator and student permissions.

---

## 📸 Screenshots & Images

Here is a visual walkthrough of the ThemeForge application interface:

### 🔐 1. Login Page
The secure portal interface with credentials hints and a split-screen illustration panel.
![Login Page](assets/images/Screenshot%202026-06-16%20093321.png)

### 🏠 2. Dashboard Studio (Midnight Navy Theme)
The workspace customizer loaded in the default dark Midnight Navy palette, featuring a live theme banner canvas and active session tracker in the topbar.
![Dashboard Studio](assets/images/Screenshot%202026-06-16%20093353.png)

### 🎨 3. Theme Preset Customization
A preview of how alternative themes (e.g. Sage, Crimson) adapt typography and theme values on the fly.
![Theme Preset Customization](assets/images/Screenshot%202026-06-16%20093415.png)

### 🖼️ 4. Saved Snapshots Gallery
Displays user-uploaded screenshots of saved themes. Snapshots are loaded directly from the `uploads/` folder and rendered as dynamic cards with date-time stamps, source filename, and theme color indicators.
![Saved Snapshots Gallery](assets/images/Screenshot%202026-06-16%20093444.png)

---

## 🎨 Design Assets

Other visual assets present in the `assets/images/` directory:

- **Login Illustration (`10241279.jpg`)**:
  ![Login Illustration](assets/images/10241279.jpg)

- **Default Banner Image (`themeImage.jpg`)**:
  ![Default Banner Image](assets/images/themeImage.jpg)

---

## 🛠️ Technology Stack

- **Server-side Logic**: PHP 7.4+
- **Styling & Layout**: Vanilla CSS3 (Custom Variables, Flexbox, Grid, Clip-path, Transitions)
- **State Persistence**: Cookie-based sessions
- **Client-side Interactivity**: JavaScript ES6

---

## 🚀 Getting Started

### Prerequisites

You need a local PHP environment to run this application:
- [XAMPP](https://www.apachefriends.org/) (Apache + PHP)
- Or PHP 7.4+ installed globally on your machine.

### Installation & Execution

1. Clone or copy the project files to your server directory (e.g. `C:\xampp\htdocs\ThemeForge`).
2. Start the Apache module in the XAMPP Control Panel.
3. Alternatively, run the built-in PHP development server by executing the following command in the project directory:
   ```bash
   php -S localhost:8000
   ```
4. Open your web browser and navigate to:
   - **XAMPP**: `http://localhost/ThemeForge`
   - **PHP Server**: `http://localhost:8000`

---

## 🔑 Demo Access Credentials

The application includes two pre-configured demo user accounts for testing:

| Username | Password | Assigned Role |
| :--- | :--- | :--- |
| `admin` | `admin123` | **Administrator** |
| `student` | `pass1234` | **Student** |

---

## 📁 Project Structure

```text
ThemeForge/
├── assets/
│   ├── css/
│   │   ├── dashboard.css    # Dashboard & gallery style layout
│   │   └── style.css        # Global layouts, theme colors, login UI
│   └── images/              # Assets (illustrations, backgrounds, screenshots)
├── uploads/                 # Storage for user-saved gallery snapshots
├── index.php                # Authentication page
├── dashboard.php            # Main Theme Studio page
├── themes.php               # Snapshots gallery showcase page
├── upload.php               # File-upload handler script
└── logout.php               # Ends cookies & redirects user
```
