resources/views/
│
├── layouts/             # Main layout files
│   ├── app.blade.php    # Main layout with header/footer
│   ├── admin.blade.php  # Admin panel layout
│   └── email.blade.php  # Generic email template
│
├── components/          # Reusable UI pieces
│   ├── navbar.blade.php
│   ├── footer.blade.php
│   ├── sidebar.blade.php
│   ├── ebook-card.blade.php
│   └── blog-card.blade.php
│
├── auth/                # Authentication views
│   ├── login.blade.php
│   ├── register.blade.php
│   ├── forgot-password.blade.php
│   └── reset-password.blade.php
│
├── admin/               # Admin dashboard pages
│   ├── dashboard.blade.php
│   ├── ebooks/          # Manage e-books
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── blogs/           # Manage blog articles
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── users/           # Manage users
│   │   ├── index.blade.php
│   │   └── edit.blade.php
│   └── support.blade.php # Handle support tickets / chat
│
├── customer/            # Customer views
│   ├── library.blade.php    # Purchased books
│   ├── ebook-details.blade.php
│   ├── blog.blade.php
│   └── account.blade.php
│
├── emails/              # Email templates
│   ├── order-confirmation.blade.php
│   ├── download-link.blade.php
│   └── support-response.blade.php
│
├── errors/              # Error pages
│   ├── 404.blade.php
│   └── 500.blade.php
│
└── welcome.blade.php    # Landing / home page
