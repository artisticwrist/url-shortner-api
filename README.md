# 🔗 URL Shortener API (Laravel)

A simple and clean **URL Shortener API** built with **Laravel**.
It allows users to create short URLs, update existing ones, and redirect short codes to their original URLs.

---

## 🚀 Features

* Create custom short URLs
* Redirect short URLs to original links
* Update existing short URLs
* Input validation & error handling
* JSON-based API responses

---

## 🛠 Tech Stack

* **Backend:** PHP (Laravel)
* **Database:** MySQL
* **API Style:** REST
* **Validation:** Laravel Request Validation

---

## API Endpoints

### Create Short URL

**Endpoint**

```
POST /shorten
```

**Request Body**

```json
{
  "url": "https://example.com",
  "short_code": "example"
}
```

**Response**

```json
{
  "short_url": "https://your-domain.com/example",
  "code": "example"
}
```

---

### Redirect to Original URL

**Endpoint**

```
GET /{short_code}
```

**Example**

```
GET /example
```

**Behavior**

* Redirects the user to the original URL linked to the short code.
* Returns `404` if the short code does not exist.

---

### Update Short URL

**Endpoint**

```
PUT /short-url/{code}
```

**Request Body**

```json
{
  "url": "https://new-example.com"
}
```

**Response**

```json
{
  "message": "URL updated successfully",
  "short_code": "example",
  "new_url": "https://new-example.com"
}
```

---

## Validation Rules

* `url` must be a valid URL
* `short_code` must be unique
* Invalid or missing data returns validation errors
* Non-existing short codes return `404`

---

## Controller Logic

* **store()** → Creates a short URL
* **redirect()** → Redirects short code to original URL
* **update()** → Updates the original URL for an existing short code

---

## Use Cases

* URL shortening services
* Marketing & campaign tracking
* Link sharing platforms
* Internal tools & dashboards
