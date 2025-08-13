# blog_platform
A fully functional blog website built from a Figma design template with complete user authentication and content management features.
# Modern Creative Blog — v2
![Blog Platform](<public\assets\logo.jpg>)

Adds:
- Featured image uploads (secure, 2MB, jpg/png/webp)
- Categories & tags (terms + pivot)
- Search (title + content)
- Rich text editor (TinyMCE via CDN)
- Simple block-like JSON content format + renderer
- Integrated logo in navbar

## Deploy
1) Upload `/public` contents to `htdocs` (or entire repo and set docroot).  
2) Edit `/config/config.php` with InfinityFree DB credentials and BASE_URL.  
3) Import `schema_v2.sql` into your database.  
4) Visit the site → register → create posts.
