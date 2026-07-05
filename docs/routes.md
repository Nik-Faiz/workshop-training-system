# Routes Documentation

Generated on: 2026-07-05 08:53:46

## Workshop & Training System - Routes

| Method | URI | Name | Action |
|--------|-----|------|--------|
| GET,HEAD | `login` | `login` | App\Http\Controllers\Auth\LoginController@showLoginForm |
| POST | `login` | `-` | App\Http\Controllers\Auth\LoginController@login |
| POST | `logout` | `logout` | App\Http\Controllers\Auth\LoginController@logout |
| GET,HEAD | `register` | `register` | App\Http\Controllers\Auth\RegisterController@showRegistrationForm |
| POST | `register` | `-` | App\Http\Controllers\Auth\RegisterController@register |
| GET,HEAD | `password/reset` | `password.request` | App\Http\Controllers\Auth\ForgotPasswordController@showLinkRequestForm |
| POST | `password/email` | `password.email` | App\Http\Controllers\Auth\ForgotPasswordController@sendResetLinkEmail |
| GET,HEAD | `password/reset/{token}` | `password.reset` | App\Http\Controllers\Auth\ResetPasswordController@showResetForm |
| POST | `password/reset` | `password.update` | App\Http\Controllers\Auth\ResetPasswordController@reset |
| GET,HEAD | `password/confirm` | `password.confirm` | App\Http\Controllers\Auth\ConfirmPasswordController@showConfirmForm |
| POST | `password/confirm` | `-` | App\Http\Controllers\Auth\ConfirmPasswordController@confirm |
| GET,HEAD | `dashboard` | `dashboard` | App\Http\Controllers\DashboardController@index |
| GET,HEAD | `/` | `-` | App\Http\Controllers\DashboardController@index |
| GET,HEAD | `workshops` | `workshops.index` | App\Http\Controllers\WorkshopController@index |
| GET,HEAD | `workshops/create` | `workshops.create` | App\Http\Controllers\WorkshopController@create |
| POST | `workshops` | `workshops.store` | App\Http\Controllers\WorkshopController@store |
| GET,HEAD | `workshops/{workshop}` | `workshops.show` | App\Http\Controllers\WorkshopController@show |
| GET,HEAD | `workshops/{workshop}/edit` | `workshops.edit` | App\Http\Controllers\WorkshopController@edit |
| PUT,PATCH | `workshops/{workshop}` | `workshops.update` | App\Http\Controllers\WorkshopController@update |
| DELETE | `workshops/{workshop}` | `workshops.destroy` | App\Http\Controllers\WorkshopController@destroy |
| GET,HEAD | `participants` | `participants.index` | App\Http\Controllers\ParticipantController@index |
| GET,HEAD | `participants/create` | `participants.create` | App\Http\Controllers\ParticipantController@create |
| POST | `participants` | `participants.store` | App\Http\Controllers\ParticipantController@store |
| GET,HEAD | `participants/{participant}` | `participants.show` | App\Http\Controllers\ParticipantController@show |
| GET,HEAD | `participants/{participant}/edit` | `participants.edit` | App\Http\Controllers\ParticipantController@edit |
| PUT,PATCH | `participants/{participant}` | `participants.update` | App\Http\Controllers\ParticipantController@update |
| DELETE | `participants/{participant}` | `participants.destroy` | App\Http\Controllers\ParticipantController@destroy |
| GET,HEAD | `registrations` | `registrations.index` | App\Http\Controllers\RegistrationController@index |
| GET,HEAD | `registrations/create` | `registrations.create` | App\Http\Controllers\RegistrationController@create |
| POST | `registrations` | `registrations.store` | App\Http\Controllers\RegistrationController@store |
| GET,HEAD | `registrations/{registration}` | `registrations.show` | App\Http\Controllers\RegistrationController@show |
| GET,HEAD | `registrations/{registration}/edit` | `registrations.edit` | App\Http\Controllers\RegistrationController@edit |
| PUT,PATCH | `registrations/{registration}` | `registrations.update` | App\Http\Controllers\RegistrationController@update |
| DELETE | `registrations/{registration}` | `registrations.destroy` | App\Http\Controllers\RegistrationController@destroy |
