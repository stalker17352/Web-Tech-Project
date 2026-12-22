// Seller form validation + AJAX search

// 1. Regular expressions
const nameRegex    = /^[A-Za-z]+( [A-Za-z]+)*$/;      // letters (and single spaces) only
const emailRegex   = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;    // abc@gmail.com
const phoneRegex   = /^01[3-9][0-9]{8}$/;             // 017XXXXXXXX (11 digits)
const userIdRegex  = /^[0-9]{2,15}$/;                 // numbers only, 2-15 digits

// 2. Small helper functions

// read the value of a field (extra spaces removed)
function getValue(id) {
    return document.getElementById(id).value.trim();
}

// show a message inside the error box of a field using innerHTML
// returns true when message is empty (= field is valid)
function setMessage(name, message) {
    let box = document.getElementById(name + "_error");
    box.innerHTML = message;
    return message === "";
}

// create an empty error box right after an element
function createErrorBox(name, afterElement) {
    let box = document.createElement("span");
    box.id = name + "_error";
    box.style.display = "block";
    box.style.color = "red";
    box.style.fontSize = "13px";
    box.style.marginTop = "4px";
    afterElement.insertAdjacentElement("afterend", box);
}

// 3. Account information
function validateUserId() {
    let value = getValue("userid");
    if (value === "") {
        return setMessage("userid", "User ID cannot be empty");
    }
    if (!userIdRegex.test(value)) {
        return setMessage("userid", "User ID must be 2-15 digits (numbers only)");
    }
    return setMessage("userid", "");
}

function validatePassword() {
    let value = getValue("password");
    if (value === "") {
        return setMessage("password", "Password cannot be empty");
    }
    // minimum 6 characters and at least one number
    if (value.length < 6 || !/[0-9]/.test(value)) {
        return setMessage("password", "Password is too weak (minimum 6 characters and at least one number)");
    }
    return setMessage("password", "");
}

function validateConfirmPassword() {
    let pass    = document.getElementById("password").value;
    let confirm = document.getElementById("confirm_password").value;
    if (confirm === "") {
        return setMessage("confirm_password", "Please confirm your password");
    }
    if (pass !== confirm) {
        return setMessage("confirm_password", "Passwords do not match");
    }
    return setMessage("confirm_password", "");
}

// 4. Shop information (common rules)
function validateOwnerName() {
    let value = getValue("owner_name");
    if (value === "") {
        return setMessage("owner_name", "Owner name cannot be empty");
    }
    if (!nameRegex.test(value)) {
        return setMessage("owner_name", "Name should contain only letters");
    }
    return setMessage("owner_name", "");
}

function validateShopName() {
    let value = getValue("shop_name");
    if (value === "") {
        return setMessage("shop_name", "Shop name cannot be empty");
    }
    if (value.length < 3) {
        return setMessage("shop_name", "Shop name must contain at least 3 characters");
    }
    return setMessage("shop_name", "");
}

function validateEmail() {
    let value = getValue("email");
    if (value === "") {
        return setMessage("email", "Email cannot be empty");
    }
    if (!emailRegex.test(value)) {
        return setMessage("email", "Enter a valid email address");
    }
    return setMessage("email", "");
}

function validatePhone() {
    let value = getValue("phone");
    if (value === "") {
        return setMessage("phone", "Phone number cannot be empty");
    }
    if (!/^[0-9]+$/.test(value)) {
        return setMessage("phone", "Phone number must contain only digits");
    }
    if (!phoneRegex.test(value)) {
        return setMessage("phone", "Phone number must be 11 digits and start with 01 (e.g. 017XXXXXXXX)");
    }
    return setMessage("phone", "");
}

// 5. Validate the whole form
function validateForm() {
    // every function runs (no early stop), so all errors are shown together
    let results = [
        validateUserId(),
        validatePassword(),
        validateConfirmPassword(),
        validateOwnerName(),
        validateShopName(),
        validateEmail(),
        validatePhone()
    ];
    return results.every(function (r) { return r === true; });
}

