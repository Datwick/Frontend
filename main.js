// Set this to the backend base URL once it is available.
export const API_BASE_URL = "";

export async function fetchApi(endpoint, options = {}) {
    let requestUrl = endpoint;

    if (!(endpoint instanceof URL)) {
        if (!API_BASE_URL) {
            throw new Error("Set API_BASE_URL in main.js before making API requests.");
        }

        const baseUrl = API_BASE_URL.replace(/\/+$/, "");
        const path = endpoint.replace(/^\/+/, "");
        requestUrl = `${baseUrl}/${path}`;
    }

    const response = await fetch(requestUrl, options);

    if (!response.ok) {
        const error = new Error(`API request failed with HTTP ${response.status}.`);
        error.status = response.status;
        throw error;
    }

    const body = await response.text();
    return body === "" ? null : JSON.parse(body);
}
