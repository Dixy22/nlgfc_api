# NLGFC CMS API Test Documentation

This document provides comprehensive test cases and examples for testing all API endpoints.

## Testing Tools

You can use any of the following tools:
- **Postman** (Recommended)
- **cURL** (Command line)
- **HTTPie** (Command line)
- **Insomnia**
- **Browser** (for GET requests)

## Base URL
```
http://localhost:8000/api
```
or
```
https://your-domain.com/api
```

---

## Test Cases

### 1. Pages

#### Test: Get Page by Slug
```bash
# cURL
curl -X GET http://localhost:8000/api/pages/about-us

# Expected: 200 OK
# Response: Page object with website_content
```

**Postman:**
- Method: GET
- URL: `{{base_url}}/pages/about-us`
- Expected Status: 200

---

### 2. Categories

#### Test: List All Categories
```bash
curl -X GET http://localhost:8000/api/categories
```

**Expected Response:**
```json
[
  {
    "id": 1,
    "name": "News",
    "slug": "news"
  }
]
```

#### Test: Get Single Category
```bash
curl -X GET http://localhost:8000/api/categories/1
```

---

### 3. Posts

#### Test: List Posts (Paginated)
```bash
# Basic request
curl -X GET "http://localhost:8000/api/posts"

# With pagination
curl -X GET "http://localhost:8000/api/posts?per_page=10"

# With filters
curl -X GET "http://localhost:8000/api/posts?per_page=10&category_id=1&search=keyword"
```

**Postman Tests:**
- Status code is 200
- Response has `data` array
- Response has pagination metadata (`current_page`, `per_page`, `total`)
- All posts have `status: "published"`

#### Test: Get Single Post
```bash
curl -X GET http://localhost:8000/api/posts/1
```

**Expected:**
- Status: 200
- Includes `category` relationship
- Includes `user` relationship

#### Test: Get Latest Posts
```bash
# Default (3 posts)
curl -X GET http://localhost:8000/api/posts/latest

# Custom count
curl -X GET http://localhost:8000/api/posts/latest/5
```

**Expected:**
- Status: 200
- Array of posts (not paginated)
- Ordered by `created_at` DESC
- Only published posts

---

### 4. Documents

#### Test: List Documents (Paginated)
```bash
curl -X GET "http://localhost:8000/api/documents?per_page=15&document_category_id=1"
```

**Postman Tests:**
- Status code is 200
- Response is paginated
- Documents include `DocumentCategory` relationship

#### Test: Get Single Document
```bash
curl -X GET http://localhost:8000/api/documents/1
```

---

### 5. Document Categories

#### Test: List All Document Categories
```bash
curl -X GET http://localhost:8000/api/document-categories
```

#### Test: List Main Categories Only
```bash
curl -X GET "http://localhost:8000/api/document-categories?main_only=true"
```

**Expected:**
- Only categories with `parent_id: null`
- Includes `children` relationship

#### Test: Get Single Document Category
```bash
curl -X GET http://localhost:8000/api/document-categories/1
```

**Expected:**
- Includes `parent` relationship
- Includes `children` relationship
- Includes `documents` relationship

---

### 6. Executive Management

#### Test: List Executive Management
```bash
curl -X GET http://localhost:8000/api/executive-management
```

**Expected:**
- Array of executive management records
- Ordered by `sort_order`

#### Test: Get Single Executive Management
```bash
curl -X GET http://localhost:8000/api/executive-management/1
```

---

### 7. Board of Directors

#### Test: List Board of Directors
```bash
curl -X GET http://localhost:8000/api/board-of-directors
```

#### Test: Get Single Board Member
```bash
curl -X GET http://localhost:8000/api/board-of-directors/1
```

---

### 8. Partners

#### Test: List Partners
```bash
curl -X GET http://localhost:8000/api/partners
```

**Expected:**
- Array of partners
- Each partner has `name` and `logo`

#### Test: Get Single Partner
```bash
curl -X GET http://localhost:8000/api/partners/1
```

---

### 9. Projects

#### Test: List Projects (Paginated)
```bash
# Basic
curl -X GET "http://localhost:8000/api/projects"

# With filters
curl -X GET "http://localhost:8000/api/projects?per_page=10&project_status_id=1&funding_type_id=1"
```

**Postman Tests:**
- Status code is 200
- Response is paginated
- Projects include `status` relationship
- Projects include `fundingType` relationship

#### Test: Get Single Project
```bash
curl -X GET http://localhost:8000/api/projects/1
```

**Expected:**
- Includes `status` relationship
- Includes `fundingType` relationship
- Includes `page` relationship
- Includes `laProjectsStats` relationship

---

### 10. Project Statuses

#### Test: List Project Statuses
```bash
curl -X GET http://localhost:8000/api/project-statuses
```

**Expected:**
- Array of statuses
- Each status includes `projects_count`

