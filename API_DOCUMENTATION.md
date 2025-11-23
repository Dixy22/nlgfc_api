# NLGFC CMS API Documentation

## Base URL
```
http://your-domain.com/api
```

## Authentication
Currently, all endpoints are public. Authentication can be enabled by uncommenting the protected routes section in `routes/api.php`.

## Response Format
All API responses are in JSON format. Paginated responses follow Laravel's pagination structure:

```json
{
  "data": [...],
  "current_page": 1,
  "per_page": 15,
  "total": 100,
  "last_page": 7,
  "from": 1,
  "to": 15
}
```

## Common Query Parameters

### Pagination
- `per_page` (integer): Number of items per page (default: 15)

### Filtering & Search
- `search` (string): Search term for text fields
- Various resource-specific filters (see individual endpoints)

---

## Endpoints

### Pages

#### Get Page by Slug
```
GET /api/pages/{slug}
```

**Response:**
```json
{
  "id": 1,
  "title": "About Us",
  "slug": "about-us",
  "website_content": {...},
  "created_at": "2025-01-01T00:00:00.000000Z",
  "updated_at": "2025-01-01T00:00:00.000000Z"
}
```

---

### Categories

#### List All Categories
```
GET /api/categories
```

**Response:**
```json
[
  {
    "id": 1,
    "name": "News",
    "slug": "news",
    "created_at": "2025-01-01T00:00:00.000000Z",
    "updated_at": "2025-01-01T00:00:00.000000Z"
  }
]
```

#### Get Category
```
GET /api/categories/{id}
```

---

### Posts

#### List Posts (Paginated)
```
GET /api/posts?per_page=15&category_id=1&local_authority_id=1&search=keyword
```

**Query Parameters:**
- `per_page` (integer): Items per page (default: 15)
- `category_id` (integer): Filter by category
- `local_authority_id` (integer): Filter by local authority
- `search` (string): Search in title

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Post Title",
      "slug": "post-title",
      "content": "Post content...",
      "image": "path/to/image.jpg",
      "status": "published",
      "category": {
        "id": 1,
        "name": "News"
      },
      "local_authority": null,
      "user": {
        "id": 1,
        "name": "John Doe"
      },
      "created_at": "2025-01-01T00:00:00.000000Z"
    }
  ],
  "current_page": 1,
  "per_page": 15,
  "total": 50
}
```

#### Get Post
```
GET /api/posts/{id}
```

#### Get Latest Posts
```
GET /api/posts/latest/{count?}
```

**Parameters:**
- `count` (integer, optional): Number of posts (default: 3)

---

### Documents

#### List Documents (Paginated)
```
GET /api/documents?per_page=15&document_category_id=1&search=keyword
```

**Query Parameters:**
- `per_page` (integer): Items per page (default: 15)
- `document_category_id` (integer): Filter by category
- `search` (string): Search in name

#### Get Document
```
GET /api/documents/{id}
```

---

### Document Categories

#### List Document Categories
```
GET /api/document-categories?main_only=true
```

**Query Parameters:**
- `main_only` (boolean): Return only main categories (no parent)

#### Get Document Category
```
GET /api/document-categories/{id}
```

---

### Executive Management

#### List Executive Management
```
GET /api/executive-management
```

**Response:**
```json
[
  {
    "id": 1,
    "name": "John Doe",
    "position": "CEO",
    "image": "path/to/image.jpg",
    "status": true,
    "sort_order": 1,
    "bio": "Biography text...",
    "created_at": "2025-01-01T00:00:00.000000Z"
  }
]
```

#### Get Executive Management
```
GET /api/executive-management/{id}
```

---

### Board of Directors

#### List Board of Directors
```
GET /api/board-of-directors
```

#### Get Board of Director
```
GET /api/board-of-directors/{id}
```

---

### Partners

#### List Partners
```
GET /api/partners
```

**Response:**
```json
[
  {
    "id": 1,
    "name": "Partner Name",
    "logo": "path/to/logo.jpg",
    "created_at": "2025-01-01T00:00:00.000000Z"
  }
]
```

#### Get Partner
```
GET /api/partners/{id}
```

---

### Projects

#### List Projects (Paginated)
```
GET /api/projects?per_page=15&project_status_id=1&funding_type_id=1&search=keyword
```

**Query Parameters:**
- `per_page` (integer): Items per page (default: 15)
- `project_status_id` (integer): Filter by status
- `funding_type_id` (integer): Filter by funding type
- `search` (string): Search in name

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Project Name",
      "slug": "project-name",
      "description": "Project description...",
      "logo": "path/to/logo.jpg",
      "bg_image": "path/to/bg.jpg",
      "website": "https://example.com",
      "status": {
        "id": 1,
        "name": "Current"
      },
      "fundingType": {
        "id": 1,
        "name": "Government"
      },
      "created_at": "2025-01-01T00:00:00.000000Z"
    }
  ],
  "current_page": 1,
  "per_page": 15
}
```

