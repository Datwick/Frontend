import { fetchApi } from "../../main.js";

const exampleButton = document.getElementById("exampleButton");
const exampleMessage = document.getElementById("exampleMessage");
const exampleDataUrl = new URL("./example-data.json", import.meta.url);

exampleButton.addEventListener("click", async () => {
    exampleButton.disabled = true;
    exampleMessage.textContent = "Loading example data...";

    try {
        const data = await fetchApi(exampleDataUrl);
        exampleMessage.textContent = data?.message ?? "No example message received.";
    } catch (error) {
        exampleMessage.textContent = "Could not load example data. " + error.message;
    } finally {
        exampleButton.disabled = false;
    }
});
