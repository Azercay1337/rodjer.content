Вот чистый **один README.md**, без лишней архитектурной воды — ровно как ты описал проект.

```md
# Rodjer Content

Rodjer Content is an AI-powered content automation application built with Laravel.

The system automatically collects posts from Threads, processes them using AI, and delivers improved or transformed content to Telegram or any other destination.

It is designed as a simple and flexible AI content pipeline.

---

## What It Does

Rodjer Content:

- fetches posts from Threads
- sends content to AI for processing
- generates original rewritten content
- delivers results to Telegram or any external platform

The output can be used anywhere:
- social media
- marketing channels
- blogs
- internal tools
- automation workflows
- APIs
- custom integrations

The platform is not limited to Telegram — it can send content wherever needed.

---

## Workflow

```

Threads Post
↓
AI Processing
↓
Generated Content
↓
Telegram / Anywhere

````

1. The application retrieves posts from Threads.
2. Content is processed by AI.
3. AI generates improved or transformed text.
4. The result is delivered to Telegram or any configured destination.

---

## AI Processing

AI can be used for:

- rewriting content
- generating new ideas
- improving wording
- creating original posts
- adapting tone and style

The goal is to produce **unique usable content**, not repost existing material.

---

## Tech Stack

- Laravel
- PHP 8.2+
- OpenAI API
- Telegram Bot API
- Laravel Queue System
- MySQL / PostgreSQL
- Redis (recommended)

---

## 🔧 Installation

### 1. Clone Repository

```bash
git clone https://github.com/your-repo/rodjer.content.git
cd rodjer.content
````

---

### 2. Install Dependencies

```bash
composer install
```

---

### 3. Environment Setup

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

---

### 4. Configure `.env`

Example configuration:

```
APP_NAME="Rodjer Content"

APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rodjer_content
DB_USERNAME=root
DB_PASSWORD=

OPENAI_API_KEY=
TELEGRAM_BOT_TOKEN=

QUEUE_CONNECTION=redis
```

---

### 5. Run Database Migrations

```bash
php artisan migrate
```

---

### 6. Start Application

```bash
php artisan serve
```

Application will be available at:

```
http://localhost:8000
```

---

### 7. Run Queue Worker

AI processing and delivery run through queues:

```bash
php artisan queue:work
```

---

### 8. Run Scheduler (recommended)

```bash
php artisan schedule:work
```

or add cron job:

```
* * * * * php /path-to-project/artisan schedule:run >> /dev/null 2>&1
```

---

## Result

After setup, the system automatically:

* retrieves Threads posts
* processes them with AI
* generates new content
* delivers the result to Telegram or any configured platform

---

## Use Cases

* personal brand automation
* content research
* marketing automation
* AI-assisted publishing
* social media workflows

---

## License

Private project.