#### Get Project
```
GET /api/projects/{id}
```

Includes related `laProjectsStats`.

---

### Project Statuses

#### List Project Statuses
```
GET /api/project-statuses
```

**Response:**
```json
[
  {
    "id": 1,
    "name": "Current",
    "slug": "current",
    "projects_count": 10
  }
]
```

#### Get Project Status
```
GET /api/project-statuses/{id}
```

---

### Funding Types

#### List Funding Types
```
GET /api/funding-types
```

**Response:**
```json
[
  {
    "id": 1,
    "name": "Government",
    "slug": "government",
    "projects_count": 5
  }
]
```

#### Get Funding Type
```
GET /api/funding-types/{id}
```

---

### Vacancies

#### List Vacancies (Paginated)
```
GET /api/vacancies?per_page=15&status=active&department_id=1&include_expired=false&search=keyword
```

**Query Parameters:**
- `per_page` (integer): Items per page (default: 15)
- `status` (string): Filter by status (default: active)
- `department_id` (integer): Filter by department
- `include_expired` (boolean): Include expired vacancies (default: true)
- `search` (string): Search in title

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Job Title",
      "slug": "job-title",
      "description": "Job description...",
      "department": {
        "id": 1,
        "name": "IT Department"
      },
      "location": "Lilongwe",
      "expiry_date": "2025-12-31",
      "status": "active",
      "created_at": "2025-01-01T00:00:00.000000Z"
    }
  ],
  "current_page": 1,
  "per_page": 15
}
```

#### Get Vacancy
```
GET /api/vacancies/{id}
```

---

### Local Authorities

#### List Local Authorities
```
GET /api/local-authorities
```

**Response:**
```json
[
  {
    "id": 1,
    "name": "Blantyre City Council",
    "slug": "blantyre-city-council",
    "profile": "Profile text...",
    "created_at": "2025-01-01T00:00:00.000000Z"
  }
]
```

#### Get Local Authority
```
GET /api/local-authorities/{id}
```

---

### Departments

#### List Departments
```
GET /api/departments
```

**Response:**
```json
[
  {
    "id": 1,
    "name": "IT Department",
    "description": "Department description...",
    "divisions": [
      {
        "id": 1,
        "name": "Software Development"
      }
    ],
    "created_at": "2025-01-01T00:00:00.000000Z"
  }
]
```

#### Get Department
```
GET /api/departments/{id}
```

---

### Divisions

#### List Divisions
```
GET /api/divisions?department_id=1
```

**Query Parameters:**
- `department_id` (integer): Filter by department

**Response:**
```json
[
  {
    "id": 1,
    "name": "Software Development",
    "department_id": 1,
    "description": "Division description...",
    "department": {
      "id": 1,
      "name": "IT Department"
    },
    "created_at": "2025-01-01T00:00:00.000000Z"
  }
]
```

#### Get Division
```
GET /api/divisions/{id}
```

---

### LA News (Local Authority News)

#### List LA News (Paginated)
```
GET /api/la-news?per_page=15&local_authority_id=1
```

**Query Parameters:**
- `per_page` (integer): Items per page (default: 15)
- `local_authority_id` (integer): Filter by local authority

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "LA News Title",
      "slug": "la-news-title",
      "content": "News content...",
      "status": "published",
      "image": "path/to/image.jpg",
      "local_authority": {
        "id": 1,
        "name": "Blantyre City Council"
      },
      "user": {
        "id": 1,
        "name": "John Doe"
      },
      "created_at": "2025-01-01T00:00:00.000000Z"
    }
  ],
  "current_page": 1,
  "per_page": 15
}
```

#### Get LA News
```
GET /api/la-news/{id}
```

---

### LA Reports (Local Authority Reports)

#### List LA Reports (Paginated)
```
GET /api/la-reports?per_page=15&local_authority_id=1&type=financial&period=quarterly
```