// 6. Set up the page and events
document.addEventListener("DOMContentLoaded", function () {

    let form = document.querySelector("form");
    // run only on the registration page
    if (!document.getElementById("confirm_password")) { return; }

    // turn off the browser's own pop-up checks so our innerHTML messages are shown
    form.setAttribute("novalidate", "novalidate");

    // create the error boxes (they stay empty until something is wrong)
    createErrorBox("userid",           document.getElementById("userid"));
    createErrorBox("password",         document.getElementById("password"));
    createErrorBox("confirm_password", document.getElementById("confirm_password"));
    createErrorBox("owner_name",       document.getElementById("owner_name"));
    createErrorBox("shop_name",        document.getElementById("shop_name"));
    createErrorBox("email",            document.getElementById("email"));
    createErrorBox("phone",            document.getElementById("phone"));

    // box for the final message (above the Register button)
    let result = document.createElement("div");
    result.id = "form_result";
    result.style.fontWeight = "bold";
    result.style.margin = "10px 0";
    form.insertBefore(result, form.querySelector('input[type="submit"]'));

    // live checking while the user fills the form (input / change events)
    // "input" runs while typing, "change" runs when the field is changed
    function watch(id, fn) {
        let el = document.getElementById(id);
        el.addEventListener("input", fn);
        el.addEventListener("change", fn);
    }

    watch("userid", validateUserId);
    watch("password", function () {
        validatePassword();
        if (getValue("confirm_password") !== "") { validateConfirmPassword(); }
    });
    watch("confirm_password", validateConfirmPassword);
    watch("owner_name", validateOwnerName);
    watch("shop_name", validateShopName);
    watch("email", validateEmail);
    watch("phone", validatePhone);
    // submit event: stop the form if there is any error
    form.addEventListener("submit", function (event) {
        // send to PHP only if there is no error
        if (!validateForm()) {
            event.preventDefault();
            result.style.color = "red";
            result.innerHTML = "Please correct the errors shown above and try again.";
        }
    });

    // click on Reset: clear all messages
    form.querySelector('input[type="reset"]').addEventListener("click", function () {
        document.querySelectorAll('span[id$="_error"]').forEach(function (box) {
            box.innerHTML = "";
        });
        result.innerHTML = "";
    });
});

// AJAX search
function loaddata() {
    var xttp = new XMLHttpRequest();
    let searchdata = document.getElementById("searchkey").value;

    xttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            let users = JSON.parse(this.responseText);
            let box = document.getElementById("result");
            box.innerHTML = "";

            if (users.length == 0) {
                box.textContent = "No data found";
                return;
            }

            users.forEach(function (user) {
                let card = document.createElement("div");
                card.className = "card";

                ["userid", "owner_name", "shop_name", "shop_type", "email", "phone"].forEach(function (key) {
                    let p = document.createElement("p");
                    p.textContent = key + ": " + user[key];
                    card.appendChild(p);
                });

                box.appendChild(card);
            });
        }
    };

    xttp.open("GET", "../control/searchuser_control.php?searchkey=" + encodeURIComponent(searchdata), true);
    xttp.send();
}

// Product form validation
document.addEventListener("DOMContentLoaded", function () {
    let form = document.getElementById("productForm");
    if (!form) { return; }
    form.addEventListener("submit", function (event) {
        let msg = "";
        if (getValue("name").length < 2) { msg = "Product name must have at least 2 characters"; }
        else if (!(Number(getValue("price")) > 0)) { msg = "Price must be greater than 0"; }
        else if (!/^[0-9]{1,6}$/.test(getValue("quantity"))) { msg = "Quantity must be a whole number (0 or more)"; }
        if (msg !== "") { event.preventDefault(); }
        document.getElementById("product_error").innerHTML = msg;
    });
});