#### Test: Get Single Project Status
```bash
curl -X GET http://localhost:8000/api/project-statuses/1
```

**Expected:**
- Includes `projects` relationship

---

### 11. Funding Types

#### Test: List Funding Types
```bash
curl -X GET http://localhost:8000/api/funding-types
```

**Expected:**
- Array of funding types
- Each includes `projects_count`

#### Test: Get Single Funding Type
```bash
curl -X GET http://localhost:8000/api/funding-types/1
```

**Expected:**
- Includes `projects` relationship

---

### 12. Vacancies

#### Test: List Vacancies (Paginated)
```bash
# Basic (only active)
curl -X GET "http://localhost:8000/api/vacancies"

# With filters
curl -X GET "http://localhost:8000/api/vacancies?per_page=10&department_id=1&status=active&include_expired=false"
```

**Postman Tests:**
- Status code is 200
- Response is paginated
- Default shows only active vacancies
- Vacancies include `department` relationship
- Vacancies include `user` relationship

#### Test: Get Single Vacancy
```bash
curl -X GET http://localhost:8000/api/vacancies/1
```

---

### 13. Local Authorities

#### Test: List Local Authorities
```bash
curl -X GET http://localhost:8000/api/local-authorities
```

**Expected:**
- Array of local authorities
- Each has `name`, `slug`, `profile`

#### Test: Get Single Local Authority
```bash
curl -X GET http://localhost:8000/api/local-authorities/1
```

---

### 14. Departments

#### Test: List Departments
```bash
curl -X GET http://localhost:8000/api/departments
```

**Expected:**
- Array of departments
- Each includes `divisions` relationship

#### Test: Get Single Department
```bash
curl -X GET http://localhost:8000/api/departments/1
```

**Expected:**
- Includes `divisions` relationship

---

### 15. Divisions

#### Test: List Divisions
```bash
# All divisions
curl -X GET http://localhost:8000/api/divisions

# Filtered by department
curl -X GET "http://localhost:8000/api/divisions?department_id=1"
```

**Expected:**
- Array of divisions
- Each includes `department` relationship

#### Test: Get Single Division
```bash
curl -X GET http://localhost:8000/api/divisions/1
```

---

### 16. LA News

#### Test: List LA News (Paginated)
```bash
# Basic
curl -X GET "http://localhost:8000/api/la-news"

# Filtered by local authority
curl -X GET "http://localhost:8000/api/la-news?per_page=10&local_authority_id=1"
```

**Postman Tests:**
- Status code is 200
- Response is paginated
- News includes `local_authority` relationship
- News includes `user` relationship
- Only published news (status: "published")

#### Test: Get Single LA News
```bash
curl -X GET http://localhost:8000/api/la-news/1
```

---

### 17. LA Reports

#### Test: List LA Reports (Paginated)
```bash
# Basic
curl -X GET "http://localhost:8000/api/la-reports"

# With filters
curl -X GET "http://localhost:8000/api/la-reports?per_page=10&local_authority_id=1&type=financial&period=quarterly"
```

**Postman Tests:**
- Status code is 200
- Response is paginated
- Reports include `localAuthority` relationship
- Reports include `user` relationship

#### Test: Get Single LA Report
```bash
curl -X GET http://localhost:8000/api/la-reports/1
```

---

### 18. LA Projects Stats

#### Test: List LA Projects Stats (Paginated)
```bash
# Basic
curl -X GET "http://localhost:8000/api/la-projects-stats"

# With filters
curl -X GET "http://localhost:8000/api/la-projects-stats?per_page=10&local_authority_id=1&project_id=1"
```

**Postman Tests:**
- Status code is 200
- Response is paginated
- Stats include `project` relationship
- Stats include `localAuthority` relationship
- Stats include `user` relationship

#### Test: Get Single LA Projects Stat
```bash
curl -X GET http://localhost:8000/api/la-projects-stats/1
```

---

### 19. Videos

#### Test: List Videos (Paginated)
```bash
curl -X GET "http://localhost:8000/api/videos?per_page=10"
```

**Postman Tests:**
- Status code is 200
- Response is paginated
- Only active videos (status: "active")
- Videos include `user` relationship

#### Test: Get Single Video
```bash
curl -X GET http://localhost:8000/api/videos/1
```

---

### 20. Procurement Notices

#### Test: List Procurement Notices (Paginated)
```bash
# Basic
curl -X GET "http://localhost:8000/api/procurement-notices"

# With filters
curl -X GET "http://localhost:8000/api/procurement-notices?per_page=10&type=tender&status=active"
```

**Postman Tests:**
- Status code is 200
- Response is paginated
- Default shows only active notices
- Notices include `user` relationship

#### Test: Get Single Procurement Notice
```bash
curl -X GET http://localhost:8000/api/procurement-notices/1
```

---

### 21. Service Providers

#### Test: List Service Providers
```bash
curl -X GET http://localhost:8000/api/service-providers
```

