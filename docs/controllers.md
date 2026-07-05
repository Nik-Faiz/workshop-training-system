# Controllers Documentation

Generated on: 2026-07-05 08:53:46

## Workshop & Training System - Controllers

## ConfirmPasswordController

**Full Class:** `App\Http\Controllers\Auth\ConfirmPasswordController`

**Location:** `C:\laragon\www\workshopntraining\app\Http\Controllers\Auth\ConfirmPasswordController.php`

### Methods

| Method | Parameters | Description |
|--------|------------|-------------|
| `__construct` |  | Handle __construct operation. |
| `showConfirmForm` |  | Handle showConfirmForm operation. |
| `confirm` | $request | Handle confirm operation. |
| `redirectPath` |  | Handle redirectPath operation. |

---

## ForgotPasswordController

**Full Class:** `App\Http\Controllers\Auth\ForgotPasswordController`

**Location:** `C:\laragon\www\workshopntraining\app\Http\Controllers\Auth\ForgotPasswordController.php`

### Methods

| Method | Parameters | Description |
|--------|------------|-------------|
| `showLinkRequestForm` |  | Handle showLinkRequestForm operation. |
| `sendResetLinkEmail` | $request | Handle sendResetLinkEmail operation. |
| `broker` |  | Handle broker operation. |

---

## LoginController

**Full Class:** `App\Http\Controllers\Auth\LoginController`

**Location:** `C:\laragon\www\workshopntraining\app\Http\Controllers\Auth\LoginController.php`

### Methods

| Method | Parameters | Description |
|--------|------------|-------------|
| `__construct` |  | Handle __construct operation. |
| `showLoginForm` |  | Handle showLoginForm operation. |
| `login` | $request | Handle login operation. |
| `username` |  | Handle username operation. |
| `logout` | $request | Handle logout operation. |
| `redirectPath` |  | Handle redirectPath operation. |
| `maxAttempts` |  | Handle maxAttempts operation. |
| `decayMinutes` |  | Handle decayMinutes operation. |

---

## RegisterController

**Full Class:** `App\Http\Controllers\Auth\RegisterController`

**Location:** `C:\laragon\www\workshopntraining\app\Http\Controllers\Auth\RegisterController.php`

### Methods

| Method | Parameters | Description |
|--------|------------|-------------|
| `__construct` |  | Handle __construct operation. |
| `showRegistrationForm` |  | Handle showRegistrationForm operation. |
| `register` | $request | Handle register operation. |
| `redirectPath` |  | Handle redirectPath operation. |

---

## ResetPasswordController

**Full Class:** `App\Http\Controllers\Auth\ResetPasswordController`

**Location:** `C:\laragon\www\workshopntraining\app\Http\Controllers\Auth\ResetPasswordController.php`

### Methods

| Method | Parameters | Description |
|--------|------------|-------------|
| `showResetForm` | $request | Handle showResetForm operation. |
| `reset` | $request | Handle reset operation. |
| `broker` |  | Handle broker operation. |
| `redirectPath` |  | Handle redirectPath operation. |

---

## VerificationController

**Full Class:** `App\Http\Controllers\Auth\VerificationController`

**Location:** `C:\laragon\www\workshopntraining\app\Http\Controllers\Auth\VerificationController.php`

### Methods

| Method | Parameters | Description |
|--------|------------|-------------|
| `__construct` |  | Handle __construct operation. |
| `show` | $request | Handle show operation. |
| `verify` | $request | Handle verify operation. |
| `resend` | $request | Handle resend operation. |
| `redirectPath` |  | Handle redirectPath operation. |

---

## Controller

**Full Class:** `App\Http\Controllers\Controller`

**Location:** `C:\laragon\www\workshopntraining\app\Http\Controllers\Controller.php`

### Methods

| Method | Parameters | Description |
|--------|------------|-------------|
| `authorize` | $ability, $arguments | Handle authorize operation. |
| `authorizeForUser` | $user, $ability, $arguments | Handle authorizeForUser operation. |
| `authorizeResource` | $model, $parameter, $options, $request | Handle authorizeResource operation. |
| `validateWith` | $validator, $request | Handle validateWith operation. |
| `validate` | $request, $rules, $messages, $attributes | Handle validate operation. |
| `validateWithBag` | $errorBag, $request, $rules, $messages, $attributes | Handle validateWithBag operation. |

---

## DashboardController

**Full Class:** `App\Http\Controllers\DashboardController`

**Location:** `C:\laragon\www\workshopntraining\app\Http\Controllers\DashboardController.php`

### Methods

| Method | Parameters | Description |
|--------|------------|-------------|
| `index` |  | Display dashboard with statistics. |

---

## HomeController

**Full Class:** `App\Http\Controllers\HomeController`

**Location:** `C:\laragon\www\workshopntraining\app\Http\Controllers\HomeController.php`

### Methods

| Method | Parameters | Description |
|--------|------------|-------------|
| `__construct` |  | Handle __construct operation. |
| `index` |  | Handle index operation. |

---

## ParticipantController

**Full Class:** `App\Http\Controllers\ParticipantController`

**Location:** `C:\laragon\www\workshopntraining\app\Http\Controllers\ParticipantController.php`

### Methods

| Method | Parameters | Description |
|--------|------------|-------------|
| `__construct` |  | Handle __construct operation. |
| `index` | $request | Display all participants with search. |
| `create` |  | Show form to create a new participant. |
| `store` | $request | Store a new participant in the database. |
| `edit` | $participant | Show form to edit a participant. |
| `update` | $request, $participant | Update a participant in the database. |
| `destroy` | $participant | Delete a participant from the database. |
| `show` | $participant | Display a specific participant. |

---

## RegistrationController

**Full Class:** `App\Http\Controllers\RegistrationController`

**Location:** `C:\laragon\www\workshopntraining\app\Http\Controllers\RegistrationController.php`

### Methods

| Method | Parameters | Description |
|--------|------------|-------------|
| `__construct` |  | Handle __construct operation. |
| `index` | $request | Display all registrations with filter. |
| `create` |  | Show form to create a new registration. |
| `store` | $request | Store a new registration in the database. |
| `edit` | $registration | Show form to edit a registration. |
| `update` | $request, $registration | Update a registration in the database. |
| `destroy` | $registration | Delete a registration from the database. |

---

## SearchController

**Full Class:** `App\Http\Controllers\SearchController`

**Location:** `C:\laragon\www\workshopntraining\app\Http\Controllers\SearchController.php`

### Methods

| Method | Parameters | Description |
|--------|------------|-------------|

---

## WorkshopController

**Full Class:** `App\Http\Controllers\WorkshopController`

**Location:** `C:\laragon\www\workshopntraining\app\Http\Controllers\WorkshopController.php`

### Methods

| Method | Parameters | Description |
|--------|------------|-------------|
| `__construct` |  | Handle __construct operation. |
| `index` | $request | Display all workshops with search and filter. |
| `create` |  | Show form to create a new workshop. |
| `store` | $request | Store a new workshop in the database. |
| `edit` | $workshop | Show form to edit a workshop. |
| `update` | $request, $workshop | Update a workshop in the database. |
| `destroy` | $workshop | Delete a workshop from the database. |

---

