## MOCK PAYMENT API

### FUNCTIONALITY
This provides a simulated payment environment that accepts fake payment cards
and fake PayPal accounts for testing.

The functionality is following:
* A call is made to `/api/payments/charge` with the following parameters,
depending on the payment service of the merchant the endpoint accepts
the following parameters:
  * Fake Stripe:
    * ```
      {
          amount: <float>
          card_number: <16 digit standard payment card number>
          expiry: <standard expiration date format, ex: 01/27>
          cvv: <standard 3-digit card verification code>
      }
      ```
    * Test card details: 
      * number: 1111 1111 1111 1111
      * expiry: 07/31
      * cvv: 123
  * Fake PayPal:
    * ```
      {
          amount: <float>
          email: <string>
          password: <string>
      }
      ```
    * Test account details:
      * email: test@gmail.com
      * password: test123
      

* This endpoint requires authentication with an API key which should
be included in an HTTP header as following:
  * ``API-KEY: <API KEY>``
  * Test Keys:
    * Fake Stripe Merchant: `12312385851414`
    * Fake PayPal merchant: `82828131312512`

## Error Handling
This implementation uses a few error handlers to prevent a crash:
* The `App\Base\Exception\BaseHandler` is reached if an unhandled exception/error
is found, this renders a user friendly message that informs the user that there
is something wrong with the server along with a 500 HTTP status code.
* The implementation uses validation as much as possible to prevent incomplete
or invalid user input from crashing the system and instead renders the validation
errors to the user with a 400 HTTP status code
  * Example: Invalid payment card number will return this result to the user:
  * ```
      {
         success: false,
         message: "Invalid Card Number"
         error_fields: [
            "card_number"
         ]
      }
    ```

## Email Report
The email report can be triggered using a console command:
```
  php ./console/generate_report.php --date_from=<date_from> --date_to=<date_to>
```

In this development package, it uses smpt4dev which is a software similar
to `mailtrap` which simulates the sending of emails and the user can
view them in the web environment on `localhost:3000`

## Implementation
This has been implemented with minimal packages as needed, specifically:
* `laminas/laminas-mail` for the email sending functionality
* `phpunit/phpunit` for a framework to write and run automated unit tests

The source code that is used to implement this API is under the directory 
`src/app`

The structure is as following:

```
console
└── generate_report.php
public
└── api
     └── router.php
src
├── app
│    ├── Api
│    │    ├── Controllers
│    │    ├── Models
│    │    ├── Services
│    │    └── Tests
│    ├── Base
│    │    ├── Exception
│    │    ├── Interfaces
│    │    └── Models
│    ├── Mailer
│    │    └── Services
│    ├── Payments
│    │    ├── Models
│    │    ├── Services
│    │    └── Tests
│    └── StorageAdapter
│        └── Interfaces
└── database
    └── payments.sql
composer.json
composer.lock
docker-compose.yml
Dockerfile
phpunit.xml
README.md
```

all namespaces and classes follow the `PSR-4` standard

all storage models extend the class `App\Base\Models\BaseModel` which
implements the `App\Base\Interfaces\ModelInterface` that provides a basic
repository standard that represents CRUD operations

All requests to the `/api/` path are fed into the `public/api/router.php`
which implements a controller resolution and routing system that is based on the
requested resource, with format `/api/{domain}/{controller}`, for example
the request to `/api/payments/charge` would be resolved by the controller
`App\Api\Controllers\Payments\Charge`

the `/src/database/payments.sql` is the most recent dump of the database
and includes the required table structures and data to populate the
database in order for the api to function as intended.

## Database structure
The database includes a few tables:
* `transactions` is the table that holds the recorded attempts to charge
a payment method
  * id autoincrement int PK
  * amount decimal(10, 2)
  * psp enum(fake_stripe, fake_paypal)
  * merchant_id int, foreign key referencing `merchants`
  * status enum(pending,approved,rejected)
  * transaction_date date
* `merchants` is the table that holds the active merchants
  * id autoincrement int PK
  * email varchar(128)
  * psp enum(fake_stripe, fake_paypal)
* `api_keys` is the table that holds the existing api keys for merchants
  * id autoincrement int PK
  * merchant_id int foreign key referencing `merchants`
  * token varchar(128)
  * active tinyint(1)
  * valid_until nullable datetime
* `stripe_test_cards` is the table that holds the test cards
  * id autoincrement int PK
  * card_number varchar(16)
  * expiry varchar(5)
  * cvv varchar(3)
* `paypal_test_accounts` is the table that holds the test cards
  * id autoincrement int PK
  * email varchar(100)
  * password varchar(128)

The credentials for the development database are as follows
* username: dev
* password: test123
* database: payments
* host: mysql
* phpmyadmin: localhost:8080