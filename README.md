# Promudi consulting website

A responsive, dependency-free website for Promudi's technology consulting services.

## Preview locally

From this folder, run:

```bash
python3 -m http.server 8000
```

Then open `http://localhost:8000`.

## Contact form

The contact form posts securely to FormSubmit, which forwards submissions to
`info@promudi.com.ng`. FormSubmit requires a one-time confirmation at that mailbox after the
first submission. The destination mailbox and its MX records must be configured before the
confirmation can be received.

## Deploy

The production site is hosted at `https://promudi.com.ng/` in the domain's `public_html`
directory. Static file updates can be copied directly into that directory through the hosting
control panel.
