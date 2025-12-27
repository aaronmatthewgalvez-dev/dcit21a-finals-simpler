# CvSU Campus Map - Simpler Version

This is a simplified version of the campus map project for DCIT 21A finals. I made the backend simpler so it's easier to explain during presentations.

## What's Different?

I kept the backend really simple on purpose. Instead of using a database, everything just saves to a JSON file. It's way easier to understand and explain how it works.

## Features

**Login System**
- Admin can login (hardcoded credentials)
- Guests can just click "Continue as Guest"
- Uses basic PHP sessions

**Interactive Map**
- Click on the map to add pins (admin only)
- Click pins to view details
- Admins can edit/delete pins
- Guests can only view

## Tech Used

- HTML/CSS/JavaScript for the frontend
- PHP for handling logins and API stuff
- JSON file for storing pin data (no database needed)

## Login Info

**Admin:**
- Email: `admin@cvsu.edu.ph`
- Password: `admin123`

**Guest:**
- Just click "Continue as Guest"

## How It Works

The backend is pretty straightforward:
1. Login page checks credentials with PHP
2. Map loads and fetches pins from `pins.json`
3. When you add/edit a pin, JavaScript sends it to PHP
4. PHP saves it back to the JSON file

I used JSON instead of a database because it's simpler to explain and you can actually see the data in a text file.

## File Structure

```
├── index.php           # Login page
├── login.php           # Handles login
├── logout.php          # Handles logout
├── main.php            # Main map page
├── css/
│   └── style.css
├── js/
│   └── map.js
├── api/
│   ├── get_pins.php    # Gets all pins
│   ├── save_pin.php    # Saves new/edited pins
│   └── delete_pin.php  # Deletes pins
├── data/
│   └── pins.json       # Where pin data is stored
└── images/
    └── campus_map.jpg
```

## Setup

1. Need XAMPP or similar PHP server
2. Put `campus_map.jpg` in the `images/` folder
3. Make sure `data/` folder is writable
4. Open `index.php` in browser

## Why This Version?

Made it simple enough to actually explain in a presentation without getting confused. Shows I understand the basics like:
- HTML forms and structure
- Basic CSS styling
- JavaScript fetch API
- PHP sessions
- JSON data format
- How frontend and backend communicate