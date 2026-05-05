# Admin System - Architecture & Flow Diagrams

## 🏗️ System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    ADMIN PANEL SYSTEM                       │
└─────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────┐
│                      USER INTERFACE                          │
├──────────────────────────────────────────────────────────────┤
│                                                              │
│  ┌─────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │   LOGIN     │  │  REGISTER    │  │  DASHBOARD   │      │
│  │ PAGE        │  │  PAGE        │  │  PAGE        │      │
│  └─────────────┘  └──────────────┘  └──────────────┘      │
│                                                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │  ADMIN LIST │ CREATE │ EDIT │ DELETE │ TOGGLE       │  │
│  │  (With Pagination)                                  │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │  PROFILE PAGE │ LOGOUT                               │  │
│  └──────────────────────────────────────────────────────┘  │
└──────────────────────────────────────────────────────────────┘
                             ⬇️
┌──────────────────────────────────────────────────────────────┐
│                   BLADE TEMPLATES (9 Files)                  │
├──────────────────────────────────────────────────────────────┤
│                                                              │
│  layout.blade.php         → Dashboard layout                │
│  auth_layout.blade.php    → Auth pages layout               │
│  login.blade.php          → Login form                      │
│  register.blade.php       → Registration form               │
│  dashboard.blade.php      → Dashboard view                  │
│  list.blade.php           → Admin list view                 │
│  create.blade.php         → Create form                     │
│  edit.blade.php           → Edit form                       │
│  profile.blade.php        → Profile view                    │
│                                                              │
└──────────────────────────────────────────────────────────────┘
                             ⬇️
┌──────────────────────────────────────────────────────────────┐
│                  ROUTES (routes/web.php)                    │
├──────────────────────────────────────────────────────────────┤
│                                                              │
│  Public Routes          Protected Routes                    │
│  ├─ /admin/login       ├─ /admin/dashboard                 │
│  ├─ /admin/register    ├─ /admin/profile                   │
│  └─ POST /admin/login  ├─ /admin/list                      │
│                        ├─ /admin/create                    │
│                        ├─ /admin/{id}/edit                 │
│                        ├─ /admin/{id}                      │
│                        └─ POST /admin/logout               │
│                                                              │
└──────────────────────────────────────────────────────────────┘
                             ⬇️
┌──────────────────────────────────────────────────────────────┐
│                 CONTROLLER (AdminController)                │
├──────────────────────────────────────────────────────────────┤
│                                                              │
│  Authentication Methods        CRUD Methods                 │
│  ├─ showLoginForm()           ├─ index()                    │
│  ├─ login()                   ├─ create()                   │
│  ├─ showRegisterForm()        ├─ store()                    │
│  ├─ register()                ├─ edit()                     │
│  └─ logout()                  ├─ update()                   │
│                               ├─ updatePassword()          │
│  Dashboard & Profile Methods   ├─ destroy()                 │
│  ├─ dashboard()               └─ toggleStatus()             │
│  ├─ profile()                                               │
│  └─ updateProfile()                                         │
│                                                              │
└──────────────────────────────────────────────────────────────┘
                             ⬇️
┌──────────────────────────────────────────────────────────────┐
│                  MIDDLEWARE (IsAdmin)                        │
├──────────────────────────────────────────────────────────────┤
│                                                              │
│  ✓ Check Admin Guard Authentication                         │
│  ✓ Verify Admin Status (Active = 1)                         │
│  ✓ Redirect to Login if Unauthorized                        │
│                                                              │
└──────────────────────────────────────────────────────────────┘
                             ⬇️
┌──────────────────────────────────────────────────────────────┐
│                 AUTH GUARD (config/auth.php)                │
├──────────────────────────────────────────────────────────────┤
│                                                              │
│  Guard: 'admin'                                              │
│  ├─ Driver: session                                         │
│  └─ Provider: admins                                        │
│                                                              │
│  Provider: 'admins'                                          │
│  ├─ Driver: eloquent                                        │
│  └─ Model: App\Models\Admin                                 │
│                                                              │
└──────────────────────────────────────────────────────────────┘
                             ⬇️
┌──────────────────────────────────────────────────────────────┐
│                  MODEL (Admin.php)                           │
├──────────────────────────────────────────────────────────────┤
│                                                              │
│  Properties:                  Casting:                      │
│  ├─ id                       ├─ email_verified_at          │
│  ├─ name                     └─ password: hashed            │
│  ├─ email (unique)                                          │
│  ├─ password (hashed)        Traits:                        │
│  ├─ phone (nullable)         ├─ HasApiTokens               │
│  ├─ status (boolean)         ├─ HasFactory                 │
│  ├─ remember_token           └─ Notifiable                 │
│  ├─ created_at                                              │
│  └─ updated_at               Implements:                    │
│                              └─ Authenticatable             │
│                                                              │
└──────────────────────────────────────────────────────────────┘
                             ⬇️
