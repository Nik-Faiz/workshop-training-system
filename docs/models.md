# Laravel Models Documentation

Generated on: 2026-07-05 08:53:46

## Participant

**Table:** `participants`

**Primary Key:** `id`

### Columns
| Field | Type | Null | Default |
|------|------|------|---------|
| `id` | bigint unsigned | NO | NULL |
| `participant_id` | varchar(255) | NO | NULL |
| `user_id` | bigint unsigned | NO | NULL |
| `first_name` | varchar(255) | NO | NULL |
| `last_name` | varchar(255) | NO | NULL |
| `email` | varchar(255) | NO | NULL |
| `phone` | varchar(255) | YES | NULL |
| `organization` | varchar(255) | YES | NULL |
| `status` | enum('active','inactive') | NO | active |
| `created_at` | timestamp | YES | NULL |
| `updated_at` | timestamp | YES | NULL |

### Fillable
- `participant_id`
- `user_id`
- `first_name`
- `last_name`
- `email`
- `phone`
- `organization`
- `status`

### Casts
- `id` => `int`

---

## Registration

**Table:** `registrations`

**Primary Key:** `id`

### Columns
| Field | Type | Null | Default |
|------|------|------|---------|
| `id` | bigint unsigned | NO | NULL |
| `workshop_id` | bigint unsigned | NO | NULL |
| `participant_id` | bigint unsigned | NO | NULL |
| `registration_date` | date | NO | NULL |
| `payment_status` | enum('pending','paid','cancelled') | NO | pending |
| `fee` | decimal(10,2) | NO | 0.00 |
| `notes` | text | YES | NULL |
| `created_at` | timestamp | YES | NULL |
| `updated_at` | timestamp | YES | NULL |

### Fillable
- `workshop_id`
- `participant_id`
- `registration_date`
- `payment_status`
- `fee`
- `notes`

### Casts
- `id` => `int`
- `registration_date` => `date`
- `created_at` => `datetime`
- `updated_at` => `datetime`

---

## User

**Table:** `users`

**Primary Key:** `id`

### Columns
| Field | Type | Null | Default |
|------|------|------|---------|
| `id` | bigint unsigned | NO | NULL |
| `name` | varchar(255) | NO | NULL |
| `email` | varchar(255) | NO | NULL |
| `email_verified_at` | timestamp | YES | NULL |
| `password` | varchar(255) | NO | NULL |
| `remember_token` | varchar(100) | YES | NULL |
| `created_at` | timestamp | YES | NULL |
| `updated_at` | timestamp | YES | NULL |

### Fillable
- `name`
- `email`
- `password`
- `role`

### Casts
- `id` => `int`
- `email_verified_at` => `datetime`
- `password` => `hashed`

---

## Workshop

**Table:** `workshops`

**Primary Key:** `id`

### Columns
| Field | Type | Null | Default |
|------|------|------|---------|
| `id` | bigint unsigned | NO | NULL |
| `workshop_code` | varchar(255) | NO | NULL |
| `title` | varchar(255) | NO | NULL |
| `description` | text | NO | NULL |
| `start_date` | date | NO | NULL |
| `end_date` | date | NO | NULL |
| `venue` | varchar(255) | NO | NULL |
| `capacity` | int | NO | NULL |
| `status` | enum('pending','ongoing','completed') | NO | pending |
| `created_at` | timestamp | YES | NULL |
| `updated_at` | timestamp | YES | NULL |

### Fillable
- `workshop_code`
- `title`
- `description`
- `start_date`
- `end_date`
- `venue`
- `capacity`
- `status`

### Casts
- `id` => `int`
- `start_date` => `date`
- `end_date` => `date`

---

