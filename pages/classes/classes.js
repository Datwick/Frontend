import { fetchApi } from "../../main.js";

const classList = document.getElementById("classList");
const classStatus = document.getElementById("classStatus");
const template = document.getElementById("classTemplate");
const retryButton = document.getElementById("retryClasses");

async function loadClasses() {
    retryButton.hidden = true;
    classStatus.hidden = false;
    classStatus.className = "text-secondary";
    classStatus.textContent = "Klassen werden geladen …";
    classList.replaceChildren();

    try {
        const classes = await fetchApi("/api/classes", { cache: "no-store" });
        if (!Array.isArray(classes)) {
            throw new Error("Invalid class list response.");
        }
        if (!classes.length) {
            classStatus.textContent = "Es sind noch keine Klassen vorhanden.";
            return;
        }

        for (const schoolClass of classes) {
            const item = template.content.cloneNode(true);
            item.querySelector("h2").textContent = schoolClass.name;
            item.querySelector("p").textContent = `Jahrgang ${schoolClass.grade}`;
            classList.append(item);
        }
        classStatus.hidden = true;
    } catch (error) {
        classList.replaceChildren();
        if (error.status === 401) {
            location.replace("/pages/login/login.php");
            return;
        }
        classStatus.className = "alert alert-danger";
        if (error.status === 403) {
            classStatus.textContent = "Du hast keine Berechtigung, Klassen einzusehen.";
            return;
        }
        classStatus.textContent = error.status === 0
            ? "Die Verbindung zum Server ist unterbrochen."
            : "Die Klassen konnten nicht geladen werden.";
        retryButton.hidden = false;
    }
}

retryButton.addEventListener("click", loadClasses);
loadClasses();
