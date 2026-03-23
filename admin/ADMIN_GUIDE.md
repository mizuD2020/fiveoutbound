# FiveOutBound Admin Interface - Complete Editing Guide

## Overview
The admin interface allows full control over all website content including Services, Team Members, and Settings.

## Admin Access
- **URL**: `admin/dashboard.php`
- **Login**: Username: `admin` | Password: `password123` (change in admin/config.php)

## Features & How to Use

### 1. SERVICES MANAGEMENT
**Location**: `admin/` menu → "Services Manager" or `admin/services.php`

#### Edit an Existing Service
1. Click the **"Edit"** button on any service card
2. Modal opens with all fields:
   - Service Name *
   - Service Tag (category label)
   - Short Description *
   - Section Heading (e.g., "What We Offer")
   - Offerings (one per line, format: `Title - Description`)
   - Stats (format: `value|label`, max 3 stats, one per line)
3. Click **"Save Changes"** to update

#### Add a New Service
1. Click **"+ Add Service"** button at top
2. Fill in all service details
3. Click **"Save Changes"** to create

#### Delete a Service
1. Click **"Delete"** button on any service card
2. Confirm deletion in popup
3. Service is removed from database

#### Real-time Updates
- Changes appear instantly on the public website (`services.php`)
- All data is validated server-side

---

### 2. TEAM MANAGEMENT
**Location**: `admin/` menu → "Team" or `admin/team.php`

#### Add a New Team Member
1. Click **"+ Add Member"** button
2. Fill in team member details:
   - Full Name * (required)
   - Role / Title * (required)
   - Credentials (e.g., MBA, Harvard)
   - Bio (3 paragraphs for detailed information)
   - Areas of Expertise (comma-separated: e.g., "Leadership, Strategy, Innovation")
   - Icon/Emoji (single character or emoji representing the member)
3. Click **"Save Member"**

#### Edit a Team Member
1. Click **"Edit"** button on any team card
2. Update any fields
3. Click **"Save Member"**

#### Delete a Team Member
1. Click **"Delete"** button on team card
2. Confirm in popup
3. Member is removed from the team

#### Real-time Updates
- Team members appear instantly on `team.php` public page
- Expertise areas display as a bulleted list

---

### 3. SETTINGS MANAGEMENT
**Location**: `admin/` menu → "Settings" or `admin/settings.php`

#### Company Information
- **Company Name**: Your business name
- **Tagline**: Short company slogan
- **About (short)**: Brief company description
- **Founded Year**: Year company was established

#### Contact Details
- **Address Lines**: Physical location (2 lines)
- **Primary Email**: Main contact email
- **Support Email**: Customer support email
- **Phone Numbers**: Primary and secondary contact numbers
- **Business Hours**: Operating hours text

#### Homepage Stats
Update the numbers displayed on the home page:
- **Satisfied Clients**: e.g., "500+"
- **Years Experience**: e.g., "15+"
- **Team Size**: e.g., "50+"
- **Client Satisfaction**: e.g., "99.8%"

#### Change Admin Password
1. Enter **Current Password**
2. Enter **New Password** (minimum 8 characters)
3. Confirm **New Password**
4. Click **"Update Password"**

---

## Database Structure

### Services Table
```
- id: Unique service ID
- slug: URL-friendly service name
- name: Service display name
- tag: Category tag
- description: Main description
- benefits_heading: Section heading for offerings
```

### Service Offerings (related to services)
```
- id: Offering ID
- service_id: Link to service
- title: Offering title
- description: Offering description
- display_order: Sort order
```

### Service Stats (related to services)
```
- id: Stat ID
- service_id: Link to service
- value: Stat value (e.g., "40%")
- label: Stat label (e.g., "Cost Reduction")
- display_order: Sort order
```

### Team Table
```
- id: Unique member ID
- name: Full name
- role: Job title/role
- credentials: Qualifications
- icon: Emoji/character representation
- bio1, bio2, bio3: Biography paragraphs
```

### Team Expertise (related to team)
```
- id: Expertise ID
- team_id: Link to team member
- expertise_area: Area of expertise string
```

### Settings Table
```
- company_name: Business name
- tagline: Company slogan
- about_short: Brief description
- founded_year: Establishment year
- address1, address2: Physical address
- email_primary, email_support: Contact emails
- phone_primary, phone_secondary: Contact numbers
- business_hours: Operating hours
- stat_clients, stat_years, stat_team, stat_satisfaction: Homepage stats
```

---

## API Endpoints (Used by Admin Interface)

### Services
- `GET /admin/api.php?action=get_services` - Get all services
- `POST /admin/api.php?action=add_service` - Create new service
- `POST /admin/api.php?action=update_service` - Update existing service
- `POST /admin/api.php?action=delete_service` - Delete service

### Team
- `GET /admin/api.php?action=get_team` - Get all team members
- `POST /admin/api.php?action=add_team_member` - Create new member
- `POST /admin/api.php?action=update_team_member` - Update member
- `POST /admin/api.php?action=delete_team_member` - Delete member

### Settings
- `GET /admin/api.php?action=get_settings` - Get all settings
- `POST /admin/api.php?action=update_settings` - Update settings
- `POST /admin/api.php?action=change_password` - Change admin password

---

## Tips & Best Practices

1. **Service Names**: Keep them concise (e.g., "BPO Services" not "Business Process Outsourcing Services")
2. **Offerings Format**: Always use `Title - Description` format with dash separator
3. **Stats Format**: Use `value|label` format, valuable stats include percentages and metrics
4. **Expertise Areas**: Comma-separate multiple areas, makes them display as bullet points
5. **Team Bios**: Use 3 paragraphs to tell a compelling professional story
6. **Icons**: Use single emoji that represents the team member's role or personality
7. **Backup**: Regularly save/backup your content before major edits
8. **Changes**: All changes are immediately reflected on the public website

---

## Troubleshooting

**Problem**: Changes not appearing on public site
- **Solution**: Clear browser cache (Ctrl+Shift+Delete) or hard refresh (Ctrl+F5)

**Problem**: Modal won't close
- **Solution**: Refresh the page, there may be a JavaScript error

**Problem**: Can't save changes
- **Solution**: Check browser console (F12) for errors, ensure all required fields are filled

**Problem**: Forgot admin password
- **Solution**: Edit `admin/config.php` and update the ADMIN_PASSWORD value

---

## Security Notes

⚠️ **For Production Environment**:
1. Change default admin credentials immediately
2. Use strong passwords (12+ characters, mixed case, numbers, symbols)
3. Consider moving admin credentials to a database instead of config file
4. Implement password hashing (use PHP's `password_hash()` function)
5. Add IP whitelisting or 2FA for admin access
6. Regularly backup your database

---

## Support

For issues or questions about the admin interface, refer to:
- API Documentation: [admin/api.php](admin/api.php)
- Database Schema: [database_schema.sql](../database_schema.sql)
- Frontend Functions: [functions/](../functions/)
