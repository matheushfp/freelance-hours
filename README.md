# Freelance Hours

## About the Project

FreelanceHours is an app that allows users to submit proposals for specific freelance projects.<br>
Each project lists all received proposals in real-time, forming a ranking based on the estimated completion time — users who claim to need fewer hours to complete the project appear at the top.<br>

When a new proposal is submitted, the project owner automatically receives an email notification.<br>
Additionally, if a proposal is surpassed in the project ranking by another proposal, the user surpassed receive an email alert — keeping everyone updated about project activity and competition in real time.

This project was made for studying concepts of Laravel and Livewire.

<br>

<p align="center">
    <img alt="Preview" src="https://i.imgur.com/zxaweCu.png" width="90%">
</p>

## Built With

![php-badge]
![phpstorm-badge]
![laravel-badge]
![livewire-badge]
![postgres-badge]

## Quick Start

### Requirements

* [PHP][php-download] (^8.2)
* [Composer][composer-download]
* [Node.js][nodejs-download] (>=18)
* PostgreSQL

### Installation

1. Clone the repository:
    ```sh
    git clone https://github.com/matheushfp/freelance-hours.git
    ```

2. Create the `.env` file and fill the necessary fields
    ```sh
   cp .env.example .env
    ```
    Fill the DB fields (required) and Mail config fields (optional)

   
3. Install the dependencies
   ```sh
   # Installing Composer Dependencies
   composer install
   
   # Installing Node Dependencies
   npm install
   ```

4. Generate Artisan Key
    ```sh
    php artisan key:generate
   ```

5. Run migrations and seed the database:
    ```sh
    php artisan migrate --seed
   ```

6. Run the Project (One terminal for php and one terminal for npm)
   ```sh
   php artisan serve
   ```
   
   ```sh
   npm run dev
   ```

Access the app in: http://localhost:8000

<!-- Links -->
[php-download]: https://www.php.net/downloads.php
[composer-download]: https://getcomposer.org/
[nodejs-download]: https://nodejs.org/en/download

<!-- Badges -->
[php-badge]: https://img.shields.io/badge/php-%23777BB4.svg?style=for-the-badge&logo=php&logoColor=white
[laravel-badge]: https://img.shields.io/badge/laravel-%23FF2D20.svg?style=for-the-badge&logo=laravel&logoColor=white
[livewire-badge]: https://img.shields.io/badge/livewire-%234e56a6.svg?style=for-the-badge&logo=livewire&logoColor=white
[postgres-badge]: https://img.shields.io/badge/postgres-%23316192.svg?style=for-the-badge&logo=postgresql&logoColor=white
[phpstorm-badge]: https://img.shields.io/badge/phpstorm-143?style=for-the-badge&logo=phpstorm&logoColor=black&color=black&labelColor=darkorchid
