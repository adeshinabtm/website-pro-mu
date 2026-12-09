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

The deployed GitHub Pages preview is `https://adeshinabtm.github.io/promudi-website/`.
To use `promudi.com.ng`, point its apex and `www` DNS records to GitHub Pages, then add the
custom domain in the repository's Pages settings. Mail hosting for the domain must be
configured separately so `info@promudi.com.ng` can receive the FormSubmit activation email
and future enquiries.
