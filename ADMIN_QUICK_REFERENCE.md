# FiveOutBound Admin - Quick Reference Card

## 🔐 Login Credentials
```
URL: http://localhost/fiveoutbound/admin/
Username: admin
Password: password123  (CHANGE THIS!)
```

---

## 📋 Admin Menu Sections

| Section | Purpose | What You Can Do |
|---------|---------|-----------------|
| **Dashboard** | Hub overview | View stats, recent messages |
| **Team** | Team management | Add/Edit/Delete team members |
| **Services** | Service management | Add/Edit/Delete services |
| **Settings** | Site configuration | Update company info, contact details, stats, password |
| **Messages** | Contact submissions | View and manage contact form messages |

---

## ⚡ Quick Actions

### Add a Service
1. Services → "+ Add Service"
2. Fill: Name, Tag, Description, Offerings, Stats
3. Click "Save Changes"
4. ✅ Live on services.php instantly

### Add a Team Member
1. Team → "+ Add Member"
2. Fill: Name, Role, Credentials, Bio, Expertise, Icon
3. Click "Save Member"
4. ✅ Live on team.php instantly

### Update Settings
1. Settings → Choose section
2. Update fields
3. Click "Save [Section Name]"
4. ✅ Live on index.php and other pages instantly

### Delete Something
1. Click "Delete" button
2. Confirm in popup
3. ✅ Removed from database

---

## 📝 Form Formats

### Service Offerings
**Format**: `Title - Description` (one per line)
```
Customer Support Excellence - 24/7 multichannel support
Data Processing - Accurate and efficient data entry
Accounting Services - Complete back-office accounting
```

### Service Stats
**Format**: `value|label` (one per line, max 3)
```
40%|Average Cost Reduction
24/7|Support Coverage
98%|SLA Compliance
```

### Team Expertise
**Format**: Comma-separated list
```
Strategic Planning, Innovation, Digital Transformation, Leadership
```

### Team Icon
**Use**: Single emoji or character
```
👔  (for business/executive)
💻  (for tech roles)
📊  (for analytics)
```

---

## 🎯 Common Tasks

### Update Homepage Stats (on Home Page)
1. Settings → "Homepage Stats"
2. Update: Satisfied Clients, Years Experience, Team Size, Satisfaction Rate
3. Save Stats
4. Changes appear on home page under stats section

### Update Company Info
1. Settings → "Company Information"
2. Update: Company Name, Tagline, About, Founded Year
3. Save Company Info
4. Used throughout site footer and about pages

### Update Contact Info
1. Settings → "Contact Details"
2. Update: Address, Email, Phone, Hours
3. Save Contact Info
4. Appears on contact page and footer

### Change Admin Password
1. Settings → "Change Admin Password"
2. Enter: Current Password, New Password, Confirm
3. Click "Update Password"
4. ⚠️ Remember new password - you'll need it to login next time!

---

## 🔑 Important Fields

### Required Fields (Can't be empty)
- Service Name
- Team Member Name
- Team Member Role
- Service Description

### Optional Fields
- Service Tag
- Team Member Credentials
- Team Member Bio paragraphs
- Expertise areas
- Icons

---

## ✅ Keyboard Shortcuts

| Shortcut | Action |
|----------|--------|
| `Escape` | Close modal/form |
| `Tab` | Navigate form fields |
| `Enter` | Submit form |

---

## 🛠️ Troubleshooting Quick Fixes

| Problem | Fix |
|---------|-----|
| Form won't submit | Check required fields aren't empty |
| Changes not visible | Refresh browser (Ctrl+F5) |
| Modal won't close | Click X button or Escape key |
| Delete failed | Check if item is in use elsewhere |
| Can't login | Verify credentials in admin/config.php |

---

## 📊 Data Limits

| Field | Max Length |
|-------|------------|
| Service Name | 255 characters |
| Team Member Name | 255 characters |
| Descriptions | Unlimited |
| Service Stats | 3 maximum |
| Team Icon | 4 characters |
| Expertise Areas | Unlimited (comma-separated) |

---

## 🔄 Update Flow

```
You Edit in Admin → Click Save → API Processes → Database Updates → 
Public Page Refreshed → Users See Changes
```

**Time to see changes**: Instant (usually < 1 second)

---

## 📱 Responsive Design

- ✅ Works on Desktop
- ✅ Works on Tablet
- ✅ Works on Mobile (portrait mode)

Use responsive view in browser (F12 → Device Toolbar) to test

---

## 🆘 Getting Help

### For each admin page:
- Check page description at top
- Hover over field labels for hints
- Look at placeholder text for format examples

### For database issues:
- Check `config/db.php` for connection settings
- Verify database exists: `fiveoutbound`
- Verify user has proper permissions

### For code issues:
- Check browser console (F12 → Console tab)
- Look at Network tab for API errors
- Enable error logging in `config/db.php`

---

## 🚀 Pro Tips

1. **Backup before big changes**: Export database regularly
2. **Use descriptive text**: Help customers understand your services
3. **Update stats regularly**: Show real numbers to build trust
4. **Add team member photos later**: Icons are great starting point
5. **Keep expertise focused**: 3-4 areas per person is ideal
6. **Use real data**: Honest information builds credibility

---

## 📞 Contact & Support

- **Admin URL**: `/admin/`
- **Public Site**: `/index.php`
- **Services Page**: `/services.php`
- **Team Page**: `/team.php`
- **Contact Page**: `/contact.php`

---

**Remember**: All changes are saved immediately to the database and appear on the public website instantly!

---
**Last Updated**: February 19, 2026
