
function enquiryFrm(event) {
    event.preventDefault(); // stop page reload

    const form = document.getElementById("enquiryForm");
    const formData = new FormData(form);

    // basic validation
    if (!formData.get("name") || !formData.get("mobile") || !formData.get("email")) {
        alert("All fields are required");
        return;
    }

    const data = Object.fromEntries(formData.entries());

    fetch("/auth/enquiry", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(data)
    })
    .then(res => res.text())
    .then(response => {
        alert("Form submitted successfully!");
        form.reset();
    })
    .catch(error => {
        console.error(error);
        alert("Something went wrong!");
    });
}