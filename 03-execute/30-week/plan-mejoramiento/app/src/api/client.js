const API = import.meta.env.VITE_API_URL || `${window.location.protocol}//${window.location.hostname}:8000/api/v1`;

// Centralize HTTP requests and preserve user-facing API messages.
export async function request(path, {method = 'GET', data, form, token} = {}) {
    const headers = {};
    if (token) headers.Authorization = `Bearer ${token}`;
    // Let the browser set the multipart boundary for file uploads.
    if (data) headers['Content-Type'] = 'application/json';

    const response = await fetch(`${API}${path}`, {
        method,
        headers,
        body: data ? JSON.stringify(data) : (form || undefined),
    });

    if (response.status === 204) return null;
    const payload = await response.json().catch(() => ({message: 'Respuesta no válida del servidor.'}));
    if (!response.ok) throw new Error(payload.message || 'Ocurrió un problema.');
    return payload;
}

export async function login(credentials) {
    const response = await fetch(`${API}/auth/login`, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(credentials),
    });
    const payload = await response.json();
    if (!response.ok) throw new Error(payload.message);
    return payload;
}

export async function fetchCover(id, token) {
    const response = await fetch(`${API}/costumes/${id}/cover`, {
        headers: {Authorization: `Bearer ${token}`},
    });
    if (!response.ok) throw new Error('Cover unavailable.');
    return response.blob();
}
