# Job Tracker

A full-stack Laravel application and versioned REST API designed to help job seekers organise applications, manage company records, and track their progress throughout the recruitment process.

[**Live Demo ↗**](https://job-tracker.fatihirfan.com/) · [GitHub Repository](https://github.com/faatehirfan)

![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4-FB70A9?logo=livewire&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL%20%7C%20SQLite-4479A1?logo=mysql&logoColor=white)

## Visual Preview

| Applications Dashboard | Application Details |
|:---:|:---:|
| ![Applications list view](docs/images/applications-index.png) | ![Application detail and stage history](docs/images/applications-detail.png) |

| Companies Directory |
|:---:|
| ![Companies directory view](docs/images/companies-index.png) |

## Overview

Job Tracker is a personal job application management system built with Laravel 13. It provides a centralised workspace for managing job opportunities, organising company information, and monitoring application progress.

Applications are organised into a five-stage recruitment pipeline: Wishlist, Applied, Interviewing, Offer, and Rejected. Each application maintains its own status history, allowing users to track changes throughout the recruitment process.

The system supports both an authenticated web interface and a versioned REST API (`/api/v1`), sharing the same business logic and validation rules across both interfaces.

## Key Features

### 1. Application & Pipeline Management

- **Application Tracking** — Manage job opportunities with company details, job titles, salary ranges, application dates, notes, and tags.
- **Five-Stage Pipeline** — Organise applications across Wishlist, Applied, Interviewing, Offer, and Rejected stages.
- **Stage History** — Maintain a chronological record of application status changes, including optional transition notes.
- **Business Rule Enforcement** — Prevent invalid status transitions while supporting forward-stage progression and rejection from active stages.
- **Automatic Application Dates** — Automatically assign the application date when an opportunity moves out of the Wishlist stage without an explicitly provided date.

### 2. Company & Tag Management

- **Company Directory** — Maintain company records and associate job applications with their respective companies.
- **Tag Organisation** — Create and manage reusable tags to categorise job applications.
- **User-Specific Data** — Keep companies, applications, and tags isolated between authenticated users.

### 3. Authentication & Security

- **User Authentication** — Implemented using Laravel Fortify, supporting registration, login, password reset, and email verification.
- **Password Security** — Enforce stronger password requirements, including minimum length, character diversity, and compromised-password checks.
- **Rate Limiting** — Apply configurable request limits to authentication and API endpoints.
- **Resource Authorisation** — Use Laravel Policies to ensure users can only access and manage resources they own.
- **API Authentication** — Secure REST API endpoints using Laravel Sanctum bearer tokens, with token issuance and revocation support.

### 4. REST API

- **Versioned API** — Expose application functionality through a structured `/api/v1` endpoint.
- **Resource Endpoints** — Support application and company management through RESTful API routes.
- **Request Validation** — Reuse Form Request validation rules across web and API interfaces.
- **JSON Resources** — Structure API responses using Laravel JSON Resources.
- **Pagination & Filtering** — Support paginated application listings with status filtering and configurable page sizes.
- **Consistent Error Responses** — Return standardised JSON error messages and appropriate HTTP status codes.

## Technical Highlights

Beyond the application features, several engineering decisions were implemented to improve data consistency, maintainability, and security.

| Area | Implementation |
|:---|:---|
| Business Logic | Centralised application operations in `JobApplicationService` |
| Database Transactions | Keep application updates and status history records consistent using `DB::transaction()` |
| State Management | Enforce application stage transitions through `ApplicationStatus::canMoveTo()` |
| Data Integrity | Validate company ownership, per-user uniqueness, and salary range constraints |
| Authorisation | Implement Laravel Policies with owner-scoped queries |
| Data History | Store immutable application status change records |
| Error Handling | Standardise API responses and prevent internal exception details from leaking |
| Code Quality | Use Laravel Pint and Larastan for formatting and static analysis |
| Automated Testing | Use Pest for application and API testing |
| Continuous Integration | Run automated checks through GitHub Actions |

## Tech Stack

| Layer | Technologies |
|:---|:---|
| **Backend** | PHP 8.3+, Laravel 13, Laravel Fortify, Laravel Sanctum |
| **Frontend** | Livewire 4, Livewire Flux, Blade, Tailwind CSS 4, Vite |
| **Database** | SQLite (production and testing), MySQL (local development) |
| **Testing & Quality** | Pest 5, Laravel Pint, Larastan / PHPStan |
| **Authentication** | Laravel Fortify, Laravel Sanctum |
| **Infrastructure** | AWS Lightsail, Ubuntu 24.04, Apache |
| **Development Tools** | Git, Composer, npm, GitHub Actions |

## Architecture Overview

The application follows Laravel's MVC architecture with a shared service layer to centralise business rules across web and API requests.

```text
              Incoming Requests
                      |
             +--------+--------+
             |                 |
         Web Routes         API Routes
             |                 |
       Fortify Session    Sanctum Bearer
             |                 |
       Web Controllers    API Controllers
             |                 |
             +--------+--------+
                      |
                Form Requests
                 & Policies
                      |
                      |
            JobApplicationService
                      |
                      |
              Eloquent Models
                      |
                      |
                  Database
                SQLite/MySQL
```

**Architecture decisions:**

- **Shared Business Logic:** Application operations are handled through `JobApplicationService`, avoiding duplicated business rules between web and API controllers.
- **Separation of Concerns:** Controllers handle incoming requests, Form Requests handle validation, Policies handle authorisation, and services handle application operations.
- **Transactional Operations:** Database transactions maintain consistency between application records and their corresponding status history.
- **API Versioning:** API endpoints are organised under `/api/v1` to establish a versioned interface for future development.

## Setup & Deployment

The application is deployed on an AWS Lightsail Ubuntu 24.04 VPS using Apache.

For server prerequisites, environment configuration, Apache Virtual Host setup, database configuration, and deployment instructions, see the [Deployment Guide](docs/DEPLOY.md).

## Contact

**Fatih Irfan**

- Email: [fathirfnz@gmail.com](mailto:fathirfnz@gmail.com)
- GitHub: [@faatehirfan](https://github.com/faatehirfan)
- LinkedIn: [fatihirfan](https://www.linkedin.com/in/fatihirfan/)
