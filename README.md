# Homeowner Names Parser

A Laravel application that parses CSV files containing homeowner names and converts them into structured JSON data with individual person records.

## How to Run

**Start the development server (php artisan serve) and browse to webpage and upload csv file (example.csv in root directory)**
 
## AI Usage

- AI was used to generate the basic Blade template for the file upload 
- Used for assistance with initial regex pattern development and testing
- Initial prototype worked for the majority of test cases except "Dr & Mrs Joe Bloggs" and "Mr and Mrs Smith", AI was used to help debug and add additional regex to handle these cases
- Once I had a fully working version in the controller, AI was used to refactor the logic into a service class to keep the controller clean
- AI was used to generate the initial feature test structure and test cases

## Requirements

- PHP 8.2 or higher
- Composer
- Laravel 12.x

### Test Coverage

- The application includes a feature tests for UploadHomeownersController


