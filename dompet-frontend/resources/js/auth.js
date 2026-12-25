// resources/js/auth.js
// Prefer the backend's HttpOnly cookie; keep a JS-readable fallback for browsers
// that omit cross-subdomain cookies from credentialed API requests.
export const getToken = () => localStorage.getItem('access_token') || sessionStorage.getItem('access_token');
export const getRefreshToken = () => null;

export const setToken = (access, refresh = null, remember = false) => {
    localStorage.removeItem('access_token');
    sessionStorage.removeItem('access_token');
    if (!access) return;
    const storage = remember ? localStorage : sessionStorage;
    storage.setItem('access_token', access);
};

export const clearToken = (loginUrl = '/login?session=expired') => {
    localStorage.removeItem('user');
    sessionStorage.removeItem('user');
    localStorage.removeItem('access_token');
    sessionStorage.removeItem('access_token');
    localStorage.removeItem('zaku_chat_history'); // the next user of this device must not see it
    // httpOnly cookie cleared by backend on logout call

    if (window.location.pathname !== '/login') {
        window.location.href = loginUrl;
    }
};

// Check if user data exists (proxy for logged in status)
// Actual verification happens via API call to /auth/me
export const isLoggedIn = () => {
    return !!getUser();
};

// Without an explicit choice, keep using the storage the user is already in.
export const setUser = (user, remember = localStorage.getItem('user') !== null) => {
    localStorage.removeItem('user');
    sessionStorage.removeItem('user');
    if (!user) return;
    const storage = remember ? localStorage : sessionStorage;
    storage.setItem('user', JSON.stringify(user));
};

export const getUser = () => {
    try {
        const user = localStorage.getItem('user') || sessionStorage.getItem('user');
        return user && user !== 'undefined' ? JSON.parse(user) : null;
    } catch (e) {
        return null;
    }
};
