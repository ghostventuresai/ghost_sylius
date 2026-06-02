# UPGRADE FROM `2.2` TO `2.3`

## New Endpoints

### Resend Verification Email ([#19002](https://github.com/Sylius/Sylius/pull/19002))

A new shop endpoint has been added, allowing customers to request a new account verification email:

**`POST /api/v2/shop/customers/verification-request`**

Request body:

| Field        | Type   | Required | Description                                                                 |
|--------------|--------|----------|-----------------------------------------------------------------------------|
| `email`      | string | Yes      | The customer's email address.                                               |
| `localeCode` | string | No       | Locale for the email (e.g. `en_US`). Defaults to the current channel locale. |

Returns `202 Accepted` on success (regardless of whether the email was sent).
