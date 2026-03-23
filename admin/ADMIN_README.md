# FiveOutBound Admin Panel — Setup Guide

## Folder Structure

```
your-website/
├── index.php
├── services.php
├── about.php
├── team.php
├── contact.php          ← UPDATED (submits form to admin API)
├── styles.css
├── styles.js
└── admin/
    ├── login.php         ← Admin login
    ├── dashboard.php     ← Overview + stats
    ├── messages.php      ← Contact form submissions
    ├── team.php          ← Manage team members
    ├── services.php      ← Edit service content
    ├── settings.php      ← Company info & password
    ├── api.php           ← JSON API (all CRUD)
    ├── auth.php          ← Session guard
    ├── sidebar.php       ← Shared sidebar
    ├── topbar.php        ← Shared topbar
    ├── logout.php        ← Clears session
    ├── admin.css         ← Admin styles
    ├── admin.js          ← Admin JS utilities
    └── data/             ← JSON data store (writable!)
        ├── messages.json
        ├── team.json
        ├── services.json
        ├── settings.json
        └── credentials.json  (auto-created on password change)
```

## Installation

1. **Upload** the `admin/` folder to your website root (same level as index.php).
2. **Replace** your existing `contact.php` with the updated version provided.
3. **Set permissions** on the data folder so PHP can write to it:
   ```bash
   chmod 755 admin/data/
   chmod 644 admin/data/*.json
   ```
4. **Browse** to `https://yoursite.com/admin/login.php`

## Default Login Credentials

| Field    | Value      |
|----------|------------|
| Username | `admin`    |
| Password | `password` |

> ⚠️ **Change the password immediately** after first login via Settings → Change Admin Password.

## Features

### 📬 Messages
- View all contact form submissions in real time
- Mark as read/unread, filter by service or status
- One-click mailto reply
- Export all messages to CSV
- Delete messages

### 👥 Team Management
- Add, edit, or remove team members
- Fields: name, role, credentials, bio (3 paragraphs), expertise, icon

### ⚙️ Services
- Edit any service: name, tag, description, offerings, stats
- Changes are stored and ready to wire into dynamic PHP

### 🔧 Settings
- Update company name, tagline, address, phone, email, business hours
- Edit homepage statistics
- Change admin password securely

### 🌐 Frontend Integration
- `contact.php` now posts to `admin/api.php?action=submit_contact`
- Shows success/error messages without page reload
- All form data stored in `admin/data/messages.json`

## Security Notes

- Sessions expire after **2 hours** of inactivity
- Passwords stored as **bcrypt hashes**
- All API endpoints require valid session
- Consider adding `.htaccess` to restrict `/admin/data/` from public access:

```apache
# Place in admin/data/.htaccess
Deny from all
```
