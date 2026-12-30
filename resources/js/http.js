export const token = document.querySelector('meta[name=csrf-token]')?.content;

/** Sends a request and gives back its JSON. A refusal becomes an Error with the server's own words. */
export async function send(url, method = 'GET', data = null) {
    let response;
    try {
        response = await fetch(url, {
            method,
            redirect: 'manual',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token, ...(data && !(data instanceof FormData) && { 'Content-Type': 'application/json' }) },
            body: data instanceof FormData ? data : data && JSON.stringify(data),
        });
    } catch {
        throw new Error('No connection. Check your internet and try again.');
    }
    if (response.type === 'opaqueredirect') return null;
    const body = await response.json().catch(() => null);
    if (response.ok) return body;
    if (response.status === 419 || response.status === 401) throw new Error('This page is out of date. Reload it and try again.');
    if (response.status === 404) throw new Error('That is no longer here. Someone may have deleted it.');
    throw new Error(body?.message && response.status < 500 ? body.message : 'Something went wrong. Please try again.');
}
