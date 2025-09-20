document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("loginForm");

    form.addEventListener("submit", function (e) {
        const username = document.getElementById("username");
        const password = document.getElementById("password");
        const role = document.getElementById("role");

        if (username.value.trim() === "" || password.value.trim() === "" || role.value === "") {
            e.preventDefault();
            form.classList.add("shake");
            setTimeout(() => form.classList.remove("shake"), 500);
        }
    });
});
