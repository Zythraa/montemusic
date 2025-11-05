"use strict";

const BASE_URL = "http://localhost/montemusic/api/";

async function getData(endpoint) {
    const res = await fetch(BASE_URL + endpoint);
    return await res.json();
}

async function postData(endpoint, data) {
    const res = await fetch(BASE_URL + endpoint, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data),
    });
    return await res.json();
}

async function putData(endpoint, data) {
    const res = await fetch(BASE_URL + endpoint, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data),
    });
    return await res.json();
}

async function deleteData(endpoint, data) {
    const res = await fetch(BASE_URL + endpoint, {
        method: "DELETE",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data),
    });
    return await res.json();
}

export { getData, postData, putData, deleteData };
