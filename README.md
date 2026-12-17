# SupportDesk – AI-Powered Customer Support Management System

A full-stack customer support management application built with **Laravel 13**, **PHP**, and **MySQL**, featuring customer and ticket management with locally hosted AI assistance.

Live Demo: https://supportdesk-ai-powered-laravel-13.onrender.com/login

Demo Login

Email: demo@supportcrm.com
Password: P@ssword123!

Important Note: Demo account is provided for evaluation purposes.

## Features

- **Dashboard** – Overview of customers, tickets, and ticket statuses.
- **Customer Management** – Create, view, update, and delete customer records.
- **Ticket Management** – Manage support tickets, priorities, and statuses.
- **REST API** – API endpoints for customer and ticket operations.
- **Authentication** – Secure web authentication and Laravel Sanctum API authentication.
- **AI Ticket Assistant** – Generate ticket summaries and suggested customer replies.
- **Regenerate Suggestions** – Generate alternative AI responses when needed.
- **Responsive Interface** – Modern interface built with Blade and Tailwind CSS.

## AI Integration

The application integrates a locally hosted language model through **Ollama**.

| Component | Technology |
|---|---|
| AI Runtime | Ollama |
| AI Model | Llama 3.2 3B |
| Integration | Laravel HTTP Client |
| AI Features | Ticket summarization and reply suggestions |

AI-generated suggestions are reviewed by the human support agent before being used.

## Technology Stack

- Backend: Laravel 13, PHP 8.5
- Database: MySQL 8
- Frontend: Blade, Tailwind CSS, JavaScript
- API Authentication: Laravel Sanctum
- AI Runtime: Ollama
- AI Model: Llama 3.2 3B
- Build Tool: Vite
- Development Environment: Laravel Herd
- Version Control: Git and GitHub

## Installation

### Prerequisites

- PHP 8.5+
- Composer
- MySQL 8+
- Node.js and npm
- Ollama (for local AI features)

### Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/rajanagarajan/supportdesk-ai-powered-laravel-13.git
   cd supportdesk-ai-powered-laravel-13
   ```

2. Install dependencies:

   ```bash
   composer install
   npm install
   ```

3. Configure environment:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. Configure MySQL credentials in `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=support_crm
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Create the `support_crm` database in MySQL before running migrations.

5. Run migrations:

   ```bash
   php artisan migrate
   ```

6. Build frontend assets:

   ```bash
   npm run build
   ```

7. Start Laravel:

   ```bash
   php artisan serve
   ```

### Local AI Setup

1. Install Ollama.
2. Download the model:

   ```bash
   ollama pull llama3.2:3b
   ```

3. Configure the following in `.env`:

   ```env
   AI_OLLAMA_ENABLED=true
   AI_OLLAMA_BASE_URL=http://127.0.0.1:11434/v1
   AI_OLLAMA_KEY=ollama
   AI_OLLAMA_MODEL=llama3.2:3b
   AI_TIMEOUT=90
   ```

4. Ensure Ollama is running and access the ticket assistant from the application.

## Project Structure

```text
app/
 ├── Http/Controllers/
 ├── Models/
 └── Services/
      └── TicketAiService.php

config/
database/
resources/
 ├── css/
 ├── js/
 └── views/
routes/
 ├── api.php
 └── web.php
tests/
```

## Testing

Run the application test suite:

```bash
php artisan test
```

## Security

- Environment-specific credentials are stored in `.env`.
- Real API keys and database passwords should never be committed.
- `.env` is excluded through `.gitignore`.

## Project Status

Developed as a full-stack Laravel portfolio project to demonstrate backend development, REST API implementation, database management, responsive frontend development, and local AI integration.

## License

This project is available for learning and portfolio demonstration. Add a formal license if you intend to grant others reuse rights.


## Role-Based Access Control (RBAC)

- **Admin:** Full access to customer and ticket management operations.
- **Demo User:** Read-only access to the application for evaluation purposes.
- Role-based authorization restricts unauthorized create, update, and delete operations.
- Access restrictions are enforced on the backend, not just hidden in the user interface.

## Application Screenshots

### Login Page
![Login](screenshots/login.png)

### Tickets Dashboard
![Tickets](screenshots/tickets.png)

### AI Ticket Analysis
![AI Response](screenshots/ai-response.png)
