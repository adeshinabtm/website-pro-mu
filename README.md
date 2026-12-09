# Promudi consulting website

A responsive, dependency-free website for Promudi's technology consulting services.

## Preview locally

From this folder, run:

```bash
python3 -m http.server 8000
```

Then open `http://localhost:8000`.

## Contact form

The contact form posts directly to `contact.php` on the production host. PHP validates and
rate-limits submissions, then delivers them to the existing `info@promudi.com.ng` mailbox with
the visitor's email set as the reply-to address. Contact details are not stored on the site
after delivery.

## Deploy

The production site is hosted at `https://promudi.com.ng/` in the domain's `public_html`
directory. Updates must include `contact.php`; the form is not expected to send mail when the
site is previewed with a static-only local server.
