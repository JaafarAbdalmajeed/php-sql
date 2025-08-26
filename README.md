# Customer Orders Reporting System

An advanced reporting system built with PHP and MySQL to display customer statistics and their orders with a modern, interactive user interface.

## Key Features

### Customer Reports
- **Comprehensive Statistics**: Display order count, total amount spent, average order value
- **Advanced Search**: Search by name or email address
- **Smart Sorting**: Sort by total amount spent or last order date
- **Pagination**: 10 rows per page with easy navigation

### Order Details
- **Detailed View**: All customer orders with product details
- **Total Calculations**: Individual order totals and grand total
- **Organized Layout**: Orders displayed in separate cards

### User Interface
- **Modern Design**: Attractive and user-friendly interface
- **AJAX Interaction**: Data updates without page reload
- **Fully Responsive**: Works on all devices and screen sizes
- **Loading Indicators**: Shows loading state while fetching data

## System Requirements

- **PHP**: 7.4 or later
- **MySQL**: 5.7 or later
- **Web Server**: Apache/Nginx or XAMPP
- **Browser**: Any modern browser with JavaScript support

## Installation Steps

### 1. Database Setup
```bash
# Run database file
mysql -u root -p < database/schema_and_seed.sql
```

### 2. Database Configuration
Edit `config/db.php` file:
```php
<?php
return [
    'host' => 'localhost',
    'port' => 3306,
    'database' => 'php_sql_task',
    'username' => 'root',
    'password' => 'your_password_here',
    'charset' => 'utf8mb4',
];
```

### 3. Run the Project
- Place the project in `htdocs` folder (XAMPP)
- Or in your web server folder
- Open browser at: `http://localhost/php-sql/public/report.php`

## Database Structure

### Customers Table (customers)
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT | Unique identifier |
| `name` | VARCHAR(100) | Customer name |
| `email` | VARCHAR(100) | Email address (unique) |
| `created_at` | TIMESTAMP | Creation date |

### Orders Table (orders)
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT | Order identifier |
| `customer_id` | INT | Customer ID (linked to customers table) |
| `order_date` | DATE | Order date |
| `total_amount` | DECIMAL(10,2) | Total amount |
| `created_at` | TIMESTAMP | Creation date |

### Order Items Table (order_items)
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT | Item identifier |
| `order_id` | INT | Order ID (linked to orders table) |
| `product_name` | VARCHAR(100) | Product name |
| `quantity` | INT | Quantity |
| `price` | DECIMAL(10,2) | Price |
| `created_at` | TIMESTAMP | Creation date |

## Main SQL Queries

### Main Report Query
```sql
SELECT 
    c.id, c.name, c.email,
    COUNT(CASE WHEN o.order_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH) THEN o.id END) AS orders_count,
    COALESCE(SUM(CASE WHEN o.order_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH) THEN o.total_amount END), 0) AS total_spent,
    ROUND(AVG(CASE WHEN o.order_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH) THEN o.total_amount END),2) AS avg_order_value,
    MAX(o.order_date) AS last_order_date
FROM customers c
LEFT JOIN orders o ON c.id = o.customer_id
WHERE c.name LIKE :search OR c.email LIKE :search
GROUP BY c.id, c.name, c.email
ORDER BY $sortCol $dirCol
LIMIT :limit OFFSET :offset
```

## Project Structure

```
php-sql/
├── classes/                    # PHP Classes
│   ├── Database.php           # Database management (Singleton Pattern)
│   ├── Report.php             # Reports and queries
│   ├── Paginator.php          # Pagination system
│   ├── Customer.php           # Customer model
│   └── Order.php              # Order model
├── config/                    # Configuration files
│   └── db.php                # Database settings
├── database/                  # Database files
│   └── schema_and_seed.sql   # Database schema and sample data
├── public/                    # Public files
│   ├── api/                  # API endpoints
│   │   └── customers.php     # Customers API (AJAX)
│   ├── assets/               # Static assets
│   │   ├── css/
│   │   │   └── style.css     # Stylesheet
│   │   └── js/
│   │       └── report.js     # JavaScript for interaction
│   ├── report.php            # Main report page
│   └── orders.php            # Order details page
└── README.md                 # This file
```

## Design Decisions and Assumptions

### Security
- **PDO Usage**: With Prepared Statements to prevent SQL Injection
- **Data Sanitization**: Using `htmlspecialchars()` for data display
- **Input Validation**: Validating input data before processing

### Performance
- **Indexes**: Creating indexes on columns used for search and sorting
- **Pagination**: Maximum 10 rows per page
- **Caching**: Using Singleton Pattern for database connection

### Search and Sorting
- **Search**: Search by name or email address
- **Sorting**: By total amount spent or last order date
- **Data**: Display orders from last 12 months only

### Design
- **Simple Interface**: Easy to use and understand
- **Fully Responsive**: Works on all devices
- **Smooth Interaction**: Using AJAX for data updates

## Sample Data

The project includes:
- **12 sample customers** with diverse names and emails
- **16 sample orders** distributed over the last 12 months
- **Various products**: Electronics, mobile devices, accessories

## Troubleshooting

### Database Connection Issues
- Ensure MySQL service is running
- Check connection details in `config/db.php`
- Verify database `php_sql_task` exists

### Data Display Issues
- Ensure `utf8mb4` is used in database
- Ensure `Content-Type: text/html; charset=utf-8` header is sent

### JavaScript Issues
- Ensure JavaScript is enabled in browser
- Check browser console for errors
- Verify JavaScript file paths are correct

## Additional Notes

### Technologies Used
- **PHP**: Backend programming language
- **MySQL**: Database management system
- **JavaScript**: Frontend interaction
- **AJAX**: Data fetching without page reload
- **CSS3**: Styling and layout

### Security Features
- All queries protected against SQL Injection
- Input data sanitized before processing
- Prepared Statements used in all queries

### Maintainability
- Code organized in separate classes
- Separation of business logic from presentation
- Use of appropriate design patterns

## Language Support

The system supports:
- **English**: English interface
- **Arabic**: Arabic interface

## API Endpoints

### GET/POST `/api/customers.php`
Returns customer data with pagination and filtering.

**Parameters:**
- `q` - Search query (optional)
- `sort` - Sort field: 'spent' or 'last' (optional, default: 'spent')
- `dir` - Sort direction: 'ASC' or 'DESC' (optional, default: 'DESC')
- `page` - Page number (optional, default: 1)

**Example API**
http://localhost/php-sql/public/api/customers.php?q=ahmed&sort=spent&dir=DESC&page=1

**Response:**
```json
{
    "success": true,
    "data": {
        "customers": [...],
        "pagination": {
            "current_page": 1,
            "total_pages": 2,
            "total_rows": 12,
            "has_prev": false,
            "has_next": true,
            "prev_page": 1,
            "next_page": 2
        }
    }
}
```



## Developer

This project was developed as part of the technical assessment for PHP Developer position.

---

**Creation Date**: 2025  
**Version**: 1.0.0  
