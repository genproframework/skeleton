# GenPro Framework Skeleton

A modern PHP framework skeleton for building web applications.

## Requirements

- PHP >= 8.1
- Composer

## Installation

```bash
composer create-project genproframework/skeleton myapp
cd myapp
```

## Configuration

1. Copy `.env.example` to `.env`
2. Update database credentials
3. Configure your application settings

## Directory Structure

```
├── public_html/          # Web root
│   └── index.php         # Entry point
├── src/
│   ├── application/      # Application code
│   │   ├── backend/      # Backend modules
│   │   └── frontend/     # Frontend modules
│   └── configs/          # Configuration files
├── cache/                # Cache directory
├── logs/                 # Log files
└── vendor/               # Composer dependencies
```

## Quick Start

```php
// src/application/backend/modules/home/controller.php
class HomeController extends \GenProFramework\Abstracts\ControllerAbstract
{
    public function index()
    {
        $this->assign('title', 'Welcome');
        $this->show('index', true);
    }
}
```

## License

MIT License
