# Manual test plan

Record actual result and date when executed in your XAMPP environment. No result is pre-filled as passed.

| Test | Steps | Expected result | Actual result |
|---|---|---|---|
| Customer registration | Register a new email | Customer account created | Not run |
| Duplicate email | Register same email twice | Friendly error | Not run |
| Customer login | Sign in as customer | Customer dashboard | Not run |
| Admin login | Sign in as admin | Admin dashboard | Not run |
| Role separation | Open `admin.php` as customer | HTTP 403 | Not run |
| Invalid code | Submit unknown code | Rejected and security event logged | Not run |
| Valid code | Submit an active code | Points added once | Not run |
| Duplicate code | Submit same code again | Rejected; no extra points | Not run |
| Reward redemption | Redeem with enough points | Points reserved; pending request | Not run |
| Insufficient points | Redeem expensive reward | Rejected | Not run |
| Reject redemption | Admin rejects pending request | Points and stock refunded | Not run |
| Direct admin URL | Open admin page logged out | Redirect to login | Not run |
| Concurrent code use | Submit one code from two sessions | At most one successful redemption | Not run |
