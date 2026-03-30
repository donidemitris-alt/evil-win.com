function showForm(formId) {
    // Select all elements with the class "form-box" (both login & register forms)
    document.querySelectorAll(".form-box").forEach(form => 
        form.classList.remove("active") // Remove the 'active' class from each form
    );

    // Add the 'active' class to the form with the given ID
    document.getElementById(formId).classList.add("active");
}