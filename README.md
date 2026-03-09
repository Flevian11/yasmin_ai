<p align="center">
<img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="350">
</p>

<h1 align="center">Yasmin AI</h1>

<p align="center">
A modular AI assistant platform built with Laravel, Python microservices, and local LLM inference via Ollama.
</p>

<p align="center">
<img src="https://img.shields.io/badge/Laravel-Backend-red">
<img src="https://img.shields.io/badge/Python-AI%20Services-blue">
<img src="https://img.shields.io/badge/Ollama-Local%20LLM-green">
<img src="https://img.shields.io/badge/Status-Active%20Development-orange">
</p>

---

# System Overview

**Yasmin AI** is an AI-powered conversational system designed to integrate modern web technologies with local large language models (LLMs).

The platform combines:

* A **Laravel-based web application layer**
* **Python-powered AI service endpoints**
* **Local LLM inference via Ollama**
* **Persistent chat memory and conversation storage**

The architecture enables the system to function as a **self-hosted AI assistant platform**, capable of running fully locally or integrating external AI services.

Development instance:

```
yasmin.yaliid.cloud
```

---

# Core Features

* Persistent multi-session chat system
* Structured chat history storage
* Automatic conversation titling
* Chat session management
* Modular AI backend architecture
* REST-based AI inference endpoints
* Local LLM execution via Ollama
* Responsive real-time chat interface
* Extensible AI pipeline

---

# Technology Stack

## Web Application Layer

* Laravel Framework
* PHP 8+
* Blade Template Engine
* TailwindCSS
* JavaScript

## AI Backend Services

* Python
* FastAPI / Flask (API layer)
* RESTful inference endpoints

## AI Runtime

* Ollama
* Local LLM models (Phi, Mistral, Llama variants)

## Data Storage

* SQLite (development)
* MySQL/PostgreSQL (future production scaling)

---

# System Architecture

```
Client Browser
      │
      ▼
Laravel Web Application
(Chat Interface + Session Management)
      │
      ▼
Chat Controller Layer
      │
      ▼
Conversation Storage (SQLite)
      │
      ▼
AI Gateway Service
      │
      ▼
Python AI Microservice
      │
      ▼
Ollama Runtime
      │
      ▼
Local LLM Model
```

---

# Database

The system currently uses **SQLite** for lightweight development.

Database file:

```
database/database.sqlite
```

Chat data stored includes:

* chat_sessions
* messages
* conversation metadata
* message roles (user / assistant)

---

# Project Structure

```
app/
routes/
resources/
database/
public/
config/
```

Ignored in version control:

```
vendor/
node_modules/
.env
storage/
```

---

# Installation

Clone repository

```
git clone https://github.com/Flevian11/yasmin-ai.git
```

Enter project directory

```
cd yasmin-ai
```

Install dependencies

```
composer install
```

Create environment configuration

```
cp .env.example .env
```

Generate application key

```
php artisan key:generate
```

---

# SQLite Setup

Create the database file:

```
touch database/database.sqlite
```

Update `.env` configuration:

```
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Run migrations

```
php artisan migrate
```

---

# Python AI Service

The AI inference layer is exposed through **Python-based API services** responsible for:

* LLM prompt handling
* response streaming
* context processing
* model interaction with Ollama

Example stack:

```
Python
FastAPI
Ollama
Local LLM
```

---

# Development Server

Run the Laravel development server:

```
php artisan serve
```

Application will be available at:

```
http://127.0.0.1:8000
```

---

# Development Status

The system is currently under active development.

Upcoming improvements include:

* AI streaming responses
* long-term memory support
* contextual embeddings
* vector search
* model switching
* distributed AI service architecture

---

# Author

Flevian Ochoka Ahithopel
Software Developer | AI Systems Builder

---

# License

This project is open-source and intended for research and development purposes.
