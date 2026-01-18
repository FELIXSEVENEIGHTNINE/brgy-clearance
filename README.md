## About the Project

The **Barangay Clearance Certificate Management System** is designed for barangay offices in the Philippines for requesting, approving, and issuing barangay clearance certificates and other related documents.

This system eliminates the need for residents to visit the barangay office in person to request certificates. Instead, they can submit requests online, and administrators can review and process them efficiently through an admin dashboard. After requesting a certificate, it will be sent via their email.

## Technologies Used
- Laravel 
- PostreSQL
- Laravel Breeze
- PHPMailer
- Tailwind CSS
- PHPUnit

## Installation
```bash
git clone <repository-url>
cd <repository-name>

composer install

npm install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan db:seed

npm run build

php artisan serve
```

The application will be available at `http://localhost:8000`


## License

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="200" alt="Laravel Logo"></a></p>

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
