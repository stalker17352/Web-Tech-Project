
// Get search input and table body
const searchInput = document.getElementById("ajaxSearch");
const userTableBody = document.getElementById("userTableBody");

// Search users using AJAX
searchInput.addEventListener("input", function () {

    const searchValue = searchInput.value;

    // Send AJAX request to PHP
    fetch("../Control/search_users_ajax.php?search=" + encodeURIComponent(searchValue))

        .then(response => response.json())

        .then(data => {

            // Clear existing table rows
            userTableBody.innerHTML = "";

            if (data.success && data.users.length > 0) {

                // Display matching users
                data.users.forEach(user => {

                    const row = document.createElement("tr");

                    const userCode = document.createElement("td");
                    userCode.textContent = user.user_code;

                    const fullName = document.createElement("td");
                    fullName.textContent = user.full_name;

                    const email = document.createElement("td");
                    email.textContent = user.email;

                    const role = document.createElement("td");
                    role.textContent = user.role;

                    const status = document.createElement("td");
                    status.textContent = user.status;

                    const action = document.createElement("td");

                    const editLink = document.createElement("a");
                    editLink.href = "Edit-User.php?user_id=" + encodeURIComponent(user.user_id);
                    editLink.textContent = "Edit";

                    action.appendChild(editLink);

                    row.appendChild(userCode);
                    row.appendChild(fullName);
                    row.appendChild(email);
                    row.appendChild(role);
                    row.appendChild(status);
                    row.appendChild(action);

                    userTableBody.appendChild(row);

                });

            } else {

                userTableBody.innerHTML =
                    '<tr><td colspan="6">No users found.</td></tr>';

            }

        })

        .catch(error => {
            console.error("AJAX Error:", error);
        });

});
