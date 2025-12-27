# CvSU Campus Map - Simplified Iteration

**A Simpler Version with an Easily Explainable Backend**

This is a simplified iteration of the campus map project, specifically designed for **DCIT 21A (Introduction to Computing) finals**. The focus is on creating a **straightforward, easy-to-understand backend** that demonstrates fundamental web development concepts without unnecessary complexity.

## Why This Version?

This iteration prioritizes **clarity and explainability** over advanced features. The backend architecture uses simple, well-documented approaches that are:
- ✅ Easy to explain during presentations
- ✅ Perfect for understanding core web development concepts
- ✅ Appropriate for first-year, first-semester students
- ✅ Built with readable, maintainable code

## Features

### 🔐 **Basic Login System**
- Admin authentication with hardcoded credentials
- Guest access without registration
- Simple PHP session management

### 🗺️ **Interactive Campus Map**
- Static map image with clickable location pins
- Modal dialogs for viewing location details
- Clean, intuitive interface

### 👨‍💼 **Admin Capabilities**
- Add new pins by clicking anywhere on the map
- Edit existing pin information
- Delete pins from the map

### 👥 **Guest Capabilities**
- View all location pins on the map
- Read location details and descriptions
- Read-only access (no modifications)

## Technology Stack

The backend is intentionally simple and uses only fundamental technologies:

- **HTML5** - Semantic structure and forms
- **CSS3** - Basic styling without advanced features
- **JavaScript** - DOM manipulation and Fetch API for AJAX
- **PHP** - Session handling and server-side logic
- **JSON** - Flat-file data storage (no database complexity)

## Backend Architecture

### Simple & Explainable Design:

```
Backend Flow:
1. User Login → PHP validates credentials → Session created
2. Map Loads → JavaScript fetches pins from JSON via PHP API
3. User Clicks → JavaScript sends data → PHP saves to JSON file
4. Data Updates → PHP reads/writes JSON → Returns response
```

**Why JSON instead of a database?**
- No SQL complexity to explain
- Easy to visualize data structure
- Simple file I/O operations
- Perfect for learning fundamentals

## Login Credentials

**Admin Access:**
- Email: `admin@cvsu.edu.ph`
- Password: `admin123`

**Guest Access:**
- Click "Continue as Guest" button (no credentials needed)

## File Structure

```
DCIT 21A Finals - Simple Version/
├── index.php           # Login page
├── login.php           # Authentication handler
├── logout.php          # Session cleanup
├── main.php            # Main map interface
├── css/
│   └── style.css       # Simple, readable CSS
├── js/
│   └── map.js          # Basic JavaScript logic
├── api/                # Backend API endpoints
│   ├── get_pins.php    # Retrieve all pins
│   ├── save_pin.php    # Create/update pins
│   └── delete_pin.php  # Remove pins
├── data/
│   └── pins.json       # JSON data storage
└── images/
    └── campus_map.jpg  # Campus map image
```

## Setup Instructions

1. Ensure you have a PHP-enabled web server (XAMPP, WAMP, or similar)
2. Copy the `campus_map.jpg` to the `images/` folder
3. Ensure the `data/` folder has write permissions
4. Access `index.php` in your browser
5. Login as admin or continue as guest

## What Makes the Backend "Easily Explainable"

### ✅ Simple Backend Features:
- **PHP Sessions** - Basic user state management
- **JSON Storage** - Human-readable data format
- **File I/O** - Simple read/write operations
- **REST-like API** - Clear endpoint purposes
- **No Database** - Eliminates SQL complexity
- **Minimal Dependencies** - Only core PHP functions

### ❌ Removed Complex Backend Features:
- Database connections and queries
- ORM (Object-Relational Mapping)
- Advanced authentication (OAuth, JWT)
- File upload handling
- Image processing
- Caching mechanisms
- Complex routing systems

## Learning Outcomes

This simplified backend demonstrates understanding of:

1. **HTTP Request/Response Cycle** - How browsers communicate with servers
2. **Session Management** - Maintaining user state across requests
3. **AJAX/Fetch API** - Asynchronous data exchange
4. **JSON Format** - Data serialization and deserialization
5. **File I/O Operations** - Reading and writing data to files
6. **API Design** - Creating simple, purpose-driven endpoints
7. **Authentication Basics** - Validating user credentials
8. **Error Handling** - Basic PHP error responses

## Perfect for Presentations

The simplified backend makes it easy to:
- Explain how data flows through the application
- Demonstrate CRUD operations (Create, Read, Update, Delete)
- Show how frontend and backend communicate
- Walk through the code line-by-line
- Answer questions about implementation choices

Good luck with your finals! 🎓
# DCIT-21A-Finals---Simple-Version--Copy-