┌──────────────────────────────────────────────────────────────┐
│                  DATABASE (admins table)                     │
├──────────────────────────────────────────────────────────────┤
│                                                              │
│  ┌────┬──────────┬────────────────────┬──────────┬────────┐ │
│  │ id │   name   │      email         │ password │ status │ │
│  ├────┼──────────┼────────────────────┼──────────┼────────┤ │
│  │ 1  │ Super... │ admin@example.com  │ hash...  │   1    │ │
│  │ 2  │ Admin... │ user@example.com   │ hash...  │   1    │ │
│  │ 3  │ Inact... │ inactive@exam...   │ hash...  │   0    │ │
│  └────┴──────────┴────────────────────┴──────────┴────────┘ │
│                                                              │
└──────────────────────────────────────────────────────────────┘
```

---

## 🔄 Authentication Flow

```
┌──────────────────────────────────────────────────────────────┐
│             ADMIN AUTHENTICATION FLOW                        │
└──────────────────────────────────────────────────────────────┘

START
  ⬇️
┌────────────────────────────────────────────┐
│ User visits /admin/login                   │
└────────────────────────────────────────────┘
  ⬇️
┌────────────────────────────────────────────┐
│ Check: Is user already authenticated?      │
└────────────────────────────────────────────┘
  ⬇️           ⬇️
 YES          NO
  ⬇️           ⬇️
Redirect    Show Login
Dashboard   Form
  ↩️           ⬇️
              User Enters
              Email & Password
                ⬇️
         ┌────────────────────────────────────────────┐
         │ Submit form to POST /admin/login          │
         └────────────────────────────────────────────┘
                ⬇️
         ┌────────────────────────────────────────────┐
         │ AdminController::login()                   │
         │ - Validate credentials                     │
         │ - Check email exists                       │
         │ - Check password matches                   │
         └────────────────────────────────────────────┘
                ⬇️
         ┌────────────────────────────────────────────┐
         │ Auth::guard('admin')->attempt($creds)     │
         └────────────────────────────────────────────┘
                ⬇️
         ┌─────────────────────────────┐
         │   Is admin found?           │
         └─────────────────────────────┘
          ⬇️                          ⬇️
         YES                          NO
          ⬇️                          ⬇️
     ┌─────────────────────────┐  ┌──────────────────────────┐
     │ Is password correct?    │  │ Redirect back to login   │
     └─────────────────────────┘  │ Show error message       │
      ⬇️                          └──────────────────────────┘
     YES  NO                              END
      ⬇️   ⬇️
      ✓    ✗
      ⬇️   └─→ Show error
      ⬇️         END
      ⬇️
  ┌────────────────────────────────────────────┐
  │ Create session                             │
  │ Store admin in session                     │
  │ Regenerate session token                   │
  └────────────────────────────────────────────┘
      ⬇️
  ┌────────────────────────────────────────────┐
  │ Redirect to /admin/dashboard               │
  │ Show success message                       │
  └────────────────────────────────────────────┘
      ⬇️
    SUCCESS
```

---

## 🛡️ Authorization Flow

```
┌──────────────────────────────────────────────────────────────┐
│           PROTECTED ROUTE ACCESS FLOW                        │
└──────────────────────────────────────────────────────────────┘

User visits protected route
e.g., /admin/list
  ⬇️
┌────────────────────────────────────────────┐
│ Route Middleware Check: 'admin'            │
│ (IsAdmin middleware runs)                  │
└────────────────────────────────────────────┘
  ⬇️
┌────────────────────────────────────────────┐
│ Check 1: Is user authenticated?            │
│ Auth::guard('admin')->check()              │
└────────────────────────────────────────────┘
  ⬇️              ⬇️
 YES              NO
  ⬇️              ⬇️
Continue   ┌──────────────────┐
  ⬇️        │ Redirect to      │
  ⬇️        │ /admin/login     │
  ⬇️        │ With error msg   │
  ⬇️        └──────────────────┘
  ⬇️              END
┌────────────────────────────────────────────┐
│ Check 2: Is admin status active?           │
│ user()->status == 1                        │
└────────────────────────────────────────────┘
  ⬇️              ⬇️
 YES              NO
  ⬇️              ⬇️
Continue   ┌──────────────────┐
  ⬇️        │ Redirect to      │
  ⬇️        │ /admin/login     │
  ⬇️        │ Error: Account   │
  ⬇️        │ is inactive      │
  ⬇️        └──────────────────┘
  ⬇️              END
  ⬇️
