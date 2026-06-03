# Faithlove Rainbow Kidz Academy — Deployment Guide
### Afrihost Silver Linux Shared Hosting via cPanel

---

## What you upload (the full file list)

```
index.html
contact.php
.htaccess
css/
  styles.css
js/
  main.js
images/
  hero1.jpeg
  gallery1.jpeg
  gallery2.jpeg
  gallery3.jpeg
  gallery4.jpeg
videos/
  school-tour.mp4
```

> Do NOT upload: `.gitignore`, `DEPLOY.md`, `.sixth/`

---

## Step 1 — Log in to cPanel

1. Go to `https://cpanel.afrihost.co.za` (or the link in your welcome email)
2. Enter your username and password
3. You are now in cPanel dashboard

---

## Step 2 — Upload files via File Manager

1. In cPanel, click **File Manager**
2. Navigate to **public_html** — this is your website's root folder
3. If the domain is new and empty, delete any default `index.php` or `cgi-bin` placeholder
4. Click **Upload** (top toolbar)
5. Upload every file one by one — OR use the ZIP method below (faster)

### Faster: ZIP upload method
On your Windows PC:
1. Select all project files (index.html, contact.php, .htaccess, css/, js/, images/, videos/)
2. Right-click → **Send to → Compressed (zip) folder** → name it `site.zip`
3. In cPanel File Manager, navigate to `public_html`, click **Upload**, upload `site.zip`
4. Once uploaded, right-click `site.zip` → **Extract** → extract into `public_html`
5. Delete `site.zip` after extraction

> **Important:** `.htaccess` is a hidden file. In File Manager, click **Settings** (top right) and tick **Show Hidden Files** to confirm it uploaded.

---

## Step 3 — Verify the folder structure in public_html

After uploading, your `public_html` should look exactly like this:

```
public_html/
├── index.html
├── contact.php
├── .htaccess          ← hidden file, must be here
├── css/
│   └── styles.css
├── js/
│   └── main.js
├── images/
│   ├── hero1.jpeg
│   ├── gallery1.jpeg
│   ├── gallery2.jpeg
│   ├── gallery3.jpeg
│   └── gallery4.jpeg
└── videos/
    └── school-tour.mp4
```

---

## Step 4 — Point your domain to public_html

If your domain is already registered with Afrihost:
- It automatically points to `public_html` — nothing to do

If your domain is registered elsewhere (e.g. Domains.co.za):
1. In cPanel → **Domains** → note your server's nameservers (e.g. `ns1.afrihost.com`)
2. Log in to your domain registrar and update the nameservers to Afrihost's
3. DNS propagation takes up to 24 hours

---

## Step 5 — Install a free SSL certificate (HTTPS)

1. In cPanel → scroll to **Security** section → click **SSL/TLS**
2. Or look for **Let's Encrypt SSL** / **AutoSSL**
3. Click **Run AutoSSL** — Afrihost installs a free Let's Encrypt certificate
4. Once done, open `.htaccess` in File Manager and **uncomment** these two lines (remove the `#`):

```apache
# RewriteCond %{HTTPS} off
# RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

This forces all visitors to the secure HTTPS version.

---

## Step 6 — Set up the contact form email

The `contact.php` file sends enquiries to `info@faithloverainbow.co.za`.
You need to create that mailbox first.

1. In cPanel → **Email Accounts** → **Create**
2. Username: `info`, Domain: `faithloverainbow.co.za`
3. Set a strong password → click **Create**
4. To read emails: cPanel → **Email Accounts** → **Check Email** (opens Webmail)
   - Or set up on your phone using these settings:
     - Incoming (IMAP): `mail.faithloverainbow.co.za`, port 993, SSL
     - Outgoing (SMTP): `mail.faithloverainbow.co.za`, port 465, SSL

> If the form sends but you get no emails, check your spam folder first.
> Then in cPanel → **Email** → **Track Delivery** to diagnose.

---

## Step 7 — Update the placeholder content in index.html

Before going live, edit these in `index.html` via File Manager → right-click → **Edit**:

| What to replace | Where in the file | Replace with |
|---|---|---|
| `+27000000000` | 3 places (contact, social buttons, WhatsApp float) | Real phone number |
| `[Street Address], Montana` | Contact section & footer | Real street address |
| `[Year]` | Footer | Year the school opened |
| `href="#"` on Facebook button | Contact section social links | Real Facebook page URL |

---

## Step 8 — Test everything

Open your domain in a browser and check:

- [ ] Homepage loads with all images visible
- [ ] Gallery video plays
- [ ] Navigation links scroll to the right sections
- [ ] Mobile menu works (resize browser or test on phone)
- [ ] "Send Message" form sends and you receive the email
- [ ] WhatsApp button opens WhatsApp with the pre-filled message
- [ ] Google Maps link opens correctly
- [ ] HTTPS padlock shows in the browser address bar

---

## Managing the site going forward

### Editing files via cPanel
1. cPanel → **File Manager** → navigate to `public_html`
2. Right-click any file → **Edit** (opens a built-in code editor)
3. Make changes → **Save Changes**

### Replacing images
1. In File Manager, navigate to `public_html/images/`
2. Click **Upload** → upload the new image with the **same filename** as the old one
3. The site will use the new image immediately (no code changes needed)

### Adding a new gallery photo
1. Name the new image `gallery5.jpeg` (or any name)
2. Upload it to `public_html/images/`
3. Open `index.html` → Edit → add this line inside the gallery grid:
```html
<img src="images/gallery5.jpeg" alt="Description" class="gallery-img rounded-2xl w-full h-56 object-cover shadow-md" />
```

---

## Quick cPanel reference

| Task | cPanel Location |
|---|---|
| Upload/manage files | File Manager |
| Create email accounts | Email → Email Accounts |
| Read emails online | Email → Webmail |
| Install SSL | Security → SSL/TLS or AutoSSL |
| View PHP error logs | Logs → Error Log |
| Manage databases (future) | Databases → MySQL |
| View bandwidth usage | Metrics → Bandwidth |
| Create subdomains | Domains → Subdomains |
| Set up redirects | Domains → Redirects |

---

## FTP access (optional — for VS Code live editing)

If you want to edit files directly from VS Code using FTP:

1. cPanel → **FTP Accounts** → create an account (e.g. `deploy@faithloverainbow.co.za`)
2. Install **FileZilla** (free): https://filezilla-project.org
3. Connect with:
   - Host: `ftp.faithloverainbow.co.za`
   - Username: your FTP username
   - Password: your FTP password
   - Port: `21`
4. Navigate to `public_html` on the right panel
5. Drag and drop files from your PC to upload

---

*Last updated: June 2026*
