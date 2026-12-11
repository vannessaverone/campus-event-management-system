# Campus Event Management System (CEMS)

A PHP and MySQL web app where students, staff and the public discover campus events, propose their own and register to attend. Staff review event proposals and manage users and attendees from an admin panel.

Individual project for **KK34703 Web Engineering** at Universiti Malaysia Sabah (2025/2026).

**Tech:** PHP · MySQL (MySQLi prepared statements) · HTML · CSS · XAMPP

**Size:** 34 PHP files, about 5,000 lines of code

## Features

**Visitors**
- Browse upcoming events and view event details without an account

**Students and public users**
- Register as a student or a public user, log in and log out
- Reset a forgotten password with a one-time link that expires after 30 minutes
- Register for events and manage their profile
- Propose a new event with a poster; it stays **Pending** until staff review it
- Track the status of their proposals and edit them

**Staff (admin panel)**
- Dashboard of events, users and registrations
- Approve or reject event proposals
- Create, edit and delete events
- View who registered for each event
- Manage user accounts and roles

## Security

- Passwords stored with `password_hash()` and checked with `password_verify()`
- User input reaches the database through prepared statements (29 of them), integer casting or escaping, to block SQL injection
- Reset tokens are random (`random_bytes`), stored only as SHA-256 hashes and expire after 30 minutes
- Admin pages check the user's role on every request
- Public sign-up only creates student or public accounts; the server rejects any other role, so staff access is granted only by an admin
- Output escaped with `htmlspecialchars()`

## Database

Three tables, defined in [`cems.sql`](cems.sql):

| Table | Purpose |
| --- | --- |
| `user` | Accounts with role (`admin`, `staff`, `student`, `public`) and reset token |
| `events` | Event details, poster, organiser and status (`PENDING`, `APPROVED`, `REJECTED`, `Open`, `Closed`, `Canceled`) |
| `registrations` | Which user registered for which event |

## Project structure

```
├── index.php            Home page with upcoming events
├── event_details.php    Single event page
├── event_register.php   Register for an event
├── profile.php          Edit profile
├── auth/                Login, sign-up, logout, password reset
├── events/              Create, edit and list your own event proposals
├── admin/               Staff dashboard, approvals, events, users, participants
├── includes/            Shared header, navbar, footer
├── assets/css/          Styles
├── config.php           Paths and database connection
└── cems.sql             Database schema and sample events
```

## Run it locally

1. Install [XAMPP](https://www.apachefriends.org/) and start Apache and MySQL.
2. Copy this folder to `htdocs/cems/Individual_BI23110283` (or change `$projectFolder` in `config.php`).
3. Import `cems.sql` in phpMyAdmin. It creates the `cems` database and 3 sample events.
4. Open `http://localhost/cems/Individual_BI23110283/` and sign up.
5. To use the admin panel, promote your account in phpMyAdmin:
   ```sql
   UPDATE user SET role = 'staff' WHERE username = 'your_username';
   ```
   After that, staff can give other users the staff role from **Admin > Users > Edit**.

Event images and logos are not included in this repository, so the pages show without them.

## Author

**Vannessa Verone Laurentius** · Software Engineering, UMS · [LinkedIn](https://www.linkedin.com/in/vannessa-verone-laurentius-385aa4294/)
