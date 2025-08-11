# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is **Partner 1.2.0**, a modern Symfony 7.1 application running on **FrankenPHP** for managing service requests and products. It's a security services management platform for SecureMind that handles request workflows, quotations, and product catalog management using **Turbo** and **Stimulus** for a fast, reactive user experience.

## Architecture

**Backend (Symfony 7.1 + PHP 8.3 + FrankenPHP)**:
- MVC architecture with controllers in `src/Controller/`
- Doctrine entities in `src/Entity/` (ServiceRequest, Product, User, Company, etc.)
- Repository pattern in `src/Repository/`
- Event-driven architecture with listeners in `src/Listener/`
- Workflow system for request state management in `src/Workflow/`
- Service layer in `src/Service/` (BexioService, TrelloService, PricingModels)
- Form handling with Symfony Forms in `src/Form/`
- Command line tools in `src/Command/`

**Frontend (Turbo + Stimulus + AssetMapper)**:
- **Hotwire Turbo**: Fast page transitions and form submissions
- **Stimulus Controllers**: Progressive enhancement in `assets/controllers/`
- **AssetMapper**: Modern asset management without build steps
- **Importmap**: ES6 modules served directly to browser
- **Server-Side Rendered**: Twig templates in `templates/`
- **Bootstrap 5**: Mobile-first responsive design via importmap
- **No Build Process**: Assets served directly, no npm/webpack needed

**Infrastructure**:
- **FrankenPHP**: High-performance PHP application server
- **PostgreSQL**: Database with Doctrine migrations in `migrations/`
- **Docker**: Complete development environment with `compose.yaml`
- **Caddy**: Automatic HTTPS and HTTP/2 support

**Integration Services**:
- Bexio API integration for accounting/invoicing
- Trello integration for project management
- SMTP email services (Sendinblue)
- 2FA with TOTP support
- Mercure for real-time updates

## Core Business Logic

**Service Request Workflow**:
- Draft → Awaiting Quote → Quoted → Ready → Started → Finished → Archived/Cancelled
- Status constants defined in `ServiceRequest.php:19-26`
- Workflow transitions managed by `RequestWorkflow.php`

**Key Entities**:
- `ServiceRequest`: Main business entity with workflow states
- `Product`: Catalog items with pricing models
- `Position`: Line items within requests
- `User`: Authentication with role-based access (admin/user)
- `Company`/`Customer`: Client management

## Development Commands

**Docker Development**:
```bash
# Start development environment
docker compose up --wait

# Build without cache
docker compose build --pull --no-cache

# View logs
docker compose logs php
```

**Backend (Symfony)**:
```bash
# Inside container or with symfony CLI
composer install

# Database setup
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

# Clear cache
php bin/console cache:clear

# Create user
php bin/console app:create-user

# Create products  
php bin/console app:create-products
```

**Frontend Assets (AssetMapper - No Build Step!)**:
```bash
# Add new dependencies via importmap
php bin/console importmap:require bootstrap
php bin/console importmap:require bootstrap-icons

# Update dependencies
php bin/console importmap:update

# Clear asset cache if needed
php bin/console cache:clear
```

**Local Development (without Docker)**:
```bash
# Start Symfony server
symfony server:start
# or
php -S localhost:8000 -t public/
```

## Configuration

**Environment**: Copy `.env` to `.env.local` and configure:
- `DATABASE_URL`: PostgreSQL connection
- `MAILER_DSN`: SMTP configuration
- `MERCURE_PUBLISHER_JWT_KEY`: For real-time updates
- API keys for Bexio/Trello integrations

**Docker Environment**:
- Access app at `https://localhost` (automatic HTTPS)
- Database runs on internal Docker network
- Volumes preserve vendor and var directories

**Security Features**:
- 2FA with backup codes and TOTP
- Password reset functionality
- CORS configuration for API access
- Role-based access control (admin vs user routes)
- CSRF protection on forms
- Content Security Policy headers

## Key Files & Locations

**Frontend Architecture (AssetMapper)**:
- Main app entry: `assets/app.js`
- Stimulus controllers: `assets/controllers/` (request-list, workflow-transitions, etc.)
- Styling: `assets/styles/app.css` (Bootstrap 5 + custom CSS)
- Importmap config: `importmap.php`
- Controllers config: `assets/controllers.json`

**Templates & Routing**:
- Base template: `templates/base.html.twig`
- Page templates: `templates/request/`, `templates/product/`
- Route definitions: `config/routes.yaml` (attribute-based routing)
- Navbar/footer: `templates/_navbar.html.twig`, `templates/_footer.html.twig`

**Docker & Infrastructure**:
- Docker config: `compose.yaml`, `Dockerfile`
- FrankenPHP config: `frankenphp/Caddyfile`, `frankenphp/conf.d/`
- Build assets: `public/build/` (generated)

## Stimulus Controllers

**Key interactive features powered by Stimulus**:
- `request-list_controller.js`: Search, filtering, sorting of requests
- `workflow-transitions_controller.js`: AJAX workflow state changes
- `confirm-delete_controller.js`: Delete confirmations
- `navbar_controller.js`: Navigation highlighting

## Testing

**Backend Testing**:
- PHPUnit for backend testing (`phpunit/phpunit` in composer.json)
- Tests in `tests/` directory (standard Symfony structure)

```bash
# Run tests
php bin/phpunit
# or inside Docker
docker compose exec php bin/phpunit
```

## Asset Management (AssetMapper)

The application uses **Symfony AssetMapper** for modern asset management:
- **No build step required** - assets served directly to browser
- **Importmap** manages JavaScript dependencies via CDN
- **ES6 modules** work natively in modern browsers
- Bootstrap 5 and Bootstrap Icons loaded via importmap
- CSS and JS files served directly from `assets/` directory
- Stimulus controllers auto-registered via `assets/controllers.json`

### Adding New Dependencies
```bash
# Add JavaScript packages
php bin/console importmap:require lodash
php bin/console importmap:require @popperjs/core

# Add CSS packages  
php bin/console importmap:require bootstrap/dist/css/bootstrap.min.css

# Update existing packages
php bin/console importmap:update
```

## Performance Features

- **FrankenPHP**: Worker mode for optimal PHP performance
- **Turbo**: Fast page transitions without full reloads  
- **HTTP/2**: Automatic HTTP/2 support via Caddy
- **AssetMapper**: No build step, instant development
- **CDN delivery**: External dependencies loaded from CDN
- **Native ES6 modules**: Leverages browser capabilities
- **Symfony 7.1**: Latest stable version with performance improvements
- **PHP 8.3**: Latest PHP with enhanced performance and features
- **OPcache**: Optimized for production
- **Progressive enhancement**: Works with JavaScript disabled

## Symfony 7.1 New Features

This project leverages the latest Symfony 7.1 features:
- **Improved AssetMapper**: Better integration with modern frontend tools
- **Enhanced Routing**: Modern attribute-based routing (replacing annotations)
- **Performance improvements**: Better caching and optimization
- **Security enhancements**: Latest security features and best practices
- **Developer experience**: Improved debugging and error handling
- **Doctrine ORM 3.0**: Latest ORM version with better performance