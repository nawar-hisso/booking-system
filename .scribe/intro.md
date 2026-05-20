# Introduction

JSON API for the Booking System: a small Hotel Inventory & Search service. Login to get a Sanctum bearer token, then call the protected endpoints.

<aside>
    <strong>Base URL</strong>: <code>http://localhost:8080</code>
</aside>

    All endpoints live under `/api`. Public endpoints (login, hotel list, search) are throttled per IP.
    Protected endpoints (create/update/delete) need a `Bearer <token>` header.

    <aside>Hit <b>POST /api/login</b> with the demo credentials (<code>demo@example.com</code> / <code>password</code>)
    to get a token, then use the <b>Try it out</b> button on any endpoint below.</aside>