**Query Parameters:**
- `per_page` (integer): Items per page (default: 15)
- `local_authority_id` (integer): Filter by local authority
- `type` (string): Filter by type (financial, technical)
- `period` (string): Filter by period (quarterly, annually)

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Q1 Financial Report",
      "type": "financial",
      "period": "quarterly",
      "file": "path/to/file.pdf",
      "description": "Report description...",
      "local_authority": {
        "id": 1,
        "name": "Blantyre City Council"
      },
      "created_at": "2025-01-01T00:00:00.000000Z"
    }
  ],
  "current_page": 1,
  "per_page": 15
}
```

#### Get LA Report
```
GET /api/la-reports/{id}
```

---

### LA Projects Stats

#### List LA Projects Stats (Paginated)
```
GET /api/la-projects-stats?per_page=15&local_authority_id=1&project_id=1
```

**Query Parameters:**
- `per_page` (integer): Items per page (default: 15)
- `local_authority_id` (integer): Filter by local authority
- `project_id` (integer): Filter by project

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "total_projects": 10,
      "no_of_beneficiaries": 500,
      "total_funds_disbursed": "1000000.00",
      "project": {
        "id": 1,
        "name": "Project Name"
      },
      "local_authority": {
        "id": 1,
        "name": "Blantyre City Council"
      },
      "created_at": "2025-01-01T00:00:00.000000Z"
    }
  ],
  "current_page": 1,
  "per_page": 15
}
```

#### Get LA Projects Stat
```
GET /api/la-projects-stats/{id}
```

---

### Videos

#### List Videos (Paginated)
```
GET /api/videos?per_page=15
```

**Query Parameters:**
- `per_page` (integer): Items per page (default: 15)

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Video Title",
      "url": "https://youtube.com/watch?v=...",
      "status": "active",
      "description": "Video description...",
      "user": {
        "id": 1,
        "name": "John Doe"
      },
      "created_at": "2025-01-01T00:00:00.000000Z"
    }
  ],
  "current_page": 1,
  "per_page": 15
}
```

#### Get Video
```
GET /api/videos/{id}
```

---

### Procurement Notices

#### List Procurement Notices (Paginated)
```
GET /api/procurement-notices?per_page=15&type=tender&status=active
```

**Query Parameters:**
- `per_page` (integer): Items per page (default: 15)
- `type` (string): Filter by type
- `status` (string): Filter by status (active, closed, cancelled)

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Procurement Notice Title",
      "slug": "procurement-notice-title",
      "description": "Notice description...",
      "type": "tender",
      "reference": "REF-001",
      "closing_date": "2025-12-31",
      "status": "active",
      "created_at": "2025-01-01T00:00:00.000000Z"
    }
  ],
  "current_page": 1,
  "per_page": 15
}
```

#### Get Procurement Notice
```
GET /api/procurement-notices/{id}
```

---

### Service Providers

#### List Service Providers
```
GET /api/service-providers
```

**Response:**
```json
[
  {
    "id": 1,
    "name": "Service Provider Name",
    "logo": "path/to/logo.jpg",
    "created_at": "2025-01-01T00:00:00.000000Z"
  }
]
```

#### Get Service Provider
```
GET /api/service-providers/{id}
```

---

## Error Responses

### 404 Not Found
```json
{
  "message": "Resource not found"
}
```

### 422 Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "field_name": ["The field name is required."]
  }
}
```

### 500 Server Error
```json
{
  "message": "Server Error"
}
```

---

## Notes

1. **Pagination**: Most list endpoints support pagination via `per_page` query parameter
2. **Filtering**: Many endpoints support filtering by related resources (e.g., `category_id`, `local_authority_id`)
3. **Search**: Text-based endpoints support `search` parameter for searching in title/name fields
4. **Relationships**: Most endpoints include related data (e.g., category, user, local_authority) in responses
5. **Status Filtering**: Some endpoints filter by status by default (e.g., posts show only "published", vacancies show only "active")

---

## Example Usage (Nuxt.js)

```javascript
// Fetch paginated posts
const { data } = await $fetch('/api/posts', {
  params: {
    per_page: 10,
    category_id: 1,
    search: 'keyword'
  }
})

// Fetch single project with relationships
const project = await $fetch(`/api/projects/${id}`)

// Fetch latest posts
const latestPosts = await $fetch('/api/posts/latest/5')
```

---

## Version
API Version: 1.0
Last Updated: 2025-01-22

