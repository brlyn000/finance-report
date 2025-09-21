.PHONY: help install test test-unit test-feature test-coverage build clean

# Default target
help:
	@echo "Available commands:"
	@echo "  install      - Install dependencies"
	@echo "  test         - Run all tests"
	@echo "  test-unit    - Run unit tests only"
	@echo "  test-feature - Run feature tests only"
	@echo "  test-coverage- Run tests with coverage"
	@echo "  build        - Build Docker image"
	@echo "  clean        - Clean up"

# Install dependencies
install:
	composer install --no-dev --optimize-autoloader
	npm ci
	npm run build

# Setup test environment
setup-test:
	php artisan key:generate
	php artisan migrate:fresh --seed
	php artisan config:clear
	php artisan route:clear

# Run all tests
test: setup-test
	php artisan test

# Run unit tests
test-unit: setup-test
	php artisan test tests/Unit

# Run feature tests
test-feature: setup-test
	php artisan test tests/Feature

# Run tests with coverage
test-coverage: setup-test
	php artisan test --coverage --min=80

# Build Docker image
build:
	docker build -t aplikasi-keuangan:latest .

# Clean up
clean:
	php artisan config:clear
	php artisan route:clear
	php artisan cache:clear
	composer dump-autoload