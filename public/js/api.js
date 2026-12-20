const ENDPOINT = 'api.php';
const LOGIN_URL = 'index.php?page=login';
const HOME_URL = 'index.php?page=home';

function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.content : '';
}

export class ApiError extends Error {
    constructor(message, status) {
        super(message);
        this.status = status;
    }
}

function buildUrl(action, params) {
    let url = ENDPOINT + '?action=' + encodeURIComponent(action);

    if (params) {
        for (const key in params) {
            const value = params[key];

            if (value !== '' && value !== null && value !== undefined) {
                url += '&' + encodeURIComponent(key) + '=' + encodeURIComponent(value);
            }
        }
    }

    return url;
}

function readAnswer(status, answer) {
    if (status >= 200 && status < 300) {
        return answer.data;
    }

    // If the server says not logged in (401) or not allowed (403), redirect the browser automatically
    if (status === 401) {
        location.href = LOGIN_URL;
    }

    if (status === 403) {
        location.href = HOME_URL;
    }

    let message = 'Something went wrong. Please try again.';
    if (answer.error) {
        message = answer.error;
    }
    throw new ApiError(message, status);
}

async function send(method, action, params, body) {
    const options = { method: method, headers: { 'X-Requested-With': 'fetch' } };

    if (method === 'POST') {
        options.headers['X-CSRF-Token'] = getCsrfToken();
    }

    if (body) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(body);
    }

    let response;
    try {
        response = await fetch(buildUrl(action, params), options);
    } catch (error) {
        throw new ApiError('Network error. Please check your connection.', 0);
    }

    let answer = {};
    try {
        answer = await response.json();
    } catch (error) {
        answer = {};
    }

    return readAnswer(response.status, answer);
}

// Uses XMLHttpRequest instead of fetch() because fetch() cannot show upload progress %
function upload(action, formData, onProgress) {
    return new Promise(function (resolve, reject) {
        const request = new XMLHttpRequest();
        request.open('POST', buildUrl(action));
        request.setRequestHeader('X-CSRF-Token', getCsrfToken());
        request.setRequestHeader('X-Requested-With', 'fetch');

        request.upload.addEventListener('progress', function (event) {
            if (event.lengthComputable) {
                onProgress(Math.round((event.loaded / event.total) * 100));
            }
        });

        request.addEventListener('load', function () {
            let answer = {};
            try {
                answer = JSON.parse(request.responseText);
            } catch (error) {
                answer = {};
            }

            try {
                resolve(readAnswer(request.status, answer));
            } catch (error) {
                reject(error);
            }
        });

        request.addEventListener('error', function () {
            reject(new ApiError('Network error. Please check your connection.', 0));
        });

        request.send(formData);
    });
}

export const Api = {
    get: function (action, params) {
        return send('GET', action, params, null);
    },
    post: function (action, body) {
        return send('POST', action, null, body || {});
    },
    upload: upload,
};
