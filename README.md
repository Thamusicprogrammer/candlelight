# Candlelight Foundation - Premium Landing Page

A modern, professional, and highly interactive landing page for Candlelight Foundation for Children with Special Needs. Built with cutting-edge technologies and premium animations.

## 🌟 Features

### Design & UX
- **Premium Design**: Sophisticated, warm, and professional aesthetic
- **Fully Responsive**: Optimized for all devices (mobile, tablet, desktop)
- **Smooth Animations**: Advanced scroll animations, particle effects, and micro-interactions
- **Accessibility**: WCAG compliant with keyboard navigation support
- **Fast Loading**: Optimized assets and lazy loading

### Interactive Elements
- ✨ Animated particle background (candlelight theme)
- 🎯 Smooth scroll navigation
- 📊 Animated statistics counters
- 🎠 Premium testimonial slider
- 🎉 Confetti celebration on donations
- 📱 Mobile-friendly navigation
- 🔄 Infinite logo marquee
- 💫 Hover effects and animations

### Forms & Functionality
- ✅ Real-time form validation
- 📧 Contact form with email notifications
- 💰 Interactive donation form
- 📬 Newsletter subscription
- 🔒 Secure PHP backend processing
- ⚡ AJAX form submissions
- 🎨 Floating label inputs

## 🛠️ Technology Stack

### Frontend
- **HTML5**: Semantic markup
- **Tailwind CSS v3.x**: Utility-first styling
- **JavaScript ES6+**: Modern JavaScript
- **PHP 8.x**: Backend processing

### Libraries & Frameworks
| Library | Version | Purpose |
|---------|---------|---------|
| Tailwind CSS | 3.x | Styling framework |
| AOS | 2.3.1 | Scroll animations |
| Swiper.js | 11 | Carousels/Sliders |
| Anime.js | 3.2.1 | Advanced animations |
| GSAP | 3.12.5 | Professional animations |
| Particles.js | 2.0.0 | Interactive backgrounds |
| Font Awesome | 6.5.1 | Icons |

### Fonts
- **Display**: Playfair Display (serif)
- **Body**: Plus Jakarta Sans (sans-serif)

## 📁 File Structure

```
candlelight-landing/
├── index.php                 # Main landing page
├── process-form.php          # Backend form processor
├── css/
│   └── custom.css           # Custom styles
├── js/
│   ├── main.js              # Main JavaScript
│   ├── animations.js        # Animation effects
│   └── form-handler.js      # Form handling
├── assets/
│   ├── images/              # Image assets
│   └── icons/               # Icon files
└── README.md                # Documentation
```

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.0 or higher
- Web server (Apache/Nginx)
- Modern web browser

### Installation Steps

1. **Clone or Download**
   ```bash
   # Clone repository
   git clone [repository-url]
   cd candlelight-landing
   ```

2. **Configure PHP**
   - Update email settings in `process-form.php`:
   ```php
   define('SITE_EMAIL', 'your-email@domain.com');
   ```

3. **Create Required Directories**
   ```bash
   mkdir -p logs data
   chmod 755 logs data
   ```

4. **Upload to Server**
   - Upload all files to your web server
   - Ensure PHP has write permissions for `logs/` and `data/` directories

5. **Test**
   - Navigate to `http://yourdomain.com/index.php`
   - Test all forms and interactions

## ⚙️ Configuration

### Email Configuration
Edit `process-form.php`:
```php
define('SITE_EMAIL', 'info@candlelightspecialneeds.org');
define('SITE_NAME', 'Candlelight Foundation');
```

### Custom Colors
Edit Tailwind config in `index.php`:
```javascript
tailwind.config = {
    theme: {
        extend: {
            colors: {
                candlelight: {
                    500: '#FFA726', // Adjust colors
                    // ...
                }
            }
        }
    }
}
```

### Animation Settings
Edit `js/animations.js` to customize animation timings and effects.

## 📧 Form Handling

### Contact Form
- Location: `#contact-form`
- Endpoint: `process-form.php?form_type=contact`
- Validation: Real-time client-side + server-side
- Auto-reply: Sent to user email

### Donation Form
- Location: `#donation-form`
- Endpoint: `process-form.php?form_type=donation`
- Payment: Integrate with your payment gateway

### Newsletter
- Location: `#newsletter-form`
- Endpoint: `process-form.php?form_type=newsletter`
- Integration: Connect to email marketing service

## 🎨 Customization Guide

### Change Colors
1. Update Tailwind config
2. Update CSS custom properties in `custom.css`
3. Update gradient definitions

### Add Sections
1. Add HTML section in `index.php`
2. Add navigation link
3. Add animations in `animations.js`

### Modify Animations
- Edit `js/animations.js` for scroll animations
- Edit `js/main.js` for interactions
- Adjust AOS settings in initialization

## 🔒 Security Features

- CSRF protection
- Input sanitization
- XSS prevention
- Rate limiting
- SQL injection prevention
- Secure headers

## 📱 Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome)

## ⚡ Performance Optimization

- Lazy loading images
- Minified CSS/JS (production)
- CDN for libraries
- GPU-accelerated animations
- Optimized asset loading
- Responsive images

## 🎯 SEO Optimization

- Semantic HTML5
- Meta tags configured
- Open Graph tags
- Schema markup ready
- Fast page speed
- Mobile-friendly

## 🧪 Testing Checklist

- [ ] All forms submit correctly
- [ ] Email notifications work
- [ ] Animations perform smoothly
- [ ] Mobile responsive
- [ ] Cross-browser compatibility
- [ ] Accessibility standards
- [ ] Page load speed < 3s
- [ ] No console errors

## 🐛 Troubleshooting

### Forms Not Submitting
1. Check PHP error logs
2. Verify email configuration
3. Check file permissions
4. Test PHP mail() function

### Animations Not Working
1. Check browser console for errors
2. Verify CDN links are loading
3. Check JavaScript file paths
4. Test in different browsers

### Email Not Sending
1. Verify mail server configuration
2. Check spam folder
3. Test with different email addresses
4. Review PHP mail logs

## 📞 Support

For issues or questions:
- Email: info@candlelightspecialneeds.org
- Website: https://candlelightspecialneeds.org

## 📄 License

© 2025 Candlelight Foundation. All Rights Reserved.

## 🙏 Credits

### Libraries
- Tailwind CSS
- AOS
- Swiper.js
- Anime.js
- GSAP
- Particles.js
- Font Awesome

### Fonts
- Playfair Display by Google Fonts
- Plus Jakarta Sans by Google Fonts

## 🔄 Version History

### Version 1.0.0 (2025-02-07)
- Initial release
- Complete landing page
- All forms functional
- Premium animations
- Fully responsive

## 🚀 Future Enhancements

- [ ] Payment gateway integration
- [ ] CMS integration
- [ ] Multi-language support
- [ ] Blog integration
- [ ] Event calendar
- [ ] Volunteer portal
- [ ] Impact dashboard
- [ ] Social media feed

## 📊 Analytics

Integrate Google Analytics by adding this before `</head>`:

```html
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'GA_MEASUREMENT_ID');
</script>
```

## 🎓 Development Notes

### Code Style
- Use ES6+ features
- Follow semantic HTML
- Use Tailwind utility classes
- Comment complex logic
- Maintain consistent formatting

### Best Practices
- Mobile-first approach
- Progressive enhancement
- Graceful degradation
- Accessibility first
- Performance optimization

## 🤝 Contributing

1. Test changes thoroughly
2. Document new features
3. Maintain code style
4. Update README
5. Optimize performance

---

Built with ❤️ for Candlelight Foundation
**Empowering Special Hearts, One Flame at a Time**
