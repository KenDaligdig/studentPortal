# Student Portal
Document request system: Laravel web app and API, plus an Expo mobile app.

## Laravel setup
1. `composer install`
2. Copy `.env.example` to `.env`
3. `php artisan key:generate`
4. `php artisan migrate`
5. `php artisan serve --host=0.0.0.0 --port=8000`

## Mobile setup
1. In the mobile folder, run `npm install`
2. Set your computer's IPv4 address in `api.js`
3. Run `npx expo start` and scan with Expo Go

## API endpoints
Send `Accept: application/json` on every request.
All routes except login also need `Authorization: Bearer <token>`.

| Method | Route | Payload |
|---|---|---|
| POST | /api/login | email, password |
| POST | /api/logout | none |
| GET | /api/requests | none |
| POST | /api/requests | type, purpose, attachment (optional) |
| GET | /api/requests/{id} | none |
| PUT | /api/requests/{id} | type, purpose |
| DELETE | /api/requests/{id} | none |

`type`: Certificate of Enrollment, Grades Copy or ID Replacement.
`attachment`: JPG, PNG or PDF up to 2 MB, sent as multipart form data.