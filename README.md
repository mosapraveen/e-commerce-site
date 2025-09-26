## 🎥demo video
link:https://docs.google.com/videos/d/1lGHZSA9F3dIxO3hSiH6SVFbk4LsVZsbmoNZWzN-hXVY/edit?usp=sharing
## 🚀 Features
- User Registration (Signup)
- User Login
- Password Validation
- Error messages for invalid credentials
- Logout functionality
- Protected page (e.g., products page) visible only after login

---

## 📂 Project Structure
```
login_system/
│── index.php         # Login + Signup form
│── signup.php        # Handles user registration
│── login.php         # Handles login authentication
│── products.php      # Page shown after successful login
│── logout.php        # Logout functionality
│── style.css         # Styling (optional)
```

---

## 🛠 Requirements
- [XAMPP](https://www.apachefriends.org/index.html) (Apache + MySQL)
- PHP (comes with XAMPP)
- Browser (Chrome, Edge, etc.)

---

## ⚡ Setup Instructions

### 1. Start Apache & MySQL
1. Open **XAMPP Control Panel**
2. Start **Apache** and **MySQL**

---

### 2. Place the Project
1. Go to `C:\xampp\htdocs\`
2. Create a folder named `login_system`
3. Copy all project files inside this folder

---

### 3. Create Database
1. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Create a database named `login_db`
3. Run the following SQL code inside phpMyAdmin:

```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);
```

---

### 4. Run the Project
1. Open browser and go to:
   ```
   http://localhost/login_system/index.php
   ```
2. Register as a **new user**
3. Login with your credentials
4. If login is successful → redirected to `products.php`
5. If login fails → shows "Invalid Credentials"
6. Use `logout.php` to end session

---

## ✅ Next Steps
- Add password hashing for security (`password_hash` and `password_verify`)
- Style pages with CSS or Bootstrap
- Add "Forgot Password" feature

---

## 📌 Notes
- Default XAMPP MySQL username: `root`
- Default MySQL password: *(empty)*  
  If you changed it, update it in your PHP files.
- Always start Apache & MySQL before using the project.

---

## 👨‍💻 Author

*Mosa Praveen*  
📧 Email: praveenmosa903@gmail.com  
🔗 LinkedIn: [mosapraveen](https://www.linkedin.com/in/mosapraveen)

---

## 📜 License

This project is licensed under the *MIT License*.
