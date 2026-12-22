# Online Pharmacy Management System (Seller part)

Run: copy WebtechProject into htdocs, start Apache + MySQL, import user.sql in phpMyAdmin,
open localhost/WebtechProject/

Flow: view (form) -> control (validation) -> model/db.php (query) -> database wtb, table seller

- password_hash / password_verify: password is not stored as plain text
- prepare + bind_param: prevents SQL injection
- session: keeps the seller logged in
- AJAX (js/myjs.js loaddata): search without page reload
- JS validation is for the user; PHP validation is for safety