**Expected:**
- Array of service providers
- Each has `name` and `logo`

#### Test: Get Single Service Provider
```bash
curl -X GET http://localhost:8000/api/service-providers/1
```

---

## Error Testing

### Test: 404 Not Found
```bash
curl -X GET http://localhost:8000/api/posts/99999
```

**Expected:**
- Status: 404
- Response: `{"message": "Resource not found"}`

### Test: Invalid Pagination
```bash
curl -X GET "http://localhost:8000/api/posts?per_page=abc"
```

**Expected:**
- Status: 422 or 200 (Laravel handles gracefully)
- Pagination defaults to 15

### Test: Invalid Filter
```bash
curl -X GET "http://localhost:8000/api/posts?category_id=99999"
```

**Expected:**
- Status: 200
- Empty results or no filtering applied

---

## Postman Collection Structure

Create a Postman collection with the following structure:

```
NLGFC CMS API
├── Pages
│   └── Get Page by Slug
├── Categories
│   ├── List Categories
│   └── Get Category
├── Posts
│   ├── List Posts
│   ├── Get Post
│   └── Get Latest Posts
├── Documents
│   ├── List Documents
│   └── Get Document
├── Document Categories
│   ├── List Categories
│   └── Get Category
├── Executive Management
│   ├── List
│   └── Get Single
├── Board of Directors
│   ├── List
│   └── Get Single
├── Partners
│   ├── List
│   └── Get Single
├── Projects
│   ├── List Projects
│   └── Get Project
├── Project Statuses
│   ├── List
│   └── Get Single
├── Funding Types
│   ├── List
│   └── Get Single
├── Vacancies
│   ├── List Vacancies
│   └── Get Vacancy
├── Local Authorities
│   ├── List
│   └── Get Single
├── Departments
│   ├── List
│   └── Get Single
├── Divisions
│   ├── List
│   └── Get Single
├── LA News
│   ├── List LA News
│   └── Get LA News
├── LA Reports
│   ├── List LA Reports
│   └── Get LA Report
├── LA Projects Stats
│   ├── List Stats
│   └── Get Stat
├── Videos
│   ├── List Videos
│   └── Get Video
├── Procurement Notices
│   ├── List Notices
│   └── Get Notice
└── Service Providers
    ├── List
    └── Get Single
```

---

## Automated Testing Script

### Using JavaScript (Node.js/Fetch)

```javascript
const BASE_URL = 'http://localhost:8000/api';

async function testEndpoint(name, url, expectedStatus = 200) {
  try {
    const response = await fetch(url);
    const data = await response.json();
    
    console.log(`✓ ${name}: ${response.status === expectedStatus ? 'PASS' : 'FAIL'}`);
    if (response.status !== expectedStatus) {
      console.log(`  Expected: ${expectedStatus}, Got: ${response.status}`);
    }
    return { name, status: response.status, data };
  } catch (error) {
    console.log(`✗ ${name}: FAIL - ${error.message}`);
    return { name, error: error.message };
  }
}

async function runTests() {
  console.log('Running API Tests...\n');
  
  // Test all endpoints
  await testEndpoint('List Posts', `${BASE_URL}/posts`);
  await testEndpoint('Get Post', `${BASE_URL}/posts/1`);
  await testEndpoint('List Projects', `${BASE_URL}/projects`);
  await testEndpoint('List Vacancies', `${BASE_URL}/vacancies`);
  await testEndpoint('List LA News', `${BASE_URL}/la-news`);
  // ... add more tests
  
  console.log('\nTests completed!');
}

runTests();
```

---

## Performance Testing

### Test Pagination Performance
```bash
# Test with different page sizes
time curl -X GET "http://localhost:8000/api/posts?per_page=10"
time curl -X GET "http://localhost:8000/api/posts?per_page=50"
time curl -X GET "http://localhost:8000/api/posts?per_page=100"
```

### Test Filtering Performance
```bash
# Test with filters
time curl -X GET "http://localhost:8000/api/posts?category_id=1&search=test"
```

---

## Checklist

- [ ] All GET endpoints return 200 status
- [ ] Paginated endpoints return correct structure
- [ ] Filters work correctly
- [ ] Search functionality works
- [ ] Relationships are loaded correctly
- [ ] 404 errors handled properly
- [ ] Invalid parameters handled gracefully
- [ ] Response times are acceptable (< 500ms)
- [ ] Large datasets paginate correctly
- [ ] CORS headers are set (if needed)

---

## Notes

1. **Base URL**: Update the base URL in all examples to match your environment
2. **Authentication**: If authentication is enabled, add authorization headers
3. **Rate Limiting**: Be aware of rate limiting if implemented
4. **Caching**: Some endpoints may be cached - clear cache if needed
5. **Database**: Ensure test database has sample data

---

## Version
Test Documentation Version: 1.0
Last Updated: 2025-01-22