✅ AUTHORIZED
  ⬇️
Controller method executes
  ⬇️
View is rendered
  ⬇️
SUCCESS
```

---

## 📊 CRUD Operations Flow

```
┌──────────────────────────────────────────────────────────────┐
│              CRUD OPERATIONS FLOW                            │
└──────────────────────────────────────────────────────────────┘

CREATE (Add new admin)
  │
  ├─ GET /admin/create → Show form
  │
  ├─ POST /admin/store
  │   ├─ Validate input
  │   ├─ Hash password
  │   ├─ Check email uniqueness
  │   ├─ Save to database
  │   └─ Redirect with success message
  │
  └─ Result: New admin in database

READ (View admins)
  │
  ├─ GET /admin/list
  │   ├─ Fetch admins (paginated 10/page)
  │   ├─ Pass to view
  │   └─ Render list page
  │
  └─ Result: Display all admins

UPDATE (Edit admin)
  │
  ├─ GET /admin/{id}/edit
  │   ├─ Find admin by ID
  │   ├─ Load current values
  │   └─ Show edit form
  │
  ├─ PUT /admin/{id}
  │   ├─ Validate input
  │   ├─ Check email uniqueness
  │   ├─ Update database
  │   └─ Redirect with success message
  │
  └─ Result: Admin updated

UPDATE PASSWORD
  │
  ├─ PUT /admin/{id}/password
  │   ├─ Validate new password
  │   ├─ Hash password
  │   ├─ Update in database
  │   └─ Redirect with success message
  │
  └─ Result: Password changed

DELETE (Remove admin)
  │
  ├─ DELETE /admin/{id}
  │   ├─ Check: Is it yourself? → Prevent
  │   ├─ Check: Is last admin? → Prevent
  │   ├─ Delete from database
  │   └─ Redirect with success/error message
  │
  └─ Result: Admin deleted (or error)

TOGGLE STATUS
  │
  ├─ PATCH /admin/{id}/toggle-status
  │   ├─ Find admin
  │   ├─ Flip status (1→0 or 0→1)
  │   ├─ Save to database
  │   └─ Redirect with success message
  │
  └─ Result: Admin status changed
```

---

## 📝 Data Validation Flow

```
┌──────────────────────────────────────────────────────────────┐
│           FORM VALIDATION FLOW                               │
└──────────────────────────────────────────────────────────────┘

User Submits Form
  ⬇️
┌────────────────────────────────────────────┐
│ Controller receives request                │
└────────────────────────────────────────────┘
  ⬇️
┌────────────────────────────────────────────┐
│ $request->validate([                       │
│   'name' => 'required|string|max:255',     │
│   'email' => 'required|email|unique:...', │
│   'password' => 'required|min:8|confirmed',│
│   'phone' => 'nullable|string|max:20',    │
│ ])                                         │
└────────────────────────────────────────────┘
  ⬇️
┌─────────────────────────┐
│ Validation passes?      │
└─────────────────────────┘
  ⬇️              ⬇️
 YES              NO
  ⬇️              ⬇️
Process      ┌──────────────────────────┐
Data         │ Redirect back with:      │
  ⬇️          │ - Error messages         │
  ⬇️          │ - Old input values       │
Save to      │ - Status code 422        │
Database     └──────────────────────────┘
  ⬇️                    ⬇️
Success       Show form with errors
Response      User fixes and resubmits
  ⬇️                    ⬇️
Redirect       Back to validation
with           ⬇️
Success        (Loop until valid)
Message
```

---

## 🔐 Security Checks

```
┌──────────────────────────────────────────────────────────────┐
│          SECURITY VERIFICATION LAYERS                        │
└──────────────────────────────────────────────────────────────┘

Layer 1: CSRF Protection
  └─→ Check CSRF token on all POST/PUT/PATCH/DELETE requests
  └─→ If invalid → Reject request

Layer 2: Authentication
  └─→ Check if user has valid session
  └─→ If no session → Redirect to login

Layer 3: Authorization (Admin Guard)
  └─→ Verify user is authenticated as admin
  └─→ If not → Reject request

Layer 4: Status Verification
  └─→ Check admin status = 1 (active)
  └─→ If inactive → Reject request

Layer 5: Input Validation
  └─→ Server-side validation of all inputs
  └─→ Type checking, length checking, format checking
  └─→ If invalid → Show error and reject

Layer 6: Business Logic
  └─→ Cannot delete yourself
  └─→ Cannot delete last admin
  └─→ Email must be unique
  └─→ If violated → Show error and reject

Layer 7: Password Hashing
  └─→ All passwords hashed with Laravel Hash
  └─→ Never stored in plain text
  └─→ Securely compared on login

