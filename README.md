# DevOps Portfolio Website

A modern, responsive portfolio website showcasing DevOps and Cloud Engineering expertise. Built with Bootstrap 5, PHP, and containerized using Docker for easy deployment.

## 🚀 Features

### Core Functionality
- **Responsive Design**: Mobile-first approach with Bootstrap 5 framework
- **Interactive Portfolio**: Filterable portfolio with 12 DevOps/Cloud projects
- **Contact Form**: Integrated with Formspree API for email delivery
- **Dynamic Navigation**: Smooth scrolling and section highlighting
- **Portfolio Details**: Swiper-powered image gallery with URL-based navigation
- **Service Details**: Comprehensive service descriptions and expertise areas

### DevOps Focus Areas
- **Cloud Engineering**: Azure and AWS infrastructure deployment
- **Infrastructure as Code**: Terraform, ARM Templates, AWS CDK
- **Containerization**: Docker and Kubernetes orchestration
- **CI/CD Automation**: Azure DevOps and Git-based pipelines
- **Cost Optimization**: Cloud resource management and optimization
- **Monitoring & Security**: Application insights and security best practices

## 🛠️ Technology Stack

### Frontend
- **HTML5/CSS3**: Semantic markup and modern styling
- **Bootstrap 5.3.3**: Responsive framework with custom components
- **JavaScript**: Interactive features and form validation
- **Swiper.js**: Touch-enabled image galleries
- **AOS (Animate On Scroll)**: Smooth scroll animations
- **Isotope.js**: Portfolio filtering and masonry layout

### Backend
- **PHP 8.1**: Server-side form processing
- **Formspree API**: Email delivery service
- **Nginx**: High-performance web server
- **PHP-FPM**: FastCGI Process Manager

### DevOps & Deployment
- **Docker**: Containerization platform
- **Docker Compose**: Multi-container orchestration
- **Nginx Configuration**: Optimized for static and PHP content
- **Security Headers**: XSS protection and content security policies

## 📁 Project Structure

```
portfolio_website/
├── index.html                 # Main portfolio page
├── portfolio-details.html     # Portfolio details with swiper gallery
├── service-details.html       # Service details page
├── forms/
│   └── contact.php           # Contact form handler
├── assets/
│   ├── css/
│   │   └── main.css         # Custom styles
│   ├── js/
│   │   └── main.js          # Main JavaScript
│   ├── img/                 # Images and assets
│   └── vendor/              # Third-party libraries
├── Dockerfile                # Docker container configuration
├── docker-compose.yml        # Docker Compose setup
├── nginx.conf               # Nginx web server configuration
└── README.md                # Project documentation
```

## 🏃‍♂️ Quick Start

### Prerequisites
- Docker and Docker Compose installed
- Git (for cloning the repository)

### Local Development

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd portfolio_website
   ```

2. **Start the application**
   ```bash
   docker-compose up -d
   ```

3. **Access the website**
   - Open your browser and navigate to `http://localhost:8080`
   - The application will be running in a Docker container

4. **Stop the application**
   ```bash
   docker-compose down
   ```

### Development Mode

For development with live reloading, you can run the container and mount the source code:

```bash
docker-compose up --build
```

## 🚀 Deployment

### AWS ECS Deployment

1. **Build and push Docker image**
   ```bash
   # Build the image
   docker build -t your-registry/portfolio-website:latest .

   # Push to your container registry
   docker push your-registry/portfolio-website:latest
   ```

2. **Deploy to ECS**
   - Create an ECS cluster
   - Create a task definition with the Docker image
   - Create a service and load balancer
   - Configure security groups and IAM roles

### Environment Variables

The application uses Formspree for contact form handling. Update the Formspree endpoint in `forms/contact.php`:

```php
$formspree_url = 'https://formspree.io/f/your-form-id';
```

## 📋 Portfolio Sections

### 1. Hero Section
- Professional introduction with animated typing effect
- Call-to-action buttons for portfolio and contact

### 2. About Section
- Personal background and DevOps journey
- Key achievements and certifications

### 3. Resume Section
- Professional experience at YellowBeam Technologies
- Education and technical skills
- Certifications and achievements

### 4. Skills Section
- Technical competencies in cloud platforms
- DevOps tools and technologies
- Programming and scripting languages

### 5. Portfolio Section
**Filter Categories:**
- **Cloud**: Infrastructure deployment and SaaS solutions
- **IaC**: Infrastructure as Code implementations
- **DevOps**: CI/CD pipelines and automation
- **Containerization**: Docker and Kubernetes projects

**Projects Include:**
- Cloud Infrastructure Deployment
- SaaS Deployment on Azure/AWS
- Cost Optimization (35%+ savings)
- Terraform Infrastructure Automation
- ARM Templates for Azure
- AWS CDK Implementations
- Azure DevOps CI/CD Pipelines
- Git Version Control Systems
- Kubernetes Orchestration
- Docker Microservices
- Helm Chart Deployments

### 6. Services Section
- **Cloud Engineering**: Scalable architecture design
- **Infrastructure as Code**: Automated infrastructure
- **Containerization & Orchestration**: Docker/Kubernetes
- **CI/CD Automation**: Pipeline development
- **Cloud Cost Optimization**: Resource management
- **Monitoring & Security**: Observability and security

### 7. Testimonials Section
- Client feedback and project success stories
- Professional recommendations

### 8. Contact Section
- Contact form with Formspree integration
- Social media links and professional profiles
- Direct email and LinkedIn contact options

## 🔧 Configuration

### Nginx Configuration
The `nginx.conf` file includes:
- PHP-FPM integration for form processing
- Security headers (XSS protection, CSP)
- Static file serving optimization
- Gzip compression

### Docker Configuration
- **Base Image**: PHP 8.1 Alpine Linux
- **Web Server**: Nginx with PHP-FPM
- **Exposed Port**: 80
- **Volume Mounts**: Source code for development

### Formspree Integration
- Server-side form validation
- JSON response handling
- Error handling and user feedback
- CORS-compliant API calls

## 🧪 Testing

### Manual Testing Checklist
- [ ] Responsive design across devices
- [ ] Portfolio filtering functionality
- [ ] Contact form submission and validation
- [ ] Swiper gallery navigation
- [ ] Smooth scrolling and animations
- [ ] Social media links
- [ ] Cross-browser compatibility

### Contact Form Testing
- [ ] Valid email format validation
- [ ] Required field validation
- [ ] Formspree API integration
- [ ] Success/error message display
- [ ] Form reset after successful submission

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- **BootstrapMade**: For the iPortfolio template
- **Formspree**: For email handling service
- **Swiper.js**: For the image gallery component
- **Bootstrap**: For the responsive framework

## 📞 Support

For support or questions:
- **Email**: asadsubhani418@gmail.com
- **LinkedIn**: [Muhammad Asad Subhani](https://www.linkedin.com/in/muhammad-asad-subhani-9333b3204/)
- **GitHub**: [ASAD1575](https://github.com/ASAD1575)

---

**Built with ❤️ by Muhammad Asad Subhani**
