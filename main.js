// API requests use the same origin unless a base URL is configured.
export const API_BASE_URL = "";

export async function fetchApi(endpoint, options = {}) {
    let requestUrl = endpoint;

    if (!(endpoint instanceof URL) && API_BASE_URL) {
        const baseUrl = API_BASE_URL.replace(/\/+$/, "");
        const path = endpoint.replace(/^\/+/, "");
        requestUrl = `${baseUrl}/${path}`;
    }

    let response;
    let body;
    try {
        response = await fetch(requestUrl, options);
        if (response.ok) {
            body = await response.text();
        }
    } catch (cause) {
        if (options?.signal?.aborted || cause?.name === "AbortError") {
            throw cause;
        }
        const error = new Error("Could not connect to the server.", { cause });
        error.status = 0;
        throw error;
    }

    if (!response.ok) {
        let message = `API request failed with HTTP ${response.status}.`;
        if (response.status === 401) {
            message = "Your session has expired. Please sign in again.";
        } else if (response.status === 403) {
            message = "You do not have permission to perform this action.";
        }
        const error = new Error(message);
        error.status = response.status;
        throw error;
    }

    return body.trim() === "" ? null : JSON.parse(body);
}
