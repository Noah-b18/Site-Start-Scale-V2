document.addEventListener("DOMContentLoaded", function () {
    const removeFileButton = document.getElementById("removeFile");
    if (removeFileButton) {
        removeFileButton.addEventListener("click", function () {
            const fileInput = document.getElementById("file");
            if (fileInput) {
                fileInput.value = "";
            }
        });
    }

    const form = document.querySelector("form");
    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault();

            let formData = new FormData(form);

            fetch(form.action, {
                method: "POST",
                body: formData
            })
            
            .then(response => {
                if (!response.ok) {
                    throw new Error("Erreur serveur " + response.status);
                }
                return response.json();    
            })
            .then(data => {
                const messageStatus = document.getElementById("message-status");
                messageStatus.classList.remove("hidden", "success", "error");
                messageStatus.textContent = data.message;
                messageStatus.classList.add(data.status === "success" ? "success" : "error");
            
                // Cacher après 5 secondes
                setTimeout(() => {
                    messageStatus.classList.add("hidden");
                }, 5000);
            
                // Réinitialiser le formulaire si succès
                if (data.status === "success") {
                    form.reset();
                }
            })
                
            .catch(error => {
                console.error("Erreur :", error);
                const messageStatus = document.getElementById("message-status");
                if (messageStatus) {
                    messageStatus.textContent = "Une erreur est survenue.";
                    messageStatus.style.color = "red";
                }
            });
        });
    }
});
    // if (data.status === "success") {
                        //     const formType = document.querySelector('input[name="form_type"]').value;

                        //     if (formType === "Devenir membre") {
                        //         window.location.href = "Abonnement_membregratuit.php";
                        //     } else {
                        //         form.reset();
                        //     }
                        // }