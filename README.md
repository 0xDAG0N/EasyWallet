# EasyWallet  💰

EasyWallet is a secure and reliable digital wallet management application designed to help you manage your finances easily. Track your income, expenses, and view detailed transaction histories all in one place.

## ✨ Features

- **User Authentication**: Secure login and registration system.
- **Dashboard Overview**: View your current balance, total income, and total expenses at a glance.
- **Transaction Management**: 
  - 💵 **Deposit**: Add funds to your wallet with optional descriptions.
  - 💸 **Withdraw**: Withdraw funds from your wallet securely.
- **Transaction History**: A detailed table of all your past transactions (deposits and withdrawals).
- **Visual Analytics**: Interactive charts to visualize your recent transaction trends.
- **RTL Support**: Fully localized for Arabic users with a responsive design.

## 🛠️ Tech Stack

- **Backend**: PHP
- **Frontend**: HTML, CSS, JavaScript (Chart.js)
- **Database**: MySQL

## 🚀 Getting Started

Follow these instructions to set up the project on your local machine.

### Prerequisites

- A local server environment (e.g., XAMPP, WAMP, MAMP) or PHP installed locally.
- MySQL Database.

### Installation

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/0xDAG0N/EasyWallet.git
    cd EasyWallet
    ```

2.  **Database Setup**
    - Create a new MySQL database named `easywallet` (or any name you prefer).
    - Import the `database.sql` file provided in the root directory into your database.

3.  **Configuration**
    - Open `db.php` (create it if it doesn't exist, based on typical connection patterns).
    - Update the database connection details:
      ```php
      <?php
      $host = 'localhost';
      $user = 'root';      // Your database username
      $pass = '';          // Your database password
      $db_name = 'easywallet';

      $conn = new mysqli($host, $user, $pass, $db_name);

      if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
      }
      ?>
      ```

4.  **Run the Application**
    - Place the project folder in your server's `htdocs` or `www` directory.
    - Open your browser and navigate to `http://localhost/EasyWallet`.

## 📸 Screenshots

*(You can add screenshots of the Landing Page, Dashboard, and Login screens here)*

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).
