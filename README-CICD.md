# 🚀 CI/CD Pipeline Setup - Aplikasi Keuangan Laravel

## 📋 Prerequisites

1. **GitLab Account** dengan project repository
2. **Docker Registry** (GitLab Container Registry atau Docker Hub)
3. **GitLab Runner** yang sudah dikonfigurasi

## 🔧 Setup Instructions

### 1. Persiapan Repository

```bash
# Clone repository Anda
git clone <your-gitlab-repo-url>
cd aplikasi-keuangan

# Pastikan semua file CI/CD sudah ada:
# - .gitlab-ci.yml
# - Dockerfile
# - .dockerignore
# - Makefile
# - .env.testing
# - Tests (Feature & Unit)
```

### 2. Konfigurasi GitLab Variables

Masuk ke **GitLab Project > Settings > CI/CD > Variables** dan tambahkan:

```
DOCKER_HUB_USERNAME = kronivamandira
DOCKER_HUB_PASSWORD = <your-docker-hub-password>
```

**Cara mendapatkan Docker Hub Password:**
1. Login ke Docker Hub
2. Go to Account Settings > Security
3. Create New Access Token
4. Copy token sebagai password

### 3. Docker Hub Setup

1. **Login Docker Hub** dengan akun Google Anda
2. **Repository**: `kronivamandira/finance-app`
3. **Access Token**: Buat di Account Settings > Security

### 4. Konfigurasi GitLab Runner

Pastikan GitLab Runner memiliki:
- **Docker executor** enabled
- **Privileged mode** enabled (untuk Docker-in-Docker)
- Akses ke internet untuk download dependencies

### 5. Testing Setup Lokal

```bash
# Install dependencies
make install

# Run tests
make test

# Build Docker image
make build
```

## 🔄 Pipeline Flow

### Stage 1: Testing
- Install PHP 8.2 & dependencies
- Setup MySQL database
- Run Composer install
- Build frontend assets
- Execute all tests (Unit + Feature)
- Generate test reports

### Stage 2: Build & Push
- Build Docker image
- Tag dengan commit SHA dan 'latest'
- Push ke Docker Registry

## 📝 Pipeline Triggers

Pipeline akan berjalan otomatis ketika:
- **Push ke main branch**
- **Merge Request** dibuat/diupdate

## 🧪 Test Coverage

Tests yang dibuat mencakup:

### Feature Tests:
- ✅ Authentication (Login/Register)
- ✅ Transaction CRUD
- ✅ Category Management
- ✅ Dashboard Functionality
- ✅ Report Generation & PDF Export

### Unit Tests:
- ✅ Currency Helper Functions
- ✅ Model Relationships
- ✅ Data Casting & Validation

## 🐳 Docker Image

Image yang dihasilkan:
- **Base**: PHP 8.2 FPM Alpine
- **Size**: ~200MB (optimized)
- **Includes**: All dependencies & compiled assets
- **Registry**: `kronivamandira/finance-app`
- **Tags**: `latest` dan `commit-sha`

## 📊 Monitoring Pipeline

1. **Pipeline Status**: Project > CI/CD > Pipelines
2. **Test Results**: Pipeline > Jobs > test > Browse artifacts
3. **Docker Images**: Packages & Registries > Container Registry

## 🚨 Troubleshooting

### Common Issues:

**1. Test Failures:**
```bash
# Check test logs
make test-coverage
```

**2. Docker Build Fails:**
```bash
# Test build locally
docker build -t test-image .
```

**3. Registry Push Fails:**
```bash
# Check registry credentials
docker login registry.gitlab.com
```

## 🔄 Next Steps (Deployment)

Setelah pipeline berhasil, langkah selanjutnya:
1. Setup Kubernetes/Docker Swarm cluster
2. Tambahkan deployment stage ke pipeline
3. Konfigurasi environment variables untuk production
4. Setup monitoring & logging

## 📞 Support

Jika ada masalah:
1. Check pipeline logs di GitLab
2. Verify GitLab Runner status
3. Test commands locally dengan Makefile
4. Check Docker Registry permissions

---

**Pipeline Status Badge:**
```markdown
[![Pipeline Status](https://gitlab.com/username/aplikasi-keuangan/badges/main/pipeline.svg)](https://gitlab.com/username/aplikasi-keuangan/-/commits/main)
```
test