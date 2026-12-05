# CalcSpace

CalcSpace is a PHP-backed web calculator with a browser interface and a Docker/Jenkins delivery pipeline.

## Features
- Basic arithmetic: addition, subtraction, multiplication and division
- EMI calculator (monthly instalment, total payment and total interest)
- GST calculator (tax amount and price including GST)
- Discount calculator (savings and discounted price)
- In-memory calculation history for the current page session
- Input validation and JSON API error handling
- Health-check endpoint at `/health.php`

## Technology stack
- PHP 8.3+
- HTML, CSS and JavaScript
- Git
- Jenkins
- Docker (Apache/PHP runtime)

## Run locally
From the project root, start PHP's development server:

```bash
php -S 127.0.0.1:8080 -t src
```

Open `http://127.0.0.1:8080`.

## Run automated tests

```bash
php tests/run_tests.php
```

The Docker test stage also runs PHP syntax checks and this test suite:

```bash
docker build --target test -t calcspace-test .
```

## Build and run the application

```bash
docker build --target runtime -t calcspace .
docker run --rm -p 8082:80 --name calcspace-app calcspace
```

Open `http://127.0.0.1:8082`. The health endpoint is `http://127.0.0.1:8082/health.php`.

## CI/CD

The Jenkins pipeline builds the Docker `test` stage first. The image build fails if PHP syntax validation or any automated test fails. Only after the test stage succeeds does Jenkins build the Apache/PHP runtime image, deploy it, and check `/health.php`.

For a failure demonstration, temporarily change a known expected result in `tests/run_tests.php`, commit the change, and show that the test stage fails before the build/deploy stages. Revert the test change afterward.
