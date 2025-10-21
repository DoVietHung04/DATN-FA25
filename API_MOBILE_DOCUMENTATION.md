# API Documentation - Hệ thống Quản lý Thư viện

## Tổng quan
API này cung cấp các endpoint để tương tác với hệ thống quản lý thư viện, hỗ trợ cả web application và mobile app.

**Base URL:** `http://your-domain.com/api`

## Authentication
API sử dụng Laravel Sanctum để xác thực. Một số endpoint yêu cầu authentication, một số khác có thể truy cập công khai.

## Endpoints

### 1. Borrow Management (Quản lý mượn sách)

#### 1.1 Lấy danh sách phiếu mượn của độc giả
```
GET /api/borrows/reader?reader_id={id}
```

**Parameters:**
- `reader_id` (required): ID của độc giả

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "book_title": "Tên sách",
            "book_author": "Tác giả",
            "book_image": "path/to/image.jpg",
            "borrow_date": "01/01/2024",
            "due_date": "15/01/2024",
            "return_date": null,
            "status": "Dang muon",
            "extensions_count": 0,
            "max_extensions": 2,
            "can_extend": true,
            "is_overdue": false,
            "days_overdue": 0,
            "librarian_name": "Tên thủ thư"
        }
    ]
}
```

#### 1.2 Lấy chi tiết phiếu mượn
```
GET /api/borrows/{id}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "reader": {
            "id": 1,
            "name": "Tên độc giả",
            "card_number": "RD001",
            "email": "reader@example.com"
        },
        "book": {
            "id": 1,
            "title": "Tên sách",
            "author": "Tác giả",
            "year": 2023,
            "image": "path/to/image.jpg",
            "description": "Mô tả sách"
        },
        "borrow_date": "01/01/2024",
        "due_date": "15/01/2024",
        "return_date": null,
        "status": "Dang muon",
        "extensions_count": 0,
        "max_extensions": 2,
        "can_extend": true,
        "is_overdue": false,
        "days_overdue": 0,
        "librarian": {
            "id": 1,
            "name": "Tên thủ thư"
        },
        "notes": "Ghi chú",
        "fines": []
    }
}
```

#### 1.3 Gia hạn mượn sách
```
POST /api/borrows/{id}/extend
```

**Body:**
```json
{
    "days": 7
}
```

**Response:**
```json
{
    "success": true,
    "message": "Borrow extended successfully",
    "data": {
        "new_due_date": "22/01/2024",
        "extensions_count": 1
    }
}
```

#### 1.4 Trả sách
```
POST /api/borrows/{id}/return
```

**Response:**
```json
{
    "success": true,
    "message": "Book returned successfully",
    "data": {
        "return_date": "15/01/2024",
        "was_overdue": false,
        "days_overdue": 0
    }
}
```

#### 1.5 Lấy thống kê mượn sách của độc giả
```
GET /api/borrows/reader/stats?reader_id={id}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "total_borrows": 10,
        "active_borrows": 2,
        "returned_books": 8,
        "overdue_books": 0,
        "total_extensions": 3
    }
}
```

### 2. Books Management (Quản lý sách)

#### 2.1 Lấy danh sách sách có thể mượn
```
GET /api/books/available?search={keyword}&category_id={id}
```

**Parameters:**
- `search` (optional): Từ khóa tìm kiếm
- `category_id` (optional): ID danh mục

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "title": "Tên sách",
            "author": "Tác giả",
            "year": 2023,
            "image": "path/to/image.jpg",
            "description": "Mô tả sách",
            "category": {
                "id": 1,
                "name": "Tên danh mục"
            },
            "average_rating": 4.5,
            "reviews_count": 10
        }
    ]
}
```

### 3. Authentication (Xác thực)

#### 3.1 Đăng nhập
```
POST /api/auth/login
```

**Body:**
```json
{
    "email": "user@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "Tên người dùng",
            "email": "user@example.com",
            "role": "admin"
        },
        "token": "sanctum_token_here"
    }
}
```

#### 3.2 Đăng ký
```
POST /api/auth/register
```

**Body:**
```json
{
    "name": "Tên người dùng",
    "email": "user@example.com",
    "password": "password",
    "password_confirmation": "password"
}
```

#### 3.3 Lấy thông tin user
```
GET /api/auth/user
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Tên người dùng",
        "email": "user@example.com",
        "role": "admin"
    }
}
```

#### 3.4 Đăng xuất
```
POST /api/auth/logout
```

**Headers:**
```
Authorization: Bearer {token}
```

### 4. Books API (Sách)

#### 4.1 Lấy danh sách sách
```
GET /api/books
```

#### 4.2 Lấy chi tiết sách
```
GET /api/books/{id}
```

#### 4.3 Lấy sách nổi bật
```
GET /api/books/featured
```

#### 4.4 Lấy danh mục
```
GET /api/categories
```

### 5. Reviews API (Đánh giá)

#### 5.1 Tạo đánh giá
```
POST /api/reviews
```

**Body:**
```json
{
    "book_id": 1,
    "rating": 5,
    "comment": "Sách rất hay!"
}
```

#### 5.2 Lấy đánh giá của sách
```
GET /api/books/{bookId}/reviews
```

### 6. Favorites API (Yêu thích)

#### 6.1 Toggle yêu thích
```
POST /api/favorites/toggle
```

**Body:**
```json
{
    "book_id": 1
}
```

## Error Responses

Tất cả các endpoint đều trả về response theo format:

```json
{
    "success": false,
    "message": "Error message",
    "errors": {
        "field": ["Validation error message"]
    }
}
```

**HTTP Status Codes:**
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `500` - Internal Server Error

## Rate Limiting

API có rate limiting để bảo vệ khỏi spam:
- 60 requests per minute cho authenticated users
- 20 requests per minute cho anonymous users

## CORS

API hỗ trợ CORS cho các domain được phép. Cấu hình trong `config/cors.php`.

## Examples

### JavaScript/Fetch
```javascript
// Lấy danh sách phiếu mượn
const response = await fetch('/api/borrows/reader?reader_id=1');
const data = await response.json();

// Gia hạn mượn sách
const extendResponse = await fetch('/api/borrows/1/extend', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
    },
    body: JSON.stringify({ days: 7 })
});
```

### cURL
```bash
# Lấy danh sách phiếu mượn
curl -X GET "http://your-domain.com/api/borrows/reader?reader_id=1"

# Gia hạn mượn sách
curl -X POST "http://your-domain.com/api/borrows/1/extend" \
     -H "Content-Type: application/json" \
     -d '{"days": 7}'
```

## Mobile App Integration

API được thiết kế để hỗ trợ mobile app với các tính năng:
- Offline support (caching)
- Push notifications
- Image optimization
- Pagination
- Search và filtering

## Security

- Tất cả sensitive endpoints đều yêu cầu authentication
- Input validation cho tất cả requests
- Rate limiting để chống spam
- CORS configuration
- SQL injection protection
- XSS protection


