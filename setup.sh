#!/bin/bash
# ============================================================
#  Summit ERP — Auto Setup Script
#  Jalankan: chmod +x setup.sh && ./setup.sh
# ============================================================
GREEN='\033[0;32m'; YELLOW='\033[1;33m'; CYAN='\033[0;36m'
RED='\033[0;31m'; BOLD='\033[1m'; NC='\033[0m'

echo -e "${CYAN}${BOLD}"
echo "╔══════════════════════════════════════════╗"
echo "║       ⛰️  SUMMIT ERP — SETUP             ║"
echo "║     Toko Alat Mendaki Gunung             ║"
echo "╚══════════════════════════════════════════╝"
echo -e "${NC}"

# Check requirements
echo -e "${YELLOW}[1/5] Checking requirements...${NC}"
command -v php      >/dev/null 2>&1 || { echo -e "${RED}❌ PHP not found${NC}"; exit 1; }
command -v composer >/dev/null 2>&1 || { echo -e "${RED}❌ Composer not found${NC}"; exit 1; }
command -v node     >/dev/null 2>&1 || { echo -e "${RED}❌ Node.js not found${NC}"; exit 1; }
echo -e "${GREEN}✓ PHP $(php -r 'echo PHP_VERSION;') | Node $(node -v) | Composer OK${NC}"

# Laravel Setup
echo -e "\n${YELLOW}[2/5] Setting up Laravel API...${NC}"
cd laravel-api
[ ! -f ".env" ] && cp .env.example .env && echo -e "${GREEN}✓ .env created${NC}"
composer install --no-interaction --quiet
php artisan key:generate --ansi
echo -e "\n${CYAN}Configure database in laravel-api/.env:${NC}"
echo "  DB_DATABASE=summit_erp"
echo "  DB_USERNAME=root"
echo "  DB_PASSWORD=yourpassword"
echo ""
read -p "Press ENTER after configuring database..."
php artisan migrate --force && echo -e "${GREEN}✓ Migrations done${NC}"
php artisan db:seed --force  && echo -e "${GREEN}✓ Seeded: 5 users, 8 categories, 4 suppliers, 20 products, 7 members${NC}"
cd ..

# Node.js Setup
echo -e "\n${YELLOW}[3/5] Setting up Node.js Frontend...${NC}"
cd nodejs-frontend
[ ! -f ".env" ] && cp .env.example .env && echo -e "${GREEN}✓ .env created${NC}"
npm install --silent && echo -e "${GREEN}✓ npm packages installed${NC}"
cd ..

echo -e "\n${GREEN}${BOLD}"
echo "╔══════════════════════════════════════════╗"
echo "║         ✅  Setup Selesai!               ║"
echo "╚══════════════════════════════════════════╝"
echo -e "${NC}"
echo -e "${YELLOW}Jalankan aplikasi:${NC}"
echo ""
echo -e "  ${CYAN}Terminal 1 — Laravel API:${NC}"
echo "  cd laravel-api && php artisan serve"
echo ""
echo -e "  ${CYAN}Terminal 2 — Node.js Frontend:${NC}"
echo "  cd nodejs-frontend && npm run dev"
echo ""
echo -e "  ${CYAN}Buka browser:${NC} http://localhost:3000"
echo ""
echo -e "  ${CYAN}Login default:${NC}"
echo "  📧 admin@summit.id / password"
echo "  📧 budi@summit.id  / password  (kasir)"
echo ""