All Layers Pass
  ⬇️
✅ REQUEST ALLOWED
```

---

## 🗄️ Database Relationships

```
┌──────────────────────────────────────────────────────────────┐
│            DATABASE TABLE STRUCTURE                          │
└──────────────────────────────────────────────────────────────┘

admins Table
┌────────────────────────────────────────────────┐
│ Column           │ Type        │ Constraints  │
├────────────────────────────────────────────────┤
│ id               │ BIGINT      │ PRIMARY KEY  │
│ name             │ VARCHAR(255)│ NOT NULL     │
│ email            │ VARCHAR(255)│ UNIQUE, NN   │
│ password         │ VARCHAR(255)│ NOT NULL     │
│ phone            │ VARCHAR(20) │ NULLABLE     │
│ status           │ BOOLEAN     │ DEFAULT 1    │
│ remember_token   │ VARCHAR(100)│ NULLABLE     │
│ created_at       │ TIMESTAMP   │ DEFAULT NOW  │
│ updated_at       │ TIMESTAMP   │ DEFAULT NOW  │
└────────────────────────────────────────────────┘

Indexes:
  ├─ PRIMARY KEY (id)
  ├─ UNIQUE KEY (email)
  └─ INDEX (status)

Relationships:
  ├─ One Admin can have Many API Tokens
  ├─ One Admin can have Many Notifications
  └─ (Configured via Traits)
```

---

## 📦 File Dependencies

```
┌──────────────────────────────────────────────────────────────┐
│            FILE DEPENDENCY DIAGRAM                           │
└──────────────────────────────────────────────────────────────┘

routes/web.php
    ⬇️ (defines)
    ├─→ AdminController methods
    │
    ├─→ IsAdmin middleware
    │   └─→ app/Http/Middleware/IsAdmin.php
    │
    └─→ Blade views
        ├─→ admin/login.blade.php
        ├─→ admin/register.blade.php
        ├─→ admin/dashboard.blade.php
        ├─→ admin/list.blade.php
        ├─→ admin/create.blade.php
        ├─→ admin/edit.blade.php
        └─→ admin/profile.blade.php

app/Http/Controllers/AdminController.php
    ⬇️ (uses)
    ├─→ App\Models\Admin
    │   └─→ app/Models/Admin.php
    │       └─→ Uses: Authenticatable trait
    │
    ├─→ Illuminate\Support\Facades\Auth
    │   └─→ Uses: admin guard from config/auth.php
    │
    ├─→ Illuminate\Support\Facades\Hash
    │   └─→ Password hashing
    │
    └─→ Request validation

config/auth.php
    ⬇️ (defines)
    ├─→ admin guard
    │   └─→ Uses admin provider
    │
    └─→ admins provider
        └─→ Uses App\Models\Admin

app/Http/Kernel.php
    ⬇️ (registers)
    └─→ IsAdmin middleware as 'admin' alias
```

---

## 🔀 State Flow Diagram

```
┌──────────────────────────────────────────────────────────────┐
│           ADMIN STATE TRANSITIONS                            │
└──────────────────────────────────────────────────────────────┘

START (Unauthenticated)
  ⬇️
┌─────────────────────────────────────────┐
│ Can access: /admin/login                │
│ Can access: /admin/register             │
│ Cannot access: Protected routes         │
└─────────────────────────────────────────┘
  ⬇️
  ├─→ Login → Go to next state
  ├─→ Register → Go to next state
  └─→ Visit protected → Redirect to login

AUTHENTICATED & ACTIVE
  ⬇️
┌─────────────────────────────────────────┐
│ Can access: All protected routes        │
│ Can view: Dashboard, admins, profile    │
│ Can create: New admin                   │
│ Can update: Any admin (except yourself) │
│ Can delete: Any admin (except yourself) │
│ Can toggle: Admin status                │
│ Can logout: Session will end            │
└─────────────────────────────────────────┘
  ⬇️
  ├─→ Logout → Go to START state
  ├─→ Session expires → Go to START state
  └─→ Admin disabled → Go to INACTIVE state

DEACTIVATED
  ⬇️
┌─────────────────────────────────────────┐
│ Cannot login: Access denied             │
│ Existing session: Will be kicked out    │
│ Status: Inactive (0)                    │
└─────────────────────────────────────────┘
  ⬇️
  └─→ Admin re-activated → Go to AUTHENTICATED state

DELETED
  ⬇️
┌─────────────────────────────────────────┐
│ Record: Removed from database           │
│ Access: Completely denied               │
│ Cannot login: Email not found           │
└─────────────────────────────────────────┘
```

---

**Architecture Version:** 1.0
**Last Updated:** April 15, 2024
**Framework:** Laravel 11
