# Product Management System

A modern PHP and MySQL-based product management system with promotions, categories, and inventory tracking.

## 🚀 Features

### Core Functionality
- **Product Management**: Create, read, update, and delete products
- **Category Management**: Organize products into categories
- **Promotion System**: Create promotional campaigns with individual product discounts
- **Dynamic Dashboard**: Real-time statistics and data visualization
- **User-Friendly Interface**: Modern, responsive design with smooth animations

### Advanced Features
- **Many-to-Many Relationships**: Products can be in multiple promotions
- **Individual Discounts**: Each product can have different discount percentages per promotion
- **Smart Status Tracking**: Automatic promotion status (Active/Scheduled/Expired)
- **Modern UI Components**: Delete modals, form validation, loading states

## 🛠️ Technology Stack

### Backend
- **PHP 7.4+**: Server-side logic and MVC architecture
- **MySQL 5.7+**: Database management
- **MVC Pattern**: Separation of concerns (Models, Views, Controllers)

### Frontend
- **HTML5**: Semantic markup
- **CSS3**: Modern styling with animations
- **JavaScript ES6**: Interactive features
- **Bootstrap 5.3**: Responsive grid system
- **Font Awesome 7.0**: Icon library
- **Chart.js**: Data visualization

### Design System
- **Custom CSS Framework**: Unified form styling
- **Responsive Design**: Mobile-first approach
- **Modern Animations**: Smooth transitions and micro-interactions
- **Accessibility**: Semantic HTML and keyboard navigation

## 📁 Project Structure

```
product-manage/
├── Controllers/           # Application controllers
│   ├── HomeController.php
│   └── promotionController.php
├── Models/               # Database models
│   ├── product.php
│   ├── category.php
│   └── promotion.php
├── Views/                # Frontend templates
│   ├── home.php
│   ├── product.php
│   ├── category.php
│   ├── promotion.php
│   ├── createProduct.php
│   ├── createCategory.php
│   ├── createPromotion.php
│   ├── editProduct.php
│   └── assignProducts.php
├── includes/             # Shared components
│   ├── navegation.php
│   └── header.php
├── assets/               # Static assets
│   ├── css/
│   │   ├── home.css
│   │   ├── dashboad.css
│   │   ├── modern-forms.css
│   │   ├── promotion-list.css
│   │   └── delete-modal.css
│   └── js/
│       └── delete-modal.js
├── database_schema.sql    # Database structure
├── index.php            # Main router
└── README.md           # This file
```

## 🚀 Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Composer (optional, for dependencies)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd product-manage
   ```

2. **Database Setup**
   ```sql
   -- Import the database schema
   mysql -u username -p database_name < database_schema.sql
   ```

3. **Configuration**
   - Update database credentials in model files
   - Configure web server document root
   - Set appropriate file permissions

4. **Access the Application**
   - Open `http://localhost/product-manage/` in your browser
   - Default login credentials (if implemented)

## 📊 Database Schema

### Core Tables
- **products**: Product information and inventory
- **categories**: Product categorization
- **promotions**: Promotional campaigns
- **productpromotion**: Many-to-many relationship with individual discounts

### Key Relationships
- Products → Categories (Many-to-One)
- Products ↔ Promotions (Many-to-Many via productpromotion)
- Each product in promotion can have different discount percentage

## 🎨 UI Components

### Modern Forms
- **Unified Styling**: Consistent form design across all pages
- **Real-time Validation**: Client-side validation with visual feedback
- **Loading States**: Animated submission indicators
- **Responsive Design**: Mobile-friendly layouts

### Interactive Elements
- **Delete Modals**: Modern confirmation dialogs
- **Status Badges**: Visual indicators for promotion states
- **Hover Effects**: Smooth transitions and micro-interactions
- **Card Layouts**: Clean, organized content presentation

## 📱 Responsive Design

### Breakpoints
- **Desktop**: 1024px+ (3-column layouts)
- **Tablet**: 768px-1023px (2-column layouts)
- **Mobile**: <768px (Single column, stacked elements)

### Mobile Features
- **Touch-Friendly**: Large tap targets
- **Navigation**: Collapsible menu on small screens
- **Cards**: Stacked layout for better readability
- **Buttons**: Full-width on mobile devices

## 🔧 Customization

### Theming
- **CSS Variables**: Easy color customization
- **Gradient System**: Consistent color schemes
- **Icon Integration**: Font Awesome icons throughout

### Adding Features
- **MVC Pattern**: Follow existing structure
- **Database Models**: Extend with new tables
- **Controllers**: Handle new routes and logic
- **Views**: Create new templates following design system

## 🐛 Common Issues

### Navigation Not Showing
- Ensure `home.css` is included in all pages
- Check file paths for CSS includes
- Verify grid layout in body styles

### Database Connection
- Check MySQL credentials in model files
- Ensure database server is running
- Verify table names match schema

### Form Validation
- Ensure required fields have proper attributes
- Check JavaScript for validation functions
- Verify CSS for error states

## 📈 Performance

### Optimization Tips
- **Database Indexing**: Add indexes to frequently queried columns
- **Image Optimization**: Compress product images
- **CSS/JS Minification**: Combine and minify assets
- **Caching**: Implement browser caching headers

### Security
- **Input Validation**: Sanitize all user inputs
- **SQL Injection**: Use prepared statements
- **XSS Prevention**: Escape output in views
- **CSRF Protection**: Implement tokens for forms

## 🤝 Contributing

### Development Workflow
1. Create feature branch from main
2. Follow MVC pattern for new features
3. Maintain consistent styling with design system
4. Test responsive design
5. Submit pull request with clear description

### Code Standards
- **PHP**: Follow PSR-12 coding standards
- **CSS**: Use BEM methodology for class names
- **JavaScript**: ES6+ with proper error handling
- **Database**: Use prepared statements

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

## 📞 Support

For issues and questions:
- Create an issue in the repository
- Check existing documentation
- Review common issues section

---

**Built with ❤️ using PHP, MySQL, and modern web technologies**
