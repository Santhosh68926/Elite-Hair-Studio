// MOBILE NAVIGATION

const menuButton = document.querySelector(".MenuToggle");
const navigation = document.querySelector(".MainNav");

function closeMobileMenu() {

    navigation?.classList.remove("Open");

    menuButton?.setAttribute("aria-expanded", "false");

    if (menuButton) {
        menuButton.innerHTML = '<i class="fa-solid fa-bars"></i>';
    }
}

menuButton?.addEventListener("click", () => {

    const isOpen = navigation.classList.toggle("Open");

    menuButton.setAttribute("aria-expanded", String(isOpen));

    menuButton.innerHTML = isOpen
        ? '<i class="fa-solid fa-xmark"></i>'
        : '<i class="fa-solid fa-bars"></i>';

});


// ALL NAVIGATION DROPDOWNS

const dropdownWraps = document.querySelectorAll(".NavDropdownWrap");

dropdownWraps.forEach((wrap) => {

    const toggle = wrap.querySelector(".NavDropdownToggle");
    const dropdown = wrap.querySelector(".NavDropdown");

    toggle.addEventListener("click", (event) => {

        event.stopPropagation();

        const isOpen = dropdown.classList.contains("Open");

        // Close other dropdowns
        dropdownWraps.forEach((otherWrap) => {

            otherWrap.querySelector(".NavDropdown").classList.remove("Open");

            otherWrap.querySelector(".NavDropdownToggle")
                .setAttribute("aria-expanded", "false");

        });

        // Toggle selected dropdown
        if (!isOpen) {

            dropdown.classList.add("Open");

            toggle.setAttribute("aria-expanded", "true");

        }

    });

    // Close after selecting an option
    dropdown.querySelectorAll("a").forEach((link) => {

        link.addEventListener("click", () => {

            dropdown.classList.remove("Open");

            toggle.setAttribute("aria-expanded", "false");

            closeMobileMenu();

        });

    });

});


// CLOSE DROPDOWNS OUTSIDE CLICK

document.addEventListener("click", (event) => {

    if (!event.target.closest(".NavDropdownWrap")) {

        dropdownWraps.forEach((wrap) => {

            wrap.querySelector(".NavDropdown").classList.remove("Open");

            wrap.querySelector(".NavDropdownToggle")
                .setAttribute("aria-expanded", "false");

        });

    }

});


// CLOSE WITH ESCAPE KEY

document.addEventListener("keydown", (event) => {

    if (event.key === "Escape") {

        dropdownWraps.forEach((wrap) => {

            wrap.querySelector(".NavDropdown").classList.remove("Open");

            wrap.querySelector(".NavDropdownToggle")
                .setAttribute("aria-expanded", "false");

        });

        closeMobileMenu();

    }

});


// NORMAL NAVIGATION LINKS

navigation?.querySelectorAll(":scope > a").forEach((link) => {

    link.addEventListener("click", closeMobileMenu);

});

// SHOW MORE / SHOW LESS SYSTEMS

const toggleSystems = document.getElementById("toggleSystems");

if (toggleSystems) {

    const extraCards = document.querySelectorAll(".ExtraSystemCard");
    const buttonText = toggleSystems.querySelector("span");
    const buttonIcon = toggleSystems.querySelector("i");

    toggleSystems.addEventListener("click", () => {

        const isExpanded = toggleSystems.getAttribute("aria-expanded") === "true";

        extraCards.forEach(card => {
            card.hidden = isExpanded;
        });

        toggleSystems.setAttribute("aria-expanded", String(!isExpanded));

        buttonText.textContent = isExpanded
            ? "View All Hair Replacement Systems"
            : "Show Less";

        buttonIcon.classList.toggle("fa-arrow-down", isExpanded);
        buttonIcon.classList.toggle("fa-arrow-up", !isExpanded);

    });

}

// SYSTEM DETAILS MODAL

const systemModal = document.getElementById("systemModal");

if (systemModal) {

    const viewDetailsBtns = document.querySelectorAll(".ViewDetailsBtn");
    const modalOverlay = systemModal.querySelector(".ModalOverlay");
    const modalClose = systemModal.querySelector(".ModalClose");

    const modalImage = systemModal.querySelector(".ModalImage");
    const modalTitle = systemModal.querySelector(".ModalTitle");
    const modalPrice = systemModal.querySelector(".ModalPrice");
    const modalFeatures = systemModal.querySelector(".ModalFeatures");
    const modalBookBtn = systemModal.querySelector(".ModalBookBtn");

    // OPEN MODAL

    viewDetailsBtns.forEach(button => {

        button.addEventListener("click", () => {

            const card = button.closest(".SystemCard");

            if (!card) return;

            const image = card.querySelector(".SystemImage");
            const title = card.querySelector(".SystemInfo h3");
            const price = card.querySelector(".Price");
            const features = card.querySelectorAll(".SystemInfo li");

            modalImage.src = image.src;
            modalImage.alt = image.alt;

            modalTitle.textContent = title.textContent.trim();
            modalPrice.textContent = price.textContent.trim();

            modalFeatures.innerHTML = "";

            features.forEach(feature => {

                const li = document.createElement("li");
                li.textContent = feature.textContent.trim();

                modalFeatures.appendChild(li);

            });

            systemModal.classList.add("Active");
            systemModal.setAttribute("aria-hidden", "false");

            document.body.style.overflow = "hidden";

        });

    });


    // CLOSE MODAL

    function closeSystemModal() {

        systemModal.classList.remove("Active");
        systemModal.setAttribute("aria-hidden", "true");

        document.body.style.overflow = "";

    }

    modalClose.addEventListener("click", closeSystemModal);

    modalOverlay.addEventListener("click", closeSystemModal);


    // CLOSE WITH ESCAPE KEY

    document.addEventListener("keydown", event => {

        if (event.key === "Escape" && systemModal.classList.contains("Active")) {
            closeSystemModal();
        }

    });


    // BOOK CONSULTATION

    modalBookBtn.addEventListener("click", closeSystemModal);

}

// CONSULTATION FORM

const consultationForm = document.getElementById("consultationForm");

if (consultationForm) {

    const formMessage = document.getElementById("formMessage");
    const submitBtn = consultationForm.querySelector(".ConsultationSubmit");

    consultationForm.addEventListener("submit", async (event) => {

        event.preventDefault();

        if (!consultationForm.checkValidity()) {
            consultationForm.reportValidity();
            return;
        }

        const phone = document.getElementById("consultPhone").value.trim();

        if (!/^[0-9+\-\s()]{7,20}$/.test(phone)) {
            formMessage.textContent = "Please enter a valid phone number.";
            formMessage.className = "FormMessage Error";
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = "SENDING...";

        formMessage.textContent = "";
        formMessage.className = "FormMessage";

        try {

            const formData = Object.fromEntries(new FormData(consultationForm));

            const response = await fetch(consultationForm.action, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (!response.ok || result.success === false) {
                throw new Error(result.message || "Unable to send your request.");
            }

            formMessage.textContent = "Your consultation request has been sent successfully!";
            formMessage.className = "FormMessage Success";

            consultationForm.reset();

        } catch (error) {

            formMessage.textContent = error.message || "Something went wrong. Please try again.";
            formMessage.className = "FormMessage Error";

        } finally {

            submitBtn.disabled = false;
            submitBtn.innerHTML = `
                BOOK YOUR CONSULTATION
                <i class="fa-solid fa-arrow-right"></i>
            `;
        }
    });
}