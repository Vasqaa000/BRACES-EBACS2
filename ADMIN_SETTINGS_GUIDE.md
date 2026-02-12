# Admin Settings Guide
Barangay E-Document & Appointment System

Last Updated: Oct 31, 2025

---

## Overview
This guide explains how to configure the system via the Settings page and how to use Google Calendar integration after your developer has finished the technical setup.

Access: Admin only
Location: Sidebar → Settings

---

## Sections in Settings

- Barangay Information
- SMTP Email Settings (Optional)
- Google Calendar Integration (Optional)
- Data Retention
- Backup & Restore

---

## Barangay Information
Information shown on generated documents and reports.

Fields:
- Barangay Name
- Municipality
- Province
- Barangay Captain Name

Steps:
1) Fill in the fields.
2) Click Save Settings.

Tips:
- Verify spelling (used on legal documents).
- Update when captain changes.

---

## SMTP Email Settings (Optional)
Enables the system to send emails (staff notifications, calendar invites, test emails).

Recommended: Gmail + App Password

Fill in:
- SMTP Host: smtp.gmail.com
- SMTP Port: 587
- SMTP Username: your Gmail address (e.g., barangay@example.com)
- SMTP Password: Gmail App Password (16 characters)

Create a Gmail App Password:
1) Google Account → Security → 2‑Step Verification → On.
2) Security → App passwords → Select App: Mail, Device: Other → “Barangay System” → Generate.
3) Copy the 16-character password and paste into SMTP Password.

Test Email:
- Use the Test Email section to send a trial email to confirm your SMTP works.

Notes:
- Passwords are stored encrypted.
- If emails land in spam, mark as “Not spam.”

---

## Google Calendar Integration (Optional)
Allows appointments to be synced to Google Calendar and sends calendar invitations to staff and persons (with emails).

What you need from your developer:
- Google Client ID
- Google Client Secret
- Google Refresh Token (already encrypted by developer)

Steps (after developer provides credentials):
1) Enter Client ID in Google Client ID.
2) Enter Client Secret in Google Client Secret (leave blank to keep existing).
3) Enter Refresh Token in Google Refresh Token (leave blank to keep existing).
4) Click Save Settings.
5) Create a test appointment with “Sync to Google Calendar” turned ON.

How it behaves after setup:
- Create Appointment: Toggle “Sync with Google Calendar.” When ON, event is created and invitations are emailed.
- Persons with an email are added as optional attendees (for contact purposes).
- Staff are added as required attendees.
- Reminders: Email 24 hours before + popup 30 minutes before.
- Manual Sync: If you created an appointment with sync OFF, you can sync later from the appointment details page (Sync to Google Calendar Now button).

---

## Data Retention
Sets the number of years records are kept.

- Default: 7 years.
- Range: 1–50 years.
- The system marks items eligible for deletion but does not auto-delete.
- Consult your LGU/legal policy before changing.

---

## Backup & Restore
Download full backups and restore when necessary.

Backup:
- Click Download Backup → saves a .zip containing database + documents + settings.
- Store safely (external drive or cloud). Keep multiple dated copies.

Restore:
- Choose the backup .zip and click Restore.
- WARNING: Overwrites current data. Create a fresh backup before restoring.

After restore:
- Verify recent data, logins, and document access.

---

## FAQ (Admin)

- Emails aren’t sending?
  - Ensure SMTP settings are saved and correct.
  - Gmail requires an App Password (not your regular password).
  - Try a test email. Check spam folder.

- No calendar invites received?
  - Confirm Google Calendar credentials are set and valid.
  - Ensure “Sync with Google Calendar” was ON when creating the appointment or use manual sync from appointment details.

- Persons don’t get email invites?
  - Only persons with an email address are invited (as optional attendees).

- Can I change Google credentials later?
  - Yes. Leave secret/refresh token blank to keep existing or paste new values and Save.
