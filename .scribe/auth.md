# Authenticating requests

To authenticate requests, include an **`Authorization`** header with the value **`"Bearer {YOUR_TOKEN}"`**.

All authenticated endpoints are marked with a `requires authentication` badge in the documentation below.

POST <code>/api/login</code> with email + password returns a bearer token. Send it as <code>Authorization: Bearer &lt;token&gt;</code>.
